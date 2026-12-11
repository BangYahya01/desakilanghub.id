<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use RuntimeException;
use ZipArchive;

/**
 * Mengubah isi file DOCX menjadi HTML yang bisa diedit di editor surat.
 *
 * Format yang umum dipakai surat dinas dipertahankan: tebal, miring, garis
 * bawah, perataan, indentasi, daftar bernomor, dan tabel. Kop surat serta logo
 * tidak diambil dari file Word karena aplikasi menyusunnya otomatis dari
 * Profil Desa.
 */
class DocxToHtml
{
    private const NS_W = 'http://schemas.openxmlformats.org/wordprocessingml/2006/main';

    /** Batas ukuran word/document.xml yang masih aman diparse. */
    private const MAX_DOCUMENT_XML_BYTES = 6291456;

    /** Batas total isi ZIP setelah diekstrak (proteksi zip bomb). */
    private const MAX_UNCOMPRESSED_BYTES = 104857600;

    /** @var array<string, array{based_on: ?string, pPr: ?DOMElement, rPr: ?DOMElement}> */
    private array $styles = [];

    /** @var array<string, array<int, array{format: string, start: int}>> */
    private array $numbering = [];

    private ?DOMElement $documentDefaults = null;

    private function __construct(
        private readonly string $documentXml,
        private readonly ?string $stylesXml,
        private readonly ?string $numberingXml,
    ) {}

    public static function convert(string $path): string
    {
        if (! class_exists(ZipArchive::class)) {
            throw new RuntimeException('Ekstensi ZIP PHP tidak tersedia untuk membaca file DOCX.');
        }

        $zip = new ZipArchive;

        if ($zip->open($path) !== true) {
            throw new RuntimeException('File DOCX tidak dapat dibaca.');
        }

        try {
            self::assertArchiveSize($zip);

            $documentXml = self::readXml($zip, 'word/document.xml', self::MAX_DOCUMENT_XML_BYTES);

            if ($documentXml === null) {
                throw new RuntimeException('Struktur file DOCX tidak valid (word/document.xml tidak ditemukan).');
            }

            $stylesXml = self::readXml($zip, 'word/styles.xml', self::MAX_DOCUMENT_XML_BYTES);
            $numberingXml = self::readXml($zip, 'word/numbering.xml', self::MAX_DOCUMENT_XML_BYTES);
        } finally {
            $zip->close();
        }

        return (new self($documentXml, $stylesXml, $numberingXml))->toHtml();
    }

    private function toHtml(): string
    {
        $document = $this->loadXml($this->documentXml);

        if (! $document) {
            throw new RuntimeException('Isi dokumen DOCX tidak dapat dibaca.');
        }

        $this->parseStyles($this->stylesXml);
        $this->parseNumbering($this->numberingXml);

        $body = $document->getElementsByTagNameNS(self::NS_W, 'body')->item(0);

        if (! $body instanceof DOMElement) {
            throw new RuntimeException('Struktur file DOCX tidak valid (isi dokumen tidak ditemukan).');
        }

        return trim($this->blocksHtml($body));
    }

    private function blocksHtml(DOMElement $parent): string
    {
        $html = '';
        $nodes = iterator_to_array($parent->childNodes);
        $count = count($nodes);
        $start = $this->letterheadSkipCount($nodes);

        for ($index = $start; $index < $count; $index++) {
            $node = $nodes[$index];

            if (! $node instanceof DOMElement) {
                continue;
            }

            if ($node->localName === 'p') {
                $list = $this->listInfo($node);

                if ($list !== null) {
                    $tag = $list['tag'];
                    $items = [];

                    while ($index < $count) {
                        $candidate = $nodes[$index];

                        if (! $candidate instanceof DOMElement || $candidate->localName !== 'p') {
                            break;
                        }

                        $candidateList = $this->listInfo($candidate);

                        if ($candidateList === null || $candidateList['tag'] !== $tag) {
                            break;
                        }

                        $levelStyle = $candidateList['level'] > 0
                            ? ' style="margin-left: '.($candidateList['level'] * 18).'pt"'
                            : '';

                        $items[] = '<li'.$levelStyle.'>'.$this->paragraphInner($candidate).'</li>';
                        $index++;
                    }

                    $index--;
                    $html .= '<'.$tag.'>'.implode('', $items).'</'.$tag.'>';

                    continue;
                }

                $html .= $this->paragraphHtml($node);
            } elseif ($node->localName === 'tbl') {
                $html .= $this->tableHtml($node);
            }
        }

        return $html;
    }

