<?php

namespace App\Support;

use App\Models\Resident;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use Carbon\Carbon;
use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Merender template surat (HTML editor atau teks biasa lama) menjadi dokumen
 * surat resmi.
 *
 * Operator menulis isi surat seperti di Word. Data dinamis ditulis sebagai
 * token yang mudah dibaca, misalnya [Nama Penduduk] atau [NIK]. Renderer ini
 * yang menyusun kop surat, judul, tabel penduduk, dan tanda tangan sehingga
 * operator tidak perlu mengatur layout cetak.
 */
class LetterRenderer
{
    public const BLANK = '____________________';

    /**
     * Token yang berubah menjadi bagian surat (bukan sekadar nilai data).
     */
    private const BLOCK_TOKENS = [
        'kop surat',
        'kop surat desa',
        'tabel data penduduk',
        'data penduduk',
        'tanda tangan kepala desa',
        'tanda tangan sekretaris desa',
    ];

    /**
     * Token yang bisa dipakai di dalam isi surat.
     *
     * Format: token => keterangan. Token sengaja memakai bahasa Indonesia
     * agar mudah dipahami operator.
     *
     * @return array<string, array<string, string>>
     */
    public static function tokenGroups(): array
    {
        return [
            'Data Penduduk' => [
                '[Nama Penduduk]' => 'Nama lengkap penduduk',
                '[NIK]' => 'Nomor Induk Kependudukan',
                '[Jenis Kelamin]' => 'Laki-laki / Perempuan',
                '[Tempat Lahir]' => 'Tempat lahir',
                '[Tanggal Lahir]' => 'Tanggal lahir (format panjang)',
                '[Tempat, Tanggal Lahir]' => 'Tempat dan tanggal lahir',
                '[Alamat]' => 'Alamat lengkap',
                '[Agama]' => 'Agama',
                '[Status Perkawinan]' => 'Status perkawinan',
                '[Pekerjaan]' => 'Pekerjaan',
                '[Kewarganegaraan]' => 'Kewarganegaraan',
            ],
            'Data Surat' => [
                '[Nomor Surat]' => 'Nomor surat yang diisi saat membuat surat',
                '[Tanggal Surat]' => 'Tanggal surat (otomatis hari ini)',
                '[Keperluan]' => 'Keperluan yang diisi saat membuat surat',
            ],
            'Data Desa' => [
                '[Nama Desa]' => 'Nama desa dari profil desa',
                '[Kecamatan]' => 'Kecamatan',
                '[Kabupaten]' => 'Kabupaten',
                '[Provinsi]' => 'Provinsi',
                '[Alamat Desa]' => 'Alamat kantor desa',
                '[Kepala Desa]' => 'Nama Kepala Desa',
                '[Sekretaris Desa]' => 'Nama Sekretaris Desa',
            ],
            'Bagian Otomatis' => [
                '[Tabel Data Penduduk]' => 'Tabel identitas penduduk yang dipilih',
                '[Tanda Tangan Kepala Desa]' => 'Tempat, tanggal, dan tanda tangan Kepala Desa',
                '[Tanda Tangan Sekretaris Desa]' => 'Tempat, tanggal, dan tanda tangan Sekretaris Desa',
            ],
        ];
    }

    /**
     * Kunci data yang boleh dikirim untuk pratinjau/cetak.
     *
     * @return array<int, string>
     */
    public static function dataKeys(): array
    {
        return [
            'nama', 'nik', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'ttl',
            'alamat', 'agama', 'status_perkawinan', 'pekerjaan', 'kewarganegaraan',
            'nomor_surat', 'tanggal_surat', 'keperluan',
            'nama_desa', 'kecamatan', 'kabupaten', 'provinsi', 'alamat_desa',
            'kepala_desa', 'sekretaris_desa',
        ];
    }

