<footer class="w-full bg-[#232323] py-20 flex" id="kapcsolat">
    <div class="container mx-auto grid md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-0 px-8 lg:px-0">
        <div class="md:col-span-2 lg:col-span-1 text-white flex justify-center items-center">
            <a href="{{ url('/') }}" class="text-white flex items-center h-44" aria-label="Krisz-Vill – Főoldal">
                <img class="h-full py-2" src="{{ asset('media/20261130/logo/kriszvill-logo-240.webp') }}" alt="Krisz-Vill" loading="lazy" srcset="{{ asset('media/20261130/logo/kriszvill-logo-240.webp') }} 240w, {{ asset('media/20261130/logo/kriszvill-logo-400.webp') }} 400w" sizes="120px" width="489" height="655" decoding="async" style="width: auto">
            </a>
        </div>

        <div class="flex text-white text-lg mt-8 lg:mt-0">
            <div class="w-fit lg:mx-auto flex flex-col">
                <h2 class="ralewayBold text-[#4DA7F7] text-xl md:text-2xl mb-4">Szolgáltatások</h2>
                <a href="{{ url('/szolgaltatasok') }}#lakossagi">Lakossági villanyszerelés</a>
                <a href="{{ url('/szolgaltatasok') }}#strukturalt">Strukturált hálózatok kiépítése</a>
                <a href="{{ url('/szolgaltatasok') }}#gyorsszerviz">Gyorsszervíz</a>
            </div>
        </div>

        <div class="flex justify-start md:justify-center mt-8 lg:mt-0">
            <div class="w-fit lg:mx-auto flex flex-col">
                <h2 class="ralewayBold text-[#4DA7F7] text-xl md:text-2xl  mb-4">Elérhetőségek</h2>
                <div class="flex text-white md:text-lg items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-8 h-8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                    </svg>
                    <a class="font-sans font-bold pl-4" href="tel:+36702210396">+36 70 221 0396</a>
                </div>
                <div class="mt-4 flex text-white md:text-lg items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" class="w-8 h-8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                    <a class="ralewayBold pl-4" href="mailto:info@krisz-vill.hu">info@krisz-vill.hu</a>
                </div>
                <div class="mt-4 flex text-white md:text-lg items-center">
                    <p>1224 Budapest, Fennsík u. 6.</p>
                </div>
            </div>
        </div>
        <nav class="flex justify-start text-white text-lg mt-8 lg:mt-0" aria-label="Alsó menü">
            <div class="w-fit lg:mx-auto flex flex-col">
                <h2 class="ralewayBold text-[#4DA7F7] text-xl md:text-2xl mb-4">Menü</h2>
                <a class="cursor-pointer hover:text-[#4DA7F7]" href="{{ url('/') }}">Főoldal</a>
                <a class="cursor-pointer hover:text-[#4DA7F7]"
                    href="{{ url('/') }}#szolgaltatasok">Szolgáltatások</a>
                <a class="cursor-pointer hover:text-[#4DA7F7]" href="{{ url('/') }}#rolam">Rólam mondták</a>
                <a class="cursor-pointer hover:text-[#4DA7F7]" href="#kapcsolat">Kapcsolat</a>
                <a class="cursor-pointer hover:text-[#4DA7F7]" href="{{ url('/') }}#ajanlatkeres">Ajánlatkérés</a>
            </div>
        </nav>
        <div class="md:col-span-2 lg:col-span-4 mt-4 md:mt-12 border-t border-white/10 pt-8 text-center text-gray-100">
            <h2 class="ralewayBold text-[#4DA7F7] text-xl md:text-2xl mb-4">Szolgáltatási terület</h2>
            <ul class="space-y-2 text-base md:text-lg leading-relaxed">
                <li>Budapest 11., 22. kerület</li>
                <li><span class="font-semibold">Pest megye:</span> Biatorbágy, Diósd, Érd, Halásztelek, Százhalombatta, Tárnok, Törökbálint</li>
            </ul>
        </div>
    </div>
</footer>