    /**
     * Lewati kop surat yang sudah ada di file Word karena aplikasi selalu
     * menambahkan kop resmi dari Profil Desa. Hanya blok awal yang benar-benar
     * mirip kop (minimal dua baris) yang dibuang agar isi surat tidak ikut
     * terhapus.
     *
     * @param  array<int, DOMNode>  $nodes
     */
    private function letterheadSkipCount(array $nodes): int
    {
        $blocks = 0;
        $lastHeader = -1;

        foreach ($nodes as $index => $node) {
            if (! $node instanceof DOMElement || ! in_array($node->localName, ['p', 'tbl'], true)) {
                continue;
            }

            $text = trim((string) preg_replace('/\s+/u', ' ', $node->textContent));

            if ($text === '') {
                continue;
            }

            if (! $this->isLetterheadBlock($node, $text)) {
                break;
            }

            $blocks++;
            $lastHeader = $index;
        }

        if ($blocks < 2 || $lastHeader < 0) {
            return 0;
        }

        $skip = $lastHeader + 1;

        while (isset($nodes[$skip])) {
            $node = $nodes[$skip];

            if ($node instanceof DOMElement
                && in_array($node->localName, ['p', 'tbl'], true)
                && trim((string) preg_replace('/\s+/u', ' ', $node->textContent)) === '') {
                $skip++;

                continue;
            }

            break;
        }

        return $skip;
    }

    private function isLetterheadBlock(DOMElement $node, string $text): bool
    {
        if ($node->localName === 'tbl') {
            return preg_match('/\b(PEMERINTAH|KECAMATAN)\b/i', $text) === 1
                && preg_match('/\bDESA\b/i', $text) === 1;
        }

        return preg_match('/^PEMERINTAH\s+/i', $text) === 1
            || preg_match('/^KECAMATAN\s+/i', $text) === 1
            || preg_match('/^(PEMERINTAH\s+)?DESA\s+/i', $text) === 1
            || preg_match('/^KANTOR\s+DESA\b/i', $text) === 1
            || preg_match('/^(JALAN|JL\.?)\s+/i', $text) === 1
            || preg_match('/^ALAMAT\s*[:\-]/i', $text) === 1
            || preg_match('/^(TELP|TELEPON|HP|EMAIL)\s*[:\-]/i', $text) === 1;
    }

    private function paragraphHtml(DOMElement $paragraph): string
    {
        $inner = $this->paragraphInner($paragraph);
        $styles = $this->paragraphStyles($paragraph);
        $attribute = $styles !== [] ? ' style="'.$this->escapeAttribute(implode('; ', $styles)).'"' : '';

        if ($inner === '') {
            $inner = '<br>';
        }

        return '<p'.$attribute.'>'.$inner.'</p>';
    }

    private function paragraphInner(DOMElement $paragraph): string
    {
        return $this->inlineHtml($paragraph, $paragraph);
    }

    private function inlineHtml(DOMNode $node, DOMElement $paragraph): string
    {
        $html = '';

        foreach ($node->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $name = $child->localName;

            if ($name === 'r') {
                $html .= $this->runHtml($child, $paragraph);
            } elseif (in_array($name, ['hyperlink', 'ins', 'smartTag', 'fldSimple', 'moveTo'], true)) {
                $html .= $this->inlineHtml($child, $paragraph);
            } elseif ($name === 'sdt') {
                $content = $this->child($child, 'sdtContent');

                if ($content) {
                    $html .= $this->inlineHtml($content, $paragraph);
                }
            } elseif ($name === 'oMath' || $name === 'oMathPara') {
                $html .= $this->escape($child->textContent);
            }
        }

        return $html;
    }