    /**
     * Token sederhana (bukan bagian otomatis) => kunci data.
     *
     * @return array<string, string>
     */
    private static function tokenKeys(): array
    {
        return [
            'nama' => 'nama',
            'nama penduduk' => 'nama',
            'nik' => 'nik',
            'jenis kelamin' => 'jenis_kelamin',
            'tempat lahir' => 'tempat_lahir',
            'tanggal lahir' => 'tanggal_lahir',
            'tempat tanggal lahir' => 'ttl',
            'ttl' => 'ttl',
            'alamat' => 'alamat',
            'alamat lengkap' => 'alamat',
            'agama' => 'agama',
            'status perkawinan' => 'status_perkawinan',
            'pekerjaan' => 'pekerjaan',
            'kewarganegaraan' => 'kewarganegaraan',
            'nomor surat' => 'nomor_surat',
            'tanggal surat' => 'tanggal_surat',
            'keperluan' => 'keperluan',
            'nama desa' => 'nama_desa',
            'kecamatan' => 'kecamatan',
            'kabupaten' => 'kabupaten',
            'provinsi' => 'provinsi',
            'alamat desa' => 'alamat_desa',
            'kepala desa' => 'kepala_desa',
            'sekretaris desa' => 'sekretaris_desa',
        ];
    }

    /**
     * Data default dari profil desa dan pejabat desa.
     *
     * @return array<string, string>
     */
    public static function defaults(): array
    {
        $profile = VillageProfile::current();
        $kepalaDesa = VillageOfficial::query()
            ->where('category', 'kepala_desa')
            ->ordered()
            ->first();
        $sekretaris = VillageOfficial::query()
            ->where('category', 'sekretaris')
            ->ordered()
            ->first();

        return [
            'nama' => '',
            'nik' => '',
            'jenis_kelamin' => '',
            'tempat_lahir' => '',
            'tanggal_lahir' => '',
            'ttl' => '',
            'alamat' => '',
            'agama' => '',
            'status_perkawinan' => '',
            'pekerjaan' => '',
            'kewarganegaraan' => 'Indonesia',
            'nomor_surat' => '',
            'tanggal_surat' => now()->locale('id')->translatedFormat('d F Y'),
            'keperluan' => '',
            'nama_desa' => $profile?->village_name ?: 'Desa Kilang',
            'kecamatan' => $profile?->district ?: '',
            'kabupaten' => $profile?->regency ?: '',
            'provinsi' => $profile?->province ?: '',
            'alamat_desa' => $profile?->fullAddress() ?: '',
            'logo_desa' => $profile?->logoUrl() ?: '',
            'kepala_desa' => $kepalaDesa?->name ?: '',
            'sekretaris_desa' => $sekretaris?->name ?: '',
        ];
    }

    /**
     * Data contoh untuk thumbnail dan pratinjau awal.
     *
     * @return array<string, string>
     */
    public static function sampleData(): array
    {
        return array_merge(self::defaults(), [
            'nama' => 'Ahmad Fauzan',
            'nik' => '5203010101010001',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Kilang',
            'tanggal_lahir' => '01 Januari 1990',
            'ttl' => 'Kilang, 01 Januari 1990',
            'alamat' => 'Dusun Kilang, Desa Kilang, Kecamatan Montong Gading',
            'agama' => 'Islam',
            'status_perkawinan' => 'Menikah',
            'pekerjaan' => 'Petani',
            'kewarganegaraan' => 'Indonesia',
            'nomor_surat' => '470/001/DS/2026',
            'keperluan' => 'Keperluan administrasi',
        ]);
    }

    /**
     * Data penduduk terformat untuk token.
     *
     * @return array<string, string>
     */
    public static function residentData(Resident $resident): array
    {
        $birthDate = null;
        if (filled($resident->birth_date)) {
            try {
                $birthDate = Carbon::parse($resident->birth_date);
            } catch (\Throwable) {
                $birthDate = null;
            }
        }

        $birthPlace = trim((string) $resident->birth_place);
        $birthLabel = $birthDate?->locale('id')->translatedFormat('d F Y') ?: '';
        $ttl = trim($birthPlace.($birthPlace !== '' && $birthLabel !== '' ? ', ' : '').$birthLabel);

        return [
            'nama' => (string) $resident->name,
            'nik' => (string) $resident->nik,
            'jenis_kelamin' => $resident->gender_label,
            'tempat_lahir' => $birthPlace,
            'tanggal_lahir' => $birthLabel,
            'ttl' => $ttl,
            'alamat' => (string) $resident->address,
            'agama' => (string) ($resident->religion ?: ''),
            'status_perkawinan' => $resident->marital_status_label,
            'pekerjaan' => (string) ($resident->occupation ?: ''),
            'kewarganegaraan' => 'Indonesia',
        ];
    }

