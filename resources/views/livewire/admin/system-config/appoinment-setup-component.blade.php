<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section id="systemThemeSetup">
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="javascript:history.back()" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Appointment Setup
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.systemConfiguration') }}">configuration</a>
                                </li>
                                <li class="text-[#52525B]">Appointment Setup</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-2">
                    <div class="relative sm:max-w-40 md:max-w-48 xl:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search" type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" />
                    </div>
                    <a href="/admin-assign-schedule.html" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/settings-white.svg') }}" loading="lazy" alt="settings icon" class="max-w-5 lg:max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">My Account Settings</span>
                    </a>
                </div>
            </div>
            <div class="relative flex max-sm:flex-col sm:items-center justify-between flex-wrap gap-5 sm:gap-2 mt-6">
                <p class="text-sm md:text-base font-semibold text-[#27272As]">
                    Appointment Templates
                </p>
                <div class="max-sm:grid max-sm:grid-cols-1 sm:flex items-center sm:justify-end sm:flex-wrap gap-2">
                    <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-2 sm:px-3 xl:px-3.5 py-2 lg:py-[9.5px] sm:mr-2 rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300">
                        <span class="text-sm font-medium text-[#011C28]">Custom Integration (API)</span>
                        <span class="text-xs font-semibold text-[#011C28] px-1.5 py-0.5 rounded-full bg-[#FED7AA]">Coming Soon</span>
                    </button>
                    <div class="flex items-center flex-wrap gap-2 max-sm:absolute max-sm:top-0 max-sm:right-0">
                        <button type="button" class="silider-prev-btn flex items-center justify-center cursor-pointer border border-[#E2E8F0] rounded-md md:rounded-lg size-8 md:size-10 transition-colors hover:bg-gray-300">
                            <img src="{{ asset('assets/icons/admin/chevron_backward.svg') }}" loading="lazy" alt="backward icon" class="max-w-5 md:max-w-6" />
                        </button>
                        <button type="button" class="silider-next-btn flex items-center justify-center cursor-pointer border border-[#E2E8F0] rounded-md md:rounded-lg size-8 md:size-10 transition-colors hover:bg-gray-300">
                            <img src="{{ asset('assets/icons/admin/chevron_forward.svg') }}" loading="lazy" alt="forward icon" class="max-w-5 md:max-w-6" />
                        </button>
                    </div>
                </div>
            </div>
            <!-- Swiper -->
            <div class="swiper mt-4">
                <div class="swiper-wrapper">
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-1.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Simple Doctor(Default)
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-1.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-2.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Hot Pink Master Edition
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-2.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-1.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Cosmic Neo Edition
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-3.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-1.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Simple Doctor(Default)
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-4.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-1.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Simple Doctor(Default)
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-1.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-2.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Hot Pink Master Edition
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-2.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-1.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Cosmic Neo Edition
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-3.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                    <div class="swiper-slide !w-auto">
                        <div class="rounded-md lg:rounded-xl border border-[#FFF] max-w-[220px] md:max-w-[264px] shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-[#FFF] overflow-hidden">
                            <img src="{{ asset('assets/images/admin/theme/thumbnail-1.png') }}" loading="lazy" alt="cover image" class="w-full h-[160px] md:h-[180px]" />
                            <div class="p-3 md:p-4 xl:p-5 bg-[#F8FAFC]">
                                <h4 class="text-sm md:text-base font-semibold lg:font-bold text-[#52525Bs]">
                                    Simple Doctor(Default)
                                </h4>
                                <img src="{{ asset('assets/images/admin/theme/theme-base-4.png') }}" loading="lazy" alt="theme base image" class="inline-block w-full mt-3" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 mt-8 lg:mt-10">
                <div class="relative sm:max-w-[266px]">
                    <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 left-2" />

                    <input name="search" type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-10 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" />
                </div>
                <div class="flex items-center flex-wrap max-sm:flex-1 max-sm:justify-center gap-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            Su
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            Mo
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            Tu
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            We
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            Th
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            Fr
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-semibold md:font-black text-[#011C28] size-8 md:size-10 rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            Sa
                        </button>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <!-- <span class="text-sm font-semibold">JD</span> -->
                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <span class="text-sm font-semibold">JD</span>
                        <!-- <img
                src="assets/images/admin/doctor.png"
                loading="lazy"
                alt="doctor image"
                class="size-full object-top"
              /> -->
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <!-- <span class="text-sm font-semibold">JD</span> -->
                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <span class="text-sm font-semibold">JD</span>
                        <!-- <img
                src="assets/images/admin/doctor.png"
                loading="lazy"
                alt="doctor image"
                class="size-full object-top"
              /> -->
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <!-- <span class="text-sm font-semibold">JD</span> -->
                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <span class="text-sm font-semibold">JD</span>
                        <!-- <img
                src="assets/images/admin/doctor.png"
                loading="lazy"
                alt="doctor image"
                class="size-full object-top"
              /> -->
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <!-- <span class="text-sm font-semibold">JD</span> -->
                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <span class="text-sm font-semibold">JD</span>
                        <!-- <img
                src="assets/images/admin/doctor.png"
                loading="lazy"
                alt="doctor image"
                class="size-full object-top"
              /> -->
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <!-- <span class="text-sm font-semibold">JD</span> -->
                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_1fr_auto] xl:grid-cols-[1fr_1fr_auto_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                        <span class="text-sm font-semibold">JD</span>
                        <!-- <img
                src="assets/images/admin/doctor.png"
                loading="lazy"
                alt="doctor image"
                class="size-full object-top"
              /> -->
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                    <div class="flex items-center flex-wrap gap-1.5">
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] active [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-[var(--color-body)] disabled:pointer-events-none">
                            S
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            M
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            W
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            T
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            F
                        </button>
                        <button type="button" class="flex items-center justify-center text-xs md:text-sm font-medium md:font-bold text-[#011C28] size-6 md:size-[26px] rounded-full bg-[#E2E8F0] transition-colors hover:bg-gray-300 [&.active]:bg-[var(--color-primary)] [&.active]:text-white [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            S
                        </button>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 mt-1 md:mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-start gap-1">
                            <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 md:max-w-5" />
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">10:00 AM - 06:30 AM</span>
                        </div>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7] ml-1">30 min slot</span>
                    </div>
                </div>
                <div class="flex flex-col justify-center space-y-1 border-r border-[#E2E8F0] h-full pr-3 md:px-4 lg:px-6 xl:px-10">
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">In Person</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$100</span>
                    </div>
                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                        <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                        <span class="inline-block text-xs font-bold text-[#B45309] py-0.5 px-1.5 rounded-full bg-[#FEF3C7]">$120</span>
                    </div>
                </div>
                <div class="flex items-center justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 md:max-xl:col-span-3 sm:max-md:border-r sm:max-md:border-[#E2E8F0]">
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Details
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-bold text-[#52525B] max-md:py-2 max-md:px-3 md:min-w-20 xl:min-w-[88px] md:h-10 xl:h-11 rounded bg-[#E2E8F0] hover:bg-gray-300">
                        Edit
                    </a>
                </div>
            </div>
            <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 mt-6">
                <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                    <select class="niceSelect w-[68px]">
                        <option selected>10</option>
                        <option>20</option>
                        <option>50</option>
                        <option>100</option>
                    </select>
                    <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                        Rows per page
                    </p>
                </div>
                <div class="flex items-center flex-wrap gap-1">
                    <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                        <i data-lucide="chevron-left" class="max-lg:max-w-4"></i>
                    </button>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] active [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                        1
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                        2
                    </a>
                    <div class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden pointer-events-none">
                        ...
                    </div>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                        9
                    </a>
                    <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                        10
                    </a>
                    <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                        <i data-lucide="chevron-right" class="max-lg:max-w-4"></i>
                    </button>
                </div>
            </div>
        </section>
    </main>
</div>
@push('scripts')
    <script type="module">
        import Swiper from "https://cdn.jsdelivr.net/npm/swiper@11/swiper.mjs";
        import {
            Navigation
        } from "https://cdn.jsdelivr.net/npm/swiper@11/modules/index.mjs";

        document.addEventListener("DOMContentLoaded", () => {
            const swiper = new Swiper("#systemThemeSetup .swiper", {
                modules: [Navigation],
                speed: 1150,
                slidesPerView: "auto",
                spaceBetween: 16,
                freeMode: true,
                navigation: {
                    nextEl: "#systemThemeSetup .silider-next-btn",
                    prevEl: "#systemThemeSetup .silider-prev-btn",
                },
            });
        });
    </script>
@endpush