    private function runHtml(DOMElement $run, DOMElement $paragraph): string
    {
        $sources = $this->runPropertySources($run, $paragraph);
        $html = '';
        $hasText = false;

        foreach ($run->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            $name = $child->localName;

            if ($name === 't') {
                $html .= $this->escape($child->textContent);
                $hasText = true;
            } elseif ($name === 'tab') {
                $html .= str_repeat("\u{00A0}", 4);
                $hasText = true;
            } elseif ($name === 'br' || $name === 'cr') {
                $html .= '<br>';
            } elseif ($name === 'noBreakHyphen') {
                $html .= '-';
                $hasText = true;
            } elseif ($name === 'softHyphen') {
                $html .= "\u{00AD}";
                $hasText = true;
            }
        }

        if (! $hasText) {
            return $html;
        }

        if ($this->toggle($sources, 'strike')) {
            $html = '<s>'.$html.'</s>';
        }

        if ($this->toggle($sources, 'u')) {
            $html = '<u>'.$html.'</u>';
        }

        if ($this->toggle($sources, 'i')) {
            $html = '<em>'.$html.'</em>';
        }

        if ($this->toggle($sources, 'b')) {
            $html = '<strong>'.$html.'</strong>';
        }

        $verticalAlign = $this->value($sources, 'vertAlign');

        if ($verticalAlign === 'superscript') {
            $html = '<sup>'.$html.'</sup>';
        } elseif ($verticalAlign === 'subscript') {
            $html = '<sub>'.$html.'</sub>';
        }

        $styles = [];
        $size = $this->value($sources, 'sz');

        if ($size !== null && is_numeric($size)) {
            $points = (float) $size / 2;

            if (abs($points - 12) > 0.01) {
                $styles[] = 'font-size: '.$this->formatNumber($points).'pt';
            }
        }

        $color = $this->value($sources, 'color');

        if ($color !== null && $color !== '' && strtolower($color) !== 'auto' && preg_match('/^[0-9a-f]{6}$/i', $color) === 1) {
            $styles[] = 'color: #'.$color;
        }

        $font = $this->fontFamily($sources);

        if ($font !== null && strcasecmp($font, 'Times New Roman') !== 0) {
            $styles[] = "font-family: '".str_replace("'", '', $font)."'";
        }

        $highlight = $this->value($sources, 'highlight');

        if ($highlight !== null && preg_match('/^[a-zA-Z]+$/', $highlight) === 1 && strtolower($highlight) !== 'none') {
            $styles[] = 'background-color: '.strtolower($highlight);
        }

        if ($styles !== []) {
            $html = '<span style="'.$this->escapeAttribute(implode('; ', $styles)).'">'.$html.'</span>';
        }

        return $html;
    }

    /**
     * @return array<int, string>
     */
    private function paragraphStyles(DOMElement $paragraph): array
    {
        $styles = [];

        $justification = $this->pValue($paragraph, 'jc');

        $alignment = match ($justification) {
            'center' => 'center',
            'right', 'end' => 'right',
            'both', 'distribute' => 'justify',
            'left', 'start' => 'left',
            default => null,
        };

        if ($alignment !== null) {
            $styles[] = 'text-align: '.$alignment;
        }

        $indent = $this->pProperty($paragraph, 'ind');

        if ($indent) {
            $firstLine = $this->twipsToPoints($indent->getAttributeNS(self::NS_W, 'firstLine'));
            $hanging = $this->twipsToPoints($indent->getAttributeNS(self::NS_W, 'hanging'));
            $left = $this->twipsToPoints($indent->getAttributeNS(self::NS_W, 'left'))
                ?? $this->twipsToPoints($indent->getAttributeNS(self::NS_W, 'start'));

            if ($firstLine !== null && $firstLine > 0) {
                $styles[] = 'text-indent: '.$this->formatNumber($firstLine).'pt';
            } elseif ($hanging !== null && $hanging > 0) {
                $styles[] = 'text-indent: -'.$this->formatNumber($hanging).'pt';
            }

            if ($left !== null && $left > 0) {
                $styles[] = 'margin-left: '.$this->formatNumber($left).'pt';
            }
        }

        $spacing = $this->pProperty($paragraph, 'spacing');

        if ($spacing) {
            $before = $this->twipsToPoints($spacing->getAttributeNS(self::NS_W, 'before'));
            $after = $this->twipsToPoints($spacing->getAttributeNS(self::NS_W, 'after'));

            if ($before !== null && $before > 0) {
                $styles[] = 'margin-top: '.$this->formatNumber($before).'pt';
            }

            if ($after !== null && $after > 0) {
                $styles[] = 'margin-bottom: '.$this->formatNumber($after).'pt';
            }
        }

        return $styles;
    }

