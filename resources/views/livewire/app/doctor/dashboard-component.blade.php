<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <div class="grid xl:grid-cols-[1fr_332px] items-start gap-6">
            <div>
                <!-- Overview Section  -->
                <section class="grid grid-cols-2 md:max-lg:grid-cols-3 xl:grid-cols-3 gap-3">
                    <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#f256594d]">
                        <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                            <img src="{{ asset('assets/icons/admin/calender.svg') }}" loading="lazy" alt="calender icon" />
                        </div>
                        <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                            {{ $total_appointments }}
                        </div>
                        <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                            Appointment
                        </p>
                    </div>
                    <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#ffe37e80]">
                        <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                            <img src="{{ asset('assets/icons/admin/Sleep.svg') }}" loading="lazy" alt="slep icon" />
                        </div>
                        <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                            {{ $total_patients }}
                        </div>
                        <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                            Total Patients
                        </p>
                    </div>
                    <div class="p-3 md:p-4 lg:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#6fcf9780]">
                        <div class="flex items-center justify-center size-9 lg:size-11 rounded-full bg-white">
                            <img src="{{ asset('assets/icons/admin/paid.svg') }}" loading="lazy" alt="paid icon" />
                        </div>
                        <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28] mt-3">
                            <span class="font-medium lg:font-semibold">$</span> {{ number_format($total_balance, 2) }}
                        </div>
                        <p class="text-sm md:text-base font-medium text-[#1E293B] mt-1">
                            Total Balance
                        </p>
                    </div>
                </section>
                <!-- Appoitment Status Section  -->
                <section class="py-4 px-3 md:p-5 lg:p-6 rounded-lg md:rounded-xl bg-[white] mt-6">
                    <div class="flex justify-between items-center flex-wrap gap-3">
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Weekly Appointment Status
                        </p>

                        <a href="#" class="flex items-center flex-wrap gap-1 rounded-md transition-all hover:opacity-80">
                            <span class="text-sm font-semibold text-[#52525B]">View Details</span>
                            <i data-lucide="chevron-right" class="max-w-5"></i>
                        </a>
                    </div>
                    <div class="border border-[#E2E8F0] rounded-md md:rounded-lg py-4 px-3 md:p-5 lg:p-6 mt-4">
                        <div class="w-full" id="appointmentChart"></div>
                    </div>
                </section>

                <!-- Appointment Request Section  -->
                <section class="appointment-section space-y-6 mt-6">
                    <div class="py-4 px-3 md:p-5 lg:p-6 rounded-lg md:rounded-xl bg-[white]">
                        <div class="grid grid-cols-[1fr_auto] items-start gap-2">
                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                Appointment Request
                            </p>
                            <a href="{{ route('doctor.appointmentList') }}" class="flex items-center flex-wrap gap-1 rounded-md transition-all hover:opacity-80">
                                <span class="text-sm font-semibold text-[#52525B]">View Details</span>
                                <i data-lucide="chevron-right" class="max-w-5"></i>
                            </a>
                        </div>
                        <div class="p-1 border border-[#E2E8F0] rounded-md md:rounded-lg mt-5">
                            <div class="max-h-96 overflow-x-auto">
                                @if ($appointments->count() > 0)
                                    <table class="table table-pin-rows">
                                        <thead>
                                            <tr class="border-none">
                                                <th class="px-4 py-1 rounded-tl rounded-bl bg-[#F1F5F9]">
                                                    <div class="flex items-center flex-wrap gap-3">
                                                        <span class="text-sm font-semibold text-[#011C28]">Patient</span>
                                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                                            </svg>
                                                        </button>
                                                    </div>
                                                </th>
                                                <th class="px-4 py-1 rounded-tr rounded-br text-end bg-[#F1F5F9]">
                                                    <span class="text-sm font-semibold text-[#011C28]">
                                                        Action
                                                    </span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($appointments as $appointment)
                                                <tr>
                                                    <td class="p-2.5">
                                                        <div class="grid grid-cols-[36px_1fr] lg:grid-cols-[44px_1fr] items-center gap-3">
                                                            @php
                                                                $patient = getUserByID($appointment->user_id);
                                                            @endphp
                                                            @if ($patient && $patient->avatar)
                                                                <img src="{{ asset($patient->avatar) }}" loading="lazy" alt="user image" class="rounded-full w-full h-9 lg:h-11" />
                                                            @else
                                                                <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="rounded-full w-full h-9 lg:h-11" />
                                                            @endif

                                                            <div>
                                                                <p class="text-sm lg:text-base font-medium lg:font-black text-[#011C28]">
                                                                    {{ getUserByID($appointment->user_id)->full_name }}
                                                                </p>
                                                                <div class="flex items-center gap-1">
                                                                    <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="email icon" class="max-w-4" />
                                                                    <a href="mailto:{{ getUserByID($appointment->user_id)->email }}" class="block text-xs lg:text-sm font-medium text-[#52525B] line-clamp-1 hover:opacity-80">{{ getUserByID($appointment->user_id)->email }}</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex justify-end">
                                                            <button class="flex items-center gap-1 text-xs lg:text-sm font-medium lg:font-bold text-white py-1 lg:py-2 px-2 lg:px-3.5 rounded bg-[#16A34A] hover:opacity-80" popovertarget="appointment-request-{{ $appointment->id }}" style="anchor-name: --appointment-request-{{ $appointment->id }}">
                                                                Confirm
                                                                <i data-lucide="chevron-down" class="max-w-5"></i>
                                                            </button>
                                                            <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm" popover id="appointment-request-{{ $appointment->id }}" style="position-anchor: --appointment-request-{{ $appointment->id }}">
                                                                <li>
                                                                    <button type="button" wire:click="changeStatus({{ $appointment->id }}, 'approved')" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                                        <i data-lucide="user-check" class="max-w-4 lg:max-w-5"></i>
                                                                        <span class="text-sm lg:text-base font-semibold text-[#011C28]">Approve</span>
                                                                    </button>
                                                                </li>
                                                                <li>
                                                                    <button type="button" wire:click="changeStatus({{ $appointment->id }}, 'rejected')" class="flex items-center gap-1 active:!text-inherit active:!bg-transparent">
                                                                        <i data-lucide="x" class="max-w-4 lg:max-w-5 text-red-600"></i>
                                                                        <span class="text-sm lg:text-base font-semibold text-red-600">Reject</span>
                                                                    </button>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @else
                                    <div class="flex flex-col items-center justify-center py-12 px-4">
                                        <div class="flex items-center justify-center size-16 lg:size-20 rounded-full bg-[#F1F5F9] mb-4">
                                            <img src="{{ asset('assets/icons/admin/calender.svg') }}" loading="lazy" alt="calendar icon" class="max-w-8 lg:max-w-10 opacity-50" />
                                        </div>
                                        <p class="text-sm md:text-base font-medium lg:font-semibold text-[#52525B] text-center">
                                            No appointments available
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <div class="grid sm:max-xl:grid-cols-2 xl:grid-cols-1 items-start gap-3">
                <div class="p-3 lg:p-4 rounded-lg md:rounded-xl bg-[white]">
                    <div class="grid grid-cols-7 gap-1">
                        @foreach ($calendarDays as $day)
                            <button type="button" class="group flex flex-col items-center justify-center rounded-md lg:rounded-lg border border-[#E2E8F0] py-1 px-2 w-full min-h-12 transition-all hover:bg-gray-200 {{ $day['is_today'] ? 'active bg-[#115069]' : '' }} {{ $day['is_past'] ? 'disabled opacity-80' : '' }}" {{ $day['is_past'] ? 'disabled' : '' }}>
                                <span class="text-xs lg:text-sm font-semibold text-[#52525B] {{ $day['is_today'] ? 'text-white' : '' }} group-disabled:text-[#94A3B8]">{{ $day['day'] }}</span>
                                <span class="text-sm md:text-base font-bold lg:font-black text-[#52525B] {{ $day['is_today'] ? 'text-white' : '' }} group-disabled:text-[#94A3B8]">{{ $day['date'] }}</span>
                            </button>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2 mt-3 lg:mt-[18px]">
                        <div class="size-2.5 md:size-3 lg:size-[14px] rounded-full bg-[#3B82F6]"></div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            {{ \Carbon\Carbon::now()->format('l, F j, Y') }}
                        </p>
                        <button type="button" class="text-sm md:text-base font-bold lg:font-black text-[#011C28] rounded py-1 px-3 bg-[#F1F5F9] transition-all hover:bg-gray-200 disabled:opacity-70">
                            Today
                        </button>
                    </div>
                    <div class="relative mt-4">
                        <div id="scheduleChart"></div>
                        <div class="flex items-center justify-between flex-wrap gap-2 mx-auto w-[75%] mt-2">
                            <div class="text-sm font-bold text-[#52525B]">10:00AM</div>
                            <div class="text-sm font-bold text-[#52525B]">04:00PM</div>
                        </div>
                    </div>
                    <a href="{{ route('doctor.doctorSchedule') }}" class="flex items-center justify-center text-xs lg:text-sm font-medium lg:font-bold text-[#52525B] px-3 rounded w-full h-9 lg:h-11 bg-[#F1F5F9] mt-6 lg:mt-7">
                        My Schedule
                    </a>
                </div>
                <div class="p-3 lg:p-4 rounded-lg md:rounded-xl bg-[white]">
                    <div class="grid grid-cols-[auto_1fr_auto] items-center gap-2">
                        <div class="size-2.5 md:size-3 lg:size-[14px] rounded-full bg-[#3B82F6]"></div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Todays Appointment
                        </p>
                        <button type="button" class="text-sm md:text-base font-bold lg:font-black text-[#011C28] rounded py-1 px-3 bg-[#F1F5F9] transition-all hover:bg-gray-200 disabled:opacity-70">
                            {{ $todays_total }}
                        </button>
                    </div>
                    <div class="mt-2 space-y-3 max-h-[400px] sm:max-h-[308px] xl:max-h-[800px] overflow-y-auto">
                        @if ($todays_appointments->count() > 0)
                            @foreach ($todays_appointments as $todays_appointment)
                                <div class="px-2 py-3 lg:p-3 rounded-md lg:rounded-lg border border-[#DBEAFE]">
                                    <div class="flex items-center justify-between flex-wrap gap-2">
                                        <div class="flex items-center gap-2">
                                            <p class="text-sm md:text-base lg:text-lg xl:text-xl font-black text-[#52525B]">
                                                {{ \Carbon\Carbon::parse($todays_appointment->time)->format('g:i A') }}
                                            </p>

                                            @if ($todays_appointment->attend_type === 'inperson')
                                                <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                                    <img src="{{ asset('assets/icons/admin/home_health.svg') }}" loading="lazy" alt="videocam icon" class="max-w-4 lg:max-w-5" />
                                                    <span class="text-xs md:text-sm font-semibold text-[#1D4ED8]"></span>
                                                </div>
                                            @else
                                                <div class="grid grid-cols-[auto_1fr] items-center gap-1">
                                                    <img src="{{ asset('assets/icons/patient/videocam-blue.svg') }}" loading="lazy" alt="videocam icon" class="max-w-4 lg:max-w-5" />
                                                    <span class="text-xs md:text-sm font-semibold text-[#1D4ED8]"></span>
                                                </div>
                                            @endif
                                        </div>
                                        @if ($todays_appointment->attend_type === 'virtual')
                                            <a href="#" class="text-sm md:text-base font-bold text-white rounded px-2 lg:px-3 py-1.5 lg:py-2 transition-colors bg-[#EF4444] hover:bg-[#df4343] disabled:opacity-70">
                                                Join Now
                                            </a>
                                        @endif
                                    </div>
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-2.5 h-full mt-2">
                                        <div class="flex items-center justify-center size-9 lg:size-10 rounded-full bg-gray-200 overflow-hidden">
                                            @php
                                                $patient = getUserByID($todays_appointment->user_id);
                                            @endphp
                                            @if ($patient && $patient->avatar)
                                                <img src="{{ asset($patient->avatar) }}" loading="lazy" alt="user image" class="size-full object-top" />
                                            @else
                                                <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#52525B] line-clamp-1">
                                                {{ getUserByID($todays_appointment->user_id)->full_name }}
                                            </p>
                                            <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                                <div class="flex items-center flex-wrap gap-1">
                                                    <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="neurology" class="max-w-3 md:max-w-4" />
                                                    <a href="mailto:{{ getUserByID($todays_appointment->user_id)->email }}" class="text-xs md:text-sm font-medium text-[#52525B] line-clamp-1 hover:opacity-80">{{ getUserByID($todays_appointment->user_id)->email }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="flex flex-col items-center justify-center py-12 px-4">
                                <div class="flex items-center justify-center size-16 lg:size-20 rounded-full bg-[#F1F5F9] mb-4">
                                    <img src="{{ asset('assets/icons/admin/calender.svg') }}" loading="lazy" alt="calendar icon" class="max-w-8 lg:max-w-10 opacity-50" />
                                </div>
                                <p class="text-sm md:text-base font-medium lg:font-semibold text-[#52525B] text-center">
                                    No appointments available
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
