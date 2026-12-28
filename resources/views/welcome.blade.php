<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Nevermind — Jasa Booking Edit Video Profesional</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="icon" type="image/png" href="{{ asset('mini.png') }}">
    </head>
    <body class="antialiased bg-slate-50 text-nvmd-black font-body min-h-screen overflow-x-hidden">

        @include('profile.partials.header')

        <div class="max-w-[1400px] mx-auto border-x-2 border-nvmd-line bg-nvmd-bg">
            
            <section class="grid grid-cols-1 lg:grid-cols-12 min-h-[calc(100vh-4rem)] border-b-2 border-nvmd-line">
                
                <a href="{{ Request::getBaseUrl() }}/portfolio" class="lg:col-span-5 bg-nvmd-red p-8 flex flex-col justify-between relative overflow-hidden min-h-[450px] lg:min-h-0 border-b-2 border-nvmd-line lg:border-b-0 lg:border-r-2 text-white group cursor-pointer">
                    <div class="font-tech text-xs tracking-widest opacity-90 uppercase transition-transform group-hover:translate-x-1 duration-200">
                        // CLICK_TO_ENTER_GALLERY // ギャラリー
                    </div>
                    
                    <div class="my-auto font-black flex flex-col tracking-tighter leading-none select-none text-left">
                        <div class="text-7xl sm:text-8xl lg:text-[6.5rem] text-nvmd-black group-hover:text-white transition-colors duration-300">ポート</div>
                        <div class="text-7xl sm:text-8xl lg:text-[6.5rem] text-white group-hover:text-nvmd-black transition-colors duration-300">フォリオ</div>
                        <div class="text-3xl font-tech tracking-widest text-nvmd-black/70 group-hover:text-white/90 mt-4 duration-300">[ PORT-FOLIO. ]</div>
                    </div>

                    <div class="font-tech text-[10px] flex justify-between tracking-wider opacity-90">
                        <span>///</span>
                        <span>EST. 2026 // nevermind.</span>
                    </div>
                </a>

                <div class="lg:col-span-7 flex flex-col justify-between bg-nvmd-bg">
                    <div class="p-8 sm:p-12 md:p-16">
                        <div class="flex items-center font-tech text-xs">
                            <span class="text-nvmd-red">LOG_002</span>
                            <span>-//-</span>
                            <span>LANDING_PAGE</span>
                            
                        </div>

                        <h1 class="font-bold text-5xl sm:text-6xl lg:text-7xl text-nvmd-black uppercase tracking-tighter  mb-8">
                            <span class="block">NEED</span>
                            <span class="block px-5  inline-block bg-nvmd-red text-white ">A</span><br>
                            <span class="block">VIDEO</span>
                            <span class="inline-flex items-baseline gap-1 -mt-4 leading-none">
                                <span class="block text-nvmd-red">EDITOR</span>
                                <span class="inline-flex rotate-10 text-8xl leading-none bg-clip-text text-transparent bg-linear-to-t from-nvmd-red from-20% to-black to-100%">?</span>
                                <span>* </span>
                            </span>
                        </h1> 

                        <div class="mt-20 flex justify-center w-full">
                            <div class="w-full max-w-md">
                                <span class="block inline-flex text-nvmd-red font-helvetica     font-medium text-[15px] tracking-tight">maybe this one are you looking for!</span>
                                <span class="inline-flex ml-43 text-nvmd-red">✦ ✦</span>
                                @auth
                                    <a href="{{ route('orders.create') }}"
                                    class="group relative inline-block w-full py-4 bg-white text-nvmd-red font-helvetica font-bold text-xs text-center uppercase border-2 border-black overflow-hidden transition-all duration-300 ease-out hover:border-transparent hover:rounded-xl hover:font-black hover:scale-110">
                                        <span class="absolute inset-0 bg-radial-[at_15%_-20%] from-nvmd-red from-1% to-black to-70% opacity-0 group-hover:opacity-100  hover:border-transparent transition-opacity duration-300 ease-out"></span>
                                        <span class="relative z-10">BOOKING PROJECT SEKARANG !</span>
                                    </a>
                                @else
                                    <a href="{{ route('register') }}" class="inline-block w-full py-4 bg-white-500 text-nvmd-red font-tech font-bold text-xs text-center uppercase border-2 border-black transition-all hover:text-nvmd-red hover:bg-nvmd-black hover:scale-110">
                                        MULAI LANGKAH PERTAMA ->
                                    </a>
                                @endauth
                            </div>
                        </div>

                        <div class="mt-14 font-helvetica max-w-2xl mx-auto">
                            <div class="flex items-center">
                                <span class="mr-1 text-sm sm:text-base font-medium text-nvmd-black">what we can</span>
                                <span class="text-sm sm:text-base font-medium text-nvmd-red">do</span>
                                <span class="ml-0 text-sm sm:text-base font-medium text-nvmd-black">?</span>
                                <span class="ml-auto text-sm sm:text-base font-medium text-nvmd-black">a</span>
                                <span class="ml-1 text-xl  font-bold text-nvmd-red">LOT</span>
                                <span class="ml-1 text-sm sm:text-base font-medium text-nvmd-black">lol.</span>
                            </div>

                            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                                <span class="inline-block px-4 py-1.5 rounded-full bg-nvmd-black text-white text-xs sm:text-sm font-medium cursor-pointer animate-bubble-1 hover:[animation-play-state:paused] transition-transform duration-200 hover:scale-105">regular youtube video</span>
                                <span class="inline-block px-4 py-1.5 rounded-full bg-nvmd-red text-white text-xs sm:text-sm font-medium cursor-pointer animate-bubble-2 hover:[animation-play-state:paused] transition-transform duration-200 hover:scale-105">documentation</span>
                                <span class="inline-block px-4 py-1.5 rounded-full bg-nvmd-black text-white text-xs sm:text-sm font-medium cursor-pointer animate-bubble-3 hover:[animation-play-state:paused] transition-transform duration-200 hover:scale-105">wedding</span>
                                <span class="inline-block px-4 py-1.5 rounded-full bg-nvmd-red text-white text-xs sm:text-sm font-medium cursor-pointer animate-bubble-2 hover:[animation-play-state:paused] transition-transform duration-200 hover:scale-105">short video</span>
                            </div>

                            <div class="mt-3 text-center">
                                <span class="inline-block px-4 py-1.5 rounded-full bg-nvmd-black text-white text-xs sm:text-sm font-medium cursor-pointer animate-bubble-3 hover:[animation-play-state:paused] transition-transform duration-200 hover:scale-105">music video</span>
                            </div>

                            <div class="mt-8 text-center">
                                <span class="text-base sm:text-lg font-medium text-nvmd-black">even we can do your</span>
                                <span class="text-base sm:text-lg font-medium text-nvmd-red">homework</span>
                                <span class="text-base sm:text-lg font-medium text-nvmd-black">:3</span>
                                <p class="mt-1 text-[11px] font-normal text-nvmd-muted">as long its video form.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 font-tech border-t-2 border-nvmd-line">
                        <div class="p-8 bg-slate-50 flex items-center justify-between">
                            <div>
                                <span class="text-[12px] text-nvmd-muted uppercase tracking-widest">we starting since</span>
                                <span class="block text-4xl font-bold text-nvmd-black mt-1 tracking-tight">2020</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-[12px] text-nvmd-muted uppercase tracking-widest">and our editors are</span>
                                <span class="block text-4xl font-bold text-nvmd-black mt-1 tracking-tight">PROFESIONAL AI PROMPTER</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="services" class="border-b-2 border-nvmd-line bg-nvmd-bg">
                <div class="border-b-2 border-nvmd-line px-6 py-4 bg-slate-50 flex justify-between items-center font-tech text-xs">
                    <span class="text-nvmd-muted uppercase tracking-widest">[ SECTION_01 // KAPABILITAS_STUDIO ]</span>
                    <span class="text-nvmd-red">✦ ✦</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 font-tech divide-y-2 md:divide-y-0 md:divide-x-2 divide-nvmd-line">
                    <div class="p-8 flex flex-col justify-between hover:bg-slate-50 transition-colors group">
                        <div>
                            <span class="text-[10px] text-nvmd-red font-bold uppercase tracking-widest">SHORT_FORM // 01</span>
                            <h3 class="text-2xl font-black text-nvmd-black uppercase mt-2 group-hover:text-nvmd-red transition-colors tracking-tight">TIKTOK & REELS</h3>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col justify-between hover:bg-slate-50 transition-colors group">
                        <div>
                            <span class="text-[10px] text-nvmd-red font-bold uppercase tracking-widest">LONG_FORM // 02</span>
                            <h3 class="text-2xl font-black text-nvmd-black uppercase mt-2 group-hover:text-nvmd-red transition-colors tracking-tight">VLOG & YOUTUBE</h3>
                        </div>
                    </div>
                    <div class="p-8 flex flex-col justify-between hover:bg-slate-50 transition-colors group">
                        <div>
                            <span class="text-[10px] text-nvmd-red font-bold uppercase tracking-widest">CORPORATE // 03</span>
                            <h3 class="text-2xl font-black text-nvmd-black uppercase mt-2 group-hover:text-nvmd-red transition-colors tracking-tight">PROFILE & ADS</h3>
                        </div>
                    </div>
                </div>
            </section>

            <footer class="bg-nvmd-black text-slate-400 py-12 px-8 font-tech text-xs">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="flex items-center space-x-2 text-white">
                        <span class="text-nvmd-red text-base">✦</span>
                        <span class="font-bold uppercase tracking-widest text-white">NEVERMIND.</span>
                    </div>
                    <div class="text-[11px] text-nvmd-muted font-body">
                        &copy; 2026 Nevermind Group.
                    </div>
                </div>
            </footer>

        </div>
    </body>
</html>