    /**
     * @return array{tag: string, level: int}|null
     */
    private function listInfo(DOMElement $paragraph): ?array
    {
        $numbering = $this->pProperty($paragraph, 'numPr');

        if (! $numbering) {
            return null;
        }

        $numberId = $this->child($numbering, 'numId');
        $numberId = $numberId?->getAttributeNS(self::NS_W, 'val');

        if ($numberId === null || $numberId === '' || $numberId === '0') {
            return null;
        }

        $levelNode = $this->child($numbering, 'ilvl');
        $level = (int) ($levelNode?->getAttributeNS(self::NS_W, 'val') ?? 0);
        $format = $this->numbering[$numberId][$level]['format'] ?? 'decimal';

        return [
            'tag' => $format === 'bullet' ? 'ul' : 'ol',
            'level' => $level,
        ];
    }

    private function tableHtml(DOMElement $table): string
    {
        $tableStyles = [
            'width: 100%',
            'border-collapse: collapse',
            'margin: 8px 0 12px',
        ];

        $justification = $this->child($this->child($table, 'tblPr'), 'jc');

        if ($justification?->getAttributeNS(self::NS_W, 'val') === 'center') {
            $tableStyles[] = 'margin-left: auto';
            $tableStyles[] = 'margin-right: auto';
        }

        $html = '<table style="'.$this->escapeAttribute(implode('; ', $tableStyles)).'">';

        foreach ($table->childNodes as $row) {
            if (! $row instanceof DOMElement || $row->localName !== 'tr') {
                continue;
            }

            $html .= '<tr>';

            foreach ($row->childNodes as $cell) {
                if (! $cell instanceof DOMElement || $cell->localName !== 'tc') {
                    continue;
                }

                $cellProperties = $this->child($cell, 'tcPr');
                $cellStyles = [
                    'border: 1px solid #111827',
                    'padding: 4px 6px',
                    'vertical-align: top',
                ];

                $span = $this->child($cellProperties, 'gridSpan');
                $colspan = $span?->getAttributeNS(self::NS_W, 'val');
                $colspanAttribute = '';

                if ($colspan !== null && (int) $colspan > 1) {
                    $colspanAttribute = ' colspan="'.(int) $colspan.'"';
                }

                $shading = $this->child($cellProperties, 'shd');
                $fill = $shading?->getAttributeNS(self::NS_W, 'fill');

                if ($fill !== null && preg_match('/^[0-9a-f]{6}$/i', $fill) === 1) {
                    $cellStyles[] = 'background-color: #'.$fill;
                }

                $verticalAlign = $this->child($cellProperties, 'vAlign');
                $verticalValue = $verticalAlign?->getAttributeNS(self::NS_W, 'val');

                if ($verticalValue === 'center') {
                    $cellStyles[] = 'vertical-align: middle';
                }

                $html .= '<td'.$colspanAttribute.' style="'.$this->escapeAttribute(implode('; ', $cellStyles)).'">'
                    .$this->cellHtml($cell)
                    .'</td>';
            }

            $html .= '</tr>';
        }

        return $html.'</table>';
    }

    private function cellHtml(DOMElement $cell): string
    {
        $html = '';

        foreach ($cell->childNodes as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            if ($child->localName === 'p') {
                $html .= $this->paragraphHtml($child);
            } elseif ($child->localName === 'tbl') {
                $html .= $this->tableHtml($child);
            }
        }

        return $html === '' ? '<br>' : $html;
    }

