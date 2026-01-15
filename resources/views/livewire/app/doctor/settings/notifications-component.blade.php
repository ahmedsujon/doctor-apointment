<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('doctor.doctorSettings') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Notification Settings
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('doctor.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('doctor.doctorSettings') }}">Account Settings</a>
                                </li>
                                <li class="text-[#52525B]">Notifications</li>
                            </ul>
                        </div>
                    </div>
                </div>
                {{-- <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    <div class="relative sm:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11
                        transition text-sm font-medium placeholder-[#94A3B8] focus:outline
                        focus:outline-[var(--color-primary)] pl-9 pr-2" />
                    </div>
                    <a href="/admin-assign-schedule.html" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/support.svg') }}" loading="lazy" alt="support icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Need Help?</span>
                    </a>
                </div> --}}
            </div>
            <div class="max-w-[840px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px]">
                <div class="grid grid-cols-1 sm:grid-cols-[1fr_auto] items-start gap-3 md:gap-5 xl:gap-7">
                    <div>
                        <h4 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Notification Preferences
                        </h4>
                        <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                            Configure how you want to receive notifications about system
                            activities, user actions, and clinic updates.
                        </p>
                    </div>
                    <div>
                        {{-- <button type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                            <i data-lucide="history" class="max-w-5 lg:max-w-6"></i>
                            <span class="text-sm font-medium lg:font-bold">Reset to Default</span>
                        </button> --}}
                    </div>
                </div>
                <div class="space-y-2 mt-5 lg:mt-6">
                    <div class="grid grid-cols-[auto_1fr] sm:grid-cols-[auto_1fr_auto] items-start gap-4 rounded-md md:rounded-lg lg:rounded-xl border border-[#E2E8F0] p-3 md:p-4 lg:p-5 xl:p-6">
                        <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#4c95b233]">
                            <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" class="max-w-5 lg:max-w-6" alt="calender icon" />
                        </div>
                        <div>
                            <p class="text-base md:text-lg font-bold lg:font-black text-[#52525B]">
                                Appointment Reminder
                            </p>
                            <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                Never miss your appointment—get notified in time.
                            </p>
                            <div class="flex items-center flex-wrap gap-2 mt-6 lg:mt-10" wire:ignore>
                                <p class="flex items-center flex-wrap gap-2 text-xs md:text-sm font-semibold text-[#94A3B8]">
                                    <img src="{{ asset('assets/icons/doctor/alarm.svg') }}" loading="lazy" alt="alerm icon" class="max-w-5 lg:ma-w-6" />
                                    <span>Reminder</span>
                                </p>
                                <select id="role" name="role" class="choices">
                                    <option value="">Instantly (real-time)</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex sm:flex-col max-sm:items-center gap-3 max-sm:col-span-2">
                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    Email
                                </p>
                                <input type="checkbox" wire:click="changeStatus('appointment_reminder_email')" {{ $notification->appointment_reminder_email ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    In-App
                                </p>
                                <input type="checkbox" wire:click="changeStatus('appointment_reminder_app')" {{ $notification->appointment_reminder_app ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    SMS
                                </p>
                                <input type="checkbox" wire:click="changeStatus('appointment_reminder_sms')" {{ $notification->appointment_reminder_sms ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] sm:grid-cols-[auto_1fr_auto] items-start gap-4 rounded-md md:rounded-lg lg:rounded-xl border border-[#E2E8F0] p-3 md:p-4 lg:p-5 xl:p-6">
                        <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-[#4c95b233]">
                            <img src="{{ asset('assets/icons/admin/edit_calendar.svg') }}" loading="lazy" class="max-w-5 lg:max-w-6" alt="calender icon" />
                        </div>
                        <div>
                            <p class="text-base md:text-lg font-bold lg:font-black text-[#52525B]">
                                Appointment canceled/rescheduled
                            </p>
                            <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                Alerts when an appointment is canceled or changed.
                            </p>
                            <div class="flex items-center flex-wrap gap-2 mt-6 lg:mt-10" wire:ignore>
                                <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                    Notification Frequency
                                </p>
                                <select id="role" name="role" class="choices">
                                    <option value="">Instantly (real-time)</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex sm:flex-col max-sm:items-center gap-3 max-sm:col-span-2">
                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    Email
                                </p>
                                <input type="checkbox" wire:click="changeStatus('reschedule_email')" {{ $notification->reschedule_email ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    In-App
                                </p>
                                <input type="checkbox" wire:click="changeStatus('reschedule_app')" {{ $notification->reschedule_app ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                            <div class="flex justify-end items-center flex-wrap gap-1">
                                <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                    SMS
                                </p>
                                <input type="checkbox" wire:click="changeStatus('reschedule_sms')" {{ $notification->reschedule_sms ? 'checked' : '' }} class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Grab all select elements with .choices
            const selects = document.querySelectorAll("select.choices");

            selects.forEach((select) => {
                const choice = new Choices(select, {
                    removeItemButton: select.hasAttribute("multiple"), // only add remove btn for multiple select
                    searchEnabled: true,
                    searchPlaceholderValue: "Search..",
                    itemSelectText: "", // hides default text
                    placeholder: true,
                    allowHTML: true,
                });
                // choice.showDropdown(); //default open

                // Handle change event for backend debugging
                select.addEventListener("change", (e) => {
                    console.log("Changed:", select.name, e.target.value);
                });
            });

            var picker = new Pikaday({
                field: document.getElementById("myDatepicker"),
            });
        });
    </script>
@endpush
