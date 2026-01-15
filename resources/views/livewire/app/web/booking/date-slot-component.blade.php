@push('styles')
    <style>
        #calenderPicker .datepicker-day.disabled.selected,
        #calenderPicker .datepicker-day.disabled.today {
            background-color: transparent !important;
            color: #D63A5A !important;
        }
    </style>
@endpush

@php
    $doctorId = $doctorInfo->id ?? null;
    $ratingStats = $doctorId ? \App\Models\Review::selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')->where('doctor_id', $doctorId)->where('status', 1)->first() : null;

    $averageRating = $ratingStats->avg_rating ?? 0;
    $roundedRating = round($averageRating * 2) / 2;
    $fullStars = (int) floor($roundedRating);
    $hasHalfStar = $roundedRating - $fullStars === 0.5;
    $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
    $totalReviews = $ratingStats->total_reviews ?? 0;

    // Get all available timezones with GMT offset
    $allTimezones = \DateTimeZone::listIdentifiers(\DateTimeZone::ALL);
    $timezonesList = [];
    foreach ($allTimezones as $tz) {
        try {
            $tzObj = new \DateTimeZone($tz);
            $now = new \DateTime('now', $tzObj);
            $offset = $tzObj->getOffset($now);
            $hours = intval($offset / 3600);
            $minutes = abs(($offset % 3600) / 60);
            $sign = $hours >= 0 ? '+' : '-';
            $hours = abs($hours);
            $gmtOffset = sprintf('GMT %s%d:%02d', $sign, $hours, $minutes);
            $timezonesList[] = [
                'value' => $tz,
                'display' => $tz . ' ' . $gmtOffset,
            ];
        } catch (\Exception $e) {
            // Skip invalid timezones
        }
    }
    usort($timezonesList, function ($a, $b) {
        return strcmp($a['value'], $b['value']);
    });
    $selectedTimezone = $scheduleInfo->timezone ?? config('app.timezone', 'UTC');
    // $selectedTimezoneDisplay = $selectedTimezone;
    try {
        $tzObj = new \DateTimeZone($selectedTimezone);
        $now = new \DateTime('now', $tzObj);
        $offset = $tzObj->getOffset($now);
        $hours = intval($offset / 3600);
        $minutes = abs(($offset % 3600) / 60);
        $sign = $hours >= 0 ? '+' : '-';
        $hours = abs($hours);
        $gmtOffset = sprintf('GMT %s%d:%02d', $sign, $hours, $minutes);
        // $selectedTimezoneDisplay = $selectedTimezone . ' ' . $gmtOffset;
    } catch (\Exception $e) {
        // Keep default value
    }
@endphp