    /**
     * Gabungan data desa + penduduk + isian tambahan.
     *
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    public static function dataFor(?Resident $resident = null, array $overrides = []): array
    {
        $data = self::defaults();

        if ($resident) {
            $data = array_merge($data, self::residentData($resident));
        }

        return array_merge($data, $overrides);
    }

    /**
     * Apakah isi template berupa HTML (editor baru) atau teks biasa lama.
     */
    public static function isHtml(string $content): bool
    {
        return preg_match('/<\/?[a-z][^>]*>/i', $content) === 1;
    }

    /**
     * Bersihkan isi template sebelum disimpan.
     */
    public static function normalizeContent(string $content): string
    {
        return self::isHtml($content) ? HtmlSanitizer::sanitize($content) : self::plainText($content);
    }

    /**
     * Ubah teks biasa menjadi paragraf HTML.
     */
    public static function textToHtml(string $text): string
    {
        $text = str_replace(["\r\n", "\r", "\xc2\xa0"], ["\n", "\n", ' '], $text);
        $text = trim($text);

        if ($text === '') {
            return '';
        }

        $html = '';

        foreach (preg_split('/\n{2,}/u', $text) ?: [] as $block) {
            $block = trim($block);

            if ($block === '') {
                continue;
            }

            $html .= '<p>'.nl2br(e($block), false).'</p>';
        }

        return $html;
    }

    /**
     * Isi awal untuk editor surat (HTML yang aman).
     */
    public static function editorContent(string $content): string
    {
        return self::isHtml($content)
            ? HtmlSanitizer::sanitize($content)
            : self::textToHtml($content);
    }

    /**
     * Apakah surat punya isi yang bisa dicetak.
     */
    public static function hasText(string $content): bool
    {
        $text = self::isHtml($content) ? strip_tags($content) : $content;
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return trim(preg_replace('/\s+/u', ' ', $text) ?? '') !== '';
    }

    /**
     * Ubah isi surat menjadi HTML. Isi dari editor diproses sebagai HTML,
     * sedangkan template lama berupa teks biasa tetap didukung.
     *
     * @param  array<string, string>  $data
     */
    public static function renderContent(string $content, array $data): string
    {
        if (self::isHtml($content)) {
            return self::renderHtmlContent($content, $data);
        }

        $content = self::normalizeNewlines($content);
        $lines = preg_split('/\n/u', $content) ?: [];
        $paragraph = [];
        $html = '';

        $flush = function () use (&$paragraph, &$html, $data): void {
            if ($paragraph === []) {
                return;
            }

            $text = implode("\n", $paragraph);
            $paragraph = [];

            $html .= '<p>'.self::formatInline($text, $data).'</p>';
        };

        foreach ($lines as $line) {
            $trimmed = trim($line);

            if ($trimmed === '') {
                $flush();

                continue;
            }

            if (preg_match('/^\[([^\[\]]+)\]$/u', $trimmed, $matches) === 1) {
                $block = self::renderBlock($matches[1], $data);

                if ($block !== null) {
                    $flush();
                    $html .= $block;

                    continue;
                }
            }

            $paragraph[] = $line;
        }

        $flush();

        return $html;
    }