    private function pProperty(DOMElement $paragraph, string $name): ?DOMElement
    {
        foreach ($this->paragraphPropertySources($paragraph) as $source) {
            $node = $this->child($source, $name);

            if ($node) {
                return $node;
            }
        }

        return null;
    }

    private function pValue(DOMElement $paragraph, string $name): ?string
    {
        return $this->pProperty($paragraph, $name)?->getAttributeNS(self::NS_W, 'val');
    }

    /**
     * @return array<int, DOMElement>
     */
    private function paragraphPropertySources(DOMElement $paragraph): array
    {
        $direct = $this->child($paragraph, 'pPr');
        $styleId = $direct ? $this->child($direct, 'pStyle')?->getAttributeNS(self::NS_W, 'val') : null;
        $sources = [$direct];

        foreach ($this->styleChain($styleId) as $style) {
            $sources[] = $style['pPr'];
        }

        $sources[] = $this->documentDefaults;

        return array_values(array_filter($sources, fn (?DOMElement $node) => $node !== null));
    }

    /**
     * @return array<int, DOMElement>
     */
    private function runPropertySources(DOMElement $run, DOMElement $paragraph): array
    {
        $direct = $this->child($run, 'rPr');
        $sources = [$direct];

        $characterStyle = $direct ? $this->child($direct, 'rStyle')?->getAttributeNS(self::NS_W, 'val') : null;

        foreach ($this->styleChain($characterStyle) as $style) {
            $sources[] = $style['rPr'];
        }

        $pPr = $this->child($paragraph, 'pPr');
        $paragraphStyle = $pPr ? $this->child($pPr, 'pStyle')?->getAttributeNS(self::NS_W, 'val') : null;

        foreach ($this->styleChain($paragraphStyle) as $style) {
            $sources[] = $style['rPr'];
        }

        $sources[] = $this->documentDefaults;

        return array_values(array_filter($sources, fn (?DOMElement $node) => $node !== null));
    }

    /**
     * @param  array<int, DOMElement>  $sources
     */
    private function toggle(array $sources, string $name): bool
    {
        foreach ($sources as $source) {
            $node = $this->child($source, $name);

            if (! $node) {
                continue;
            }

            $value = strtolower($node->getAttributeNS(self::NS_W, 'val'));

            return ! in_array($value, ['0', 'false', 'off', 'none'], true);
        }

        return false;
    }

    /**
     * @param  array<int, DOMElement>  $sources
     */
    private function value(array $sources, string $name): ?string
    {
        foreach ($sources as $source) {
            $node = $this->child($source, $name);

            if ($node) {
                return $node->getAttributeNS(self::NS_W, 'val');
            }
        }

        return null;
    }

    /**
     * @param  array<int, DOMElement>  $sources
     */
    private function fontFamily(array $sources): ?string
    {
        foreach ($sources as $source) {
            $node = $this->child($source, 'rFonts');

            if (! $node) {
                continue;
            }

            foreach (['ascii', 'hAnsi', 'cs'] as $attribute) {
                $value = trim($node->getAttributeNS(self::NS_W, $attribute));

                if ($value !== '') {
                    return $value;
                }
            }
        }

        return null;
    }

    /**
     * @return array<int, array{based_on: ?string, pPr: ?DOMElement, rPr: ?DOMElement}>
     */
    private function styleChain(?string $styleId): array
    {
        $chain = [];
        $seen = [];

        while ($styleId !== null && $styleId !== '' && isset($this->styles[$styleId]) && ! isset($seen[$styleId])) {
            $seen[$styleId] = true;
            $style = $this->styles[$styleId];
            $chain[] = $style;
            $styleId = $style['based_on'];
        }

        return $chain;
    }

