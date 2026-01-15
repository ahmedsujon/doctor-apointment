<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="javascript:history.back()" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            {{ $doctor->full_name }}
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.doctors') }}">Doctors</a>
                                </li>
                                <li class="text-[#52525B]">Doctor Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 xl:gap-4">
                    <a href="#" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 active [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="info" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">Overview</span>
                    </a>
                    <a href="{{ route('admin.appointments', ['doctor_id' => $doctor->id]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="calendar-clock" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Appointment List
                        </span>
                    </a>
                    {{-- <button type="button" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none" onclick="shareModal.showModal()">
                        <i data-request-icon data-lucide="share-2" class="text-[#52525B] max-w-4 lg:max-w-5"></i>
                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Share</span>
                    </button> --}}
                </div>
            </div>
            <div class="bg-cover bg-center bg-no-repeat h-30 md:h-40 lg:h-44 xl:h-52
           -ml-[var(--main-content-outer-max-lg-space)] lg:-ml-[var(--main-content-outer-space)]
           w-[calc(100%+var(--main-content-outer-max-lg-double-space))]
           lg:w-[calc(100%+var(--main-content-outer-double-space))] mt-5" style="background-image: url('{{ $doctor->cover ? asset($doctor->cover) : asset('assets/images/admin/doctor-cover.png') }}');">
            </div>
            <div class="grid sm:grid-cols-[200px_1fr] md:grid-cols-[220px_1fr] xl:grid-cols-[312px_1fr] items-start gap-6 md:gap-8 xl:gap-10">
                <div class="relative sm:-top-28 max-sm:grid max-sm:grid-cols-[auto_1fr] max-sm:items-start max-sm:gap-3 p-3 sm:p-1 md:p-2 max-sm:-mt-16 rounded md:rounded-lg shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-white">
                    <div class="flex items-center justify-center max-sm:size-20 sm:w-full sm:max-h-[300px] max-sm:rounded-full max-sm:overflow-hidden">
                        @if ($doctor->avatar)
                            <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor image" class="size-full sm:max-w-full sm:max-h-full" />
                        @else
                            <div class="user_img chat-avatar">
                                <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="doctor image" class="size-full sm:max-w-full sm:max-h-full" />
                            </div>
                        @endif
                    </div>
                    <div class="sm:pt-5 sm:pr-3 sm:pb-3 sm:pl-3 space-y-4 md:space-y-5">
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center size-8 md:size-10 border border-[#E2E8F0] rounded-md md:rounded-lg">
                                <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender clock icon" class="max-w-4 md:max-w-5" />
                            </div>
                            <div>
                                <div class="text-xs md:text-sm font-medium text-[#52525B] mt-0.5">
                                    {!! doctor_schedule_display($doctor->id) !!}
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 xl:grid-cols-2 items-center gap-y-3 md:gap-y-4 gap-x-2 xl:gap-3">
                            @php
                                $pricing = get_doctor_pricing_data($doctor->id);
                            @endphp
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center size-8 md:size-10 border border-[#E2E8F0] rounded-md md:rounded-lg">
                                    <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="calender clock icon" class="max-w-4 md:max-w-5" />
                                </div>
                                <div>
                                    <div class="text-sm md:text-base font-semibold lg:font-bold text-[#011C28]">
                                        In Person
                                    </div>
                                    <div class="text-xs md:text-sm font-medium text-[#52525B] mt-0.5">
                                        {{ $pricing['in_person_fee'] ?? null ? '$' . number_format($pricing['in_person_fee'], 2) : '---' }}
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center size-8 md:size-10 border border-[#E2E8F0] rounded-md md:rounded-lg">
                                    <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="calender clock icon" class="max-w-4 md:max-w-5" />
                                </div>
                                <div>
                                    <div class="text-sm md:text-base font-semibold lg:font-bold text-[#011C28]">
                                        Virtual
                                    </div>
                                    <div class="text-xs md:text-sm font-medium text-[#52525B] mt-0.5">
                                        {{ $pricing['virtual_fee'] ?? null ? '$' . number_format($pricing['virtual_fee'], 2) : '---' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('bookAppointmentSchedule', ['type' => 'd', 'user_id' => $doctor->id]) }}" class="flex items-center justify-center flex-wrap gap-2 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] *:data-request-icon:text-white *:data-request-label:text-white *:data-request-label:font-bold w-full hover:bg-[#0d4257]">
                            <i data-request-icon data-lucide="calendar-plus" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                            <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                                Book Appointment
                            </span>
                        </a>
                    </div>
                </div>
                <div class="mt-2 sm:mt-8 md:mt-10">
                    <div class="grid sm:grid-cols-[1fr_auto] items-center sm:gap-2">
                        <div>
                            <h4 class="text-xl lg:text-2xl font-bold lg:font-black text-[#52525B]">
                                {{ $doctor->full_name }}
                            </h4>
                            <p class="text-sm md:text-base font-medium text-[#52525B] mt-1">
                                {{ $doctor->address ?? '---' }}
                            </p>
                            <div class="flex items-center gap-1 mt-1">
                                <img src="{{ asset('assets/icons/admin/ecg_heart.svg') }}" loading="lazy" alt="heart icon" class="inline-block basis-[16px] md:basis-[20px] max-w-5 md:max-w-6" />
                                <span class="text-sm md:text-base font-medium text-[#52525B]">{{ getDesignationByID($doctor->designation_id)->designation_name ?? '---' }}</span>
                            </div>
                        </div>
                        <div>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-1 min-w-52">
                                <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call icon" class="max-w-5 md:max-w-6" />
                                @if ($doctor->phone)
                                    <a href="tel:{{ $doctor->phone }}" class="text-sm md:text-base font-medium text-[#52525B] line-clamp-1 hover:opacity-80">{{ $doctor->phone }}</a>
                                @else
                                    <span class="text-sm md:text-base font-medium text-[#52525B] line-clamp-1">---</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-1 mt-0.5">
                                <img src="{{ asset('assets/icons/auth/email.svg') }}" loading="lazy" alt="email" class="max-w-5 md:max-w-6" />
                                @if ($doctor->email)
                                    <a href="mailto:{{ $doctor->email }}" class="text-sm md:text-base font-medium text-[#52525B] line-clamp-1 hover:opacity-80">{{ $doctor->email }}</a>
                                @else
                                    <span class="text-sm md:text-base font-medium text-[#52525B] line-clamp-1">---</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="mt-5">
                        <p data-line-clamp="3" class="text-sm md:text-base font-medium text-[#52525B]">
                            {{ $doctor->bio ?? '---' }}
                        </p>
                        @if ($doctor->bio)
                            <button data-line-clamp-button type="button" class="text-sm md:text-base font-semibold md:font-black text-[#52525B] mt-2 hover:opacity-90">
                                Read More
                            </button>
                        @endif
                    </div>
                    <div class="space-y-6 md:space-y-8 mt-6 md:mt-8">
                        <div class="grid grid-cols-2 xl:grid-cols-4 items-center gap-x-3 gap-y-8 xl:gap-3 xl:space-x-3 py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                            <div class="flex flex-col items-center justify-center border-r border-[#E2E8F0] h-full">
                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#E0E7FF]">
                                    <img src="{{ asset('assets/icons/admin/hotel.svg') }}" loading="lazy" alt="hotel icon" class="max-w-5 md:max-w-6" />
                                </div>
                                <div class="text-base md:text-xl font-bold lg:font-black text-[#011C28] text-center mt-2">
                                    {{ $totalPatients > 0 ? $totalPatients : '---' }}
                                </div>
                                <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                    Total Patient
                                </p>
                            </div>
                            <div class="flex flex-col items-center justify-center border-r border-[#E2E8F0] h-full">
                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#99F6E4]">
                                    <img src="{{ asset('assets/icons/admin/medical_services.svg') }}" loading="lazy" alt="medical service icon" class="max-w-5 md:max-w-6" />
                                </div>
                                <div class="text-base md:text-xl font-bold lg:font-black text-[#011C28] text-center mt-2">
                                    {{ $doctor->year_of_experience ?? '---' }}
                                </div>
                                <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                    Experience Year
                                </p>
                            </div>
                            <div class="flex flex-col items-center justify-center border-r border-[#E2E8F0] h-full">
                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#FDE68A]">
                                    <img src="{{ asset('assets/icons/admin/star-lg.svg') }}" loading="lazy" alt="star icon" class="max-w-5 md:max-w-6" />
                                </div>
                                <div class="text-base md:text-xl font-bold lg:font-black text-[#011C28] text-center mt-2">
                                    {{ $averageRating > 0 ? $averageRating : '---' }}
                                </div>
                                <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                    Ratings
                                </p>
                            </div>
                            <div class="flex flex-col items-center justify-center max-xl:border-r border-[#F5D0FE] h-full">
                                <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#F5D0FE]">
                                    <img src="{{ asset('assets/icons/admin/reviews.svg') }}" loading="lazy" alt="review icon" class="max-w-5 md:max-w-6" />
                                </div>
                                <div class="text-base md:text-xl font-bold lg:font-black text-[#011C28] text-center mt-2">
                                    {{ $totalReviews > 0 ? $totalReviews : '---' }}
                                </div>
                                <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                    Reviews
                                </p>
                            </div>
                        </div>
                        <div class="grid lg:max-xl:grid-cols-1 xl:grid-cols-2 gap-6 lg:gap-4 xl:gap-8">
                            <div class="py-4 px-3 lg:py-4 lg:px-5 rounded-md md:rounded-lg border border-[#E2E8F0]">
                                <p class="text-base md:text-xl font-bold lg:font-black text-[#52525B]">
                                    Services Offered
                                </p>
                                <ul class="space-y-1 md:space-y-2 mt-2.5">
                                    <li class="flex items-center gap-2">
                                        <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            {{ $doctor->services_offered ?? '---' }}
                                        </p>
                                    </li>
                                </ul>
                            </div>
                            <div class="py-4 px-3 lg:py-4 lg:px-5 rounded-md md:rounded-lg border border-[#E2E8F0]">
                                <p class="text-base md:text-xl font-bold lg:font-black text-[#52525B]">
                                    Areas of Expertise
                                </p>
                                <ul class="space-y-1 md:space-y-2 mt-2.5">
                                    <li class="flex items-center gap-2">
                                        <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            {{ $doctor->expertise ?? '---' }}
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="py-4 px-3 lg:py-4 lg:px-5 rounded-md md:rounded-lg border border-[#E2E8F0]">
                            <p class="text-base md:text-xl font-bold lg:font-black text-[#52525B]">
                                Education
                            </p>
                            <ul class="space-y-1 md:space-y-2 mt-2.5">
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $doctor->education ?? '---' }}
                                    </p>
                                </li>
                            </ul>
                        </div>
                        <div class="py-4 px-3 lg:py-4 lg:px-5 rounded-md md:rounded-lg border border-[#E2E8F0]">
                            <p class="text-base md:text-xl font-bold lg:font-black text-[#52525B]">
                                Insurance Accepted
                            </p>
                            <ul class="space-y-1 md:space-y-2 mt-2.5">
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $doctor->insurance_accepted ?? '---' }}
                                    </p>
                                </li>
                            </ul>
                        </div>
                        <div class="grid lg:max-xl:grid-cols-1 xl:grid-cols-[auto_1fr] items-center gap-6 xl:gap-9 p-3 lg:p-6 rounded-md md:rounded-lg bg-[#FFF]">
                            <div class="xl:ml-5">
                                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                                    {{ $averageRating > 0 ? $averageRating : '---' }}
                                </div>
                                <div class="flex items-center flex-wrap gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $averageRating)
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        @else
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                        @endif
                                    @endfor
                                    <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $totalReviews }})</span>
                                </div>
                                <p class="text-sm md:text-base font-medium lg:font-bold text-[#52525B] mt-2">
                                    Doctor Rating
                                </p>
                            </div>
                            <div class="spce-y-[3px]">
                                <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer {{ $rating5Count > 0 ? 'active' : '' }} [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                    <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="{{ $percent5 }}" max="100"></progress>

                                    <div>
                                        <div class="flex items-center flex-wrap gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= 5)
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                @else
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                @endif
                                            @endfor
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $rating5Count }})</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer {{ $rating4Count > 0 ? 'active' : '' }} [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                    <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="{{ $percent4 }}" max="100"></progress>

                                    <div>
                                        <div class="flex items-center flex-wrap gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= 4)
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                @else
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                @endif
                                            @endfor
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $rating4Count }})</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer {{ $rating3Count > 0 ? 'active' : '' }} [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                    <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="{{ $percent3 }}" max="100"></progress>

                                    <div>
                                        <div class="flex items-center flex-wrap gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= 3)
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                @else
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                @endif
                                            @endfor
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $rating3Count }})</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer {{ $rating2Count > 0 ? 'active' : '' }} [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                    <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="{{ $percent2 }}" max="100"></progress>

                                    <div>
                                        <div class="flex items-center flex-wrap gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= 2)
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                @else
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                @endif
                                            @endfor
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $rating2Count }})</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer {{ $rating1Count > 0 ? 'active' : '' }} [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                    <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="{{ $percent1 }}" max="100"></progress>

                                    <div>
                                        <div class="flex items-center flex-wrap gap-0.5">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= 1)
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                @else
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                @endif
                                            @endfor
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $rating1Count }})</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 lg:mt-4">
                            @if ($patientReviews->count() > 0)
                                @foreach ($patientReviews as $review)
                                    <div class="[&:not(:first-child)]:mt-4 md:[&:not(:first-child)]:mt-5 [&:not(:last-child)]:pb-2 md:[&:not(:last-child)]:pb-4 lg:[&:not(:last-child)]:pb-5 [&:not(:last-child)]:border-b border-[#E2E8F0]">
                                        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2.5">
                                            <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full overflow-hidden transition-colors bg-[#E2E8F0]">
                                                @php
                                                    $reviewUser = getUserByID($review->user_id);
                                                @endphp
                                                @if ($reviewUser && $reviewUser->avatar)
                                                    <img src="{{ asset($reviewUser->avatar) }}" loading="lazy" alt="user avatar" class="size-full object-cover" />
                                                @else
                                                    <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user back" class="size-full" />
                                                @endif
                                            </div>
                                            <div>
                                                <h3 class="text-sm md:text-base font-bold lg:font-black text-[#052E16]">
                                                    {{ getUserByID($review->user_id)->full_name ?? '---' }}
                                                </h3>
                                                <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $review->rating)
                                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        @else
                                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                        @endif
                                                    @endfor
                                                    <span class="text-xs md:text-sm font-medium lg:font-semibold text-[#52525B] mt-0.5 ml-0.5">{{ $review->rating }} ({{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }})</span>
                                                </div>
                                            </div>
                                            @if ($review->status != 1)
                                                <div class="flex justify-end">
                                                    <button class="flex items-center justify-center gap-1 size-9 md:size-11 rounded-full transition-colors hover:bg-gray-200 disabled:pointer-events-none" popovertarget="doctor-review-request-{{ $review->id }}" style="anchor-name: --doctor-review-request-{{ $review->id }}">
                                                        <img src="{{ asset('assets/icons/admin/more_vert.svg') }}" alt="more vertical icon" />
                                                    </button>
                                                    <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm" popover id="doctor-review-request-{{ $review->id }}" style="position-anchor: --doctor-review-request-{{ $review->id }}">
                                                        <li>
                                                            <button type="button" wire:click="approveReview({{ $review->id }})" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent w-full text-left">
                                                                <i data-lucide="user-check" class="max-w-4 lg:max-w-5"></i>
                                                                <span class="text-sm lg:text-base font-semibold text-[#011C28]">Approve</span>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                        <p data-line-clamp="6" class="text-sm md:text-base font-medium text-[#52525B] mt-2">
                                            {{ $review->comment ?? '---' }}
                                        </p>
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-8">
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">No reviews yet.</p>
                                </div>
                            @endif
                        </div>
                        @if ($totalReviews > 10)
                            <div class="flex items-center justify-center mt-6">
                                <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-4 py-2 lg:py-[10px] rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                    <span class="text-sm font-medium text-white"> See More ({{ $totalReviews - 10 }} more) </span>
                                </button>
                            </div>
                        @endif
                        {{-- <div class="flex items-center justify-center mt-6">
                            <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-4 py-2 lg:py-[10px] rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                <span class="text-sm font-medium text-white"> See More </span>
                            </button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
