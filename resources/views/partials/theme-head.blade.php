{{-- Runs before the stylesheet so the saved theme applies without a flash. Light is the default. --}}
<meta name="color-scheme" content="light dark">
<script>
    (function () {
        try {
            var t = localStorage.getItem('apex-theme');
            if (t === 'light' || t === 'dark') document.documentElement.setAttribute('data-bs-theme', t);
            var a = localStorage.getItem('apex-accent');
            if (a === 'walnut' || a === 'brass') document.documentElement.setAttribute('data-accent', a);
        } catch (e) {}
    })();
</script>
