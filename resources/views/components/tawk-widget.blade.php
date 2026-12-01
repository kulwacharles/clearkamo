@if($tawk = \App\Support\Tawk::ids())
    <script>
        window.Tawk_API = window.Tawk_API || {};
        window.Tawk_LoadStart = new Date();
        Tawk_API.customStyle = { zIndex: 9999, visibility: { desktop: { position: 'br', xOffset: 20, yOffset: 20 }, mobile: { position: 'br', xOffset: 12, yOffset: 14 } } };
        (function () {
            var ready = false, wanted = false;
            function open() { if (ready) { Tawk_API.showWidget(); Tawk_API.maximize(); } else { wanted = true; } }
            Tawk_API.onLoad = function () {
                ready = true;
                if (wanted) open();
                // Keep the chat button out of the way of pop-ups.
                new MutationObserver(function () {
                    document.documentElement.classList.contains('ckm-modal-open') ? Tawk_API.hideWidget() : Tawk_API.showWidget();
                }).observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
            };
            window.addEventListener('open-chat', open);
            var script = document.createElement('script');
            script.async = true;
            script.src = 'https://embed.tawk.to/{{ $tawk[0] }}/{{ $tawk[1] }}';
            script.charset = 'UTF-8';
            script.setAttribute('crossorigin', '*');
            document.body.appendChild(script);
        })();
    </script>
@endif
