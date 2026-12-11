<script>
    (function () {
        var preset = document.getElementById(@json($presetId ?? 'url_preset'));
        var input = document.getElementById(@json($inputId ?? 'url'));
        if (!preset || !input) return;

        preset.addEventListener('change', function () {
            if (preset.value === '__custom__') {
                input.focus();
                return;
            }
            input.value = preset.value;
        });

        input.addEventListener('input', function () {
            var found = '__custom__';
            for (var i = 0; i < preset.options.length; i++) {
                if (preset.options[i].value === input.value) {
                    found = input.value;
                    break;
                }
            }
            preset.value = found;
        });
    })();
</script>
