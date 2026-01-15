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
                    <a href="{{ route('admin.usersAppoinments', ['id' => $user->id]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="calendar" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Appointment
                        </span>
                    </a>
                    <a href="{{ route('admin.usersActivityLogs', ['id' => $user->id]) }}" type="button" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 active [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="clock-fading" class="text-[#52525B] max-w-4 lg:max-w-5 -scale-x-[1]"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Activity Log</span>
                    </a>
                </div>
            </div>
            <div class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="relative bg-[url('{{ asset('assets/images/admin/doctor-cover.png') }}')] bg-cover bg-center bg-no-repeat rounded-md lg:rounded-xl h-32 lg:h-[150px] w-full"></div>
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
                        <div class="grid grid-cols-[1fr_auto] md:grid-cols-[1fr_auto_auto] items-center gap-2">
                            <div class="relative w-full max-md:col-span-2">
                                <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 lg:top-2 left-2" />

                                <input name="search" type="search" placeholder="Search" required class="rounded-md lg:rounded-lg border-[#CBD5E1] w-full h-9 lg:h-10 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" />
                            </div>
                            <div class="flex items-center gap-1 max-md:row-start-1 max-md:col-start-1 cursor-pointer border border-[#E2E8F0] rounded-md lg:rounded-lg px-2 md:px-3 h-9 lg:h-10 transition-colors hover:bg-gray-300" id="dateRangeFilter">
                                <img src="{{ asset('assets/icons/admin/calendar_today.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-6" />
                                <span class="text-sm font-medium text-[#011C28]"></span>
                                <i data-lucide="chevron-down" class="max-w-4 lg:max-w-5 xl:ml-1"></i>
                            </div>
                        </div>
                        <div class="mt-5 lg:mt-6">
                            <div class="relative grid grid-cols-[auto_1fr] items-start gap-3 lg:gap-4 pb-4 lg:pb-5 mt-2.5 before:absolute before:top-[50px] before:left-5 before:w-[2px] before:h-[calc(100%_-_50px)] before:bg-[#E4E4E7] last:before:hidden">
                                <div class="relative flex items-center justify-center size-10 rounded-full border border-[#E4E4E7] bg-transparent">
                                    <img src="{{ asset('assets/icons/admin/check-lg.svg') }}" loading="lazy" alt="check icon" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#27272A]">
                                        Approve Appointment
                                    </p>
                                    <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-1 lg:mt-3">
                                        <img src="{{ asset('assets/icons/admin/shedule-gray.svg') }}" loading="lazy" alt="schedule" class="max-w-4 md:max-w-5" />
                                        <p class="text-xs md:text-sm font-semibold text-[#6B7280] hover:opacity-80">
                                            10:00 AM 8 May 2023
                                        </p>
                                    </div>
                                    <div class="flex items-center flex-wrap gap-3 lg:gap-4 mt-2 lg:mt-3">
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
                                        <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:absolute max-sm:top-0 max-sm:right-0 hover:bg-gray-200">
                                            <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="relative grid grid-cols-[auto_1fr] items-start gap-3 lg:gap-4 pb-4 lg:pb-5 mt-2.5 before:absolute before:top-[50px] before:left-5 before:w-[2px] before:h-[calc(100%_-_50px)] before:bg-[#E4E4E7] last:before:hidden">
                                <div class="relative flex items-center justify-center size-10 rounded-full border border-[#E4E4E7] bg-transparent">
                                    <img src="{{ asset('assets/icons/admin/password.svg') }}" loading="lazy" alt="password icon" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#27272A]">
                                        Changed Password
                                    </p>
                                    <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-1 lg:mt-3">
                                        <img src="{{ asset('assets/icons/admin/shedule-gray.svg') }}" loading="lazy" alt="schedule" class="max-w-4 md:max-w-5" />
                                        <p class="text-xs md:text-sm font-semibold text-[#6B7280] hover:opacity-80">
                                            10:00 AM 8 May 2023
                                        </p>
                                    </div>
                                    <a href="/admin-assign-schedule.html" class="inline-flex items-center flex-wrap gap-2 px-3.5 py-[9.5px] lg:py-[11px] mt-3 lg:mt-3 rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-100">
                                        <img src="{{ asset('assets/icons/admin/flag.svg') }}" loading="lazy" alt="manage account icon" class="max-w-5 lg:max-w-6" />
                                        <span class="text-sm font-medium lg:font-bold text-[#27272A] md:mr-2">Report</span>
                                    </a>
                                </div>
                            </div>
                            <div class="relative grid grid-cols-[auto_1fr] items-start gap-3 lg:gap-4 pb-4 lg:pb-5 mt-2.5 before:absolute before:top-[50px] before:left-5 before:w-[2px] before:h-[calc(100%_-_50px)] before:bg-[#E4E4E7] last:before:hidden">
                                <div class="relative flex items-center justify-center size-10 rounded-full border border-[#E4E4E7] bg-transparent">
                                    <img src="{{ asset('assets/icons/admin/reject.svg') }}" loading="lazy" alt="reject icon" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#27272A]">
                                        Reject Appointment
                                    </p>
                                    <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-1 lg:mt-3">
                                        <img src="{{ asset('assets/icons/admin/shedule-gray.svg') }}" loading="lazy" alt="schedule" class="max-w-4 md:max-w-5" />
                                        <p class="text-xs md:text-sm font-semibold text-[#6B7280] hover:opacity-80">
                                            10:00 AM 8 May 2023
                                        </p>
                                    </div>
                                    <div class="flex items-center flex-wrap gap-3 lg:gap-4 mt-2 lg:mt-3">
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
                                        <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:absolute max-sm:top-0 max-sm:right-0 hover:bg-gray-200">
                                            <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="relative grid grid-cols-[auto_1fr] items-start gap-3 lg:gap-4 pb-4 lg:pb-5 mt-2.5 before:absolute before:top-[50px] before:left-5 before:w-[2px] before:h-[calc(100%_-_50px)] before:bg-[#E4E4E7] last:before:hidden">
                                <div class="relative flex items-center justify-center size-10 rounded-full border border-[#E4E4E7] bg-transparent">
                                    <img src="{{ asset('assets/icons/admin/check-lg.svg') }}" loading="lazy" alt="check icon" />
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-[#27272A]">
                                        Approve Appointment
                                    </p>
                                    <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 mt-1 lg:mt-3">
                                        <img src="{{ asset('assets/icons/admin/shedule-gray.svg') }}" loading="lazy" alt="schedule" class="max-w-4 md:max-w-5" />
                                        <p class="text-xs md:text-sm font-semibold text-[#6B7280] hover:opacity-80">
                                            10:00 AM 8 May 2023
                                        </p>
                                    </div>
                                    <div class="flex items-center flex-wrap gap-3 lg:gap-4 mt-2 lg:mt-3">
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
                                        <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:absolute max-sm:top-0 max-sm:right-0 hover:bg-gray-200">
                                            <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
