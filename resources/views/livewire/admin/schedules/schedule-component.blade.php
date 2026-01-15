<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <!-- Calender Section  -->
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Schedules
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Schedule</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    {{-- <div class="flex items-center flex-wrap gap-1 max-sm:col-span-2">
                        <img src="{{ asset('assets/icons/admin/schedule.svg') }}" loading="lazy" alt="schedule icon" class="max-w-5" />
                        <p class="text-sm font-medium text-[#011C28]">
                            Mon - Fri (9:00 AM - 8:00 PM)
                        </p>
                    </div> --}}
                    <div>
                        <button class="grid grid-cols-[auto_1fr_auto] items-center gap-1.5 border border-[#E2E8F0] px-2.5 py-2 lg:py-[9px] rounded-md md:rounded-lg w-full sm:max-w-48 transition-colors hover:bg-gray-200" popovertarget="schedule-doctor-1" style="anchor-name: --schedule-doctor-1">
                            <div class="flex items-center justify-center size-6 rounded-full overflow-hidden bg-gray-200">
                                @if ($selectedDoctor && $selectedDoctor->avatar)
                                    <img src="{{ asset($selectedDoctor->avatar) }}" loading="lazy" alt="doctor avatar" class="w-full h-6 object-cover" />
                                @else
                                    <img src="{{ asset('custom-assets/images/profile.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                @endif
                            </div>
                            <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">
                                {{ $selectedDoctor ? $selectedDoctor->full_name : 'All Doctors' }}
                            </span>
                            <i data-lucide="chevron-down" class="max-w-4"></i>
                        </button>
                        <div class="dropdown sm:dropdown-end menu w-60 rounded-box bg-base-100 shadow-sm mt-1" popover id="schedule-doctor-1" style="position-anchor: --schedule-doctor-1">
                            <div class="relative">
                                <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 left-2" />

                                <input wire:model.live.debounce.300ms="doctorSearchTerm" name="search" type="search" placeholder="Search doctor" class="rounded-md border-[#CBD5E1] w-full h-9 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-3" />
                            </div>
                            <div class="max-h-60 space-y-1 mt-4 overflow-auto">
                                <button type="button" wire:click="selectDoctor('')" onclick="document.getElementById('schedule-doctor-1').hidePopover()" class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200 {{ $selectedDoctorId === null ? 'bg-gray-100' : '' }}">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden bg-gray-200">
                                        <img src="{{ asset('custom-assets/images/profile.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">All Doctors</span>
                                </button>
                                @forelse ($doctors as $doctor)
                                    <button type="button" wire:click="selectDoctor({{ $doctor->id }})" onclick="document.getElementById('schedule-doctor-1').hidePopover()" class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200 {{ $selectedDoctorId == $doctor->id ? 'bg-gray-100' : '' }}">
                                        <div class="flex items-center justify-center size-6 rounded-full overflow-hidden bg-gray-200">
                                            @if ($doctor->avatar)
                                                <img src="{{ asset($doctor->avatar) }}" loading="lazy" alt="doctor avatar" class="w-full h-6 object-cover" />
                                            @else
                                                <img src="{{ asset('custom-assets/images/profile.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                            @endif
                                        </div>
                                        <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">{{ $doctor->full_name }}</span>
                                    </button>
                                @empty
                                    <div class="px-2.5 py-2 text-sm text-[#52525B] text-center">
                                        No doctors found
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                    {{-- <a href="{{ route('admin.assignSchedules') }}" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/calendar-white.svg') }}" loading="lazy" alt="calender icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Assign Schedule</span>
                    </a> --}}
                </div>
            </div>

            <div id="calendarEventsData" data-events="{{ $events }}" style="display: none;"></div>

            <div class="calender_full_area" wire:ignore>
                <div id="calendarFull"></div>
                {{-- <ul class="dropdown dropdown-end menu w-52 rounded-box bg-base-100 shadow-sm mt-2" popover id="calender-filter-1" style="position-anchor: --calender-filter-1">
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
                </ul> --}}
            </div>
        </section>
    </main>

    <style>
        /* Make calendar events smaller and disable drag */
        .fc-event {
            cursor: pointer !important;
            padding: 2px 4px !important;
            margin: 1px 0 !important;
            font-size: 11px !important;
            line-height: 1.2 !important;
            min-height: auto !important;
        }

        .fc-event-main {
            padding: 0 !important;
        }

        .fc-event-wrapper {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 0;
        }

        .fc-event-avatar,
        .fc-event-avatar-initial {
            width: 16px !important;
            height: 16px !important;
            min-width: 16px !important;
            flex-shrink: 0;
        }

        .fc-event-avatar {
            border-radius: 50%;
            object-fit: cover;
        }

        .fc-event-avatar-initial {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #dbeafe;
            color: #1e40af;
            font-size: 10px;
            font-weight: bold;
        }

        .fc-event-content {
            display: flex;
            flex-direction: column;
            gap: 1px;
            flex: 1;
            min-width: 0;
        }

        .fc-event-title {
            font-size: 10px !important;
            font-weight: 600;
            line-height: 1.2;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .fc-event-time {
            font-size: 9px !important;
            font-weight: 500;
            line-height: 1.2;
            opacity: 0.8;
        }

        .fc-event-icon {
            width: 12px;
            height: 12px;
            flex-shrink: 0;
        }

        /* Disable drag cursor */
        .fc-event-draggable {
            cursor: default !important;
        }

        .fc-event.fc-event-draggable {
            cursor: default !important;
        }

        /* Smaller event dots in month view */
        .fc-daygrid-event {
            padding: 2px 4px !important;
            margin: 1px 0 !important;
        }

        /* Prevent text selection during drag attempts */
        .fc-event,
        .fc-event-main {
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }

        /* Time grid events */
        .fc-timegrid-event {
            padding: 2px 4px !important;
            font-size: 11px !important;
        }

        .fc-timegrid-event .fc-event-main {
            padding: 0 !important;
        }
    </style>

    <!--  Schedule Info Dialog -->
    <dialog wire:ignore.self id="scheduleInfoModal" class="modal">
        <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0_20px_55px_20px_rgba(0,0,0,0.07)] w-full max-w-[1200px] h-[80vh]">
            <!-- Header -->
            <div class="grid grid-cols-[1fr_auto] items-center gap-2 p-3 md:p-4 xl:p-5 bg-[#F1F5F9] border-b border-gray-200">
                <h3 class="text-base md:text-lg font-bold lg:font-black text-[#011C28] text-start">
                    Add Clinic Area or Department
                </h3>
                <form method="dialog">
                    <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:size-9 shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                        <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                    </button>
                </form>
            </div>

            <!-- Modal Content -->
            <div class="p-4 md:p-6 xl:p-8 bg-white">
                <!-- 👉 Add your form fields or schedule details here -->
                <p class="text-sm text-gray-600">Modal content goes here...</p>
            </div>

            <!-- Footer / Actions -->
            <div class="modal-action p-3 md:p-4 xl:p-5 mt-0 bg-[#F1F5F9] border-t border-gray-200">
                <form method="dialog">
                    <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Cancel</span>
                    </button>
                </form>
                <button type="button" wire:click.prevent="storeDepartmentData" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-8 lg:h-9 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                    <span class="text-sm font-medium lg:font-bold">
                        {!! loadingStateWithText('storeDepartmentData', 'Save', '#fff') !!}
                    </span>
                </button>
            </div>
        </div>

        <form method="dialog" class="modal-backdrop">
            <button>close</button>
        </form>
    </dialog>

