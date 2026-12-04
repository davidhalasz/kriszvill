<x-guest-layout lang="hu" title="Villanyszerelés Budapesten és környékén | KriszVill">
    <main>
        @include('components.custom.cover')
        @include('components.custom.pricing')
        @include('components.custom.szolgaltatasok')
        @include('components.custom.rolam')
        <livewire:send-email-form />
    </main>
    @include('components.custom.footer')
<style>
    @keyframes contact-light-pulse {
        75%, 100% { opacity: 0; stroke-width: 2px; }
    }
    @media (prefers-reduced-motion: no-preference) {
        .contact-lights[data-motion-active] [data-level="medium"] { animation: contact-light-pulse 4s cubic-bezier(0, 0, .2, 1) infinite; }
        .contact-lights[data-motion-active] [data-level="high"] { animation: contact-light-pulse 6s cubic-bezier(0, 0, .2, 1) infinite; }
    }
</style>
<script>
    (() => {
        const about = document.getElementById('rolam');
        if (!('IntersectionObserver' in window)) {
            about?.setAttribute('data-background-ready', '');
            return;
        }
        if (about) {
            const background = new IntersectionObserver(entries => {
                if (entries.some(entry => entry.isIntersecting)) {
                    about.setAttribute('data-background-ready', '');
                    background.disconnect();
                }
            }, {rootMargin: '1000px'});
            background.observe(about);
        }
        const observer = new IntersectionObserver(entries => {
            for (const entry of entries) {
                entry.target.toggleAttribute('data-motion-active', entry.isIntersecting);
            }
        }, {rootMargin: '100px'});
        document.querySelectorAll('.card, .contact-lights').forEach(element => observer.observe(element));
    })();
</script>
</x-guest-layout>
