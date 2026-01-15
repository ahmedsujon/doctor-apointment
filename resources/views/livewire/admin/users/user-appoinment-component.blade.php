<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="#" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Dr. JOHN DOE
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="/admin-dashboard.html">Home</a>
                                </li>
                                <li>
                                    <a href="/admin-dashboard.html">Doctors</a>
                                </li>
                                <li class="text-[#52525B]">Doctor Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 xl:gap-4">
                    <a href="{{ route('admin.usersOverview', ['id' => $user->id]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="info" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">Overview</span>
                    </a>
                    <a href="{{ route('admin.usersAppoinments', ['id' => $user->id]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 active [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="calendar" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Appointment
                        </span>
                    </a>
                    <a href="{{ route('admin.usersActivityLogs', ['id' => $user->id]) }}" type="button" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="clock-fading" class="text-[#52525B] max-w-4 lg:max-w-5 -scale-x-[1]"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Activity Log</span>
                    </a>
                </div>
            </div>
            <div class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="relative bg-[url('{{ asset('assets/images/admin/doctor-cover.png') }}')] bg-cover bg-center bg-no-repeat rounded-md lg:rounded-xl h-32 lg:h-[150px] w-full">
                    <div class="absolute top-2 right-2 z-10 flex flex-col gap-1">
                        <label for="profileCoverInput" class="flex items-center justify-center size-8 lg:size-10 rounded-full transition-colors cursor-pointer bg-white hover:bg-[#f1f1f1]">
                            <img src="{{ asset('assets/icons/admin/pen-3.svg') }}" loading="lazy" alt="pen icon" class="max-w-5 lg:max-w-6" />
                            <input type="file" id="profileCoverInput" class="hidden" />
                        </label>
                        <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded-full transition-colors cursor-pointer bg-red-700 hover:bg-red-800 disabled:pointer-events-none disabled:bg-gray-400">
                            <i data-lucide="trash-2" class="text-white max-w-4 lg:max-w-5"></i>
                        </button>
                    </div>
                </div>
                <div class="relative -mt-10 lg:-mt-14 space-y-4">
                    <div class="relative flex items-center justify-center p-1 size-20 lg:size-[100px] rounded-full ml-5 md:ml-8 bg-[#F1F5F9]">
                        <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="doctor image" class="size-full object-top rounded-full" />
                        <!-- For Inactive Color - bg-[#F87171] -->
                        <div class="absolute bottom-2 right-3 size-3 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]"></div>
                    </div>
                    <div>
                        <p class="text-base font-bold lg:font-black text-[#011C28]">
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
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-base font-semibold lg:font-bold text-[#27272A]">
                                Appointment Info
                            </p>
                            <button type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>

                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    Mon - Fri | 10:00 AM - 06:30 AM
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Schedule
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="home icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    In Person
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    $120
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr_auto] max-sm:items-start sm:items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="flex items-center flex-wrap gap-2 font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    Virtual
                                    <a href="#" target="_blank" class="text-xs font-medium lg:font-bold text-[#B45309] py-[1.5px] px-1 rounded-md lg:rounded-lg transition-colors bg-[#FEF3C7] hover:bg-[#fdcd0a]">https://clicnicName.doxy.me/roomName</a>
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    $100
                                </p>
                            </div>
                            <div>
                                <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                        </div>
                    </div>
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-base font-semibold lg:font-bold text-[#27272A]">
                                Appointment List
                            </p>
                            <div class="flex items-center gap-1 cursor-pointer border border-[#E2E8F0] rounded-md md:rounded-lg px-2 md:px-3 h-8 md:h-10 transition-colors hover:bg-gray-300" id="dateRangeFilter">
                                <img src="{{ asset('assets/icons/admin/calendar_today.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-6" />
                                <span class="text-sm font-medium text-[#011C28]"></span>
                                <i data-lucide="chevron-down" class="max-w-4 lg:max-w-5 xl:ml-1"></i>
                            </div>
                        </div>

                        <div class="mt-3 lg:mt-4 space-y-2.5">
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-2 rounded-md lg:rounded-lg bg-[#edf2f7]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                        <!-- <span class="text-sm font-semibold">JD</span> -->
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            John Doe
                                        </p>
                                        <p class="text-xs font-semibold text-[#52525B]">
                                            Tuesday, July 15, 2025 | 9:00 - 9:30 AM
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center flex-wrap gap-2 max-sm:col-span-2">
                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#00b93e29] px-2.5 py-1 bg-[#00b93e14]">
                                        <span class="inline-block basis-2 size-2 rounded-full bg-[#16A34A]"></span>
                                        <span class="text-xs lg:text-sm font-bold text-[#15803D]">Confirmed</span>
                                    </div>
                                    <p class="text-xs lg:text-sm font-semibold text-[#52525B]">
                                        2 Days Left
                                    </p>
                                </div>
                                <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                    <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </a>
                            </div>
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-2 rounded-md lg:rounded-lg bg-[#edf2f7]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                        <!-- <span class="text-sm font-semibold">JD</span> -->
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            John Doe
                                        </p>
                                        <p class="text-xs font-semibold text-[#52525B]">
                                            Tuesday, July 15, 2025 | 9:00 - 9:30 AM
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center flex-wrap gap-2 max-sm:col-span-2">
                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#00b93e29] px-2.5 py-1">
                                        <span class="text-xs lg:text-sm font-bold text-[#15803D]">Completed</span>
                                    </div>
                                    <div class="flex items-center flex-wrap gap-0.5">
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1 mt-0.5"><b>3.5</b> (2 months ago)</span>
                                    </div>
                                </div>
                                <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                    <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </a>
                            </div>
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-2 rounded-md lg:rounded-lg bg-[#edf2f7]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            John Doe
                                        </p>
                                        <p class="text-xs font-semibold text-[#52525B]">
                                            Tuesday, July 15, 2025 | 9:00 - 9:30 AM
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center flex-wrap gap-2 max-sm:col-span-2">
                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#b9001229] px-2.5 py-1">
                                        <span class="text-xs lg:text-sm font-bold text-[#EF4444]">Cancelled</span>
                                    </div>
                                </div>
                                <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                    <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </a>
                            </div>
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-2 rounded-md lg:rounded-lg bg-[#edf2f7]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            John Doe
                                        </p>
                                        <p class="text-xs font-semibold text-[#52525B]">
                                            Tuesday, July 15, 2025 | 9:00 - 9:30 AM
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center flex-wrap gap-2 max-sm:col-span-2">
                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#00b93e29] px-2.5 py-1">
                                        <span class="text-xs lg:text-sm font-bold text-[#15803D]">Completed</span>
                                    </div>
                                    <div class="flex items-center flex-wrap gap-0.5">
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1 mt-0.5"><b>3.5</b> (2 months ago)</span>
                                    </div>
                                </div>
                                <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                    <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="home health  icon" class="max-w-4 lg:max-w-5" />
                                </a>
                            </div>
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-2 rounded-md lg:rounded-lg bg-[#edf2f7]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="relative flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top overflow-hidden" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            John Doe
                                        </p>
                                        <p class="text-xs font-semibold text-[#52525B]">
                                            Tuesday, July 15, 2025 | 9:00 - 9:30 AM
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center flex-wrap gap-2 max-sm:col-span-2">
                                    <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#b9001229] px-2.5 py-1">
                                        <span class="text-xs lg:text-sm font-bold text-[#EF4444]">Cancelled</span>
                                    </div>
                                </div>
                                <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                    <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </a>
                            </div>
                            <div class="flex items-center justify-end mt-6">
                                <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-4 py-2 lg:py-[10px] rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                    <span class="text-sm font-medium text-white">
                                        See All
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