</div>
@push('scripts')
    <script src="{{ asset('assets/plugin/fullCalender/full-calender.min.js') }}"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            //Calender
            var calendarEl = document.getElementById("calendarFull");
            const jsonData = @json($events);
            const today = new Date();
            const initDate = today.toISOString().split('T')[0];

            var calendar = new FullCalendar.Calendar(calendarEl, {
                customButtons: {
                    myCustomButton: {
                        text: "",
                        click: function() {},
                    },
                },
                headerToolbar: {
                    left: "today prev,next title",
                    right: "dayGridMonth,timeGridWeek,timeGridDay", // myCustomButton
                },
                buttonText: {
                    today: "Today",
                    month: "Month",
                    week: "Week",
                    day: "Day",
                },
                timeZone: "local",
                //  initialView: 'timeGridWeek',
                initialDate: initDate,
                navLinks: true, // can click day/week names to navigate views
                selectable: false,
                selectMirror: false,
                select: function(arg) {},
                eventClick: function(arg) {},
                editable: false,
                eventStartEditable: false,
                eventDurationEditable: false,
                eventResizableFromStart: false,
                dayMaxEvents: 2, // allow "more" link when too many events
                height: "auto",
                displayEventEnd: true,
                eventTimeFormat: {
                    // Use this to format the event time display
                    hour: "2-digit",
                    minute: "2-digit",
                    meridiem: false, // Set to true for AM/PM format
                    hour12: false, // Set to true if you want to show 12-hour format
                },
                events: JSON.parse(jsonData),
                eventContent: function(arg) {
                    // Custom rendering for user info, image, icons
                    let html = "";
                    if (!arg.event.extendedProps.avatar) {
                        const getUserName = arg.event.title.charAt(0).toUpperCase();
                        html += `<div class="fc-event-avatar-initial">${getUserName}</div>`;
                    }
                    if (arg.event.extendedProps.avatar) {
                        html += `<img src="${arg.event.extendedProps.avatar}" alt="Avatar" class='fc-event-avatar'>`;
                    }
                    html += `
                        <div class="fc-event-content">
                        <span class='fc-event-title'>${arg.event.title}</span>
                        <span class='fc-event-time'>${arg.timeText}</span>
                        </div>
                    `;
                    if (arg.event.extendedProps.icon) {
                        html += `<img src="${arg.event.extendedProps.icon}" alt="Avatar" class='fc-event-icon'>`;
                    }
                    return {
                        html: `<div class="fc-event-wrapper ${
                    arg.event.extendedProps.icon
                    ? "event-" + arg.event.extendedProps.icon
                    : ""
                }">${html}</div>`,
                    };
                },
            });

            calendar.render();

            // Create a new image element of today buttoon
            const targetDiv = document.querySelector(".fc-today-button");
            const newImage = document.createElement("img");

            // Set image attributes
            newImage.src = "/assets/icons/admin/calendar_today.svg";
            newImage.alt = "calender icon";
            newImage.style.maxWidth = "22px";

            targetDiv.prepend(newImage);

            // Store calendar reference globally for event updates
            window.adminScheduleCalendar = calendar;
        });
    </script>
    <script>
        window.addEventListener('showScheduleInfoModal', event => {
            document.getElementById('scheduleInfoModal').show();
        });

        // Function to update calendar with fresh events
        function updateCalendarEvents() {
            if (window.adminScheduleCalendar) {
                const eventsDataEl = document.getElementById('calendarEventsData');
                if (eventsDataEl) {
                    const eventsData = eventsDataEl.getAttribute('data-events');
                    window.adminScheduleCalendar.removeAllEvents();
                    try {
                        const events = JSON.parse(eventsData);
                        events.forEach(event => {
                            window.adminScheduleCalendar.addEvent(event);
                        });
                    } catch (e) {
                        console.error('Error parsing events:', e);
                    }
                }
            }
        }

        // Listen for reloadCalendar event from Livewire
        document.addEventListener('livewire:init', () => {
            Livewire.on('reloadCalendar', () => {
                // Wait for Livewire to update the DOM, then update calendar
                setTimeout(updateCalendarEvents, 300);
            });
        });

        // Also handle if Livewire is already initialized
        if (typeof Livewire !== 'undefined' && typeof Livewire.on === 'function') {
            Livewire.on('reloadCalendar', () => {
                setTimeout(updateCalendarEvents, 300);
            });
        }

        // Update calendar when Livewire morphs (component re-renders)
        Livewire.hook('morph.updated', ({
            el,
            component
        }) => {
            // Only update if the events container exists and was updated
            const eventsDataEl = document.getElementById('calendarEventsData');
            if (eventsDataEl && window.adminScheduleCalendar) {
                setTimeout(updateCalendarEvents, 100);
            }
        });
    </script>
@endpush
