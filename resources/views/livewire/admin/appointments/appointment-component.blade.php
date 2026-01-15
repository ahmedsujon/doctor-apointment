<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Appointment Request
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Appointment Request</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    <a href="{{ route('bookAppointmentSchedule', ['type' => 'c', 'user_id' => authAdminId()]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <span wire:ignore><i data-request-icon data-lucide="calendar-plus" class="text-[#52525B] max-w-4 lg:max-w-5"></i></span>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            New Appointment</span>
                    </a>
                </div>
            </div>
            <div data-tabs>
                <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 mt-5 md:mt-8">
                    <div class="flex items-center flex-wrap gap-0.5 rounded-md md:rounded-lg p-1 bg-[#E2E8F0]">
                        <button type="button" data-tab-filter="pending" wire:click="setFilterStatus('pending')" class="text-sm md:text-base font-medium py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 {{ $filter_status === 'pending' ? 'bg-[#FFF] text-[#011C28] font-bold pointer-events-none' : 'text-[#52525B]' }} disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Pending
                        </button>
                        <button type="button" data-tab-filter="active" wire:click="setFilterStatus('active')" class="text-sm md:text-base font-medium py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 {{ $filter_status === 'active' ? 'bg-[#FFF] text-[#011C28] font-bold pointer-events-none' : 'text-[#52525B]' }} disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Active
                        </button>
                        <button type="button" data-tab-filter="past" wire:click="setFilterStatus('past')" class="text-sm md:text-base font-medium py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 {{ $filter_status === 'past' ? 'bg-[#FFF] text-[#011C28] font-bold pointer-events-none' : 'text-[#52525B]' }} disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Past
                        </button>
                        <button type="button" data-tab-filter="cancelled" wire:click="setFilterStatus('cancelled')" class="text-sm md:text-base font-medium py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 {{ $filter_status === 'cancelled' ? 'bg-[#FFF] text-[#011C28] font-bold pointer-events-none' : 'text-[#52525B]' }} disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Cancelled
                        </button>
                    </div>
                    <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-3 xl:gap-4">
                        <div>
                            <button class="grid grid-cols-[auto_1fr_auto] items-center gap-1.5 border border-[#E2E8F0] px-2.5 py-2 lg:py-[9px] rounded-md md:rounded-lg w-full sm:max-w-48 transition-colors hover:bg-gray-200" popovertarget="appointment-doctor-filter" style="anchor-name: --appointment-doctor-filter">
                                <div class="flex items-center justify-center size-6 rounded-full overflow-hidden bg-gray-200">
                                    @if ($selectedDoctor && $selectedDoctor->avatar)
                                        <img src="{{ asset($selectedDoctor->avatar) }}" loading="lazy" alt="doctor avatar" class="w-full h-6 object-cover" />
                                    @else
                                        <img src="{{ asset('custom-assets/images/profile.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                    @endif
                                </div>
                                <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">
                                    {{ $selectedDoctor ? $selectedDoctor->full_name : 'All Doctors' }}
                                </span>
                                <i data-lucide="chevron-down" class="max-w-4"></i>
                            </button>
                            <div class="dropdown sm:dropdown-end menu w-60 rounded-box bg-base-100 shadow-sm mt-1" popover id="appointment-doctor-filter" style="position-anchor: --appointment-doctor-filter">
                                <div class="relative">
                                    <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 left-2" />

                                    <input wire:model.live.debounce.300ms="doctorSearchTerm" name="search" type="search" placeholder="Search doctor" class="rounded-md border-[#CBD5E1] w-full h-9 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-3" />
                                </div>
                                <div class="max-h-60 space-y-1 mt-4 overflow-auto">
                                    <button type="button" wire:click="selectDoctor('')" onclick="document.getElementById('appointment-doctor-filter').hidePopover()" class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200 {{ $selectedDoctorId === null ? 'bg-gray-100' : '' }}">
                                        <div class="flex items-center justify-center size-6 rounded-full overflow-hidden bg-gray-200">
                                            <img src="{{ asset('custom-assets/images/profile.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        </div>
                                        <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">All Doctors</span>
                                    </button>
                                    @forelse ($doctors as $doctor)
                                        <button type="button" wire:click="selectDoctor({{ $doctor->id }})" onclick="document.getElementById('appointment-doctor-filter').hidePopover()" class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200 {{ $selectedDoctorId == $doctor->id ? 'bg-gray-100' : '' }}">
                                            <div class="flex items-center justify-center size-6 rounded-full overflow-hidden bg-gray-200">
                                                @if ($doctor->avatar)
                                                    <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor avatar" class="w-full h-6 object-cover" />
                                                @else
                                                    <img src="{{ asset('custom-assets/images/profile.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                                @endif
                                            </div>
                                            <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">{{ $doctor->full_name }}</span>
                                        </button>
                                    @empty
                                        <div class="px-2.5 py-2 text-sm text-[#52525B] text-center">
                                            No doctors found
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div wire:ignore class="flex items-center gap-1 cursor-pointer border border-[#E2E8F0] rounded-md md:rounded-lg px-2 md:px-3 h-8 md:h-10 transition-colors hover:bg-gray-300" id="dateRangeFilter">
                            <img src="{{ asset('assets/icons/admin/calendar_today.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-6" />
                            <span class="text-sm font-medium text-[#011C28]"></span>
                            <i data-lucide="chevron-down" class="max-w-4 lg:max-w-5 xl:ml-1"></i>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    <div class="active" wire:loading.remove wire:target="setFilterStatus,filterDateRange">
                        @if ($appointments->count() > 0)
                            @foreach ($appointments as $appointment)
                                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_0.8fr_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-3">
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                                        <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                            @if (getUserByID($appointment->user_id)->avatar)
                                                <img src="{{ asset(getUserByID($appointment->user_id)->avatar) }}" loading="lazy" alt="user image" class="size-full object-top" />
                                            @else
                                                <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                {{ getUserByID($appointment->user_id)->full_name }}
                                            </p>

                                            <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                                <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:-translate-y-1/2 before:size-1.5 before:rounded-full before:bg-[#94A3B8] max-xl:pl-3 xl:before:hidden">
                                                    <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call" class="max-w-4 md:max-w-5" />

                                                    <a href="tel:+{{ $appointment->phone }}" class="inline-block text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $appointment->phone }}</a>
                                                </div>
                                                <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:-translate-y-1/2 before:size-1.5 before:rounded-full before:bg-[#94A3B8] pl-3 xl:pl-4">
                                                    <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail" class="max-w-4 md:max-w-5" />

                                                    <a href="mailto:{{ $appointment->email }}" class="text-xs md:text-sm font-semibold text-[#52525B] hover:opacity-80">{{ $appointment->email }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                                        <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                {{ \Carbon\Carbon::parse($appointment->date)->format('d F Y (D)') }} | {{ $appointment->time }}
                                            </p>
                                        </div>

                                        @if ($appointment->attend_type == 'inperson')
                                            <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                                <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5">
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">In-Person</span>
                                            </div>
                                        @else
                                            <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                                <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center sm:justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 max-sm:col-span-2 sm:max-xl:col-span-3">
                                        <label for="myScheduleSidebarDrawer" onclick="@this.viewAppointmentDetails({{ $appointment->id }});" role="button" class="flex items-center justify-center gap-1 text-xs md:text-sm font-medium lg:font-bold text-white max-md:py-2 px-2 lg:px-3.5 h-8 md:h-10 xl:h-11 rounded bg-[#16A34A] hover:opacity-80">
                                            Details
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="flex flex-col justify-center items-center h-full" style="height: 300px;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mb-3 w-12 h-12 text-[#94A3B8]" fill="none" viewBox="0 0 48 48">
                                    <rect width="40" height="28" x="4" y="12" rx="4" fill="#F1F5F9" />
                                    <rect width="36" height="20" x="6" y="16" rx="2" fill="#E2E8F0" />
                                    <path d="M14 8v8M34 8v8" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" />
                                    <rect x="18" y="24" width="12" height="2" rx="1" fill="#94A3B8" />
                                </svg>
                                <p class="text-sm md:text-base font-medium text-[#52525B]">No appointments found</p>
                            </div>
                        @endif

                        <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 mt-6">
                            <div wire:ignore class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                                <select class="niceSelect w-[68px] sortingValue">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                                    Rows per page
                                </p>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                {{ $appointments->links('livewire.app-pagination') }}
                            </div>
                        </div>
                    </div>
                    <div class="active w-full" wire:loading wire:target="setFilterStatus,filterDateRange">
                        @for ($i = 0; $i < 5; $i++)
                            <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_0.8fr_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-3">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full skeleton"></div>
                                    <div>
                                        <div class="w-24 h-4 mb-2 rounded skeleton"></div>
                                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                            <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1">
                                                <div class="w-4 h-4 rounded skeleton"></div>
                                                <div class="w-20 h-3 rounded skeleton"></div>
                                            </div>
                                            <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1">
                                                <div class="w-4 h-4 rounded skeleton"></div>
                                                <div class="w-20 h-3 rounded skeleton"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                                    <div class="w-40 h-4 mb-2 rounded skeleton"></div>
                                    <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                        <div class="w-24 h-3 rounded skeleton"></div>
                                        <div class="w-4 h-4 rounded skeleton"></div>
                                        <div class="w-16 h-3 rounded skeleton ml-2"></div>
                                    </div>
                                </div>
                                <div class="flex items-center sm:justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 max-sm:col-span-2 sm:max-xl:col-span-3">
                                    <div class="h-8 w-20 rounded skeleton"></div>
                                </div>
                            </div>
                        @endfor
                        <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 mt-6 animate-pulse">
                            <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                                <div class="w-[68px] h-10 rounded bg-[#E2E8F0]"></div>
                                <div class="w-32 h-5 rounded bg-[#E2E8F0]"></div>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 rounded-full bg-[#E2E8F0]"></div>
                                    <div class="w-8 h-8 rounded-full bg-[#E2E8F0]"></div>
                                    <div class="w-8 h-8 rounded-full bg-[#E2E8F0]"></div>
                                    <div class="w-8 h-8 rounded-full bg-[#E2E8F0]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Drawer Section  -->
    <div class="drawer drawer-end relative z-[1000]">
        <input id="myScheduleSidebarDrawer" type="checkbox" class="drawer-toggle" />
        <div class="drawer-side">
            <label for="myScheduleSidebarDrawer" aria-label="close sidebar" class="drawer-overlay"></label>

            <div class="flex flex-col justify-between bg-white h-dvh max-w-[448px] w-[90%]">
                <div wire:loading wire:target='viewAppointmentDetails' class="flex-1 px-3 space-y-4 overflow-hidden">
                    <div class="rounded-lg bg-[#F8FAFC] p-3 space-y-3 shadow-[var(--box-shadow-sm)]">
                        <div class="h-5 w-32 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="grid grid-cols-[auto_1fr] gap-3 items-center">
                            <div class="h-14 w-14 rounded-lg bg-[#E2E8F0] animate-pulse"></div>
                            <div class="space-y-2 flex-1">
                                <div class="h-4 w-3/5 bg-[#E2E8F0] rounded animate-pulse"></div>
                                <div class="flex gap-2">
                                    <div class="h-3 w-24 rounded bg-[#E2E8F0] animate-pulse"></div>
                                    <div class="h-3 w-20 rounded bg-[#E2E8F0] animate-pulse"></div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3">
                            <div class="h-9 w-9 rounded-lg bg-[#E2E8F0] animate-pulse"></div>
                            <div class="space-y-2">
                                <div class="h-4 w-1/2 bg-[#E2E8F0] rounded animate-pulse"></div>
                                <div class="h-3 w-1/3 bg-[#E2E8F0] rounded animate-pulse"></div>
                            </div>
                            <div class="h-10 w-24 rounded-xl bg-[#E2E8F0] animate-pulse"></div>
                        </div>
                    </div>

                    <div class="p-3 rounded-lg bg-[#F8FAFC] shadow-[var(--box-shadow-sm)] space-y-3">
                        <div class="h-4 w-1/3 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-full bg-[#E2E8F0] animate-pulse"></div>
                            <div class="space-y-2 flex-1">
                                <div class="h-4 w-2/3 bg-[#E2E8F0] rounded animate-pulse"></div>
                                <div class="h-3 w-1/2 bg-[#E2E8F0] rounded animate-pulse"></div>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <div class="h-3 w-1/2 bg-[#E2E8F0] rounded animate-pulse"></div>
                            <div class="h-3 w-1/3 bg-[#E2E8F0] rounded animate-pulse"></div>
                        </div>
                    </div>

                    <div class="rounded-lg bg-white p-3 shadow-[var(--box-shadow-sm)] space-y-3">
                        <div class="h-4 w-2/5 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="h-3 w-full bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="h-3 w-3/5 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="grid gap-2">
                            <div class="h-3 w-1/3 bg-[#E2E8F0] rounded animate-pulse"></div>
                            <div class="h-3 w-3/4 bg-[#E2E8F0] rounded animate-pulse"></div>
                        </div>
                    </div>

                    <div class="p-3 rounded-lg bg-[#F8FAFC] shadow-[var(--box-shadow-sm)] space-y-3">
                        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3">
                            <div class="h-10 w-10 rounded-full bg-[#E2E8F0] animate-pulse"></div>
                            <div class="h-4 w-20 bg-[#E2E8F0] rounded animate-pulse"></div>
                            <div class="h-4 w-16 bg-[#E2E8F0] rounded animate-pulse"></div>
                        </div>
                        <div class="h-3 w-3/4 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="flex items-center gap-2">
                            <div class="h-3 w-16 bg-[#E2E8F0] rounded animate-pulse"></div>
                            <div class="h-3 w-24 bg-[#E2E8F0] rounded animate-pulse"></div>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="grid grid-cols-3 gap-3">
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                            <div class="h-10 bg-[#E2E8F0] rounded-lg animate-pulse"></div>
                        </div>
                    </div>
                </div>
                @if ($appointmentDetails)
                    <div wire:loading.remove wire:target='viewAppointmentDetails' class="grid grid-cols-[1fr_auto] items-start gap-2 p-3">
                        <div>
                            <div class="flex items-center flex-wrap gap-2.5">
                                <p class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                                    Appointment
                                </p>
                                <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#fdca2129] px-2.5 py-1 bg-[#fdca2114]">
                                    <span class="inline-block basis-2 size-2 rounded-full bg-[#D97706]"></span>
                                    <span class="text-xs lg:text-sm font-bold text-[#D97706]">{{ $appointmentDetails->status }}</span>
                                </div>
                            </div>
                            <p class="text-xs md:text-sm font-medium text-[#52525B] mt-1 lg:mt-2">
                                ID#{{ $appointmentDetails ? $appointmentDetails->id : '---' }}
                            </p>
                        </div>
                        <label for="myScheduleSidebarDrawer" role="button" class="flex items-center justify-center size-8 md:size-9 lg:size-10 rounded-full transition-colors cursor-pointer bg-[#115069] hover:bg-[#126485]">
                            <span class="text-xl select-none" style="color: white;">&times;</span>
                        </label>
                    </div>
                    <div wire:loading.remove wire:target='viewAppointmentDetails' class="flex-1 px-3 space-y-1 overflow-auto">
                        <div class="p-3 lg:p-4 space-y-3 lg:space-y-4 rounded-sm lg:rounded-lg bg-[#F8FAFC]">
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                    <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                        {{ $appointmentDetails ? Carbon\Carbon::parse($appointmentDetails->date)->format('l, F j, Y') : '---' }}
                                    </p>
                                    @php
                                        $now = \Carbon\Carbon::now();
                                        $appointmentDateTime = \Carbon\Carbon::parse($appointmentDetails->date . ' ' . $appointmentDetails->time);
                                        $minutesLeft = (int) $now->diffInMinutes($appointmentDateTime, false); // negative if passed
                                    @endphp
                                    <div class="flex items-center flex-wrap gap-2">
                                        <p class="text-xs lg:text-sm text-[#52525B]">
                                            {{ \Carbon\Carbon::parse($appointmentDetails->time)->format('h:i A') }}
                                        </p>
                                        @if ($minutesLeft > 0)
                                            <div class="text-xs font-medium lg:font-bold text-[#B45309] py-[1.5px] px-1 rounded-md lg:rounded-lg transition-colors bg-[#FEF3C7] hover:bg-[#fdcd0a]">
                                                {{ $minutesLeft }} Minutes Left
                                            </div>
                                        @else
                                            <div class="text-xs font-medium lg:font-bold text-red-600 py-[1.5px] px-1 rounded-md lg:rounded-lg bg-red-100">
                                                Resolved
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @if ($appointmentDetails->attend_type == 'inperson')
                                <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                                    <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                        <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="vdieo cam icon" class="max-w-4 lg:max-w-5" />
                                    </div>
                                    <div>
                                        <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                            Inperson
                                        </p>
                                        <div class="flex items-center flex-wrap gap-2">
                                            <p class="text-xs lg:text-sm text-[#52525B]">Type</p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                                    <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                        <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="vdieo cam icon" class="max-w-4 lg:max-w-5" />
                                    </div>
                                    <div>
                                        <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                            Telehealth
                                        </p>
                                        <div class="flex items-center flex-wrap gap-2">
                                            <p class="text-xs lg:text-sm text-[#52525B]">Type</p>
                                        </div>
                                    </div>
                                    <button type="button" class="flex items-center gap-1 text-xs md:text-sm font-bold text-white rounded px-2 lg:px-3 py-1.5 lg:py-2 h-9 md:h-10 lg:h-11 transition-colors bg-[#EF4444] hover:bg-[#df4343] disabled:text-[#94A3B8] disabled:bg-[#4c95b233]">
                                        <img src="{{ asset('assets/icons/admin/videocam-white.svg') }}" loading="lazy" alt="video cam icon" class="max-w-5 lg:max-w-6" />
                                        Join Call
                                    </button>
                                </div>
                            @endif

                        </div>
                        <div class="p-3 lg:p-4 space-y-2 lg:space-y-3 rounded-sm lg:rounded-lg bg-[#F8FAFC]">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <p class="text-sm md:text-base font-bold text-[#011C28]">
                                    Patient Information
                                </p>
                                <a href="{{ route('admin.patientDetails', ['id' => $appointmentDetails->user_id]) }}" class="text-xs md:text-sm font-bold text-[#52525B] rounded px-3 py-2 h-9 lg:h-10 transition-colors bg-[#E2E8F0] hover:bg-[#d9e0e7]">View Profile</a>
                            </div>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0]">
                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                    @php
                                        $patientUser = getUserByID($appointmentDetails->user_id);
                                    @endphp
                                    @if ($patientUser && $patientUser->avatar)
                                        <img src="{{ asset($patientUser->avatar) }}" loading="lazy" alt="user image" class="size-full object-top" />
                                    @else
                                        <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                    @endif
                                </div>
                                <div>
                                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                        {{ $patientUser ? $patientUser->full_name : 'N/A' }}
                                    </p>

                                    <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                        <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1">
                                            <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call" class="max-w-4 md:max-w-5" />

                                            <a href="tel:+1{{ $appointmentDetails->phone }}" class="inline-block text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $appointmentDetails->phone }}</a>
                                        </div>
                                        <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:-translate-y-1/2 before:size-1.5 before:rounded-full before:bg-[#94A3B8] pl-3 xl:pl-4">
                                            <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail" class="max-w-4 md:max-w-5" />

                                            <a href="mailto:{{ $appointmentDetails->email }}" class="text-xs md:text-sm font-semibold text-[#52525B] hover:opacity-80">{{ $appointmentDetails->email }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-3 lg:p-4 rounded-md lg:rounded-lg shadow-[var(--box-shadow-sm)] bg-white">
                                <p class="text-base xl:text-lg font-bold text-[#3B82F6]">
                                    Chief Complaint / Reason for Visit
                                </p>
                                <p class="text-sm md:text-base font-medium text-[#52525B] mt-1 lg:mt-2">
                                    {{ $appointmentDetails->visit_reason }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm md:text-base font-semibold text-[#52525B]">
                                    General Info
                                </p>
                                <div class="rounded-md lg:rounded-lg px-3 md:px-4 lg:px-5 py-2.5 border border-[#E2E8F0] mt-2">
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            Patient ID
                                        </p>
                                        <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                            #{{ $appointmentDetails->user_id }}
                                        </p>
                                    </div>
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            Age
                                        </p>
                                        <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                            {{ $appointmentDetails->age }}
                                        </p>
                                    </div>
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            Gender
                                        </p>
                                        <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                            {{ $appointmentDetails->gender }}
                                        </p>
                                    </div>
                                    @php
                                        $lastVisit = \App\Models\Appointment::where('user_id', $appointmentDetails->user_id)->where('doctor_id', $appointmentDetails->doctor_id)->where('id', '!=', $appointmentDetails->id)->where('status', '!=', 'canceled')->orderBy('date', 'DESC')->orderBy('time', 'DESC')->first();
                                    @endphp
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            Last Visit
                                        </p>
                                        <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                            @if ($lastVisit)
                                                {{ \Carbon\Carbon::parse($lastVisit->date)->format('F j, Y') }} ({{ ucfirst($lastVisit->attend_type == 'inperson' ? 'In Person' : 'Virtual') }})
                                            @else
                                                N/A
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 lg:p-4 space-y-2 lg:space-y-3 rounded-sm lg:rounded-lg bg-[#F8FAFC]">
                            <div class="flex items-center justify-end flex-wrap gap-2">
                                <img src="{{ asset('assets/icons/admin/history.svg') }}" loading="lazy" alt="history icon" class="max-w-4 lg:max-w-5" />
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Booked on: {{ \Carbon\Carbon::parse($appointmentDetails->created_at)->format('F j, Y, g:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div wire:loading.remove wire:target='viewAppointmentDetails,cancelAppointment,changeStatus,completeAppointment'>
                        <div class="grid grid-cols-2 sm:grid-cols-4 items-center gap-2 p-3 mt-2 border-t border-[#E2E8F0]">

                            <button type="button" wire:click.prevent="cancelAppointment({{ $appointmentDetails->id }})" @if ($appointmentDetails->status == 'canceled' || $appointmentDetails->status == 'completed') disabled @endif class="flex items-center justify-center text-xs md:text-sm font-bold w-full h-9 md:h-10 xl:h-11 rounded transition-colors {{ $appointmentDetails->status == 'canceled' || $appointmentDetails->status == 'completed' ? 'text-[#94A3B8] bg-[#F1F5F9] cursor-not-allowed' : 'text-[#52525B] bg-[#F1F5F9] hover:bg-[#e9eef3] cursor-pointer' }}">
                                {{ $appointmentDetails->status == 'canceled' ? 'Cancelled' : 'Cancel' }}
                            </button>

                            <button type="button" wire:click.prevent="rescheduleAppointment({{ $appointmentDetails->id }})" @if ($appointmentDetails->status == 'canceled' || $appointmentDetails->status == 'completed') disabled @endif class="flex items-center justify-center text-xs md:text-sm font-bold w-full h-9 md:h-10 xl:h-11 rounded transition-colors {{ $appointmentDetails->status == 'canceled' || $appointmentDetails->status == 'completed' ? 'text-[#94A3B8] bg-[#F1F5F9] cursor-not-allowed opacity-50' : 'bg-[#F1F5F9] hover:bg-[#e9eef3] cursor-pointer' }}">
                                Reschedule
                            </button>

                            <button type="button" wire:click.prevent="changeStatus({{ $appointmentDetails->id }})" @if ($appointmentDetails->status == 'approved' || $appointmentDetails->status == 'completed') disabled @endif class="flex items-center justify-center text-xs md:text-sm font-bold w-full h-9 md:h-10 xl:h-11 rounded transition-colors {{ $appointmentDetails->status == 'approved' || $appointmentDetails->status == 'completed' ? 'text-[#94A3B8] bg-[#F1F5F9] cursor-not-allowed' : 'bg-[#16A34A] hover:bg-[#0f913f] cursor-pointer text-white' }}">
                                {{ $appointmentDetails->status == 'approved' ? 'Confirmed' : 'Confirm' }}
                            </button>

                            <button type="button" wire:click.prevent="completeAppointment({{ $appointmentDetails->id }})" @if ($appointmentDetails->status == 'completed' || $appointmentDetails->status == 'canceled' || $appointmentDetails->status == 'pending') disabled @endif class="flex items-center justify-center text-xs md:text-sm font-bold w-full h-9 md:h-10 xl:h-11 rounded transition-colors {{ $appointmentDetails->status == 'completed' || $appointmentDetails->status == 'canceled' || $appointmentDetails->status == 'pending' ? 'text-[#94A3B8] bg-[#F1F5F9] cursor-not-allowed' : 'bg-[#3B82F6] hover:bg-[#2563eb] cursor-pointer text-white' }}">
                                {{ $appointmentDetails->status == 'completed' ? 'Completed' : 'Complete' }}
                            </button>
                        </div>
                    </div>
                    <div wire:loading wire:target='cancelAppointment,changeStatus,completeAppointment' class="grid grid-cols-2 sm:grid-cols-4 items-center gap-2 p-3 mt-2 border-t border-[#E2E8F0]">
                        <div class="h-9 md:h-10 xl:h-11 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="h-9 md:h-10 xl:h-11 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="h-9 md:h-10 xl:h-11 bg-[#E2E8F0] rounded animate-pulse"></div>
                        <div class="h-9 md:h-10 xl:h-11 bg-[#E2E8F0] rounded animate-pulse"></div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Reschedule Appointment Dialog -->
    <dialog wire:ignore.self id="rescheduleDialog" class="modal">
        <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0 20px 55px 20px rgba(0, 0, 0, 0.07)]" style="max-width: 50rem !important;">
            <div class="grid grid-cols-[1fr_auto] items-center gap-2 px-3 md:px-4 xl:px-5 py-1 md:py-2 xl:py-3 bg-[#F1F5F9]">
                <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28] text-start">
                    Reschedule Appointment
                </h3>
                <form method="dialog">
                    <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                        <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                    </button>
                </form>
            </div>
            <div class="p-3 md:p-4 xl:p-5 space-y-3 lg:space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Calendar Section -->
                    <div class="border border-[#E2E8F0] rounded-lg p-3" wire:ignore>
                        <div class="calender_area w-full min-h-[300px]" id="rescheduleCalenderPicker"></div>
                        @error('rescheduleTargetDate')
                            <div class="w-full text-center mt-3" style="color: red;">
                                <small>{{ $message }}</small>
                            </div>
                        @enderror
                    </div>

                    <!-- Time Slots Section -->
                    <div class="border border-[#E2E8F0] rounded-lg p-3">
                        <div class="flex items-center justify-between flex-wrap gap-2 mb-4">
                            <p class="flex text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                {{ $rescheduleSelectedDate ?? 'Select Date' }}
                            </p>
                            <div class="flex items-center flex-wrap gap-0.5 rounded-md md:rounded-lg p-1 bg-[#E2E8F0]">
                                <button type="button" wire:click="rescheduleSetTimeFormat('12h')" class="text-xs md:text-sm font-medium text-[#52525B] py-1 px-2 rounded-lg transition-all hover:bg-gray-300 {{ $rescheduleTimeFormat === '12h' ? 'bg-[#FFF] text-[#011C28] font-bold' : '' }}">
                                    12h
                                </button>
                                <button type="button" wire:click="rescheduleSetTimeFormat('24h')" class="text-xs md:text-sm font-medium text-[#52525B] py-1 px-2 rounded-lg transition-all hover:bg-gray-300 {{ $rescheduleTimeFormat === '24h' ? 'bg-[#FFF] text-[#011C28] font-bold' : '' }}">
                                    24h
                                </button>
                            </div>
                        </div>

                        <div class="space-y-1 lg:space-y-2 max-h-[300px] overflow-auto">
                            @if (!empty($rescheduleSlots))
                                @foreach ($rescheduleSlots as $slot)
                                    @if ($slot['is_booked'])
                                        <button type="button" class="flex items-center justify-center flex-wrap gap-1 rounded border border-[#E2E8F0] px-2 lg:px-3 py-1.5 lg:py-2 w-full transition-colors hover:bg-gray-50 disabled:opacity-40" disabled>
                                            <span data-circle class="size-2.5 lg:size-3.5 rounded-full bg-[#52525B]"></span>
                                            <span class="text-xs md:text-sm font-semibold text-[#011C28]">{{ $rescheduleTimeFormat === '12h' ? $slot['start_time_12h'] : $slot['start_time_24h'] }}</span>
                                        </button>
                                    @else
                                        <button type="button" wire:click.prevent="rescheduleSelectSlot({{ $slot['id'] }})" class="flex items-center justify-center flex-wrap gap-1 rounded px-2 lg:px-3 py-1.5 lg:py-2 w-full transition-colors hover:bg-gray-50 {{ $rescheduleSelectedSlotId == $slot['id'] ? 'border-2 border-[#000000]' : 'border border-[#E2E8F0]' }}">
                                            <span data-circle class="size-2.5 lg:size-3.5 rounded-full bg-[#16A34A]"></span>
                                            <span class="text-xs md:text-sm font-semibold text-[#011C28]">{{ $rescheduleTimeFormat === '12h' ? $slot['start_time_12h'] : $slot['start_time_24h'] }}</span>
                                        </button>
                                    @endif
                                @endforeach
                            @else
                                <button type="button" class="flex items-center justify-center flex-wrap gap-1 rounded border border-[#E2E8F0] px-2 lg:px-3 py-1.5 lg:py-2 w-full transition-colors hover:bg-gray-50 disabled:opacity-40" disabled>
                                    <span data-circle class="size-2.5 lg:size-3.5 rounded-full bg-[#16A34A]"></span>
                                    <span class="text-xs md:text-sm font-semibold text-[#011C28]">No slots available</span>
                                </button>
                            @endif
                        </div>
                        @error('rescheduleSelectedSlotId')
                            <small class="text-sm mt-3 block" style="color: red;">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="modal-action px-3 md:px-4 xl:px-5 py-1 md:py-2 xl:py-3 mt-0 bg-[#F1F5F9]">
                <form method="dialog">
                    <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Cancel</span>
                    </button>
                </form>
                <button type="button" wire:click.prevent="updateDepartmentData" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                    <span class="text-sm font-medium lg:font-bold">
                        {!! loadingStateWithText('updateDepartmentData', 'Save', '#fff') !!}
                    </span>
                </button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>
@push('scripts')
    <script type="text/javascript">
        $(function() {
            var start = moment().subtract(29, "days");
            var end = moment();
            // const maxDate =  moment()

            function cb(start, end) {
                $("#dateRangeFilter span").html(
                    start.format("MMM D, YY") + " - " + end.format("MMM D, YY")
                );
            }

            $("#dateRangeFilter").daterangepicker({
                    startDate: start,
                    endDate: end,
                    // maxDate: maxDate,
                    ranges: {
                        Today: [moment(), moment()],
                        Yesterday: [
                            moment().subtract(1, "days"),
                            moment().subtract(1, "days"),
                        ],
                        "Last 7 Days": [moment().subtract(6, "days"), moment()],
                        "Last 30 Days": [moment().subtract(29, "days"), moment()],
                        "This Month": [
                            moment().startOf("month"),
                            moment().endOf("month"),
                        ],
                        "Last Month": [
                            moment().subtract(1, "month").startOf("month"),
                            moment().subtract(1, "month").endOf("month"),
                        ],
                    },
                },
                cb
            ).on('apply.daterangepicker', function(ev, picker) {
                let startDate = picker.startDate.format("YYYY-MM-DD");
                let endDate = picker.endDate.format("YYYY-MM-DD");
                @this.set('filterDateRange', [startDate, endDate]);
            });

            cb(start, end);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.showDetailsDrawer').on('click', function() {
                var id = $(this).data('id');

                @this.viewAppointmentDetails(id);
                console.log(id);
            });

            $('.sortingValue').on('change', function() {
                var value = $(this).val();
                @this.set('sortingValue', value);
            });
        });
        window.addEventListener('openRescheduleModal', (event) => {
            const dialog = document.getElementById('rescheduleDialog');
            if (dialog) {
                dialog.show();
            }
            const drawer = document.getElementById('myScheduleSidebarDrawer');
            if (drawer) {
                drawer.checked = false;
            }

            // Wait for Livewire to update DOM, then initialize calendar
            // Use multiple attempts to ensure config is available
            let attempts = 0;
            const maxAttempts = 5;

            const tryInit = () => {
                attempts++;
                const pickerElement = document.getElementById("rescheduleCalenderPicker");

                if (!pickerElement) {
                    if (attempts < maxAttempts) {
                        setTimeout(tryInit, 200);
                    }
                    return;
                }

                // Get config from event or use JSON fallback
                let config = null;
                if (event.detail && event.detail.config && Object.keys(event.detail.config).length > 0) {
                    config = event.detail.config;
                } else {
                    // Use the JSON config that's already in the template
                    config = @json($rescheduleDatePickerConfig ?? []);
                }

                if (config && Object.keys(config).length > 0) {
                    initRescheduleDatepicker(true, config);
                } else if (attempts < maxAttempts) {
                    // Retry if config not ready yet
                    setTimeout(tryInit, 200);
                } else {
                    console.warn('Could not initialize reschedule datepicker: config not available');
                }
            };

            // Start initialization attempts
            setTimeout(tryInit, 300);
        });

        window.addEventListener('closeRescheduleModal', event => {
            const dialog = document.getElementById('rescheduleDialog');
            if (dialog) {
                dialog.close();
            }
        });

        const initRescheduleDatepicker = (forceReinit = false, freshConfig = null) => {
            const pickerElement = document.getElementById("rescheduleCalenderPicker");

            if (!pickerElement) {
                console.warn('Reschedule calendar picker element not found');
                return;
            }

            // Wait for CustomDatePicker to be available
            if (typeof CustomDatePicker === "undefined") {
                console.warn('CustomDatePicker is not defined, waiting...');
                // Retry after a short delay
                setTimeout(() => {
                    if (typeof CustomDatePicker !== "undefined") {
                        initRescheduleDatepicker(forceReinit, freshConfig);
                    } else {
                        console.error('CustomDatePicker still not available after retry');
                    }
                }, 200);
                return;
            }

            // Destroy existing datepicker if it exists
            if (window.rescheduleDatePicker) {
                try {
                    window.rescheduleDatePicker.destroy();
                } catch (e) {
                    console.warn('Error destroying reschedule datepicker:', e);
                }
                window.rescheduleDatePicker = null;
            }

            // Clear the element
            pickerElement.innerHTML = '';
            pickerElement.dataset.initialized = "0";

            // Use fresh config if provided, otherwise use static config
            const serverConfig = freshConfig || @json($rescheduleDatePickerConfig ?? []);

            if (!serverConfig || Object.keys(serverConfig).length === 0) {
                console.warn('No date picker config available');
                return;
            }

            const initialSelectableDate = serverConfig.initialSelectableDate;

            const datepickerConfig = {
                ...serverConfig,
                prevIconPath: "{{ asset('assets/icons/admin/chevron-left-solid.svg') }}",
                nextIconPath: "{{ asset('assets/icons/admin/chevron-right-solid.svg') }}",
                onDateSelect: function(eventData) {
                    var date = eventData.date;
                    @this.rescheduleGetSlots(date);
                },
            };

            try {
                pickerElement.dataset.initialized = "1";
                window.rescheduleDatePicker = new CustomDatePicker("#rescheduleCalenderPicker", datepickerConfig);

                if (initialSelectableDate) {
                    setTimeout(() => {
                        if (window.rescheduleDatePicker) {
                            window.rescheduleDatePicker.setSelectedDate(initialSelectableDate);
                            @this.rescheduleGetSlots(initialSelectableDate);
                        }
                    }, 100);
                }
            } catch (e) {
                console.error('Error initializing reschedule datepicker:', e);
            }
        };

        // Listen for Livewire updates to reinitialize if needed
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', ({
                el,
                component
            }) => {
                if (el.querySelector('#rescheduleCalenderPicker')) {
                    const dialog = document.getElementById('rescheduleDialog');
                    if (dialog && dialog.open) {
                        setTimeout(() => {
                            const config = @json($rescheduleDatePickerConfig ?? []);
                            if (config && Object.keys(config).length > 0) {
                                initRescheduleDatepicker(true, config);
                            }
                        }, 200);
                    }
                }
            });
        });
    </script>
@endpush
