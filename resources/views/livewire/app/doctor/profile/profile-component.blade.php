<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('doctor.dashboard') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            {{ $full_name }}
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('doctor.dashboard') }}">Home</a>
                                </li>
                                <li class="text-[#52525B]">My Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 xl:gap-4">
                    <a href="#" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 active [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="info" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">Overview</span>
                    </a>
                    <a href="{{ route('doctor.appointmentList') }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="calendar" class="text-[#52525B] max-w-4 lg:max-w-5"></i>
                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            My Appointments
                        </span>
                    </a>
                </div>
            </div>
            <div class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="bg-[url('{{ asset('assets/images/admin/doctor-cover.png') }}')] bg-cover bg-center bg-no-repeat rounded-md lg:rounded-xl h-32 lg:h-[150px] w-full">
                </div>
                <div class="relative -mt-10 lg:-mt-14 space-y-4">
                    <div class="relative flex items-center justify-center p-1 size-20 lg:size-[100px] rounded-full ml-5 md:ml-8 bg-[#F1F5F9]">
                        <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="doctor image" class="size-full object-top rounded-full" />
                        <div class="absolute bottom-2 right-3 size-3 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]">
                        </div>
                    </div>
                    <div>
                        <p class="text-base font-bold lg:font-black text-[#011C28]">
                            {{ $full_name }}
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $specialization }}</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">{{ $averageRating }}({{ $totalReviews }})</span>
                            </div>
                        </div>
                    </div>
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
                                {{ $year_of_experience }}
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

                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-base font-semibold lg:font-bold text-[#27272A]">
                                General Info
                            </p>
                            <button onclick="window.location='{{ route('doctor.editDoctorProfile') }}'" type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/lan.svg') }}" loading="lazy" alt="lan icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#3B82F6]">
                                    {{ $role }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    User Role
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/hash.svg') }}" loading="lazy" alt="hash icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ $id }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Employee ID
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/calender-dot.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ \Carbon\Carbon::parse($created_at)->format('d M Y') }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Joined
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/bag.svg') }}" loading="lazy" alt="bag icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ getDesignationByID($designation_id)->designation_name ?? null }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Designation
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/power.svg') }}" loading="lazy" alt="power icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    Active
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Account Status
                                </p>
                            </div>

                            <div>
                                <input type="checkbox" wire:change="changeStatus({{ $id }})" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" {{ $status == 1 ? 'checked' : '' }} />
                            </div>

                        </div>
                    </div>
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-base font-semibold lg:font-bold text-[#27272A]">
                                Personal Info
                            </p>
                            <button onclick="window.location='{{ route('doctor.editDoctorProfile') }}'" type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ $email }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Email
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ $phone }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Mobile No.
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/birthday.svg') }}" loading="lazy" alt="birthday icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ \Carbon\Carbon::parse($created_at)->format('d M Y') }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Birth Date
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/male-2.svg') }}" loading="lazy" alt="male icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ $gender }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Gender
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/location.svg') }}" loading="lazy" alt="location icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    {{ $address }}
                                </p>
                                <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                    Address
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-base font-semibold lg:font-bold text-[#27272A]">
                                Professional Info
                            </p>
                            <button onclick="window.location='{{ route('doctor.editDoctorProfile') }}'" type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>
                        <div class="px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0] mt-3 lg:mt-4">
                            <h4 class="text-base lg:text-xl font-bold lg:font-black text-[#52525B] mb-2.5">
                                Bio
                            </h4>
                            <p data-line-clamp="3" class="text-sm md:text-base font-medium text-[#52525B]">
                                {{ $bio }}
                            </p>
                            <button data-line-clamp-button type="button" class="text-sm md:text-base font-semibold md:font-black text-[#52525B] mt-2 hover:opacity-90">
                                Read More
                            </button>
                        </div>
                        <div class="px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0] mt-3 lg:mt-4">
                            <p class="text-base lg:text-xl font-bold lg:font-black text-[#52525B]">
                                Services Offered
                            </p>
                            <ul class="space-y-1 md:space-y-2 mt-2.5">
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $services_offered }}
                                    </p>
                                </li>
                            </ul>
                        </div>
                        <div class="px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0] mt-3 lg:mt-4">
                            <p class="text-base lg:text-xl font-bold lg:font-black text-[#52525B]">
                                Areas of Expertise
                            </p>
                            <ul class="space-y-1 md:space-y-2 mt-2.5">
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $expertise }}
                                    </p>
                                </li>
                            </ul>
                        </div>
                        <div class="px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0] mt-3 lg:mt-4">
                            <p class="text-base lg:text-xl font-bold lg:font-black text-[#52525B]">
                                Education
                            </p>
                            <ul class="space-y-1 md:space-y-2 mt-2.5">
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $education }}
                                    </p>
                                </li>
                            </ul>
                        </div>
                        <div class="px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0] mt-3 lg:mt-4">
                            <p class="text-base lg:text-xl font-bold lg:font-black text-[#52525B]">
                                Insurance Accepted
                            </p>
                            <ul class="space-y-1 md:space-y-2 mt-2.5">
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        {{ $insurance_accepted }}
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="grid lg:max-xl:grid-cols-1 xl:grid-cols-[auto_1fr] items-center gap-6 xl:gap-9 p-3 lg:p-6 px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0]">
                            <div class="xl:ml-5">
                                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                                    {{ $averageRating }}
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
                                                    {{ getUserByID($review->user_id)->full_name }}
                                                </h3>
                                                <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $review->rating)
                                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                        @else
                                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5 opacity-20 grayscale" />
                                                        @endif
                                                    @endfor
                                                    {{-- <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                                    <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" /> --}}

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
                                            {{ $review->comment }}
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
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
