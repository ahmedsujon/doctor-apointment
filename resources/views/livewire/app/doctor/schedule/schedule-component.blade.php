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
                    <a href="{{ route('doctor.createNewSchedule') }}" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/calendar-white.svg') }}" loading="lazy" alt="calender icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Add Schedule</span>
                    </a>
                </div>
            </div>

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
                selectable: true,
                selectMirror: false,
                select: function(arg) {},
                eventClick: function(arg) {},
                editable: false,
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
                // eventClick: function(info) {
                // info.jsEvent.preventDefault();

                // if (info.event.id) {
                // @this.scheduleInfo(info.event.id);
                // }

                // Show modal
                // const modal = document.getElementById('departmentDialog');
                // if (modal) modal.showModal();

                // Pass event details into modal
                // document.getElementById('eventTitle').innerText = info.event.title;
                // document.getElementById('eventDate').innerText = info.event.start.toLocaleString();

                // const avatar = document.getElementById('eventAvatar');
                // if (avatar && info.event.extendedProps.avatar) {
                //     avatar.src = info.event.extendedProps.avatar;
                // }
                // },
                eventContent: function(arg) {
                    // Custom rendering for user info, image, icons
                    let html = "";
                    if (!arg.event.extendedProps.avatar) {
                        const getUserName = arg.event.title.charAt(0).toUpperCase();
                        html += `<div class="flex items-center justify-center size-6  xl:size-10 rounded-full bg-blue-100 text-blue-800  font-bold">${getUserName}</div>`;
                    }
                    if (arg.event.extendedProps.avatar) {
                        html += `<img src="${arg.event.extendedProps.avatar}" alt="Avatar" class='size-6 xl:size-10 rounded-full object-top'>`;
                    }
                    html += `
                        <div>
                        <span class='inline-block  text-xs lg:text-sm font-semibold lg:font-black whitespace-break-spaces w-full'>${arg.event.title}</span><br>
                        <span class='text-[10px] lg:text-xs font-semibold  '>${arg.timeText}</span>
                        </div>
                    `;
                    if (arg.event.extendedProps.icon) {
                        html += `<img src="${arg.event.extendedProps.icon}" alt="Avatar" class='absolute -top-1.5 xl:-left-1 max-xl:-right-1 max-w-4'>`;
                    }
                    return {
                        html: `<div class="grid grid-cols-1 xl:grid-cols-[auto_1fr] items-center flex-wrap gap-2 ${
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

            // // Create a new image element of filter buttoon
            // const targetFitlerButton = document.querySelector(
            //     ".fc-myCustomButton-button"
            // );
            // targetFitlerButton.setAttribute("popovertarget", "calender-filter-1");
            // targetFitlerButton.setAttribute(
            //     "style",
            //     "anchor-name: --calender-filter-1"
            // );

            // targetFitlerButton.innerHTML = `<img
        //     src="/assets/icons/admin/page_info.svg"
        //     loading="lazy"
        //     alt="filter icon"
        //     class="max-w-6"
        // />`;
        });
    </script>
    <script>
        window.addEventListener('showScheduleInfoModal', event => {
            document.getElementById('scheduleInfoModal').show();
        });
    </script>
@endpush
