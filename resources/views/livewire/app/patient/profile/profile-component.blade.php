<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="grid grid-cols-[60px_1fr] sm:grid-cols-[60px_1fr_1fr] md:grid-cols-[80px_1fr_1fr] xl:grid-cols-[300px_1fr_1fr] items-start gap-4 md:gap-5 xl:gap-10 pb-5 md:pb-6 lg:pb-8 xl:pb-10 pt-5 md:pt-20 lg:pt-28 xl:pt-[140px] pl-[var(--main-content-outer-max-lg-space)] lg:pl-[var(--main-content-outer-space)] -ml-[var(--main-content-outer-max-lg-space)] lg:-ml-[var(--main-content-outer-space)] w-[calc(100%+var(--main-content-outer-max-lg-double-space))] lg:w-[calc(100%+var(--main-content-outer-double-space))] bg-[#E2E8F0]">
                <div class="relative">
                    <div class="xl:absolute">
                        <div class="relative flex items-center justify-center size-full p-0.5 xl:p-1 w-full h-[60px] md:h-20 xl:h-[300px] rounded-full shadow-[ 0 0 5px 0 rgba(30, 41, 59, 0.03)] bg-white">
                            @if ($uploadedAvatar)
                                <img src="{{ asset($uploadedAvatar) }}" loading="lazy" alt="patient image" class="size-full rounded-full object-cover" />
                            @else
                                <img src="{{ asset('assets/images/admin/doctor-lg.png') }}" loading="lazy" alt="patient image" class="size-full rounded-full object-cover" />
                            @endif
                        </div>
                    </div>
                </div>
                <div class="space-y-0.5">
                    <p class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        {{ $full_name ?? 'Patient' }}
                    </p>
                    <div class="flex items-center flex-wrap gap-2">
                        <span class="text-sm md:text-base font-medium text-[#52525B]">
                            ID {{ $id ?? '---' }}
                        </span>
                        <span class="text-xs font-bold text-[#B45309] rounded-full px-2 py-0.5 bg-[#FED7AA]">Patient</span>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                        @if ($gender)
                            @if (strtolower($gender) === 'male' || strtolower($gender) === 'm')
                                <img src="{{ asset('assets/icons/admin/male-2.svg') }}" loading="lazy" alt="gender icon" class="max-w-4 lg:max-w-5" />
                            @elseif (strtolower($gender) === 'female' || strtolower($gender) === 'f')
                                <img src="{{ asset('assets/icons/admin/woman_2.svg') }}" loading="lazy" alt="gender icon" class="max-w-4 lg:max-w-5" />
                            @else
                                <img src="{{ asset('assets/icons/admin/male-2.svg') }}" loading="lazy" alt="gender icon" class="max-w-4 lg:max-w-5" />
                            @endif
                        @else
                            <img src="{{ asset('assets/icons/admin/male-2.svg') }}" loading="lazy" alt="gender icon" class="max-w-4 lg:max-w-5" />
                        @endif
                        <span class="text-sm md:text-base font-medium text-[#52525B]">
                            {{ $gender ? ucfirst($gender) : '---' }}
                        </span>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                        <img src="{{ asset('assets/icons/doctor/cake.svg') }}" loading="lazy" alt="cake icon" class="max-w-4 lg:max-w-5" />
                        <span class="text-sm md:text-base font-medium text-[#52525B]">
                            @if ($date_of_birth)
                                Born {{ \Carbon\Carbon::parse($date_of_birth)->format('F j, Y') }}
                            @else
                                ---
                            @endif
                        </span>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] items-start gap-2 max-sm:col-span-2">
                    <div class="space-y-0.5">
                        <p class="text-base md:text-xl font-bold lg:font-black text-[#011C28]">
                            Contacts
                        </p>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ $phone ?? '---' }}</span>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ $email ?? '---' }}</span>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <img src="{{ asset('assets/icons/admin/location.svg') }}" loading="lazy" alt="location icon" class="max-w-4 lg:max-w-5" />
                            <span class="text-sm md:text-base font-medium text-[#52525B]">{{ $address ?? '---' }}</span>
                        </div>
                    </div>
                    <a href="{{ route('patient.patientProfileEdit') }}" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] mr-5 size-8 lg:size-10 transition-colors bg-white hover:bg-gray-100">
                        <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                    </a>
                </div>
            </div>
            <div class="space-y-5 md:space-y-8 xl:space-y-10 mt-6 sm:mt-8 md:mt-10 xl:ml-[calc(315px+var(--main-content-outer-space))]">
                <div>
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <p class="text-base font-bold lg:font-bold text-[#27272A]">
                            Health Records
                        </p>
                        <a href="{{ route('patient.patientProfileEdit') }}" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                            <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                        </a>
                    </div>
                    <div class="grid grid-cols-2 items-center gap-3 md:gap-4 lg:gap-5 xl:gap-6 mt-4">
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/blood-donation_svgrepo.com.svg') }}" loading="lazy" alt="blood donation icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($blood_group)
                                        {{ $blood_group }}
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Blood Group
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/speed-chart.svg') }}" loading="lazy" alt="speed chart icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($bmi)
                                        {{ $bmi }} kg/m²
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    BMI
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/Farenheit.svg') }}" loading="lazy" alt="farenheit icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($temperature)
                                        {{ $temperature }} °F
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Temperature
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/blood pressure.svg') }}" loading="lazy" alt="heart icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($blood_pressure)
                                        {{ $blood_pressure }} mmHg
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Blood Pressure
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/glucosemeter.svg') }}" loading="lazy" alt="glucosmeter icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($blood_glucose)
                                        {{ $blood_glucose }} mg/dL
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Blood Glucose
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/oxygen_svgrepo.com.svg') }}" loading="lazy" alt="oxygen icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($spo2)
                                        {{ $spo2 }} %
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Oxygen Saturation(SpO2)
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/Weight scale.svg') }}" loading="lazy" alt="weight scale icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($weight)
                                        {{ $weight }} kg
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Weight
                                </p>
                            </div>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                            <div class="flex items-center justify-center rounded-md md:rounded-lg size-9 lg:size-11 shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <img src="{{ asset('assets/icons/admin/height.svg') }}" loading="lazy" alt="location icon" class="max-w-4 lg:max-w-5" />
                            </div>
                            <div>
                                <p class="text-sm font-semibold lg:font-bold text-[#52525B]">
                                    @if ($height)
                                        {{ $height }}
                                    @else
                                        ---
                                    @endif
                                </p>
                                <p class="text-sm text-[#A1A1AA]">
                                    Height(feet, inch)
                                </p>
                            </div>
                        </div>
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
                            <div class="grid grid-cols-[1fr_auto] sm:grid-cols-[1fr_1fr_auto] items-center gap-3 lg:gap-5 xl:gap-6 p-3 lg:p-4 xl:p-5 rounded-md lg:rounded-lg shadow-[var(--box-shadow-sm)] bg-[#F8FAFC]">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3">
                                    <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                        @php
                                            $doctor = $appointment->doctor ?? getUserByID($appointment->doctor_id);
                                            $doctorAvatar = $doctor && $doctor->avatar ? asset($doctor->avatar) : asset('assets/images/admin/doctor.png');
                                        @endphp
                                        <img src="{{ $doctorAvatar }}" loading="lazy" alt="doctor image" class="size-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            {{ $doctor ? $doctor->full_name : getUserNameByID($appointment->doctor_id) }}
                                        </p>
                                        <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                            @if ($doctor && $doctor->specialization)
                                                <div class="flex items-center flex-wrap gap-1">
                                                    <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="specialization" class="max-w-4 md:max-w-5" />
                                                    <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $doctor->specialization }}</span>
                                                </div>
                                            @endif
                                            <div class="flex items-center flex-wrap gap-1">
                                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">
                                                    {{ $appointment->review_average ?? 0 }}({{ $appointment->review_total ?? 0 }})
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="max-sm:col-span-2">
                                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                        {{ \Carbon\Carbon::parse($appointment->date)->format('l, F j, Y') }} |
                                        {{ \Carbon\Carbon::parse($appointment->time)->format('g:i A') }}
                                    </p>
                                    <div class="flex items-center flex-wrap gap-2 mt-2">
                                        @if (isset($appointment->days_left) && $appointment->days_left !== null)
                                            <div class="grid grid-cols-[auto_1fr] max-xl:items-start xl:items-center gap-1">
                                                <img src="{{ asset('assets/icons/admin/hourglass.svg') }}" loading="lazy" alt="hourglass" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">
                                                    @if ($appointment->days_left == 0)
                                                        Today
                                                    @elseif ($appointment->days_left == 1)
                                                        1 Day Left
                                                    @else
                                                        {{ $appointment->days_left }} Days Left
                                                    @endif
                                                </span>
                                            </div>
                                        @endif
                                        @if ($appointment->status === 'approved')
                                            <div class="flex items-center gap-1 rounded-full border border-[#00b93e29] px-1.5 py-0.5 bg-[#00b93e14]">
                                                <span class="text-xs font-bold text-[#15803D]">{{ $appointment->status }}</span>
                                            </div>
                                        @elseif ($appointment->status === 'canceled')
                                            <div class="flex items-center gap-1 rounded-full border border-[#00b93e29] px-1.5 py-0.5 bg-[#FEE2E2]">
                                                <span class="text-xs font-bold text-[#DC2626]">{{ $appointment->status }}</span>
                                            </div>
                                        @else
                                            <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#fdca2129] px-2.5 py-1 bg-[#fdca2114]">
                                                <span class="text-xs md:text-sm font-bold text-[#D97706]">{{ $appointment->status }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                @if ($appointment->attend_type === 'inperson')
                                    <a href="{{ route('patient.patientAppointmentDetails', $appointment->id) }}" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                        <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="in person icon" class="max-w-4 lg:max-w-5" />
                                    </a>
                                @else
                                    <a href="{{ route('patient.patientAppointmentDetails', $appointment->id) }}" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors border border-[#E2E8F0] max-sm:row-start-1 max-sm:col-start-2 hover:bg-gray-200">
                                        <img src="{{ asset('assets/icons/admin/videocam.svg') }}" loading="lazy" alt="virtual icon" class="max-w-4 lg:max-w-5" />
                                    </a>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-12 text-sm text-[#52525B]">
                                No appointments found
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