    /**
     * Render isi HTML dari editor: token diganti tanpa merusak format.
     *
     * @param  array<string, string>  $data
     */
    private static function renderHtmlContent(string $content, array $data): string
    {
        $content = HtmlSanitizer::sanitize($content);

        if ($content === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="letter-root">'.$content.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return '';
        }

        $root = null;

        foreach ($document->getElementsByTagName('div') as $div) {
            if ($div->getAttribute('id') === 'letter-root') {
                $root = $div;
                break;
            }
        }

        if (! $root instanceof DOMElement) {
            return '';
        }

        self::replaceHtmlBlockTokens($root, $data);
        self::replaceHtmlInlineTokens($root, $data);

        $html = '';

        foreach ($root->childNodes as $child) {
            $html .= $document->saveHTML($child);
        }

        return trim($html);
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function replaceHtmlBlockTokens(DOMElement $root, array $data): void
    {
        $document = $root->ownerDocument;
        $xpath = new DOMXPath($document);
        $elements = [];

        foreach ($xpath->query('.//*', $root) as $node) {
            if ($node instanceof DOMElement) {
                $elements[] = $node;
            }
        }

        $blockTags = ['p', 'div', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote'];

        foreach ($elements as $element) {
            if (! $element->parentNode || ! in_array(strtolower($element->tagName), $blockTags, true)) {
                continue;
            }

            $text = trim((string) preg_replace('/\s+/u', ' ', $element->textContent));

            if (preg_match('/^\[([^\[\]]+)\]$/u', $text, $matches) !== 1) {
                continue;
            }

            $token = mb_strtolower(trim((string) preg_replace('/\s+/u', ' ', $matches[1])));

            if (! in_array($token, self::BLOCK_TOKENS, true)) {
                continue;
            }

            $html = self::renderBlock($token, $data);

            if ($html === null) {
                continue;
            }

            if ($html === '') {
                $element->parentNode->removeChild($element);

                continue;
            }

            self::replaceElementWithHtml($element, $html);
        }
    }

    private static function replaceElementWithHtml(DOMElement $element, string $html): void
    {
        $document = $element->ownerDocument;
        $parent = $element->parentNode;

        if (! $parent) {
            return;
        }

        $temporary = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $loaded = $temporary->loadHTML(
            '<?xml encoding="UTF-8"><div id="fragment-root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (! $loaded) {
            return;
        }

        $wrapper = null;

        foreach ($temporary->getElementsByTagName('div') as $div) {
            if ($div->getAttribute('id') === 'fragment-root') {
                $wrapper = $div;
                break;
            }
        }

        if (! $wrapper instanceof DOMElement) {
            return;
        }

        foreach (iterator_to_array($wrapper->childNodes) as $child) {
            $parent->insertBefore($document->importNode($child, true), $element);
        }

        $parent->removeChild($element);
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function replaceHtmlInlineTokens(DOMElement $root, array $data): void
    {
        $document = $root->ownerDocument;
        $xpath = new DOMXPath($document);
        $nodes = [];

        foreach ($xpath->query('.//text()', $root) as $node) {
            $nodes[] = $node;
        }

        foreach ($nodes as $node) {
            $value = (string) $node->nodeValue;
            $updated = preg_replace_callback('/\[([^\[\]\r\n]{1,80})\]/u', function (array $matches) use ($data): string {
                $key = self::tokenKey($matches[1]);

                if ($key === null) {
                    return $matches[0];
                }

                return self::tokenValue($data, $key, false);
            }, $value) ?? $value;

            $updated = preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function (array $matches) use ($data): string {
                if (! in_array($matches[1], self::dataKeys(), true)) {
                    return '';
                }

                return self::tokenValue($data, $matches[1], false);
            }, $updated) ?? $updated;

            if ($updated !== $value) {
                $node->nodeValue = $updated;
            }
        }
    }

    /**
     * Dokumen HTML lengkap siap tampil di iframe / cetak.
     *
     * @param  array<string, string>  $data
     */
    public static function document(string $title, string $content, array $data, string $context = 'screen'): string
    {
        $title = trim($title);

        if ($title === '') {
            $title = 'SURAT KETERANGAN';
        }

        $number = trim((string) ($data['nomor_surat'] ?? ''));

        if ($number === '') {
            $number = self::BLANK;
        }

        $content = self::normalizeNewlines($content);
        $rich = self::isHtml($content);

        $body = self::letterhead($data)
            .'<div class="letter-title">'
            .'<h1>'.e($title).'</h1>'
            .'<p class="letter-number">Nomor: '.e($number).'</p>'
            .'</div>'
            .'<div class="letter-body'.($rich ? ' rich' : '').'">'.self::renderContent($content, $data).'</div>';

        $bodyClass = $context === 'thumb' ? 'thumb' : 'screen';
        $documentTitle = e($data['nama'] ?? $title);

        return '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8">'
            .'<meta name="viewport" content="width=device-width, initial-scale=1">'
            .'<title>'.$documentTitle.'</title><style>'.self::baseStyles().'</style></head>'
            .'<body class="'.$bodyClass.'" data-ready="1"><div class="letter-page">'.$body.'</div></body></html>';
    }

    /**
     * CSS halaman A4. Dipakai server untuk pratinjau dan cetak.
     */
    public static function baseStyles(): string
    {
        return <<<'CSS'
@page { size: A4; margin: 0; }
* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; }
body {
    font-family: "Times New Roman", Times, serif;
    font-size: 12pt;
    line-height: 1.55;
    color: #111827;
    background: #ffffff;
}
.letter-page {
    width: 210mm;
    min-height: 297mm;
    padding: 15mm 20mm;
    margin: 0 auto;
    background: #ffffff;
}
body.screen { background: #e5e7eb; padding: 16px; }
body.screen .letter-page { box-shadow: 0 10px 30px rgba(15, 23, 42, .18); }
body.thumb { background: #ffffff; }
body.thumb .letter-page { margin: 0; box-shadow: none; }
.letter-page p { margin: 0 0 10px; }
.letter-page p:last-child { margin-bottom: 0; }
.letter-title { margin: 0 0 18px; text-align: center; }
.letter-title h1 {
    margin: 0;
    font-size: 14pt;
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: .4px;
    text-transform: uppercase;
    text-decoration: underline;
}
.letter-number { margin: 4px 0 0; text-align: center; }
.letter-body p { text-align: justify; }
.letter-body.rich p { text-align: left; }
.letter-body h1, .letter-body h2, .letter-body h3,
.letter-body h4, .letter-body h5, .letter-body h6 {
    margin: 12px 0 8px;
    line-height: 1.3;
}
.letter-body h1 { font-size: 16pt; }
.letter-body h2 { font-size: 14pt; }
.letter-body h3 { font-size: 13pt; }
.letter-body h4, .letter-body h5, .letter-body h6 { font-size: 12pt; }
.letter-body table { width: 100%; margin: 8px 0 12px; border-collapse: collapse; }
.letter-body table td, .letter-body table th {
    padding: 4px 6px;
    vertical-align: top;
    text-align: left;
}
.letter-body table p { margin: 0 0 4px; text-align: left; }
.letter-body table p:last-child { margin-bottom: 0; }
.letterhead {
    display: grid;
    grid-template-columns: 24mm minmax(0, 1fr) 24mm;
    column-gap: 4mm;
    align-items: center;
    margin: 0 0 18px;
    padding-bottom: 8px;
    border-bottom: 3px double #111827;
    text-align: center;
}
.letterhead .lh-logo-slot { display: flex; align-items: center; justify-content: center; }
.letterhead .lh-logo {
    display: block;
    width: auto;
    height: auto;
    max-width: 24mm;
    max-height: 24mm;
    object-fit: contain;
}
.letterhead .lh-text { min-width: 0; }
.letterhead p { margin: 0; text-align: center; }
.letterhead .lh-small { font-size: 12pt; font-weight: 600; }
.letterhead .lh-village { font-size: 16pt; font-weight: 700; letter-spacing: .5px; }
.letterhead .lh-address { margin-top: 2px; font-size: 10pt; }
table.data-penduduk { width: 100%; margin: 10px 0 16px; border-collapse: collapse; }
table.data-penduduk td { padding: 2px 6px; vertical-align: top; text-align: left; }
table.data-penduduk td.label { width: 42mm; }
table.data-penduduk td.sep { width: 4mm; }
.letter-signature {
    width: 78mm;
    margin: 28px 0 0 auto;
    text-align: center;
    page-break-inside: avoid;
}
.letter-signature p { margin: 0; text-align: center; }
.letter-signature .signature-space { height: 22mm; }
.letter-signature .signature-name { font-weight: 700; text-decoration: underline; }
.letter-page ul, .letter-page ol { margin: 8px 0 8px 24px; padding: 0; }
.letter-page ul { list-style: disc; }
.letter-page ol { list-style: decimal; }
.letter-page hr { border: 0; border-top: 1px solid #111827; margin: 12px 0; }
@media print {
    body.screen, body.thumb { background: #ffffff; padding: 0; }
    .letter-page { width: auto; min-height: auto; margin: 0; box-shadow: none; }
}
CSS;
    }

    /**
     * Ubah teks/HTML lama menjadi teks biasa yang aman disimpan.
     */
    public static function plainText(string $value): string
    {
        $value = self::normalizeNewlines($value);

        if (preg_match('/<[a-z][\s\S]*>/i', $value) === 1) {
            $value = preg_replace('/<(script|style|head)\b[^>]*>.*?<\/\1>/is', '', $value) ?? $value;
            $value = preg_replace('/<!--.*?-->/s', '', $value) ?? $value;
            $value = preg_replace('/<br\s*\/?>/i', "\n", $value) ?? $value;
            $value = preg_replace('/<\/(p|div|h[1-6]|li|tr|blockquote|section|article)>/i', "\n", $value) ?? $value;
            $value = preg_replace('/<li[^>]*>/i', '- ', $value) ?? $value;
            $value = preg_replace('/<td[^>]*>/i', "\t", $value) ?? $value;
            $value = strip_tags($value);
            $value = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        $value = str_replace(["\xc2\xa0", "\r"], [' ', ''], $value);
        $value = preg_replace('/[ \t]+\n/u', "\n", $value) ?? $value;
        $value = preg_replace("/\n{3,}/u", "\n\n", $value) ?? $value;

        return trim($value);
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function formatInline(string $text, array $data): string
    {
        $escaped = e($text);

        $escaped = preg_replace_callback('/\[([^\[\]\r\n]{1,80})\]/u', function (array $match) use ($data): string {
            $key = self::tokenKey($match[1]);

            if ($key === null) {
                return $match[0];
            }

            return self::tokenValue($data, $key);
        }, $escaped) ?? $escaped;

        // Dukungan token lama {{nama}} agar template yang sudah ada tetap jalan.
        $escaped = preg_replace_callback('/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/', function (array $match) use ($data): string {
            if (! in_array($match[1], self::dataKeys(), true)) {
                return '';
            }

            return self::tokenValue($data, $match[1]);
        }, $escaped) ?? $escaped;

        return nl2br($escaped, false);
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function tokenValue(array $data, string $key, bool $escape = true): string
    {
        $value = trim((string) ($data[$key] ?? ''));

        if ($value === '') {
            return self::BLANK;
        }

        return $escape ? e($value) : $value;
    }

    private static function tokenKey(string $token): ?string
    {
        $normalized = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $token) ?? $token));
        $normalized = str_replace(['_', ',', '.'], ' ', $normalized);
        $normalized = trim(preg_replace('/\s+/u', ' ', $normalized) ?? $normalized);

        return self::tokenKeys()[$normalized] ?? null;
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function renderBlock(string $token, array $data): ?string
    {
        $normalized = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $token) ?? $token));

        if (! in_array($normalized, self::BLOCK_TOKENS, true)) {
            return null;
        }

        return match ($normalized) {
            // Kop sekarang selalu tampil otomatis di atas judul. Token lama
            // tetap diterima agar template yang sudah ada tidak menampilkan
            // tulisan "[Kop Surat]".
            'kop surat', 'kop surat desa' => '',
            'tabel data penduduk', 'data penduduk' => self::residentTable($data),
            'tanda tangan kepala desa' => self::signature($data, 'kepala_desa'),
            'tanda tangan sekretaris desa' => self::signature($data, 'sekretaris_desa'),
            default => null,
        };
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function letterhead(array $data): string
    {
        $village = trim((string) ($data['nama_desa'] ?? '')) ?: 'Desa Kilang';
        $district = trim((string) ($data['kecamatan'] ?? ''));
        $regency = trim((string) ($data['kabupaten'] ?? ''));
        $address = trim((string) ($data['alamat_desa'] ?? ''));
        $logo = trim((string) ($data['logo_desa'] ?? ''));

        $lines = [];

        if ($regency !== '') {
            $lines[] = '<p class="lh-small">PEMERINTAH KABUPATEN '.e(mb_strtoupper($regency)).'</p>';

            if ($district !== '') {
                $lines[] = '<p class="lh-small">KECAMATAN '.e(mb_strtoupper($district)).'</p>';
            }

            $lines[] = '<p class="lh-village">'.e(mb_strtoupper($village)).'</p>';
        } else {
            $lines[] = '<p class="lh-village">PEMERINTAH '.e(mb_strtoupper($village)).'</p>';

            if ($district !== '') {
                $lines[] = '<p class="lh-small">KECAMATAN '.e(mb_strtoupper($district)).'</p>';
            }
        }

        if ($address !== '') {
            $lines[] = '<p class="lh-address">'.e($address).'</p>';
        }

        $logoHtml = $logo !== ''
            ? '<img class="lh-logo" src="'.e($logo).'" alt="Logo '.e($village).'">'
            : '';

        return '<div class="letterhead">'
            .'<div class="lh-logo-slot">'.$logoHtml.'</div>'
            .'<div class="lh-text">'.implode('', $lines).'</div>'
            .'<div class="lh-logo-slot" aria-hidden="true"></div>'
            .'</div>';
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function residentTable(array $data): string
    {
        $rows = [
            'Nama' => $data['nama'] ?? '',
            'NIK' => $data['nik'] ?? '',
            'Jenis Kelamin' => $data['jenis_kelamin'] ?? '',
            'Tempat / Tanggal Lahir' => $data['ttl'] ?? '',
            'Alamat' => $data['alamat'] ?? '',
            'Agama' => $data['agama'] ?? '',
            'Status Perkawinan' => $data['status_perkawinan'] ?? '',
            'Pekerjaan' => $data['pekerjaan'] ?? '',
            'Kewarganegaraan' => $data['kewarganegaraan'] ?? '',
        ];

        $html = '<table class="data-penduduk"><tbody>';

        foreach ($rows as $label => $value) {
            $value = trim((string) $value);

            if ($value === '') {
                $value = self::BLANK;
            }

            $html .= '<tr><td class="label">'.e($label).'</td><td class="sep">:</td><td>'.e($value).'</td></tr>';
        }

        return $html.'</tbody></table>';
    }

    /**
     * @param  array<string, string>  $data
     */
    private static function signature(array $data, string $role): string
    {
        $village = trim((string) ($data['nama_desa'] ?? '')) ?: 'Desa Kilang';
        $place = trim((string) preg_replace('/^desa\s+/i', '', $village)) ?: $village;
        $date = trim((string) ($data['tanggal_surat'] ?? ''));
        $location = $place.($date !== '' ? ', '.$date : '');

        $name = trim((string) ($data[$role] ?? ''));

        if ($name === '') {
            $name = self::BLANK;
        }

        $position = ($role === 'kepala_desa' ? 'Kepala Desa ' : 'Sekretaris Desa ').$place;

        return '<div class="letter-signature">'
            .'<p>'.e($location).'</p>'
            .'<p>'.e($position).'</p>'
            .'<div class="signature-space"></div>'
            .'<p class="signature-name">'.e($name).'</p>'
            .'</div>';
    }

    private static function normalizeNewlines(string $value): string
    {
        return str_replace(["\r\n", "\r"], "\n", $value);
    }
}
