<style>
#rolam { background-color: #191918; --about-photo: url("{{ asset('media/20261130/images/villanyszerelo-1920.webp') }}"); }
@media (max-width: 1024px) { #rolam { --about-photo: url("{{ asset('media/20261130/images/villanyszerelo-1080.webp') }}"); } }
@media (max-width: 767px) and (max-aspect-ratio: 2/3) { #rolam { --about-photo: url("{{ asset('media/20261130/images/villanyszerelo-portrait-800.webp') }}"); } }
#rolam[data-background-ready] { background-image: var(--about-photo); }
</style>
<noscript><style>#rolam { background-image: var(--about-photo); }</style></noscript>
<div class="relative parallax min-h-[600px]" id="rolam">
    <div class="absolute w-full h-full bg-black/50">
        <div class="container mx-auto py-20 px-2 md:px-4 lg:px-0">
            <div class="md:w-2/3 lg:w-1/2 text-2xl md:text-3xl font-bold text-center mb-10 lg:mb-20">
                <span class="bg-clip-text raleway text-transparent bg-linear-to-r from-gray-100 to-gray-100">
                    RÓLAM
                </span>
            </div>
            
            <div class="md:w-2/3 lg:w-1/2 flex ij flex-row gap-4 justify-center text-white">
                <div class="flex flex-col text-center w-[300px]">
                    <div class="w-full flex justify-center">
                        <img loading="lazy" decoding="async" src="{{ asset('icons/szerelo.svg') }}" alt="" class="h-20 w-20 mb-4" width="80" height="80">
                    </div>
                    <p class="text-lg md:text-xl font-bold">20 év munkatapasztalat</p>
                </div>
                <div class="flex flex-col text-center w-[300px]">
                    <div class="w-full flex justify-center">
                        <img loading="lazy" decoding="async" src="{{ asset('icons/villanyora.svg') }}" alt="" class="h-20 w-20 mb-4" width="80" height="80">
                    </div>
                    <p class="text-lg md:text-xl font-bold">Több, mint 100 sikeresen megvalósult projekt</p>
                </div>
            </div>
            <div class="md:w-2/3 lg:w-1/2 flex flex-row mt-10 gap-4 justify-center text-white">
                <div class="flex flex-col text-center w-[300px]">
                    <div class="w-full flex justify-center">
                        <img loading="lazy" decoding="async" src="{{ asset('icons/akkumlator.svg') }}" alt="" class="h-20 w-20 mb-4" width="80" height="80">
                    </div>
                    <p class="text-lg md:text-xl font-bold">Visszatérő ügyfelek elégedettsége</p>
                </div>
                <div class="flex flex-col text-center w-[300px]">
                    <div class="w-full flex justify-center">
                        <img loading="lazy" decoding="async" src="{{ asset('icons/napelem.svg') }}" alt="" class="h-20 w-20 mb-4" width="80" height="80">
                    </div>
                    <p class="text-lg md:text-xl font-bold">Lakossági referenciák</p>
                </div>
            </div>
        </div>
    </div>

</div>
