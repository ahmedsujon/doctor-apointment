<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('patient.patientAppointments') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <div class="flex items-center flex-wrap gap-2">
                            <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                                Appointment Details
                            </h3>

                            @php
                                // Professional color palette (using Tailwind: blue, green, amber, red, slate)
                                $statusStyles = [
                                    'pending' => 'text-amber-700 bg-amber-50 border-amber-200',
                                    'approved' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                                    'canceled' => 'text-red-700 bg-red-50 border-red-200',
                                    'completed' => 'text-blue-700 bg-blue-50 border-blue-200',
                                ];
                                $status = strtolower($appointment->status);
                            @endphp
                            <div class="flex items-center gap-1 rounded-full border px-3 py-1 {{ $statusStyles[$status] ?? 'text-slate-600 bg-slate-100 border-slate-300' }}">
                                <span class="text-xs font-semibold tracking-wide">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('patient.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('patient.patientAppointments') }}">Appointment</a>
                                </li>
                                <li class="text-[#52525B]">Details</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-2">
                    <button type="button" class="flex items-center justify-center flex-wrap gap-1 p-2 rounded-md md:rounded-lg w-9 lg:w-11 h-9 lg:h-11 transition-colors bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400">
                        <img src="{{ asset('assets/icons/admin/download-white.svg') }}" loading="lazy" alt="download icon" class="max-w-5 lg:max-w-6" />
                    </button>
                </div>
            </div>
            <div class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[72px] space-y-4 md:space-y-5 lg:space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-[auto_auto_1fr] items-center gap-3 xl:gap-x-8 rounded-md md:rounded-lg bg-white py-3 px-2 lg:p-5 xl:p-6">
                    <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                        <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                {{ \Carbon\Carbon::parse($appointment->date)->format('d F Y (D)') }}
                            </p>
                            <p class="text-xs lg:text-sm text-[#52525B]">
                                {{ $appointment->schedule_slot }}
                            </p>
                        </div>
                    </div>
                    @if ($appointment->attend_type == 'inperson')
                        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="vdieo cam icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                    In-Person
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
                                    Virtual
                                </p>
                                <div class="flex items-center flex-wrap gap-2">
                                    <p class="text-xs lg:text-sm text-[#52525B]">Type</p>
                                </div>
                            </div>
                        </div>
                    @endif
                    @php
                        $targetTime = \Carbon\Carbon::parse($appointment->date)->format('Y-m-d H:i:s');
                        $schedule = App\Models\Schedule::where('id', $appointment->schedule_id)->first();
                    @endphp
                    @if ($schedule)
                        @if ($appointment->attend_type == 'inperson')
                            <div class="flex items-center max-md:justify-center md:justify-end flex-wrap gap-3 sm:max-md:col-span-2">
                                <!-- Live Countdown -->
                                <div id="countdown-{{ $appointment->id }}" class="flex items-center gap-1 text-sm lg:text-base font-semibold lg:font-bold text-[#374151]">
                                    <span class="text-[#6B7280]">Loading...</span>
                                </div>

                                <!-- Location Button -->
                                <a href="{{ $schedule->in_person_address }}" type="button" class="flex items-center gap-1 text-xs md:text-sm font-bold text-white rounded px-2 lg:px-3 py-1.5 lg:py-2 h-9 md:h-10 lg:h-11 transition-colors bg-[#16A34A] hover:bg-[#17b652] disabled:text-[#94A3B8] disabled:bg-[#4c95b233]">
                                    <img src="{{ asset('assets/icons/patient/location_on.svg') }}" loading="lazy" alt="location icon" class="max-w-5 lg:max-w-6" />
                                    Location
                                </a>
                            </div>
                        @else
                            <div class="flex items-center max-md:justify-center md:justify-end flex-wrap gap-3 sm:max-md:col-span-2">
                                <a href="{{ $schedule->virtual_address }}" type="button" class="flex items-center gap-1 text-xs md:text-sm font-bold text-white rounded px-2 lg:px-3 py-1.5 lg:py-2 h-9 md:h-10 lg:h-11 transition-colors bg-[#EF4444] hover:bg-[#df4343] disabled:text-[#94A3B8] disabled:bg-[#4c95b233]">
                                    <img src="{{ asset('assets/icons/admin/videocam-white.svg') }}" loading="lazy" alt="video cam icon" class="max-w-5 lg:max-w-6" />
                                    Join Call
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="flex items-center max-md:justify-center md:justify-end flex-wrap gap-3 sm:max-md:col-span-2">
                            <p class="text-sm md:text-base font-semibold text-[#52525B]" style="font-size: 14px; font-style: italic;">
                                Schedule not found
                            </p>
                        </div>
                    @endif
                </div>
                <div class="rounded-md md:rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] py-3 px-2 lg:p-5 xl:p-6 space-y-3 lg:space-y-5 xl:space-y-6">
                    <div class="relative grid sm:grid-cols-[1fr_1fr_auto] items-center gap-4 pb-2 md:pb-4 lg:pb-5 xl:pb-6 border-b border-[#E2E8F0]">
                        <div>
                            <p class="inline-flex rounded-md md:rounded-lg px-1 lg:px-2 py-0.5 lg:py-1 text-sm md:text-base font-semibold text-[#011C28] bg-[#FFEDD5]">
                                ID#APT-{{ $appointment->created_at->format('Ymd') }}{{ str_pad($appointment->id, 4, '0', STR_PAD_LEFT) }}
                            </p>
                            <div class="flex items-center flex-wrap gap-2 mt-1">
                                <img src="{{ asset('assets/icons/admin/history.svg') }}" loading="lazy" alt="history icon" class="max-w-4 lg:max-w-5" />
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Booked on: {{ $appointment->created_at->format('d F Y, h:i A') }}
                                </p>
                            </div>
                        </div>
                        {{-- <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 border border-[#E2E8F0]">
                                <img src="{{ asset('assets/icons/admin/paid-circle-black.svg') }}" loading="lazy" alt="vdieo cam icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm lg:text-base font-semibold lg:font-bold text-[#011C28]">
                                    $120
                                </p>
                                <div class="flex items-center flex-wrap gap-2">
                                    <p class="text-xs lg:text-sm text-[#52525B]">Fee (Paid)</p>
                                </div>
                            </div>
                        </div> --}}
                        {{-- <button type="button" class="flex items-center justify-center gap-1 max-sm:absolute max-sm:-top-1 max-sm:-right-1 text-xs md:text-sm font-bold text-[#52525B] rounded px-2 lg:px-3 py-1.5 lg:py-2 w-16 md:w-20 lg:w-[116px] h-9 md:h-10 lg:h-11 transition-colors bg-[#E2E8F0] hover:bg-[#d1d7e0] disabled:text-[#94A3B8] disabled:bg-[#4c95b233]">
                            Invoice
                        </button> --}}
                    </div>
                    <div class="relative grid sm:grid-cols-[0.5fr_1fr_auto] items-start gap-4 pb-2 md:pb-4 lg:pb-5 xl:pb-6 border-b border-[#E2E8F0]">
                        <p class="text-sm md:text-base font-bold text-[#011C28]">
                            Doctor Information
                        </p>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                            <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                <!-- <span class="text-sm font-semibold">JD</span> -->
                                <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                            </div>
                            <div>
                                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                    {{ getUserByID($appointment->doctor_id)->full_name }}
                                </p>
                                <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                    <div class="flex items-center flex-wrap gap-1">
                                        <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                        <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ getUserByID($appointment->doctor_id)->specialization }}</span>
                                    </div>
                                    <div class="flex items-center flex-wrap gap-1">
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-4 md:max-w-5" />
                                        <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="window.location.href='{{ route('patient.doctorsDetails', ['id' => $appointment->doctor_id]) }}'" class="flex items-center justify-center gap-1 max-sm:absolute max-sm:-top-1 max-sm:-right-1 text-xs md:text-sm font-bold text-[#52525B] rounded px-3 lg:px-3 py-1.5 lg:py-2 w-auto lg:w-[116px] h-9 md:h-10 lg:h-11 transition-colors bg-[#E2E8F0] hover:bg-[#d1d7e0] disabled:text-[#94A3B8] disabled:bg-[#4c95b233]">
                            View Profile
                        </button>
                    </div>
                    <div class="relative grid sm:grid-cols-[0.5fr_1fr_auto] items-start gap-4 pb-2 md:pb-4 lg:pb-5 xl:pb-6 border-b border-[#E2E8F0]">
                        <p class="text-sm md:text-base font-bold text-[#011C28]">
                            Patient Information
                        </p>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                            <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                <!-- <span class="text-sm font-semibold">JD</span> -->
                                <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                            </div>
                            <div>
                                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                    {{ getUserByID($appointment->user_id)->full_name }}
                                </p>

                                <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                    <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1">
                                        <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call" class="max-w-4 md:max-w-5" />

                                        <a href="tel:+1{{ getUserByID($appointment->user_id)->phone }}" class="inline-block text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ getUserByID($appointment->user_id)->phone }}</a>
                                    </div>
                                    <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:-translate-y-1/2 before:size-1.5 before:rounded-full before:bg-[#94A3B8] pl-3 xl:pl-4">
                                        <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail" class="max-w-4 md:max-w-5" />

                                        <a href="mailto:{{ getUserByID($appointment->user_id)->email }}" class="text-xs md:text-sm font-semibold text-[#52525B] hover:opacity-80">{{ getUserByID($appointment->user_id)->email }}</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" onclick="window.location.href='{{ route('patient.patientProfile') }}'" class="flex items-center justify-center gap-1 max-sm:absolute max-sm:-top-1 max-sm:-right-1 text-xs md:text-sm font-bold text-[#52525B] rounded px-3 lg:px-3 py-1.5 lg:py-2 w-auto lg:w-[116px] h-9 md:h-10 lg:h-11 transition-colors bg-[#E2E8F0] hover:bg-[#d1d7e0] disabled:text-[#94A3B8] disabled:bg-[#4c95b233]">
                            View Profile
                        </button>
                        <div class="sm:col-start-2 sm:col-end-4 mt-2">
                            <p class="text-sm md:text-base font-semibold text-[#52525B]">
                                General Info
                            </p>
                            <div class="rounded-md lg:rounded-lg px-3 md:px-4 lg:px-5 py-2.5 border border-[#E2E8F0] mt-2">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Patient ID
                                    </p>
                                    <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                        #{{ getUserByID($appointment->user_id)->id }}
                                    </p>
                                </div>
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        DOB
                                    </p>
                                    <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                        {{ getUserByID($appointment->user_id)->date_of_birth }}
                                    </p>
                                </div>
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Age
                                    </p>
                                    <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                        {{ \Carbon\Carbon::parse(getUserByID($appointment->user_id)->date_of_birth)->age }}y
                                    </p>
                                </div>
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Gender
                                    </p>
                                    <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                        {{ getUserByID($appointment->user_id)->gender }}
                                    </p>
                                </div>
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Last Visit
                                    </p>
                                    <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                        March 10, 2025 (Annual Physical)
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="grid sm:grid-cols-[0.5fr_1fr] items-start gap-4">
                        <p class="text-sm md:text-base font-bold text-[#011C28] sm:max-w-[170px]">
                            Chief Complaint / Reason for Visit
                        </p>
                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                            {{ $appointment->visit_reason }}
                        </p>
                    </div>
                </div>
            </div>

            @if ($appointment->status == 'completed')
                <div class="max-w-[840px] w-full mx-auto mt-3 lg:mt-4 xl:mt-[40px] space-y-4 md:space-y-5 lg:space-y-6">
                    @if ($review)
                        <div class="flex justify-center">
                            <div class="w-full bg-white rounded-xl shadow p-5 md:p-7 flex flex-col gap-4 max-w-2xl border border-[#E2E8F0]">
                                <!-- User Info and Date -->
                                <h3 class="text-xl lg:text-2xl font-bold text-[#27272A] mb-4">Your Review</h3>
                                <div class="flex items-center gap-3">
                                    @php
                                        $reviewUser = getUserByID($review->user_id);
                                    @endphp
                                    <div class="flex-shrink-0">
                                        @if ($reviewUser && !empty($reviewUser->avatar))
                                            <img src="{{ asset($reviewUser->avatar) }}" alt="user avatar" class="w-10 h-10 rounded-full border border-[#E2E8F0] object-cover">
                                        @else
                                            <div class="flex rounded-full bg-[#F3F6FA] border border-[#E2E8F0] items-center justify-center overflow-hidden" style="background-color: #e5eaf1; font-size: 10px; height: 40px; width: 37px;">
                                                <span class="text-[#011C28] text-xl font-extrabold flex items-center justify-center" style="font-family: Inter, sans-serif; border-radius: 50%;">
                                                    {{ strtoupper(substr($reviewUser->full_name, 0, 2)) }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-semibold text-[#011C28] text-base leading-tight">
                                            {{ $reviewUser->full_name }}
                                        </span>
                                        <span class="text-xs text-[#94A3B8] leading-tight">
                                            Reviewed on {{ \Carbon\Carbon::parse($review->created_at)->format('d M Y') }}
                                        </span>
                                    </div>
                                </div>
                                <!-- Stars and Rating -->
                                <div class="flex items-center gap-2">
                                    <div class="flex gap-0.5">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $review->rating)
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star" class="w-5 h-5" />
                                            @else
                                                <img src="{{ asset('assets/icons/admin/star_border.svg') }}" alt="star outline" class="w-5 h-5 opacity-40" />
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-sm font-medium text-[#f59e42] ml-2 align-middle">
                                        {{ $review->rating }}/5
                                    </span>
                                </div>
                                <!-- Comment -->
                                <div class="border-t border-[#E2E8F0] pt-4">
                                    <p class="text-[#52525B] text-sm md:text-base mb-0">
                                        {{ $review->comment }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <h3 class="text-xl lg:text-2xl font-bold text-[#27272A] mb-4">Submit a Review</h3>
                            <form wire:submit.prevent="submitReview" class="space-y-4" wire:loading.attr='disabled' wire:target='submitReview'>

                                <div>
                                    <label for="review-rating" class="block text-sm font-medium text-[#52525B] mb-1">Rating</label>
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <div class="rating rating-sm">
                                            <input type="radio" name="rating-2" wire:model.live="starRating" value="1" class="mask mask-star-2 bg-orange-400" aria-label="1 star" />
                                            <input type="radio" name="rating-2" wire:model.live="starRating" value="2" class="mask mask-star-2 bg-orange-400" aria-label="2 star" checked="checked" />
                                            <input type="radio" name="rating-2" wire:model.live="starRating" value="3" class="mask mask-star-2 bg-orange-400" aria-label="3 star" />
                                            <input type="radio" name="rating-2" wire:model.live="starRating" value="4" class="mask mask-star-2 bg-orange-400" aria-label="4 star" />
                                            <input type="radio" name="rating-2" wire:model.live="starRating" value="5" class="mask mask-star-2 bg-orange-400" aria-label="5 star" />
                                        </div>
                                    </div>
                                    @error('starRating')
                                        <span class="text-xs text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label for="review-content" class="block text-sm font-medium text-[#52525B] mb-1">Review</label>
                                    <textarea data-gramm="false"
                                        id="review-content"
                                        wire:model.blur="review_content"
                                        class="form-textarea block w-full rounded-md border border-[#E2E8F0] focus:border-[#E2E8F0] focus:ring-[#E2E8F0] transition px-3 py-2 text-sm md:text-base"
                                        rows="4"
                                        placeholder="Write your feedback..."></textarea>
                                    @error('review_content')
                                        <span class="text-xs text-red-600">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <button type="submit" class="bg-[#115069] hover:bg-[#165b7d] text-white font-bold px-6 py-2 rounded-md transition">
                                        {!! loadingStateWithText('submitReview', 'Submit Review', '#fff') !!}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            @endif

        </section>
    </main>
</div>

@push('scripts')
    <!-- Countdown Script -->
    <script>
        (function() {
            const countdownEl = document.getElementById("countdown-{{ $appointment->id }}");
            const targetDate = new Date("{{ $targetTime }}").getTime();

            const interval = setInterval(() => {
                const now = new Date().getTime();
                const distance = targetDate - now;

                if (distance <= 0) {
                    countdownEl.innerHTML = "<span class='text-[#16A34A]'>Started</span>";
                    clearInterval(interval);
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                countdownEl.innerHTML = `
                <span class='text-[#111827]'>${days}</span><span class='text-[#6B7280]'>d:</span>
                <span class='text-[#111827]'>${hours.toString().padStart(2, '0')}</span><span class='text-[#6B7280]'>h:</span>
                <span class='text-[#111827]'>${minutes.toString().padStart(2, '0')}</span><span class='text-[#6B7280]'>min:</span>
                <span class='text-[#111827]'>${seconds.toString().padStart(2, '0')}</span><span class='text-[#6B7280]'>s</span>
            `;
            }, 1000);
        })();
    </script>
@endpush
