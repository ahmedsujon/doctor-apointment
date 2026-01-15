<div>
    <header  class="header_wrapper flex items-center flex-wrap gap-6 fixed top-0 left-0 lg:left-[var(--sidebar-width)] z-40 lg:z-50 w-full lg:w-[calc(100vw-var(--sidebar-width))] transition-all px-2 py-2 lg:p-4 border-b border-[#E2E8F0] bg-[var(--color-body)]">
        <button type="button" class="flex items-center justify-center shrink-0 rounded-full transition-all size-8 lg:size-10 hover:bg-[#E2E8F0]" id="sidebarToggleBtn">
            <img src="{{ asset('assets/icons/admin/left_panel_close.svg') }}" loading="lazy" alt="panel icon" />
        </button>
        <form class="flex-1 max-w-[512px] w-full mx-auto">
            {{-- <div class="relative">
                <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 left-2" />

                <input id="headerSearchInput" name="email" type="search" placeholder="Search here" required class="rounded-md md:rounded-xl border-[#CBD5E1] w-full h-10 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-16" />

                <div class="flex items-center justify-center absolute top-2 right-2 rounded-xs w-12 h-6 bg-[#E2E8F0]">
                    <img src="{{ asset('assets/icons/admin/search-key.png') }}" loading="lazy" alt="search key" />
                </div>
            </div> --}}
        </form>
        <div class="dropdown dropdown-end shrink-0">
            <!-- Notification Icon -->
            <div tabindex="0" role="button" class="flex items-center justify-center rounded-full transition-all size-8 lg:size-10 cursor-pointer hover:bg-slate-200">
                <img src="{{ asset('assets/icons/admin/notifications_none.svg') }}" loading="lazy" alt="notification icon" />
            </div>

            <!-- Dropdown Content -->
            <div tabindex="0" class="dropdown-content z-10 mt-2 w-80 rounded-xl bg-white shadow-lg border border-slate-200">
                <!-- Header -->
                <div class="flex items-center justify-between px-4 py-2 border-b border-slate-200">
                    <span class="font-semibold text-slate-700">Notifications</span>
                    <button class="text-xs text-blue-600 hover:underline">
                        Mark all as read
                    </button>
                </div>

                <!-- Notification List -->
                <div class="max-h-64 overflow-y-auto">
                    <!-- Item -->
                    <a href="#" class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="bg-blue-100 p-2 rounded-full">
                            <i data-lucide="mail" class="w-4 h-4 text-blue-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-slate-800">
                                You have a new message from
                                <span class="font-medium">John Doe</span>
                            </p>
                            <span class="text-xs text-slate-500">2 minutes ago</span>
                        </div>
                    </a>

                    <!-- Item -->
                    <a href="#" class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="bg-green-100 p-2 rounded-full">
                            <i data-lucide="check-circle" class="w-4 h-4 text-green-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-slate-800">
                                Your appointment was confirmed
                            </p>
                            <span class="text-xs text-slate-500">10 minutes ago</span>
                        </div>
                    </a>

                    <!-- Item -->
                    <a href="#" class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 transition-colors">
                        <div class="bg-red-100 p-2 rounded-full">
                            <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-slate-800">
                                System alert: Update required
                            </p>
                            <span class="text-xs text-slate-500">1 hour ago</span>
                        </div>
                    </a>
                </div>

                <!-- Footer -->
                <div class="px-4 py-2 text-center border-t border-slate-200">
                    <a href="#" class="text-xs text-blue-600 hover:underline">View all notifications</a>
                </div>
            </div>
        </div>
    </header>
</div>
