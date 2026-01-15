<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <div class="grid xl:grid-cols-[1fr_332px] items-start gap-6">
            <div class="space-y-4 md:space-y-5 xl:space-y-6">
                <!-- Banner Section  -->
                <section class="relative grid grid-cols-[1fr_auto] items-center gap-2 rounded-lg lg:rounded-xl px-3 py-4 md:p-5 lg:pl-6 xl:p-8 bg-[linear-gradient(135deg,#02ACCA_0%,#017FB5_100%)]">
                    <div>
                        <p class="text-xl lg:text-2xl font-bold lg:font-black text-white text-shadow-[var(--text-shadow-md)]">
                            Hello, {{ $full_name ?? 'Patient' }}! 👋
                        </p>
                        <p class="text-sm md:text-base font-semibold text-white mt-1 lg:mt-2">
                            Find your doctor and make an appointment
                        </p>
                        <a href="{{ route('patient.patientDoctors') }}" class="inline-flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 mt-3 lg:mt-4 h-9 lg:h-10 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-[#0b5674] disabled:bg-gray-400 disabled:text-black">
                            <i data-lucide="plus" class="text-white max-w-4 lg:max-w-5"></i>
                            <span class="text-sm font-medium lg:font-bold">Create Appointment</span>
                        </a>
                    </div>
                    <img src="{{ asset('assets/images/patient/banner-doctors.png') }}" loading="lazy" alt="patient image" class="absolute -bottom-[1px] right-5" />
                </section>
                <!-- Medical Record Section  -->
                <section class="p-3 rounded-lg lg:rounded-xl bg-white">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <p class="text-base font-bold lg:font-black text-[#011C28]">
                            Medical Records
                        </p>
                        <button type="button" onclick="window.location.href='{{ route('patient.patientProfileEdit') }}'" class="flex items-center justify-center rounded-md md:rounded-lg border border-[#E4E4E7] size-8 lg:size-10 transition-colors hover:bg-gray-100">
                            <img src="{{ asset('assets/icons/admin/pen-2.svg') }}" loading="lazy" alt="pen icon" class="max-w-4 lg:max-w-5" />
                        </button>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-1 mt-2">
                        <div class="px-3 py-4 md:p-5 xl:p-6 rounded-md lg:rounded-lg bg-[#F8FAFC]">
                            <p class="text-lg md:text-2xl lg:text-[28px] xl:text-[32px] text-[#011C28] font-bold lg:font-black">
                                @if ($blood_group)
                                    {{ $blood_group }}
                                @else
                                    ---
                                @endif
                            </p>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-2 lg:mt-3">
                                <img src="{{ asset('assets/icons/patient/bloodtype.svg') }}" loading="lazy" alt="blood type icon" class="max-w-4 lg:max-w-5" />
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Blood Group
                                </p>
                            </div>
                        </div>
                        <div class="px-3 py-4 md:p-5 xl:p-6 rounded-md lg:rounded-lg bg-[#F8FAFC]">
                            <p class="text-lg md:text-2xl lg:text-[28px] xl:text-[32px] text-[#011C28] font-bold lg:font-black">
                                @if ($blood_pressure)
                                    {{ $blood_pressure }}
                                @else
                                    ---
                                @endif
                                <sub class="text-xs md:text-sm font-semibold text-[#011C28]">mmHg</sub>
                            </p>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-2 lg:mt-3">
                                <img src="{{ asset('assets/icons/patient/blood_pressure.svg') }}" loading="lazy" alt="blood pressure icon" class="max-w-4 lg:max-w-5" />
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Blood Pressure
                                </p>
                            </div>
                        </div>
                        <div class="px-3 py-4 md:p-5 xl:p-6 rounded-md lg:rounded-lg bg-[#F8FAFC]">
                            <p class="text-lg md:text-2xl lg:text-[28px] xl:text-[32px] text-[#011C28] font-bold lg:font-black">
                                @if ($bmp)
                                    {{ $bmp }}
                                @else
                                    ---
                                @endif
                                <sub class="text-xs md:text-sm font-semibold text-[#011C28]">BPM</sub>
                            </p>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-2 lg:mt-3">
                                <img src="{{ asset('assets/icons/patient/cardiology.svg') }}" loading="lazy" alt="heart rate icon" class="max-w-4 lg:max-w-5" />
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Heart Rate
                                </p>
                            </div>
                        </div>
                        <div class="px-3 py-4 md:p-5 xl:p-6 rounded-md lg:rounded-lg bg-[#F8FAFC]">
                            <p class="text-lg md:text-2xl lg:text-[28px] xl:text-[32px] text-[#011C28] font-bold lg:font-black">
                                @if ($weight)
                                    {{ $weight }}
                                @else
                                    ---
                                @endif
                                <sub class="text-xs md:text-sm font-semibold text-[#011C28]">kg</sub>
                            </p>
                            <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-2 lg:mt-3">
                                <img src="{{ asset('assets/icons/patient/scale.svg') }}" loading="lazy" alt="scale icon" class="max-w-4 lg:max-w-5" />
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Weight
                                </p>
                            </div>
                        </div>
                        <div class="px-3 py-4 md:p-5 xl:p-6 rounded-md lg:rounded-lg bg-[#F8FAFC] col-span-2">
                            <div class="flex items-end flex-wrap gap-y-2 gap-x-10">
                                <div>
                                    <p class="text-lg md:text-2xl lg:text-[28px] xl:text-[32px] text-[#011C28] font-bold lg:font-black">
                                        @if ($bmi)
                                            {{ $bmi }}
                                        @else
                                            ---
                                        @endif
                                        <sub class="text-xs md:text-sm font-semibold text-[#011C28]">kg/m2</sub>
                                    </p>
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 mt-2 lg:mt-3">
                                        <img src="{{ asset('assets/icons/patient/cardiology.svg') }}" loading="lazy" alt="heart rate icon" class="max-w-4 lg:max-w-5" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                            BMI Score
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center flex-wrap gap-2">
                                    @php
                                        $bmiValue = $bmi ?? 0;
                                        $bmiRanges = [['min' => 0, 'max' => 18.5, 'label' => 'Underweight (<18.5)', 'color' => '#4CB4FF'], ['min' => 18.5, 'max' => 25, 'label' => 'Normal (18.5-25)', 'color' => '#30B500'], ['min' => 25, 'max' => 30, 'label' => 'Overweight (25-30)', 'color' => '#F0C000'], ['min' => 30, 'max' => 100, 'label' => 'Obese (30+)', 'color' => '#FF7E5D']];
                                    @endphp
                                    @foreach ($bmiRanges as $range)
                                        @php
                                            $isActive = $bmiValue >= $range['min'] && $bmiValue < $range['max'];
                                            $opacity = $isActive ? '1' : '0.3';
                                        @endphp
                                        <div class="tooltip tooltip-primary" data-tip="{{ $range['label'] }}">
                                            <div class="rounded w-12 md:w-14 xl:w-[67px] h-5 md:h-6 xl:h-8" style="background-color: {{ $range['color'] }}; opacity: {{ $opacity }};"></div>
                                            <p class="hidden max-lg:block text-[8px] font-semibold">
                                                {{ $range['label'] }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Find Doctor Section  -->
                <section class="p-3 rounded-lg lg:rounded-xl bg-white">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <p class="text-base font-bold lg:font-black text-[#011C28]">
                            Find Doctor
                        </p>
                        <a href="{{ route('patient.patientDoctors') }}" class="flex items-center flex-wrap gap-1 rounded-md transition-all hover:opacity-80">
                            <span class="text-sm font-semibold text-[#52525B]">View All Doctor</span>
                            <i data-lucide="chevron-right" class="max-w-5"></i>
                        </a>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-1 mt-2">
                        @forelse ($departments as $department)
                            <a href="{{ route('patient.patientDoctors', ['department_id' => $department->id]) }}" class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-3 px-3 py-4 md:p-5 xl:p-6 rounded-md lg:rounded-lg transition-all bg-[#F8FAFC] hover:shadow">
                                <span class="flex items-center justify-center rounded-full size-11 md:size-12 lg:size-14 xl:size-16 shadow-[var(--box-shadow-lg)] bg-[#FFF]">
                                    <img src="{{ asset($department->icon ?? 'assets/icons/admin/neurology.svg') }}" loading="lazy" alt="{{ $department->name }} icon" class="max-w-5 md:max-w-6 lg:max-w-7 xl:max-w-8" />
                                </span>
                                <span class="text-sm lg:text-base font-bold text-[#52525B]">{{ $department->name }}</span>
                            </a>
                        @empty
                            <div class="col-span-full text-center py-8 text-sm text-[#52525B]">
                                No departments available
                            </div>
                        @endforelse
                    </div>
                </section>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-1 gap-x-5 gap-y-3">
                <div class="calender_area w-full p-3 rounded-lg lg:rounded-xl sm:max-xl:col-span-2 bg-white" id="calenderPicker"></div>
                <div class="p-3 rounded-lg lg:rounded-xl bg-white">
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <div class="size-2.5 md:size-3 lg:size-[14px] rounded-full bg-[#3B82F6]"></div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Upcoming Appointment
                        </p>
                        <button type="button" class="text-sm md:text-base font-bold lg:font-black text-[#011C28] rounded py-1 px-3 bg-[#F1F5F9] transition-all hover:bg-gray-200 disabled:opacity-70">
                            {{ $approved_count }}
                        </button>
                    </div>
                    <div class="space-y-3 mt-2 max-h-[350px] overflow-y-auto">
                        @forelse ($approved_appointments as $approved_appointment)
                            <a href="{{ route('patient.patientAppointmentDetails', $approved_appointment->id) }}" class="block rounded-md lg:rounded-lg border border-[#DBEAFE] hover:shadow-md transition-shadow">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-3 py-1 px-3 bg-[#EFF6FF]">
                                    <div class="text-center py-1 px-2">
                                        <p class="text-xs md:text-sm font-bold text-[#1D4ED8]">
                                            {{ \Carbon\Carbon::parse($approved_appointment->date)->format('D') }}
                                        </p>
                                        <p class="text-xl md:text-2xl lg:text-[28px] font-bold lg:font-black text-[#1D4ED8]">
                                            {{ \Carbon\Carbon::parse($approved_appointment->date)->format('j') }}
                                        </p>
                                    </div>
                                    <div class="space-y-1">
                                        <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                            <img src="{{ asset('assets/icons/patient/schedule-blue.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 lg:max-w-5" />
                                            <span class="text-xs md:text-sm font-semibold text-[#1D4ED8]">{{ \Carbon\Carbon::parse($approved_appointment->time)->format('g:i A') }}</span>
                                        </div>

                                        @if ($approved_appointment->attend_type === 'inperson')
                                            <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                                <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="in person icon" class="max-w-4 lg:max-w-5" />
                                                <span class="text-xs md:text-sm font-semibold text-[#1D4ED8]">In Person</span>
                                            </div>
                                        @else
                                            <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                                <img src="{{ asset('assets/icons/patient/videocam-blue.svg') }}" loading="lazy" alt="virtual icon" class="max-w-4 lg:max-w-5" />
                                                <span class="text-xs md:text-sm font-semibold text-[#1D4ED8]">Virtual</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 p-3">
                                    <div class="flex items-center justify-center size-10 lg:size-12 xl:size-16 rounded-full bg-gray-200 overflow-hidden">
                                        @php
                                            $doctor = $approved_appointment->doctor ?? getUserByID($approved_appointment->doctor_id);
                                            $doctorAvatar = $doctor && $doctor->avatar ? asset($doctor->avatar) : asset('assets/images/admin/doctor.png');
                                        @endphp
                                        <img src="{{ $doctorAvatar }}" loading="lazy" alt="doctor image" class="size-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            {{ $doctor ? $doctor->full_name : getUserNameByID($approved_appointment->doctor_id) }}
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
                                                    {{ $approved_appointment->review_average ?? 0 }}({{ $approved_appointment->review_total ?? 0 }})
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-8 text-sm text-[#52525B]">
                                No upcoming appointments
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="p-3 rounded-lg lg:rounded-xl bg-white">
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <div class="size-2.5 md:size-3 lg:size-[14px] rounded-full bg-[#16A34A]"></div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Completed Appointment
                        </p>
                        <button type="button" class="text-sm md:text-base font-bold lg:font-black text-[#011C28] rounded py-1 px-3 bg-[#F1F5F9] transition-all hover:bg-gray-200 disabled:opacity-70">
                            {{ $solved_count }}
                        </button>
                    </div>
                    <div class="space-y-3 mt-2 max-h-[350px] overflow-y-auto">
                        @forelse ($solved_appointments as $item)
                            <a href="{{ route('patient.patientAppointmentDetails', $item->id) }}" class="block rounded-md lg:rounded-lg border border-[#BBF7D0] hover:shadow-md transition-shadow">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-3 py-1 px-3 bg-[#DCFCE7]">
                                    <div class="text-center py-1 px-2">
                                        <p class="text-xs md:text-sm font-bold text-[#15803D]">
                                            {{ \Carbon\Carbon::parse($item->date)->format('D') }}
                                        </p>
                                        <p class="text-xl md:text-2xl lg:text-[28px] font-bold lg:font-black text-[#15803D]">
                                            {{ \Carbon\Carbon::parse($item->date)->format('j') }}
                                        </p>
                                    </div>
                                    <div class="space-y-1">
                                        <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                            <img src="{{ asset('assets/icons/patient/schedule-green.svg') }}" loading="lazy" alt="schedule icon" class="max-w-4 lg:max-w-5" />
                                            <span class="text-xs md:text-sm font-semibold text-[#15803D]">{{ \Carbon\Carbon::parse($item->time)->format('g:i A') }}</span>
                                        </div>
                                        @if ($item->attend_type === 'inperson')
                                            <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                                <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="in person icon" class="max-w-4 lg:max-w-5" />
                                                <span class="text-xs md:text-sm font-semibold text-[#15803D]">In Person</span>
                                            </div>
                                        @else
                                            <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                                <img src="{{ asset('assets/icons/patient/videocam-blue.svg') }}" loading="lazy" alt="virtual icon" class="max-w-4 lg:max-w-5" />
                                                <span class="text-xs md:text-sm font-semibold text-[#15803D]">Virtual</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 p-3">
                                    <div class="flex items-center justify-center size-10 lg:size-12 xl:size-16 rounded-full bg-gray-200 overflow-hidden">
                                        @php
                                            $doctor = $item->doctor ?? getUserByID($item->doctor_id);
                                            $doctorAvatar = $doctor && $doctor->avatar ? asset($doctor->avatar) : asset('assets/images/admin/doctor.png');
                                        @endphp
                                        <img src="{{ $doctorAvatar }}" loading="lazy" alt="doctor image" class="size-full object-cover" />
                                    </div>
                                    <div>
                                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                            {{ $doctor ? $doctor->full_name : getUserNameByID($item->doctor_id) }}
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
                                                    {{ $item->review_average ?? 0 }}({{ $item->review_total ?? 0 }})
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-8 text-sm text-[#52525B]">
                                No completed appointments
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
