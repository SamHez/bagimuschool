{{-- Critical loading indicator: independent of the deferred application bundle. --}}
<style>
    html[data-page-loading]::before { content: ''; position: fixed; inset: 0 auto auto 0; z-index: 10000; width: 35%; height: 3px; background: #f9cd74; pointer-events: none; animation: page-loading 1.2s ease-in-out infinite; }
    @keyframes page-loading { from { transform: translateX(-100%); } to { transform: translateX(286%); } }
    @media (prefers-reduced-motion: reduce) { html[data-page-loading]::before { width: 100%; animation: none; } }
    @media print { html[data-page-loading]::before { display: none; } }
</style>
<script>
    (() => {
        const root = document.documentElement;
        root.setAttribute('data-menu-enhanced', '');
        let fallback;
        const finish = () => {
            root.removeAttribute('data-page-loading');
            clearTimeout(fallback);
        };
        const start = () => {
            root.setAttribute('data-page-loading', '');
            clearTimeout(fallback);
            fallback = setTimeout(finish, 10000);
        };
        start();
        window.addEventListener('load', finish, { once: true });
        window.addEventListener('pageshow', finish);
        window.addEventListener('pagehide', finish);
        document.addEventListener('click', (event) => {
            if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || !(event.target instanceof Element)) return;
            const link = event.target.closest('a[href]');
            if (!link || link.hasAttribute('download') || (link.target && link.target !== '_self')) return;
            const url = new URL(link.href, location.href);
            if (url.origin !== location.origin || !['http:', 'https:'].includes(url.protocol)) return;
            if (url.pathname === location.pathname && url.search === location.search) return;
            start();
        });
        document.addEventListener('submit', (event) => {
            const form = event.target;
            if (event.defaultPrevented || form.method === 'dialog' || (form.target && form.target !== '_self')) return;
            if (new URL(form.action, location.href).origin === location.origin) start();
        });
    })();
</script>
