<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        System Configuration
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Configuration</li>
                        </ul>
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
            <div class="max-w-[720px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px] space-y-3 lg:space-y-4">
                <a href="{{ route('admin.systemGeneralSetups') }}" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 px-3 py-2 lg:px-5 md:py-2 lg:py-3 xl:p-6 rounded-md lg:rounded-lg xl:rounded-2xl transition-colors bg-[#E2E8F0] hover:bg-[#dce2e9]">
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-[#4c95b233]">
                        <img src="{{ asset('assets/icons/admin/manufacturing.svg') }}" loading="lazy" alt="manufacturing icon" class="max-w-5 lg:max-w-6" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            General Setup
                        </p>
                        <p class="text-xs md:text-sm font-medium text-[#52525B]">
                            Update your clinic information (e.g., name, logo, departments,
                            etc.)
                        </p>
                    </div>
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-white">
                        <img src="{{ asset('assets/icons/admin/chevron_forward.svg') }}" loading="lazy" alt="forwared icon" class="max-w-5 lg:max-w-6" />
                    </div>
                </a>
                <a href="{{ route('admin.systemNotifications') }}" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 px-3 py-2 lg:px-5 md:py-2 lg:py-3 xl:p-6 rounded-md lg:rounded-lg xl:rounded-2xl transition-colors bg-[#E2E8F0] hover:bg-[#dce2e9]">
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-[#4c95b233]">
                        <img src="{{ asset('assets/icons/admin/notification_settings.svg') }}" loading="lazy" alt="notification settings icon" class="max-w-5 lg:max-w-6" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Notifications
                        </p>
                        <p class="text-xs md:text-sm font-medium text-[#52525B]">
                            Choose how notifications will reach your users.
                        </p>
                    </div>
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-white">
                        <img src="{{ asset('assets/icons/admin/chevron_forward.svg') }}" loading="lazy" alt="forwared icon" class="max-w-5 lg:max-w-6" />
                    </div>
                </a>
                <a href="{{ route('admin.systemAppoinments') }}" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 px-3 py-2 lg:px-5 md:py-2 lg:py-3 xl:p-6 rounded-md lg:rounded-lg xl:rounded-2xl transition-colors bg-[#E2E8F0] hover:bg-[#dce2e9]">
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-[#4c95b233]">
                        <img src="{{ asset('assets/icons/admin/pending_actions.svg') }}" loading="lazy" alt="calender icon" class="max-w-5 lg:max-w-6" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Appointment Setup
                        </p>
                        <p class="text-xs md:text-sm font-medium text-[#52525B]">
                            Personalize your appointment form using an interactive theme.
                        </p>
                    </div>
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-white">
                        <img src="{{ asset('assets/icons/admin/chevron_forward.svg') }}" loading="lazy" alt="forwared icon" class="max-w-5 lg:max-w-6" />
                    </div>
                </a>
                <a href="{{ route('admin.systemAppsIntrigations') }}" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 px-3 py-2 lg:px-5 md:py-2 lg:py-3 xl:p-6 rounded-md lg:rounded-lg xl:rounded-2xl transition-colors bg-[#E2E8F0] hover:bg-[#dce2e9]">
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-[#4c95b233]">
                        <img src="{{ asset('assets/icons/admin/widgets.svg') }}" loading="lazy" alt="widgets icon" class="max-w-5 lg:max-w-6" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Apps & Integration
                        </p>
                        <p class="text-xs md:text-sm font-medium text-[#52525B]">
                            Connect third-party tools to enhance overall performance.
                        </p>
                    </div>
                    <div class="flex items-center justify-center rounded-full size-10 lg:size-12 bg-white">
                        <img src="{{ asset('assets/icons/admin/chevron_forward.svg') }}" loading="lazy" alt="forwared icon" class="max-w-5 lg:max-w-6" />
                    </div>
                </a>
            </div>
        </section>
    </main>
</div>
