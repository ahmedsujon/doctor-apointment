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
                            {{ $doctor->full_name }}
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('patient.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('patient.patientDoctors') }}">Doctors</a>
                                </li>
                                <li class="text-[#52525B]">Doctor Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="flex items-center flex-wrap gap-2">
                    <button type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-[38px] lg:size-[41px] transition-colors hover:bg-gray-100" onclick="shareModal.showModal()">
                        <i data-request-icon data-lucide="share-2" class="text-[#52525B] max-w-4 lg:max-w-5"></i>
                    </button>
                </div>
            </div>
            <div class="bg-cover bg-center bg-no-repeat h-30 md:h-40 lg:h-44 xl:h-52
           -ml-[var(--main-content-outer-max-lg-space)]
           lg:-ml-[var(--main-content-outer-space)]
           w-[calc(100%+var(--main-content-outer-max-lg-double-space))]
           lg:w-[calc(100%+var(--main-content-outer-double-space))]" style="background-image: url('{{ $doctor->cover ? asset($doctor->cover) : asset('assets/images/admin/doctor-cover.png') }}');">
            </div>

            <div class="container mx-auto px-4">
                <div class="grid lg:grid-cols-[200px_1fr] md:grid-cols-[220px_1fr] xl:grid-cols-[312px_1fr] items-start gap-6 md:gap-8 xl:gap-10">
                    <div class="relative sm:-top-28 max-sm:grid max-sm:grid-cols-[auto_1fr] max-sm:items-start max-sm:gap-3 p-3 sm:p-1 md:p-2 max-sm:-mt-16 rounded md:rounded-lg shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-white">
                        <div class="flex items-center justify-center max-sm:size-20 sm:w-full sm:max-h-[300px] max-sm:rounded-full max-sm:overflow-hidden">
                            @if ($doctor->avatar)
                                <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor image" class="size-full sm:max-w-full sm:max-h-full" />
                            @else
                                <div class="user_img chat-avatar">
                                    <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="doctor image" class="size-full sm:max-w-full sm:max-h-full" />
                                </div>
                            @endif
                        </div>
                        <div class="p-2 md:p-3">
                            <div class="grid grid-cols-[1fr_auto] items-center gap-2.5">
                                <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                    <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">{{ $averageRating }}({{ $totalReviews }})</span>
                                </div>
                                <div class="flex items-center justify-center rounded-full size-8 md:size-9 bg-[#EFF6FF]">
                                    <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                                </div>
                            </div>
                            <p class="text-base md:text-lg font-bold lg:font-black text-[#011C28]">
                                {{ $doctor->full_name }}
                            </p>
                            <div class="grid grid-cols-[auto_1fr] max-xl:items-start xl:items-center gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ getDesignationById($doctor->designation_id)->designation_name ?? 'N/A' }}</span>
                            </div>
                            {!! doctor_schedule_display($doctor->id) !!}
                                <div class="flex items-center justify-between flex-wrap gap-2 mt-2.5">
                                    {!! doctor_pricing_display($doctor->id) !!}
                                <a href="#" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-6 py-2 lg:py-3 rounded w-full transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                    <span class="text-sm font-bold text-white"> Book Now </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="mt-2 sm:mt-8 md:mt-10">
                        <div class="grid xl:grid-cols-[1fr_auto] items-center gap-y-4 gap-x-4 md:gap-x-5 lg:gap-x-6 xl:gap-x-8">
                            <div>
                                <h4 class="text-xl lg:text-2xl font-bold lg:font-black text-[#52525B">
                                    {{ $doctor->full_name }}
                                </h4>
                                <p class="text-sm md:text-base font-medium text-[#52525B] mt-1">
                                    {{ $doctor->address }}
                                </p>
                                <div class="flex items-center gap-1 mt-1">
                                    <img src="{{ asset('assets/icons/admin/ecg_heart.svg') }}" loading="lazy" alt="heart icon" class="inline-block basis-[16px] md:basis-[20px] max-w-5 md:max-w-6" />
                                    <span class="text-sm md:text-base font-medium text-[#52525B">{{ $doctor->specialization }}</span>
                                </div>
                                <div class="mt-5">
                                    <p data-line-clamp="3" class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $doctor->bio }}
                                    </p>
                                    {{-- <button data-line-clamp-button type="button" class="text-sm md:text-base font-semibold md:font-black text-[#52525B] mt-2 hover:opacity-90">
                                        Read More
                                    </button> --}}
                                </div>
                            </div>
                            <div class="rounded-md lg:rounded-lg border border-[#E2E8F0] p-3 md:p-4 xl:p-5 space-y-4 md:space-y-5">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                    <div class="flex items-center justify-center size-8 md:size-10 border border-[#E2E8F0] rounded-md md:rounded-lg">
                                        <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender clock icon" class="max-w-4 md:max-w-5" />
                                    </div>
                                    <div>
                                        <div class="text-sm md:text-base font-semibold lg:font-bold text-[#011C28]">
                                            {!! doctor_schedule_display($doctor->id) !!}
                                        </div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 xl:grid-cols-2 items-center gap-y-3 md:gap-y-4 gap-x-2 xl:gap-3">
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                        <div class="flex items-center justify-center size-8 md:size-10 border border-[#E2E8F0] rounded-md md:rounded-lg">
                                            <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="calender clock icon" class="max-w-4 md:max-w-5" />
                                        </div>
                                        <div>
                                            <div class="text-sm md:text-base font-semibold lg:font-bold text-[#011C28]">
                                                In Person
                                            </div>
                                            <div class="text-xs md:text-sm font-medium text-[#52525B] mt-0.5">
                                                $0.00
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
                                                $0.00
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

                        <div class="space-y-6 md:space-y-8 mt-6 md:mt-8">
                            <div class="grid grid-cols-2 xl:grid-cols-4 items-center gap-x-3 gap-y-8 xl:gap-3 xl:space-x-3 py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                                <div class="flex flex-col items-center justify-center border-r border-[#E2E8F0] h-full">
                                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#E0E7FF]">
                                        <img src="{{ asset('assets/icons/admin/hotel.svg') }}" loading="lazy" alt="hotel icon" class="max-w-5 md:max-w-6" />
                                    </div>
                                    <div class="text-base md:text-xl font-bold lg:font-black text-[#011C28] text-center mt-2">
                                        {{ $totalPatients }}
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
                                        {{ $doctor->year_of_experience }}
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
                                        {{ $averageRating }}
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
                                        {{ $totalReviews }}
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
                                                {{ $doctor->services_offered }}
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
                                                {{ $doctor->expertise }}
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
                                        <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            {{ $doctor->education }}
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
                                        <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                                            {{ $doctor->insurance_accepted }}
                                        </p>
                                    </li>
                                </ul>
                            </div>
                            <div class="grid lg:max-xl:grid-cols-1 xl:grid-cols-[auto_1fr] items-center gap-6 xl:gap-9 p-3 lg:p-6 rounded-md md:rounded-lg bg-[#FFF]">
                                <div class="xl:ml-5">
                                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                                        {{ $averageRating }}
                                    </div>
                                    <div class="flex items-center flex-wrap gap-0.5">
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                        <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $totalReviews }})</span>
                                    </div>
                                    <p class="text-sm md:text-base font-medium lg:font-bold text-[#52525B] mt-2">
                                        Doctor Rating
                                    </p>
                                </div>
                                <div class="spce-y-[3px]">
                                    <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer active [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                        <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="100" max="100"></progress>

                                        <div>
                                            <div class="flex items-center flex-wrap gap-0.5">
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $percent5 }})</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                        <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="80" max="100"></progress>

                                        <div>
                                            <div class="flex items-center flex-wrap gap-0.5">
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $percent4 }})</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                        <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="60" max="100"></progress>

                                        <div>
                                            <div class="flex items-center flex-wrap gap-0.5">
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />

                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $percent3 }})</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                        <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="40" max="100"></progress>

                                        <div>
                                            <div class="flex items-center flex-wrap gap-0.5">
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $percent2 }})</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="grid grid-cols-[1fr_130px] md:grid-cols-[1fr_150px] items-center gap-2.5 cursor-pointer [&.active]:*:data-progress:text-[var(--color-primary)] hover:opacity-90">
                                        <progress data-progress class="progress w-full rounded-[2px] text-[#F59E0B] bg-[#E2E8F0]" value="10" max="100"></progress>

                                        <div>
                                            <div class="flex items-center flex-wrap gap-0.5">
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">({{ $percent1 }})</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                @foreach ($patientReviews as $review)
                                    <div class="[&:not(:first-child)]:mt-4 md:[&:not(:first-child)]:mt-5 [&:not(:last-child)]:pb-2 md:[&:not(:last-child)]:pb-4 lg:[&:not(:last-child)]:pb-5 [&:not(:last-child)]:border-b border-[#E2E8F0]">
                                        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2.5">
                                            <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full overflow-hidden transition-colors bg-[#E2E8F0]">
                                                <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user back" class="size-full" />
                                            </div>
                                            <div>
                                                <h3 class="text-sm md:text-base font-bold lg:font-black text-[#052E16]">
                                                    {{ getUserByID($review->user_id)->full_name }}
                                                </h3>
                                                <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                                    @if ($review->rating == 5)
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                    @elseif($review->rating == 4)
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                    @elseif($review->rating == 3)
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                    @elseif($review->rating == 2)
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                    @elseif($review->rating == 1)
                                                        <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                        <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                                    @endif
                                                    <span class="text-xs md:text-sm font-medium lg:font-semibold text-[#52525B] mt-0.5 ml-0.5">{{ $review->rating }} ({{ \Carbon\Carbon::parse($review->created_at)->diffForHumans() }})</span>
                                                </div>
                                            </div>
                                        </div>
                                        <p data-line-clamp="6" class="text-sm md:text-base font-medium text-[#52525B] mt-2">
                                            {{ $review->comment }}
                                        </p>
                                        <div class="flex items-center flex-wrap gap-2 mt-3">
                                            <div class="text-sm md:text-base font-bold lg:font-black text-[#011C28] mr-2 md:mr-4">
                                                Helpful?
                                            </div>
                                            <div class="flex items-center flex-wrap gap-3">
                                                <div class="flex items-center">
                                                    <button type="button" class="flex items-center justify-center size-8 rounded-full transition-colors active [&.active]:*:data-icon:text-[var(--color-primary)] hover:bg-gray-300 disabled:pointer-events-none">
                                                        <svg data-icon width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg" currentcolor="#52525B">
                                                            <path d="M6.75 16.6387H13.5C14.1225 16.6387 14.655 16.2637 14.88 15.7237L17.145 10.4362C17.2125 10.2637 17.25 10.0837 17.25 9.88867V8.38867C17.25 7.56367 16.575 6.88867 15.75 6.88867H11.0175L11.73 3.46117L11.7525 3.22117C11.7525 2.91367 11.625 2.62867 11.4225 2.42617L10.6275 1.63867L5.685 6.58117C5.415 6.85117 5.25 7.22617 5.25 7.63867V15.1387C5.25 15.9637 5.925 16.6387 6.75 16.6387ZM6.75 7.63867L10.005 4.38367L9 8.38867H15.75V9.88867L13.5 15.1387H6.75V7.63867ZM0.75 7.63867H3.75V16.6387H0.75V7.63867Z" fill="currentcolor" />
                                                        </svg>
                                                    </button>
                                                    <span class="font-(family-name:--roboto) text-sm font-medium text-[#52525B]">12</span>
                                                </div>
                                                <button type="button" class="flex items-center justify-center size-8 rounded-full transition-colors [&.active]:*:data-icon:text-[var(--color-primary)] hover:bg-gray-300 disabled:pointer-events-none">
                                                    <svg data-icon width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                                                        <path d="M11.25 0.638672H4.5C3.8775 0.638672 3.345 1.01367 3.12 1.55367L0.855 6.84117C0.7875 7.01367 0.75 7.19367 0.75 7.38867V8.88867C0.75 9.71367 1.425 10.3887 2.25 10.3887H6.9825L6.27 13.8162L6.2475 14.0562C6.2475 14.3637 6.375 14.6487 6.5775 14.8512L7.3725 15.6387L12.315 10.6962C12.585 10.4262 12.75 10.0512 12.75 9.63867V2.13867C12.75 1.31367 12.075 0.638672 11.25 0.638672ZM11.25 9.63867L7.995 12.8937L9 8.88867H2.25V7.38867L4.5 2.13867H11.25V9.63867ZM14.25 0.638672H17.25V9.63867H14.25V0.638672Z" fill="currentColor" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <div class="flex items-center justify-center mt-6">
                                <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-4 py-2 lg:py-[10px] rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                    <span class="text-sm font-medium text-white">
                                        See More
                                    </span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- Share Modal  -->
    <dialog id="shareModal" class="modal">
        <div class="modal-box">
            <h3 class="text-lg font-bold">Share With</h3>
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">
                    ✕
                </button>
            </form>
            <div class="flex items-center justify-center flex-wrap gap-1 mt-4">
                <a href="#" class="flex items-center justify-center rounded-full size-8 md:size-10 transition-colors hover:bg-gray-200">
                    <i data-lucide="facebook" class="max-w-5 md:max-w-6"></i>
                </a>
                <a href="#" class="flex items-center justify-center rounded-full size-8 md:size-10 transition-colors hover:bg-gray-200">
                    <i data-lucide="linkedin" class="max-w-5 md:max-w-6"></i>
                </a>
                <a href="#" class="flex items-center justify-center rounded-full size-8 md:size-10 transition-colors hover:bg-gray-200">
                    <i data-lucide="twitter" class="max-w-5 md:max-w-6"></i>
                </a>
                <a href="#" class="flex items-center justify-center rounded-full size-8 md:size-10 transition-colors hover:bg-gray-200">
                    <i data-lucide="youtube" class="max-w-5 md:max-w-6"></i>
                </a>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>
</div>

@push('scripts')
    <script type="module">
        import Swiper from "https://cdn.jsdelivr.net/npm/swiper@11/swiper.mjs";
        import {
            Navigation
        } from "https://cdn.jsdelivr.net/npm/swiper@11/modules/index.mjs";

        document.addEventListener("DOMContentLoaded", () => {
            const swiper = new Swiper("#relatedDoctors .swiper", {
                modules: [Navigation],
                speed: 1150,
                slidesPerView: "auto",
                slidesPerGroup: 1,
                spaceBetween: 12,
                navigation: {
                    nextEl: "#relatedDoctors .silider-next-btn",
                    prevEl: "#relatedDoctors .silider-prev-btn",
                },
                breakpoints: {
                    640: {
                        slidesPerGroup: 2,
                    },
                    768: {
                        slidesPerGroup: 3,
                    },
                    1280: {
                        slidesPerGroup: 4,
                        spaceBetween: 16,
                    },
                },
            });
        });
    </script>
@endpush
