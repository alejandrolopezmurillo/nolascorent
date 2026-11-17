{{--
    Date fields always read and type as mm/dd/yyyy, whatever language the browser uses.
    The original <input type="date"> stays in the form (hidden) and still submits YYYY-MM-DD,
    so forms, validation and Alpine bindings keep working unchanged.
--}}
<style>
    .nr-us-date { position: relative; }
    .nr-us-date > input.nr-us-date-text { padding-right: 2.4rem; }
    .nr-us-date > input.nr-us-date-native { position: absolute; right: 0; bottom: 0; width: 1px; height: 1px; opacity: 0; pointer-events: none; border: 0; padding: 0; }
    .nr-us-date-btn { position: absolute; top: 50%; right: 0.55rem; transform: translateY(-50%); border: 0; background: transparent; color: #64748b; padding: 0.2rem; line-height: 1; cursor: pointer; }
    .nr-us-date-btn:hover { color: #12343b; }
</style>
<script>
    (function () {
        if (window.nrUsDateInputs) { return; }
        window.nrUsDateInputs = true;

        function toUs(value) {
            var match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || '');
            return match ? match[2] + '/' + match[3] + '/' + match[1] : '';
        }

        function toIso(value) {
            var match = /^\s*(\d{1,2})\/(\d{1,2})\/(\d{4})\s*$/.exec(value || '');
            if (!match) { return null; }
            var month = match[1].padStart(2, '0'), day = match[2].padStart(2, '0');
            var date = new Date(+match[3], +month - 1, +day);
            if (date.getMonth() !== +month - 1 || date.getDate() !== +day) { return null; }
            return match[3] + '-' + month + '-' + day;
        }

        function emit(input) {
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }

        function enhance(native) {
            if (native.dataset.nrUsDate) { return; }
            native.dataset.nrUsDate = '1';

            var wrap = document.createElement('div');
            wrap.className = 'nr-us-date';
            native.parentNode.insertBefore(wrap, native);

            var text = document.createElement('input');
            text.type = 'text';
            text.inputMode = 'numeric';
            text.autocomplete = 'off';
            text.placeholder = 'mm/dd/yyyy';
            text.maxLength = 10;
            text.className = native.className + ' nr-us-date-text';
            text.required = native.required;
            if (native.id) { text.id = native.id; native.id = native.id + '__iso'; }

            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'nr-us-date-btn';
            button.tabIndex = -1;
            button.setAttribute('aria-label', 'Calendar');
            button.innerHTML = '<i class="fa-regular fa-calendar" aria-hidden="true"></i>';

            wrap.appendChild(text);
            wrap.appendChild(native);
            wrap.appendChild(button);
            native.classList.add('nr-us-date-native');
            native.tabIndex = -1;
            native.required = false;

            var last = native.value;
            text.value = toUs(native.value);

            text.addEventListener('input', function () {
                var digits = text.value.replace(/\D/g, '').slice(0, 8);
                // Keep what the person typed when it already has both slashes (e.g. 1/5/2026); otherwise rebuild mm/dd/yyyy from the digits.
                if (!/^\d{1,2}\/\d{1,2}\/\d{0,4}$/.test(text.value)) {
                    text.value = digits.length > 4 ? digits.slice(0, 2) + '/' + digits.slice(2, 4) + '/' + digits.slice(4)
                        : digits.length > 2 ? digits.slice(0, 2) + '/' + digits.slice(2) : digits;
                }
                var iso = toIso(text.value);
                if (iso) {
                    text.setCustomValidity('');
                    if (iso !== native.value) { native.value = iso; last = iso; emit(native); }
                } else if (text.value === '') {
                    text.setCustomValidity('');
                    if (native.value !== '') { native.value = ''; last = ''; emit(native); }
                } else {
                    text.setCustomValidity('mm/dd/yyyy');
                }
            });

            native.addEventListener('change', function () {
                if (native.value !== last) { last = native.value; text.value = toUs(native.value); text.setCustomValidity(''); }
            });

            button.addEventListener('click', function () {
                try { native.showPicker(); } catch (error) { text.focus(); }
            });

            // Alpine may set the value from code (x-model); keep the visible field in step.
            setInterval(function () {
                if (document.activeElement !== text && native.value !== last) {
                    last = native.value;
                    text.value = toUs(native.value);
                }
            }, 300);
        }

        function scan(root) {
            (root || document).querySelectorAll('input[type="date"]:not([data-nr-us-date])').forEach(enhance);
        }

        document.addEventListener('DOMContentLoaded', function () {
            setTimeout(scan, 50);
            new MutationObserver(function () { scan(); }).observe(document.body, { childList: true, subtree: true });
        });
    })();
</script>
