<div>
    @php
        $doctorId = $doctorInfo->id ?? null;
        $ratingStats = $doctorId ? \App\Models\Review::selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')->where('doctor_id', $doctorId)->where('status', 1)->first() : null;

        $averageRating = $ratingStats->avg_rating ?? 0;
        $roundedRating = round($averageRating * 2) / 2;
        $fullStars = (int) floor($roundedRating);
        $hasHalfStar = $roundedRating - $fullStars === 0.5;
        $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);
        $totalReviews = $ratingStats->total_reviews ?? 0;
    @endphp
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-[0.4fr_1fr] items-start gap-x-2 gap-y-4 rounded-lg lg:rounded-xl xl:rounded-2xl shadow-[var(--box-shadow-md)] bg-white">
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
                </div>
                <div>
                    <p class="text-sm md:text-base font-semibold text-[#011C28s]">
                        Attend Appointment
                    </p>
                    <div class="space-y-2 mt-3">
                        <div role="button" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 rounded-md lg:rounded-xl border border-[#E2E8F0] px-3 py-2 lg:p-3 cursor-pointer transition-colors hover:bg-gray-50 [&.completed]:border-[#22C55E] {{ $attendType == 'virtual' ? 'completed' : '' }}">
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
                        <div role="button" class="grid grid-cols-[auto_1fr_auto] items-center gap-2 rounded-md lg:rounded-xl border border-[#E2E8F0] px-3 py-2 lg:p-3 cursor-pointer transition-colors hover:bg-gray-50 [&.completed]:border-[#22C55E] {{ $attendType == 'inperson' ? 'completed' : '' }}">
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
                    </div>
                </div>
                <div>
                    <p class="text-sm md:text-base font-semibold text-[#011C28s]">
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
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                {{ $timezone }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Time Zone
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="hourglass icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                {{ $date }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                {{ Carbon\Carbon::parse($slotInfo->slot_start_time)->format('H:i A') }} - {{ Carbon\Carbon::parse($slotInfo->slot_end_time)->format('H:i A') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <form wire:submit.prevent="submitPersonalInfo" class="px-3 py-4 md:p-5 lg:p-6 xl:p-8 max-md:border-t max-md:border-gray-200">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                        Patient Info
                    </p>

                    {{-- <div class="flex items-center flex-wrap gap-2">
                        <p class="text-sm md:text-base font-semibold text-[#011C28]">
                            For Others
                        </p>
                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                    </div> --}}
                </div>
                <div class="mt-6 lg:mt-8 space-y-4 md:space-y-5 xl:space-y-6">
                    <div class="grid sm:grid-cols-2 lg:grid-cols-4 items-center gap-y-4 md:gap-y-5 xl:gap-y-6 gap-x-2">
                        <div class="flex flex-col gap-1 md:gap-2 col-span-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Patient Name*</label>
                            <input type="text" wire:model.blur="patientName" placeholder="Enter patient name" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                            @error('patientName')
                                <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Age (years)</label>
                            <input type="number" wire:model.blur="age" placeholder="Enter age" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                            @error('age')
                                <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Gender</label>
                            <select wire:model.live="gender" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2 py-2">
                                <option value="">Select Gender</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            @error('gender')
                                <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-2 items-center gap-y-4 md:gap-y-5 xl:gap-y-6 gap-x-2">
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Email*</label>
                            <input type="email" wire:model.blur="email" placeholder="Enter email" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                            @error('email')
                                <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Phone No.</label>
                            <input type="number" wire:model.blur="phone" placeholder="Enter phone no" class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                            @error('phone')
                                <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Reason for visit</label>
                        <textarea name="" id="" data-gramm="false" wire:model.blur="reason" rows="4" placeholder="Write here" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2"></textarea>
                        @error('reason')
                            <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="flex items-center justify-end gap-2 mt-8 md:mt-10 xl:mt-[50px]">
                    <button type="button" wire:loading.attr='disabled' wire:target='submitPersonalInfo' class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 min-w-16 md:min-w-[104px] h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-black border border-[#E2E8F0] hover:bg-[#E2E8F0] disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Back</span>
                    </button>
                    <button type="submit" wire:loading.attr='disabled' wire:target='submitPersonalInfo' class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Book Appointment</span>
                        <i data-lucide="chevron-right" class="text-white max-w-4 lg:max-w-5"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
