<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('doctor.doctorSchedule') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Add Schedule
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('doctor.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('doctor.doctorSchedule') }}">Schedule</a>
                                </li>
                                <li class="text-[#52525B]">New Schedule</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pl-16 lg:pl-20 xl:pl-[104px] flex justify-start">
                <form class="w-[50%] bg-white p-4 lg:p-6 rounded-md lg:rounded-xl space-y-3" wire:submit.prevent="submit">
                    <div wire:ignore class="flex items-center flex-wrap gap-2 rounded-md lg:rounded-lg p-2 lg:p-3 pr-8 lg:pr-12 bg-[#E2E8F0]">
                        <i data-lucide="calendar-clock" class="max-w-4 lg:max-w-5"></i>
                        <span class="text-sm md:text-base font-medium lg:font-bold text-[#011C28] flex-1">Schedule Details</span>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-y-4 gap-x-4">
                            <!-- Time Slot -->
                            <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-3">
                                <span wire:ignore><i data-lucide="clock-fading" class="text-[#52525B] w-5 h-5 -scale-x-[1]"></i></span>
                                <span class="text-sm font-semibold text-[#94A3B8]">Slot Duration</span>
                                <input type="number" wire:model.blur='slot_duration' min="1" placeholder="30" class="no-spinner ml-2 rounded-md border border-[var(--color-input-border)] h-[32px] lg:h-[36px] w-20 transition text-sm font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                <span class="text-sm text-[#52525B] font-medium">Minutes</span>
                            </div>

                            <!-- Time Slot -->
                            <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-3">
                                <span wire:ignore><i data-lucide="clock-fading" class="text-[#52525B] w-5 h-5 -scale-x-[1]"></i></span>
                                <span class="text-sm font-semibold text-[#94A3B8]">Slot Gap</span>
                                <input type="number" wire:model.blur='slot_gap' min="1" placeholder="5" class="no-spinner ml-2 rounded-md border border-[var(--color-input-border)] h-[32px] lg:h-[36px] w-20 transition text-sm font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                <span class="text-sm text-[#52525B] font-medium">Minutes</span>
                            </div>

                            <!-- Schedule For -->
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-3">
                                    <span wire:ignore><i data-lucide="clock-fading" class="text-[#52525B] w-5 h-5 -scale-x-[1]"></i></span>
                                    <span class="text-sm font-semibold text-[#94A3B8]">Schedule For</span>
                                    <select class="rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold text-gray-700 focus:outline-none focus:border-[var(--color-ring)] px-2 lg:px-3" wire:model.live='schedule_for'>
                                        <option value="1">1 Month</option>
                                        <option value="6">6 Months</option>
                                        <option value="12">12 Months</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @if ($schedule_message)
                            <div class="px-3 py-2 rounded-md bg-blue-50 border border-blue-200">
                                <p class="text-sm text-blue-700 font-medium">{{ $schedule_message }}</p>
                            </div>
                        @endif

                        @foreach ($availability as $day => $timeSlots)
                            <div class="grid max-xl:grid-cols-[auto_1fr] sm:grid-cols-[0.3fr_1fr_auto] lg:max-xl:grid-cols-[auto_1fr] xl:grid-cols-[0.3fr_1fr_auto] items-center gap-4 px-3 py-2 md:p-3 lg:p-4 rounded-md lg:rounded-xl border border-[#E2E8F0] bg-white [&.inactive]:bg-transparent">
                                <div class="grid grid-cols-[auto_1fr] items-center gap-2">
                                    <div class="flex items-center justify-center rounded-full size-9 lg:size-10 text-sm font-semibold lg:font-black text-[#011C28] bg-[#E2E8F0] [.inactive_&]:text-[#94A3B8]">
                                        {{ Str::upper(Str::limit($day, 2, '')) }}
                                    </div>
                                    <div class="text-base lg:text-lg font-semibold lg:font-black text-[#52525B] [.inactive_&]:text-[#94A3B8]">
                                        {{ ucfirst($day) }}
                                    </div>
                                </div>
                                <div class="flex flex-col justify-center items-center gap-2 lg:max-xl:row-start-2 lg:max-xl:col-span-2 max-sm:row-start-2 max-sm:col-span-2 [.inactive_&]:pointer-events-none">
                                    <div class="flex items-center gap-2 w-full">
                                        <!-- From -->
                                        <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                            <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">From</span>
                                            <input type="time" wire:model.live='availability.{{ $day }}.start' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                        </div>

                                        <!-- Arrow -->
                                        <img src="{{ asset('assets/icons/admin/arrow-line.svg') }}" loading="lazy" alt="arrow icon" class="max-md:hidden w-5 h-5" />

                                        <!-- To -->
                                        <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                            <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">To</span>
                                            <input type="time" wire:model.live='availability.{{ $day }}.end' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                        </div>

                                        <!-- Arrow -->
                                        <img style="cursor: pointer; {{ in_array($day, $msDay) ? 'pointer-events: none;' : '' }}" src="{{ asset('custom-assets/icons/plus.svg') }}" loading="lazy" wire:click.prevent='addMoreSlot("{{ $day }}")' alt="arrow icon" class="max-md:hidden w-5 h-5" />
                                    </div>

                                    @if (in_array($day, $msDay))
                                        <div class="flex items-center gap-2 w-full">
                                            <!-- From -->
                                            <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                                <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">From</span>
                                                <input type="time" wire:model.live='availability.{{ $day }}.start_al' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                            </div>

                                            <!-- Arrow -->
                                            <img src="{{ asset('assets/icons/admin/arrow-line.svg') }}" loading="lazy" alt="arrow icon" class="max-md:hidden w-5 h-5" />

                                            <!-- To -->
                                            <div class="flex items-center gap-2 rounded-md border border-[var(--color-input-border)] h-[41px] lg:h-11 px-2 sm:px-4">
                                                <span class="text-sm lg:text-base font-semibold text-[#94A3B8]">To</span>
                                                <input type="time" wire:model.live='availability.{{ $day }}.end_al' class="rounded-md border-none h-[32px] lg:h-[38px] transition text-sm lg:text-base font-semibold text-gray-700 placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2" />
                                            </div>

                                            <!-- Arrow -->
                                            <img style="cursor: pointer;" src="{{ asset('custom-assets/icons/trash-x.svg') }}" wire:click.prevent='removeSlot("{{ $day }}")' loading="lazy" alt="arrow icon" class="max-md:hidden w-5 h-5" />
                                        </div>
                                    @endif
                                </div>
                                <div class="flex justify-end items-center flex-wrap gap-1">
                                    <input type="checkbox" wire:model="availability.{{ $day }}.selected" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-6 lg:mt-8">
                            <p class="text-sm md:text-base font-semibold lg:font-bold text-[#27272A]">
                                Appointment Type
                            </p>
                            <div class="grid sm:grid-cols-2 lg:max-xl:grid-cols-1 xl:grid-cols-2 items-start gap-3 mt-3">
                                <div class="px-3 py-4 md:p-5 lg:p-6 rounded-md lg:rounded-xl border border-[#E2E8F0] bg-white">
                                    <div class="flex items-start justify-between flex-wrap gap-3">
                                        <div>
                                            <div class="flex items-center justify-center rounded-md lg:rounded-xl size-10 lg:size-12 bg-[#F4F4F5]">
                                                <img src="{{ asset('assets/icons/admin/home_health_gray.svg') }}" loading="lazy" alt="health icon" />
                                            </div>
                                            <p class="font-(family-name:--roboto) text-sm font-bold text-[#52525B] mt-2">
                                                In Person
                                            </p>
                                        </div>
                                        <div class="flex justify-end items-center flex-wrap gap-1">
                                            <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                                Active
                                            </p>
                                            <input type="checkbox" wire:model.live="in_person" value='1' {{ $in_person ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Charge ($)</label>
                                        <input name="name" wire:model.blur="in_person_charge" type="number" placeholder="Enter charge" autocomplete="off" class="no-spinner rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                    </div>
                                    <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Address</label>
                                        <textarea name="" id="" rows="3" wire:model.blur="in_person_address" data-gramm="false" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here" autocomplete="off"></textarea>
                                    </div>
                                </div>
                                <div class="px-3 py-4 md:p-5 lg:p-6 rounded-md lg:rounded-xl border border-[#E2E8F0] bg-white">
                                    <div class="flex items-start justify-between flex-wrap gap-3">
                                        <div>
                                            <div class="flex items-center justify-center rounded-md lg:rounded-xl size-10 lg:size-12 bg-[#F4F4F5]">
                                                <img src="{{ asset('assets/icons/admin/videocam-gray.svg') }}" loading="lazy" alt="videocam icon" />
                                            </div>
                                            <p class="font-(family-name:--roboto) text-sm font-bold text-[#52525B] mt-2">
                                                Virtual (Telehealth)
                                            </p>
                                        </div>
                                        <div class="flex justify-end items-center flex-wrap gap-1">
                                            <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                                Active
                                            </p>
                                            <input type="checkbox" wire:model.live="virtual" value="1" {{ $virtual ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Charge ($)</label>
                                        <input name="name" wire:model.blur="virtual_charge" type="number" placeholder="Enter charge" autocomplete="off" class="no-spinner rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                    </div>
                                    <div class="flex flex-col gap-1 md:gap-2 mt-3">
                                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Room/Meeting Link</label>
                                        <textarea name="" id="" rows="3" wire:model.blur="virtual_address" data-gramm="false" class="rounded-md border-[var(--color-input-border)] w-full transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" placeholder="Write here" autocomplete="off"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="mt-8 w-full bg-[#22C55E] hover:bg-[#16A34A] text-white font-bold py-3 rounded-md lg:rounded-xl transition-colors duration-200 text-base lg:text-lg shadow focus:outline-none focus:ring-2 focus:ring-[#22C55E] focus:ring-offset-2">
                                Save Schedule
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>
