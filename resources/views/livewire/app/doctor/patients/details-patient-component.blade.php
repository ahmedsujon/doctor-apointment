<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('doctor.doctorPatientList') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            {{ $patient->full_name }}
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('doctor.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('doctor.doctorPatientList') }}">Patients</a>
                                </li>
                                <li class="text-[#52525B]">Patient Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    <a href="{{ route('bookAppointmentSchedule', ['type' => 'd', 'user_id' => user()->id, 'patient_id' => $patient->id]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 active [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold hover:[&.active]:bg-[#195e79]">
                        <i data-request-icon data-lucide="plus" class="text-[#52525B] max-w-4 lg:max-w-5"></i>

                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            New Appointment</span>
                    </a>
                </div>
            </div>
            <div class="grid grid-cols-[60px_1fr] sm:grid-cols-[60px_1fr_1fr] md:grid-cols-[80px_1fr_1fr] xl:grid-cols-[300px_1fr_1fr] items-start gap-4 md:gap-5 xl:gap-10 pb-5 md:pb-6 lg:pb-8 xl:pb-10 pt-5 md:pt-20 lg:pt-28 xl:pt-[140px] pl-[var(--main-content-outer-max-lg-space)] lg:pl-[var(--main-content-outer-space)] -ml-[var(--main-content-outer-max-lg-space)] lg:-ml-[var(--main-content-outer-space)] w-[calc(100%+var(--main-content-outer-max-lg-double-space))] lg:w-[calc(100%+var(--main-content-outer-double-space))] mt-5 bg-[#E2E8F0]">
                <div class="relative">
                    <div class="xl:absolute">
                        <div class="relative flex items-center justify-center size-full p-0.5 xl:p-1 w-full h-[60px] md:h-20 xl:h-[300px] rounded-full shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-white overflow-hidden">
                            @if ($patient->avatar)
                                <img src="{{ asset($patient->avatar) }}" loading="lazy" alt="patient image" class="size-full rounded-full object-cover" />
                            @else
                                <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="patient image" class="size-full rounded-full" />
                            @endif
                        </div>
                    </div>
                </div>
                <div class="space-y-0.5">
                    <p class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        {{ $patient->full_name }}
                    </p>
                    <div class="flex items-center flex-wrap gap-2">
                        <span class="text-sm md:text-base font-medium text-[#52525B]">
                            ID #{{ $patient->id }}
                        </span>
                        <span class="text-xs font-bold text-[#B45309] rounded-full px-2 py-0.5 bg-[#FED7AA]">Patient</span>
                    </div>
                    @if ($patient->gender)
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset($patient->gender == 'male' ? 'assets/icons/admin/male-2.svg' : ($patient->gender == 'female' ? 'assets/icons/admin/woman_2.svg' : 'assets/icons/admin/male-2.svg')) }}" loading="lazy" alt="gender icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ ucfirst($patient->gender) }}</span>
                        </div>
                    @endif
                    @if ($patient->date_of_birth)
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/doctor/cake.svg') }}" loading="lazy" alt="cake icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ \Carbon\Carbon::parse($patient->date_of_birth)->format('d M, Y') }} (Age {{ \Carbon\Carbon::parse($patient->date_of_birth)->age }} years)</span>
                        </div>
                    @endif
                </div>
                <div class="max-sm:col-span-2 space-y-0.5">
                    <p class="text-base md:text-xl font-bold lg:font-black text-[#011C28]">
                        Contacts
                    </p>
                    @if ($patient->phone)
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ $patient->phone }}</span>
                        </div>
                    @endif
                    @if ($patient->email)
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ $patient->email }}</span>
                        </div>
                    @endif
                    @if ($patient->address)
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/admin/location.svg') }}" loading="lazy" alt="location icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ $patient->address }}</span>
                        </div>
                    @endif
                </div>
            </div>
            <div class="space-y-5 md:space-y-8 xl:space-y-10 mt-6 sm:mt-8 md:mt-10 xl:ml-[calc(315px+var(--main-content-outer-space))]">
                <div>
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <p class="text-base font-bold lg:font-bold text-[#27272A]">
                            Health Records
                        </p>
                    </div>
                    <div class="grid grid-cols-2 items-center gap-3 md:gap-4 lg:gap-5 xl:gap-6 mt-4">
                        @if ($patient->blood_group)
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                    <img src="{{ asset('assets/icons/admin/blood-donation_svgrepo.com.svg') }}" loading="lazy" alt="blood donation icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                        {{ $patient->blood_group }}
                                    </p>
                                    <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                        Blood Group
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if ($patient->blood_pressure)
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                    <img src="{{ asset('assets/icons/admin/blood pressure.svg') }}" loading="lazy" alt="heart icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                        {{ $patient->blood_pressure }} BPM
                                    </p>
                                    <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                        Blood Pressure
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if ($patient->blood_glucose)
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                    <img src="{{ asset('assets/icons/admin/glucosemeter.svg') }}" loading="lazy" alt="glucosmeter icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                        {{ $patient->blood_glucose }} mg/dL
                                    </p>
                                    <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                        Blood Glucose
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if ($patient->spo2)
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                    <img src="{{ asset('assets/icons/admin/oxygen_svgrepo.com.svg') }}" loading="lazy" alt="oxygen icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                        {{ $patient->spo2 }} %
                                    </p>
                                    <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                        Oxygen Saturation(SpO2)
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if ($patient->weight)
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                    <img src="{{ asset('assets/icons/admin/Weight scale.svg') }}" loading="lazy" alt="weight scale icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                        {{ $patient->weight }} kg
                                    </p>
                                    <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                        Weight
                                    </p>
                                </div>
                            </div>
                        @endif
                        @if ($patient->height)
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                    <img src="{{ asset('assets/icons/admin/height.svg') }}" loading="lazy" alt="location icon" class="max-w-4 lg:max-w-5" />
                                </div>
                                <div>
                                    <p class="font-(family-name:--roboto) text-sm font-semibold lg:font-bold text-[#52525B]">
                                        {{ $patient->height }}
                                    </p>
                                    <p class="font-(family-name:--roboto) text-sm text-[#A1A1AA]">
                                        Height(feet, inch)
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <p class="text-base font-bold lg:font-bold text-[#27272A]">
                            Appointment List
                        </p>
                    </div>

                    <div class="mt-3 lg:mt-4 space-y-2.5">
                        @forelse ($appointments as $appointment)
                            @php
                                $appointmentDateTime = \Carbon\Carbon::parse($appointment->date . ' ' . $appointment->time);
                                $now = \Carbon\Carbon::now();
                                $isPast = $appointmentDateTime->isPast();
                            @endphp
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-3 lg:p-4 xl:p-5 rounded-md lg:rounded-lg shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                        @if ($patient->avatar)
                                            <img src="{{ asset($patient->avatar) }}" loading="lazy" alt="patient image" class="size-full object-cover" />
                                        @else
                                            <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="patient image" class="size-full object-top" />
                                        @endif
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            {{ $patient->full_name }}
                                        </p>
                                        <p class="text-xs md:text-sm font-medium text-[#52525B] mt-0.5">
                                            Patient ID: #{{ $patient->id }}
                                        </p>
                                    </div>
                                </div>
                                <div class="max-sm:col-span-2">
                                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                        {{ \Carbon\Carbon::parse($appointment->date)->format('d F Y (D)') }} | {{ $appointment->time }}
                                    </p>
                                    <div class="flex items-center flex-wrap gap-2 mt-2">
                                        @if ($isPast)
                                            <div class="grid grid-cols-[auto_1fr] max-xl:items-start xl:items-center gap-1">
                                                <img src="{{ asset('assets/icons/admin/hourglass.svg') }}" loading="lazy" alt="hourglass" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Completed</span>
                                            </div>
                                        @else
                                            <div class="grid grid-cols-[auto_1fr] max-xl:items-start xl:items-center gap-1">
                                                <img src="{{ asset('assets/icons/admin/hourglass.svg') }}" loading="lazy" alt="hourglass" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $now->diffForHumans($appointmentDateTime) }}</span>
                                            </div>
                                        @endif

                                        @if ($appointment->status == 'canceled')
                                            <div class="flex items-center gap-1 rounded-full border border-[#00b93e29] px-1.5 py-0.5 bg-[#FEE2E2]">
                                                <span class="text-xs font-bold text-[#DC2626]">Cancelled</span>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-1 rounded-full border border-[#00b93e29] px-1.5 py-0.5 bg-[#00b93e14]">
                                                <span class="text-xs font-bold text-[#15803D]">{{ ucfirst($appointment->status) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if ($appointment->attend_type == 'inperson')
                                    <div class="flex items-center justify-center rounded size-8 lg:size-10 border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 bg-white">
                                        <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="home health icon" class="max-w-4 lg:max-w-5">
                                    </div>
                                @else
                                    <div class="flex items-center justify-center rounded size-8 lg:size-10 border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 bg-white">
                                        <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 lg:max-w-5">
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="p-6 py-8 text-center bg-gray-50 rounded-lg">
                                <p class="text-base md:text-lg text-gray-400">No appointments found</p>
                            </div>
                        @endforelse
                        {{-- <div class="flex items-center justify-center mt-6">
                            <button type="button" class="flex items-center justify-center flex-wrap gap-2 px-3 lg:px-4 py-2 lg:py-[10px] rounded transition-colors bg-[#115069] hover:bg-[#0d4257]">
                                <span class="text-sm font-medium text-white"> See All </span>
                            </button>
                        </div> --}}
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
