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
                            {{ $user->full_name }}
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
                    <a href="{{ route('admin.usersAppoinments', ['id' => $user->id]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="calendar" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Appointment
                        </span>
                    </a>
                    <a href="{{ route('admin.usersActivityLogs', ['id' => $user->id]) }}" type="button" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <i data-request-icon data-lucide="clock-fading" class="text-[#52525B] max-w-4 lg:max-w-5 -scale-x-[1]"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            Activity Log</span>
                    </a>
                </div>
            </div>
            <div class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="bg-[url('{{ asset('assets/images/admin/doctor-cover.png') }}')] bg-cover bg-center bg-no-repeat rounded-md lg:rounded-xl h-32 lg:h-[150px] w-full"></div>
                <div class="relative -mt-10 lg:-mt-14 space-y-4">
                    <div class="relative flex items-center justify-center p-1 size-20 lg:size-[100px] rounded-full ml-5 md:ml-8 bg-[#F1F5F9]">
                        <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="doctor image" class="size-full object-top rounded-full" />
                        <!-- For Inactive Color - bg-[#F87171] -->
                        <div class="absolute bottom-2 right-3 size-3 rounded-full border-[1.5px] border-[#FAFAFA] bg-[#22C55E]"></div>
                    </div>
                    <div>
                        <p class="text-base font-bold lg:font-black text-[#011C28]">
                            {{ $user->full_name }}
                        </p>
                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $user->specialization }}</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 xl:grid-cols-4 items-center gap-x-3 gap-y-8 xl:gap-3 xl:space-x-3 py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex flex-col items-center justify-center border-r border-[#E2E8F0] h-full">
                            <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#E0E7FF]">
                                <img src="{{ asset('assets/icons/admin/hotel.svg') }}" loading="lazy" alt="hotel icon" class="max-w-5 md:max-w-6" />
                            </div>
                            <div class="text-base md:text-xl font-bold lg:font-black text-[#011C28] text-center mt-2">
                                5000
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
                                10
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
                                4.5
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
                                543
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
                            <button type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/lan.svg') }}" loading="lazy" alt="lan icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#3B82F6]">
                                    Doctor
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
                                    28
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
                                    10 JAN 2024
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
                                    Neurologist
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
                                <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                        </div>
                    </div>
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <p class="text-base font-semibold lg:font-bold text-[#27272A]">
                                Personal Info
                            </p>
                            <button type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-3 lg:mt-4">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 bg-[#f0f0f1]">
                                <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                    johndoe@example.com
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
                                    (208) 555-0112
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
                                    10 JAN 1994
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
                                    Male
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
                                    2972 Westheimer Rd. Santa Ana, Illinois 85486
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
                            <button type="button" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                                <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                            </button>
                        </div>
                        <div class="px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0] mt-3 lg:mt-4">
                            <h4 class="text-base lg:text-xl font-bold lg:font-black text-[#52525B] mb-2.5">
                                Bio
                            </h4>
                            <p data-line-clamp="3" class="text-sm md:text-base font-medium text-[#52525B]">
                                Dr. John Doe is a highly respected and Board Certified
                                Cardiologist with 16 years of experience specializing in the
                                diagnosis and treatment of complex heart conditions. Based in
                                Houston, he has a particular expertise in interventional
                                cardiology, including coronary artery disease and structural
                                heart interventions. Dr. John Doe is committed to providing
                                state-of-the-art, evidence-based care with a compassionate
                                approach, ensuring his patients receive personalized treatment
                                plans. He believes in empowering patients through clear
                                communication and thorough education about their cardiac
                                health. Dr. John Doe is a Fellow of the American College of
                                Cardiology (FACC).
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
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        EKG & Stress Testing
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Cholesterol Management
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Heart Failure Treatment
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Pacemaker Consultations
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
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Adult Congenital Heart Disease
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Cardiac Electrophysiology
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Interventional Cardiology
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
                                        MD, Harvard Medical School
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Fellowship, Cleveland Clinic (Cardiology)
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
                                        Blue Cross Blue Shield Texas
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Aetna
                                    </p>
                                </li>
                                <li class="flex items-center gap-2">
                                    <img src="{{ asset('assets/icons/admin/remove.svg') }}" loading="lazy" alt="remvoe icon" class="max-w-4 md:max-w-4 basis-4 md:basis-5" />
                                    <p class="text-sm md:text-base font-medium text-[#52525B]">
                                        Tricare
                                    </p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="py-3 px-2 md:py-4 md:px-4 lg:py-5 lg:px-5 xl:py-6 xl:px-6 rounded-md md:rounded-lg border border-[#FFF] bg-[#F8FAFC]">
                        <div class="grid lg:max-xl:grid-cols-1 xl:grid-cols-[auto_1fr] items-center gap-6 xl:gap-9 p-3 lg:p-6 px-3 lg:px-5 py-3 lg:py-4 rounded-md lg:rounded-lg border border-[#E2E8F0]">
                            <div class="xl:ml-5">
                                <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                                    4.5
                                </div>
                                <div class="flex items-center flex-wrap gap-0.5">
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                    <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                    <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">(1.2k)</span>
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
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">(200)</span>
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
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">(157)</span>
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
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">(140)</span>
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
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">(40)</span>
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
                                            <span class="text-xs md:text-sm font-medium text-[#52525B] ml-1">(1)</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 lg:mt-4">
                            <div class="[&:not(:first-child)]:mt-4 md:[&:not(:first-child)]:mt-5 [&:not(:last-child)]:pb-2 md:[&:not(:last-child)]:pb-4 lg:[&:not(:last-child)]:pb-5 [&:not(:last-child)]:border-b border-[#E2E8F0]">
                                <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2.5">
                                    <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full overflow-hidden transition-colors bg-[#E2E8F0]">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user back" class="size-full" />
                                    </div>
                                    <div>
                                        <h3 class="text-sm md:text-base font-bold lg:font-black text-[#052E16]">
                                            Guy Hawkins
                                        </h3>
                                        <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                            <span class="text-xs md:text-sm font-medium lg:font-semibold text-[#52525B] mt-0.5 ml-0.5">3.5(2 months ago)</span>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <!--? change doctor-review-request-1 and --doctor-review-request-1 names. Use unique names for each dropdown -->
                                        <button class="flex items-center justify-center gap-1 size-9 md:size-11 rounded-full transition-colors hover:bg-gray-200 disabled:pointer-events-none" popovertarget="doctor-review-request-1" style="anchor-name: --doctor-review-request-1">
                                            <img src="{{ asset('assets/icons/admin/more_vert.svg') }}" alt="more vertical icon" />
                                        </button>
                                        <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm" popover id="doctor-review-request-1" style="position-anchor: --doctor-review-request-1">
                                            <li>
                                                <button type="button" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                    <i data-lucide="user-check" class="max-w-4 lg:max-w-5"></i>
                                                    <span class="text-sm lg:text-base font-semibold text-[#011C28]">Approve</span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                    <i data-lucide="x" class="max-w-4 lg:max-w-5 text-red-600"></i>
                                                    <span class="text-sm lg:text-base font-semibold text-red-600">Reject</span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p data-line-clamp="6" class="text-sm md:text-base font-medium text-[#52525B] mt-2">
                                    His expertise in interventional cardiology is unmatched, and
                                    He explained everything so clearly. I felt completely
                                    confident in his care.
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
                            <div class="[&:not(:first-child)]:mt-4 md:[&:not(:first-child)]:mt-5 [&:not(:last-child)]:pb-2 md:[&:not(:last-child)]:pb-4 lg:[&:not(:last-child)]:pb-5 [&:not(:last-child)]:border-b border-[#E2E8F0]">
                                <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2.5">
                                    <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full overflow-hidden transition-colors bg-[#E2E8F0]">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user back" class="size-full" />
                                    </div>
                                    <div>
                                        <h3 class="text-sm md:text-base font-bold lg:font-black text-[#052E16]">
                                            Guy Hawkins
                                        </h3>
                                        <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                            <span class="text-xs md:text-sm font-medium lg:font-semibold text-[#52525B] mt-0.5 ml-0.5">3.5(2 months ago)</span>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <!--? change doctor-review-request-1 and --doctor-review-request-1 names. Use unique names for each dropdown -->
                                        <button class="flex items-center justify-center gap-1 size-9 md:size-11 rounded-full transition-colors hover:bg-gray-200 disabled:pointer-events-none" popovertarget="doctor-review-request-2" style="anchor-name: --doctor-review-request-2">
                                            <img src="{{ asset('assets/icons/admin/more_vert.svg') }}" alt="more vertical icon" />
                                        </button>
                                        <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm" popover id="doctor-review-request-2" style="position-anchor: --doctor-review-request-2">
                                            <li>
                                                <button type="button" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                    <i data-lucide="user-check" class="max-w-4 lg:max-w-5"></i>
                                                    <span class="text-sm lg:text-base font-semibold text-[#011C28]">Approve</span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                    <i data-lucide="x" class="max-w-4 lg:max-w-5 text-red-600"></i>
                                                    <span class="text-sm lg:text-base font-semibold text-red-600">Reject</span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p data-line-clamp="6" class="text-sm md:text-base font-medium text-[#52525B] mt-2">
                                    His expertise in interventional cardiology is unmatched, and
                                    He explained everything so clearly. I felt completely
                                    confident in his care.
                                </p>
                                <div class="flex items-center flex-wrap gap-2 mt-3">
                                    <div class="text-sm md:text-base font-bold lg:font-black text-[#011C28] mr-2 md:mr-4">
                                        Helpful?
                                    </div>
                                    <div class="flex items-center flex-wrap gap-3">
                                        <div class="flex items-center">
                                            <button type="button" class="flex items-center justify-center size-8 rounded-full transition-colors [&.active]:*:data-icon:text-[var(--color-primary)] hover:bg-gray-300 disabled:pointer-events-none">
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
                            <div class="[&:not(:first-child)]:mt-4 md:[&:not(:first-child)]:mt-5 [&:not(:last-child)]:pb-2 md:[&:not(:last-child)]:pb-4 lg:[&:not(:last-child)]:pb-5 [&:not(:last-child)]:border-b border-[#E2E8F0]">
                                <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2.5">
                                    <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full overflow-hidden transition-colors bg-[#E2E8F0]">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user back" class="size-full" />
                                    </div>
                                    <div>
                                        <h3 class="text-sm md:text-base font-bold lg:font-black text-[#052E16]">
                                            Guy Hawkins
                                        </h3>
                                        <div class="flex items-center flex-wrap gap-0.5 mt-0.5">
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star.svg') }}" alt="star icon" class="max-w-4 md:max-w-5" />
                                            <img src="{{ asset('assets/icons/admin/star_half.svg') }}" alt="star half icon" class="max-w-4 md:max-w-5" />
                                            <span class="text-xs md:text-sm font-medium lg:font-semibold text-[#52525B] mt-0.5 ml-0.5">3.5(2 months ago)</span>
                                        </div>
                                    </div>
                                    <div class="flex justify-end">
                                        <!--? change doctor-review-request-1 and --doctor-review-request-1 names. Use unique names for each dropdown -->
                                        <button class="flex items-center justify-center gap-1 size-9 md:size-11 rounded-full transition-colors hover:bg-gray-200 disabled:pointer-events-none" popovertarget="doctor-review-request-3" style="anchor-name: --doctor-review-request-3">
                                            <img src="{{ asset('assets/icons/admin/more_vert.svg') }}" alt="more vertical icon" />
                                        </button>
                                        <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm" popover id="doctor-review-request-3" style="position-anchor: --doctor-review-request-3">
                                            <li>
                                                <button type="button" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                    <i data-lucide="user-check" class="max-w-4 lg:max-w-5"></i>
                                                    <span class="text-sm lg:text-base font-semibold text-[#011C28]">Approve</span>
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                    <i data-lucide="x" class="max-w-4 lg:max-w-5 text-red-600"></i>
                                                    <span class="text-sm lg:text-base font-semibold text-red-600">Reject</span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <p data-line-clamp="6" class="text-sm md:text-base font-medium text-[#52525B] mt-2">
                                    His expertise in interventional cardiology is unmatched, and
                                    He explained everything so clearly. I felt completely
                                    confident in his care.
                                </p>
                                <div class="flex items-center flex-wrap gap-2 mt-3">
                                    <div class="text-sm md:text-base font-bold lg:font-black text-[#011C28] mr-2 md:mr-4">
                                        Helpful?
                                    </div>
                                    <div class="flex items-center flex-wrap gap-3">
                                        <div class="flex items-center">
                                            <button type="button" class="flex items-center justify-center size-8 rounded-full transition-colors [&.active]:*:data-icon:text-[var(--color-primary)] hover:bg-gray-300 disabled:pointer-events-none">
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
                        </div>
                        <div class="flex items-center justify-center mt-6">
                            <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-4 py-2 lg:py-[10px] rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                <span class="text-sm font-medium text-white"> See More </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