<div>
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[0.8fr_1fr_0.8fr] items-start gap-x-2 gap-y-4 rounded-lg lg:rounded-xl xl:rounded-2xl shadow-[var(--box-shadow-md)] bg-white">
            <div class="px-3 py-4 md:p-5 lg:p-6 xl:p-8 space-y-4 md:space-y-5 xl:space-y-6 sm:border-r sm:border-[#E2E8F0]">
                <div class="grid grid-cols-[auto_1fr_auto] items-start gap-2 md:gap-3">
                    <div class="flex items-center justify-center size-10 md:size-14 xl:size-[72px] rounded-full bg-gray-200 overflow-hidden">
                        <!-- <span class="text-sm font-semibold">JD</span> -->
                        <img src="{{ asset($doctorInfo ? $doctorInfo->avatar : 'custom-assets/images/place-holder.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            {{ $doctorInfo ? $doctorInfo->full_name ?? 'N/A' : 'N/A' }}
                        </p>
                        <div class="mt-0.5">
                            <div class="flex items-center flex-wrap mt-1">
                                {{-- <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" /> --}}
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $doctorInfo ? $doctorInfo->specialization ?? 'N/A' : 'N/A' }}</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1 mt-1">
                                @for ($i = 0; $i < $fullStars; $i++)
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star"
                                        class="max-w-3 md:max-w-4" />
                                @endfor

                                @if ($hasHalfStar)
                                    <img src="{{ asset('assets/icons/admin/star_half.svg') }}" loading="lazy" alt="half star"
                                        class="max-w-3 md:max-w-4" />
                                @endif

                                @for ($i = 0; $i < $emptyStars; $i++)
                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <mask id="mask0_21698_21725" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="20" height="21">
                                            <rect y="0.638672" width="20" height="20" fill="#D9D9D9" />
                                        </mask>
                                        <g mask="url(#mask0_21698_21725)">
                                            <path
                                                d="M9.99985 15.0339L6.54152 17.1172C6.38874 17.2144 6.22902 17.2561 6.06235 17.2422C5.89568 17.2283 5.74985 17.1727 5.62485 17.0755C5.49985 16.9783 5.40263 16.8568 5.33318 16.7109C5.26374 16.5651 5.24985 16.4019 5.29152 16.2214L6.20818 12.2839L3.14568 9.63802C3.00679 9.51302 2.91999 9.37066 2.88527 9.21094C2.85054 9.05121 2.86096 8.89496 2.91652 8.74219C2.97207 8.58941 3.05541 8.46441 3.16652 8.36719C3.27763 8.26997 3.43041 8.20747 3.62485 8.17969L7.66652 7.82552L9.22902 4.11719C9.29846 3.95052 9.4061 3.82552 9.55193 3.74219C9.69777 3.65885 9.84707 3.61719 9.99985 3.61719C10.1526 3.61719 10.3019 3.65885 10.4478 3.74219C10.5936 3.82552 10.7012 3.95052 10.7707 4.11719L12.3332 7.82552L16.3748 8.17969C16.5693 8.20747 16.7221 8.26997 16.8332 8.36719C16.9443 8.46441 17.0276 8.58941 17.0832 8.74219C17.1387 8.89496 17.1492 9.05121 17.1144 9.21094C17.0797 9.37066 16.9929 9.51302 16.854 9.63802L13.7915 12.2839L14.7082 16.2214C14.7499 16.4019 14.736 16.5651 14.6665 16.7109C14.5971 16.8568 14.4998 16.9783 14.3748 17.0755C14.2498 17.1727 14.104 17.2283 13.9374 17.2422C13.7707 17.2561 13.611 17.2144 13.4582 17.1172L9.99985 15.0339Z"
                                                fill="#D9D9D9" />
                                        </g>
                                    </svg>
                                @endfor
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    {{ number_format($averageRating, 1) }} ({{ $totalReviews }})
                                </span>
                            </div>
                        </div>
                    </div>
                    @if ($type == 'c')
                        <div>
                            <button class="flex items-center justify-center rounded-full size-9 lg:size-10 transition-colors bg-[#E2E8F0] hover:bg-[#d8dde4]" popovertarget="appointment-doctor-1" style="anchor-name: --appointment-doctor-1">
                                <span wire:ignore><i data-lucide="chevron-down"></i></span>
                            </button>
                            <div class="dropdown dropdown-end menu w-60 rounded-box bg-base-100 shadow-sm mt-1" popover id="appointment-doctor-1" style="position-anchor: --appointment-doctor-1">
                                <div class="relative">
                                    <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 left-2" />

                                    <input name="search" type="search" id="doctor-search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-9 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-3" />
                                </div>
                                <div class="max-h-60 space-y-1 mt-4 overflow-auto" id="doctor-list">
                                    @foreach ($cDoctors as $doctor)
                                        @php
                                            $firstName = explode(' ', $doctor->full_name ?? 'Doctor')[0];
                                            $lastName = explode(' ', $doctor->full_name ?? 'Doctor')[1] ?? '';
                                            $initials = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                                            $avatar = $doctor->avatar ?? null;
                                        @endphp
                                        <button
                                            type="button"
                                            wire:click.prevent="selectDoctor({{ $doctor->id }})"
                                            onclick="document.getElementById('appointment-doctor-1').hidePopover()"
                                            class="doctor-item grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200 {{ $doctor->id === $doctorInfo->id ? 'bg-gray-200' : '' }}">
                                            <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                                @if ($avatar)
                                                    <img src="{{ asset($avatar) }}" loading="lazy" alt="doctor image" class="w-full h-6 object-top" />
                                                @else
                                                    <span class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6">{{ $initials }}</span>
                                                @endif
                                            </div>
                                            <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">{{ $doctor->full_name ?? 'Doctor' }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                @if ($patientInfo)
                    <div class="border-t border-[#E2E8F0] pt-4 md:pt-5 xl:pt-6">
                        <p class="text-sm md:text-base font-semibold text-[#011C28] mb-3">
                            Patient Information
                        </p>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                            <div class="flex items-center justify-center size-10 md:size-14 xl:size-[72px] rounded-full bg-gray-200 overflow-hidden">
                                @if ($patientInfo->avatar)
                                    <img src="{{ asset($patientInfo->avatar) }}" loading="lazy" alt="patient image" class="size-full object-cover" />
                                @else
                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="patient image" class="size-full object-top" />
                                @endif
                            </div>
                            <div>
                                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                    {{ $patientInfo->full_name ?? 'N/A' }}
                                </p>
                                <div class="mt-0.5 space-y-1">
                                    @if ($patientInfo->email)
                                        <div class="flex items-center flex-wrap gap-1">
                                            <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail icon" class="max-w-3 md:max-w-4" />
                                            <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $patientInfo->email }}</span>
                                        </div>
                                    @endif
                                    @if ($patientInfo->phone)
                                        <div class="flex items-center flex-wrap gap-1">
                                            <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call icon" class="max-w-3 md:max-w-4" />
                                            <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $patientInfo->phone }}</span>
                                        </div>
                                    @endif
                                    @if ($patientInfo->date_of_birth)
                                        <div class="flex items-center flex-wrap gap-1">
                                            <img src="{{ asset('assets/icons/doctor/cake.svg') }}" loading="lazy" alt="cake icon" class="max-w-3 md:max-w-4" />
                                            <span class="text-xs md:text-sm font-medium text-[#52525B]">
                                                {{ \Carbon\Carbon::parse($patientInfo->date_of_birth)->format('d M, Y') }}
                                                (Age {{ \Carbon\Carbon::parse($patientInfo->date_of_birth)->age }} years)
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div>
                    <p class="text-sm md:text-base font-semibold text-[#011C28]">
                        Attend Appointment
                        <svg xmlns="http://www.w3.org/2000/svg" wire:loading wire:target="setAttendType" wire:key="setAttendType" width="20" height="20" style="margin-top: -1px; margin-left: 0px;" viewBox="0 0 50 50" aria-label="Loading">
                            <style>
                                .fa-like {
                                    color: ' . $color . ';
                                    display: inline-block;
                                }

                                .ring {
                                    fill: none;
                                    stroke: currentColor;
                                    opacity: .2;
                                    stroke-width: 3;
                                }

                                .notch {
                                    fill: none;
                                    stroke: currentColor;
                                    stroke-width: 3;
                                    stroke-linecap: round;
                                    stroke-dasharray: 36 188;
                                    transform-origin: 25px 25px;
                                    animation: spin 1s linear infinite;
                                }

                                @keyframes spin {
                                    to {
                                        transform: rotate(360deg);
                                    }
                                }
                            </style>

                            <g class="fa-like">
                                <circle class="ring" cx="25" cy="25" r="13" />
                                <circle class="notch" cx="25" cy="25" r="13" />
                            </g>
                        </svg>
                    </p>
                    <div class="space-y-2 mt-3">
                        @if ($scheduleInfo->virtual)
                            <div role="button" wire:click="setAttendType('virtual')" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 rounded-md lg:rounded-xl border border-[#E2E8F0] px-3 py-2 lg:p-3 cursor-pointer transition-colors hover:bg-gray-50 [&.completed]:border-[#22C55E] {{ $attendType == 'virtual' ? 'completed' : '' }}">
                                <div class="flex items-center justify-center rounded-full size-9 lg:size-10 bg-[#E2E8F0]">
                                    <img src="{{ asset('assets/icons/admin/videocam-gray.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                        Virtual
                                    </p>
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                        Fee <span class="ml-2">${{ $scheduleInfo->virtual_charge }}</span>
                                    </p>
                                </div>
                                <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                                    <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                                </div>
                            </div>
                        @endif
                        @if ($scheduleInfo->in_person)
                            <div role="button" wire:click="setAttendType('inperson')" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 rounded-md lg:rounded-xl border border-[#E2E8F0] px-3 py-2 lg:p-3 cursor-pointer transition-colors hover:bg-gray-50 [&.completed]:border-[#22C55E] {{ $attendType == 'inperson' ? 'completed' : '' }}">
                                <div class="flex items-center justify-center rounded-full size-9 lg:size-10 bg-[#E2E8F0]">
                                    <img src="{{ asset('assets/icons/admin/home_health_gray.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                        In-Person
                                    </p>
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                        Fee <span class="ml-2">${{ $scheduleInfo->in_person_charge }}</span>
                                    </p>
                                </div>
                                <div class="flex items-center justify-center rounded-full border border-[#E2E8F0] size-5 lg:size-[26px] [.completed_&]:bg-[#16A34A]">
                                    <img src="{{ asset('assets/icons/admin/check_small_white.svg') }}" loading="lazy" alt="check icon" class="max-w-5 hidden [.completed_&]:block" />
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div>
                    <p class="text-sm md:text-base font-semibold text-[#011C28]">
                        More Info
                    </p>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/hourglass.svg') }}" loading="lazy" alt="hourglass icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                Slot Duration
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                {{ $scheduleInfo->duration }} Minutes
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr_auto] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/language.svg') }}" loading="lazy" alt="language icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] truncate">
                                {{ $selectedTimezoneDisplay }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Time Zone
                            </p>
                        </div>
                        <div>
                            <button class="flex items-center justify-center rounded-full size-9 lg:size-10 transition-colors bg-[#E2E8F0] hover:bg-[#d8dde4]" popovertarget="appointment-timezone-1" style="anchor-name: --appointment-timezone-1">
                                <span wire:ignore><i data-lucide="chevron-down"></i></span>
                            </button>
                            <div class="dropdown dropdown-top dropdown-end menu w-60 rounded-box bg-base-100 shadow-sm mt-1" popover id="appointment-timezone-1" style="position-anchor: --appointment-timezone-1; width: 315px;">
                                <div class="relative">
                                    <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 left-2" />

                                    <input name="search" type="search" id="timezone-search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-9 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-3" />
                                </div>
                                <div class="max-h-60 space-y-1 mt-4 overflow-auto" id="timezone-list">
                                    @foreach ($timezonesList as $tz)
                                        <button
                                            type="button"
                                            wire:click.prevent="setTimezone('{{ $tz['value'] }}')"
                                            onclick="document.getElementById('appointment-timezone-1').hidePopover()"
                                            class="timezone-item px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200 {{ $tz['value'] === $selectedTimezone ? 'bg-gray-200' : '' }}">
                                            <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">{{ $tz['display'] }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sm:border-r sm:border-[#E2E8F0] h-full">
                <div class="calender_area max-w-[320px] w-full mx-auto md:mt-8 xl:mt-10" id="calenderPicker" wire:ignore></div>
                @error('targetDate')
                    <div class="w-full text-center mt-3" style="color: red;">
                        <small>{{ $message }}</small>
                    </div>
                @enderror
            </div>

            <div class="px-3 py-4 md:p-5 lg:p-6 xl:p-8 sm:max-lg:border-r sm:max-lg:border-[#E2E8F0]">
                <div class="flex items-center justify-between flex-wrap gap-2">
                    <p class="flex text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                        {{ $selectedDate }}
                        <svg xmlns="http://www.w3.org/2000/svg" wire:loading wire:target="getSlots,setTimeFormat,selectSlot" wire:key="getSlots,setTimeFormat,selectSlot" width="24" height="24" style="margin-top: -1px; margin-left: 0px;" viewBox="0 0 50 50" aria-label="Loading">
                            <style>
                                .fa-like {
                                    color: ' . $color . ';
                                    display: inline-block;
                                }

                                .ring {
                                    fill: none;
                                    stroke: currentColor;
                                    opacity: .2;
                                    stroke-width: 3;
                                }

                                .notch {
                                    fill: none;
                                    stroke: currentColor;
                                    stroke-width: 3;
                                    stroke-linecap: round;
                                    stroke-dasharray: 36 188;
                                    transform-origin: 25px 25px;
                                    animation: spin 1s linear infinite;
                                }

                                @keyframes spin {
                                    to {
                                        transform: rotate(360deg);
                                    }
                                }
                            </style>

                            <g class="fa-like">
                                <circle class="ring" cx="25" cy="25" r="13" />
                                <circle class="notch" cx="25" cy="25" r="13" />
                            </g>
                        </svg>
                    </p>
                    <div class="flex items-center flex-wrap gap-0.5 rounded-md md:rounded-lg p-1 bg-[#E2E8F0]">
                        <button type="button" wire:click="setTimeFormat('12h')" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none {{ $timeFormat === '12h' ? 'active' : '' }}">
                            12h
                        </button>
                        <button type="button" wire:click="setTimeFormat('24h')" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none {{ $timeFormat === '24h' ? 'active' : '' }}">
                            24h
                        </button>
                    </div>
                </div>

                <div class="mt-4">
                    <div class="active space-y-1 lg:space-y-2 max-h-[400px] overflow-auto">
                        @if ($slots)
                            @foreach ($slots as $slot)
                                @if ($slot['is_booked'])
                                    <button type="button" class="flex items-center justify-center flex-wrap gap-1 rounded border border-[#E2E8F0] px-2 lg:px-3 py-1.5 lg:py-2 w-full transition-colors hover:bg-gray-50 disabled:opacity-40 disabled:*:data-circle:bg-[#52525B]" disabled>
                                        <span data-circle class="size-2.5 lg:size-3.5 rounded-full bg-[#16A34A]"></span>
                                        <span class="text-sm font-semibold text-[#011C28]">{{ $timeFormat === '12h' ? $slot['start_time_12h'] : $slot['start_time_24h'] }}</span>
                                    </button>
                                @else
                                    <button type="button" wire:click.prevent="selectSlot({{ $slot['id'] }})" class="flex items-center justify-center flex-wrap gap-1 rounded px-2 lg:px-3 py-1.5 lg:py-2 w-full transition-colors hover:bg-gray-50 disabled:opacity-40 disabled:*:data-circle:bg-[#52525B] {{ $selectedSlotId == $slot['id'] ? 'border border-[#000000]' : 'border border-[#E2E8F0]' }}">
                                        <span data-circle class="size-2.5 lg:size-3.5 rounded-full bg-[#16A34A]"></span>
                                        <span class="text-sm font-semibold text-[#011C28]">{{ $timeFormat === '12h' ? $slot['start_time_12h'] : $slot['start_time_24h'] }}</span>
                                    </button>
                                @endif
                            @endforeach
                        @else
                            <button type="button" class="flex items-center justify-center flex-wrap gap-1 rounded border border-[#E2E8F0] px-2 lg:px-3 py-1.5 lg:py-2 w-full transition-colors hover:bg-gray-50 disabled:opacity-40 disabled:*:data-circle:bg-[#52525B]" disabled>
                                <span data-circle class="size-2.5 lg:size-3.5 rounded-full bg-[#16A34A]"></span>
                                <span class="text-sm font-semibold text-[#011C28]">No slots available</span>
                            </button>
                        @endif
                    </div>
                    @error('selectedSlotId')
                        <small class="text-sm mt-3" style="color: red;">
                            {{ $message }}
                        </small>
                    @enderror
                </div>
                <div class="w-100 mt-10 mb-0 flex justify-end">
                    <button type="submit" wire:click.prevent="submitScheduleSelection" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Next</span>
                        <i data-lucide="chevron-right" class="text-white max-w-4 lg:max-w-5"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.skipDefaultDatepickerInit = true;

        const initDynamicDatepicker = (forceReinit = false, freshConfig = null) => {
            const pickerElement = document.getElementById("calenderPicker");

            if (!pickerElement || typeof CustomDatePicker === "undefined") {
                return;
            }

            // Destroy existing datepicker if it exists
            if (window.bookingDatePicker && forceReinit) {
                try {
                    window.bookingDatePicker.destroy();
                } catch (e) {
                    console.warn('Error destroying datepicker:', e);
                }
                window.bookingDatePicker = null;
                pickerElement.dataset.initialized = "0";
            }

            if (pickerElement.dataset.initialized === "1" && !forceReinit) {
                return;
            }

            // Use fresh config if provided (when doctor changes), otherwise use static config
            const serverConfig = freshConfig || @json($datePickerConfig);
            const initialSelectableDate = serverConfig.initialSelectableDate;

            const datepickerConfig = {
                ...serverConfig,
                prevIconPath: "{{ asset('assets/icons/admin/chevron-left-solid.svg') }}",
                nextIconPath: "{{ asset('assets/icons/admin/chevron-right-solid.svg') }}",
                onDateSelect: function(eventData) {
                    var date = eventData.date;
                    @this.getSlots(date);
                },
            };

            pickerElement.dataset.initialized = "1";
            window.bookingDatePicker = new CustomDatePicker("#calenderPicker", datepickerConfig);

            if (initialSelectableDate) {
                window.bookingDatePicker.setSelectedDate(initialSelectableDate);
                @this.getSlots(initialSelectableDate);
            }
        };

        document.addEventListener("DOMContentLoaded", () => initDynamicDatepicker());
        document.addEventListener("livewire:navigated", () => initDynamicDatepicker());

        // Also listen via window event (fallback)
        window.addEventListener('doctor-changed', (event) => {
            setTimeout(() => {
                const config = event.detail?.config || event.detail;
                if (config && typeof config === 'object') {
                    initDynamicDatepicker(true, config);
                    console.log(config);

                } else {
                    initDynamicDatepicker(true);
                }
            }, 150);
        });

        // Timezone search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('timezone-search');
            if (!searchInput) return;

            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase().trim();
                const timezoneItems = document.querySelectorAll('.timezone-item');

                timezoneItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm) || !searchTerm) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });

        // Doctor search functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('doctor-search');
            if (!searchInput) return;

            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase().trim();
                const doctorItems = document.querySelectorAll('.doctor-item');

                doctorItems.forEach(item => {
                    const text = item.textContent.toLowerCase();
                    if (text.includes(searchTerm) || !searchTerm) {
                        item.style.display = '';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endpush