    private function parseStyles(?string $xml): void
    {
        if ($xml === null) {
            return;
        }

        $document = $this->loadXml($xml);

        if (! $document) {
            return;
        }

        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('w', self::NS_W);

        $defaults = $xpath->query('//w:docDefaults/w:rPrDefault/w:rPr')->item(0);

        if ($defaults instanceof DOMElement) {
            $this->documentDefaults = $defaults;
        }

        foreach ($xpath->query('//w:style') as $style) {
            if (! $style instanceof DOMElement) {
                continue;
            }

            $styleId = $style->getAttributeNS(self::NS_W, 'styleId');

            if ($styleId === '') {
                continue;
            }

            $basedOn = $this->child($style, 'basedOn');

            $this->styles[$styleId] = [
                'based_on' => $basedOn?->getAttributeNS(self::NS_W, 'val'),
                'pPr' => $this->child($style, 'pPr'),
                'rPr' => $this->child($style, 'rPr'),
            ];
        }
    }

    private function parseNumbering(?string $xml): void
    {
        if ($xml === null) {
            return;
        }

        $document = $this->loadXml($xml);

        if (! $document) {
            return;
        }

        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('w', self::NS_W);
        $abstractNumbers = [];

        foreach ($xpath->query('//w:abstractNum') as $abstract) {
            if (! $abstract instanceof DOMElement) {
                continue;
            }

            $abstractId = $abstract->getAttributeNS(self::NS_W, 'abstractNumId');

            foreach ($abstract->childNodes as $level) {
                if (! $level instanceof DOMElement || $level->localName !== 'lvl') {
                    continue;
                }

                $levelIndex = (int) $level->getAttributeNS(self::NS_W, 'ilvl');
                $format = $this->child($level, 'numFmt')?->getAttributeNS(self::NS_W, 'val') ?: 'decimal';
                $start = (int) ($this->child($level, 'start')?->getAttributeNS(self::NS_W, 'val') ?: 1);

                $abstractNumbers[$abstractId][$levelIndex] = [
                    'format' => $format,
                    'start' => $start,
                ];
            }
        }

        foreach ($xpath->query('//w:num') as $number) {
            if (! $number instanceof DOMElement) {
                continue;
            }

            $numberId = $number->getAttributeNS(self::NS_W, 'numId');
            $abstractId = $this->child($number, 'abstractNumId')?->getAttributeNS(self::NS_W, 'val');

            if ($numberId !== '' && $abstractId !== null) {
                $this->numbering[$numberId] = $abstractNumbers[$abstractId] ?? [];
            }
        }
    }

    private function loadXml(string $xml): ?DOMDocument
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        return $loaded ? $document : null;
    }

    private function child(?DOMNode $parent, string $localName): ?DOMElement
    {
        if (! $parent) {
            return null;
        }

        foreach ($parent->childNodes as $child) {
            if ($child instanceof DOMElement && $child->localName === $localName) {
                return $child;
            }
        }

        return null;
    }

    private function twipsToPoints(string $value): ?float
    {
        if ($value === '' || ! is_numeric($value)) {
            return null;
        }

        return (float) $value / 20;
    }

    private function formatNumber(float $number): string
    {
        return rtrim(rtrim(number_format($number, 2, '.', ''), '0'), '.');
    }

    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    private function escapeAttribute(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    }

    private static function readXml(ZipArchive $zip, string $name, int $maxBytes): ?string
    {
        $info = $zip->statName($name);

        if ($info === false) {
            return null;
        }

        if ((int) ($info['size'] ?? 0) > $maxBytes) {
            throw new RuntimeException('Isi dokumen DOCX terlalu besar untuk dibaca.');
        }

        $contents = $zip->getFromName($name);

        return $contents === false ? null : $contents;
    }

    /**
     * Tolak arsip yang isinya terlalu besar (mis. zip bomb) sebelum diekstrak.
     */
    private static function assertArchiveSize(ZipArchive $zip): void
    {
        $total = 0;

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $stat = $zip->statIndex($index);

            if ($stat === false) {
                continue;
            }

            $total += (int) ($stat['size'] ?? 0);

            if ($total > self::MAX_UNCOMPRESSED_BYTES) {
                throw new RuntimeException('Isi file DOCX terlalu besar (lebih dari 100 MB setelah diekstrak).');
            }
        }
    }
}
