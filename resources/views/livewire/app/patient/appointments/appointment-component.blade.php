<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Appointment Request
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('doctor.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Appointment</li>
                        </ul>
                    </div>
                </div>
                {{-- <div class="grid grid-cols-2 sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    <a href="{{ route('bookAppointmentSchedule', ['type' => 'd', 'user_id' => authUserId()]) }}" class="flex items-center max-sm:justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#e2e8f080] hover:bg-gray-200 [&.active]:bg-[#115069] [&.active]:*:data-request-icon:text-white [&.active]:*:data-request-label:text-white [&.active]:*:data-request-label:font-bold [&.active]:pointer-events-none">
                        <span wire:ignore><i data-request-icon data-lucide="calendar-plus" class="text-[#52525B] max-w-4 lg:max-w-5"></i></span>
                        <span data-request-label class="text-sm font-medium text-[#52525B] md:mr-2">
                            New Appointment</span>
                    </a>
                </div> --}}
            </div>
            <div data-tabs>
                <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 mt-5 md:mt-8">
                    <div class="flex items-center flex-wrap gap-0.5 rounded-md md:rounded-lg p-1 bg-[#E2E8F0]">
                        <button type="button" wire:ignore.self data-tab="pending" onclick="@this.setFilterStatus('pending')" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 active [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Pending
                        </button>
                        <button type="button" wire:ignore.self data-tab="active" onclick="@this.setFilterStatus('active')" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Active
                        </button>
                        <button type="button" wire:ignore.self data-tab="past" onclick="@this.setFilterStatus('past')" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Past
                        </button>
                        <button type="button" wire:ignore.self data-tab="cancelled" onclick="@this.setFilterStatus('cancelled')" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Cancelled
                        </button>
                    </div>
                    <div wire:ignore class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-3 xl:gap-4">
                        <div class="flex items-center gap-1 cursor-pointer border border-[#E2E8F0] rounded-md md:rounded-lg px-2 md:px-3 h-8 md:h-10 transition-colors hover:bg-gray-300" id="dateRangeFilter">
                            <img src="{{ asset('assets/icons/admin/calendar_today.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-6" />
                            <span class="text-sm font-medium text-[#011C28]"></span>
                            <i data-lucide="chevron-down" class="max-w-4 lg:max-w-5 xl:ml-1"></i>
                        </div>
                    </div>
                </div>
                <div class="pt-2">
                    <div class="active">
                        @if ($appointments->count() > 0)
                            @foreach ($appointments as $appointment)
                                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-[1fr_0.8fr_auto] items-center gap-y-5 sm:gap-y-8 p-3 md:px-4 md:py-3 lg:px-5 lg:py-4.5 rounded-md lg:rounded-lg bg-white mt-3">
                                    <div class="grid grid-cols-[auto_1fr] items-center gap-2 md:gap-3 h-full sm:border-r sm:border-[#E2E8F0] sm:pr-3 md:pr-4 lg:pr-6 xl:pr-10 max-sm:col-span-2">
                                        <div class="flex items-center justify-center size-10 lg:size-12 rounded-full bg-gray-200 overflow-hidden">
                                            @if (getUserByID($appointment->user_id)->avatar)
                                                <img src="{{ asset(getUserByID($appointment->user_id)->avatar) }}" loading="lazy" alt="user image" class="size-full object-top" />
                                            @else
                                                <div class="user_img chat-avatar" style="width: 35px; height: 35px;">
                                                    <img src="{{ asset('custom-assets/images/place-holder.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                {{ getUserByID($appointment->user_id)->full_name }}
                                            </p>

                                            <div class="flex items-center flex-wrap gap-2 mt-0.5">
                                                <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:-translate-y-1/2 before:size-1.5 before:rounded-full before:bg-[#94A3B8] max-xl:pl-3 xl:before:hidden">
                                                    <img src="{{ asset('assets/icons/admin/call.svg') }}" loading="lazy" alt="call" class="max-w-4 md:max-w-5" />

                                                    <a href="tel:+{{ $appointment->phone }}" class="inline-block text-xs md:text-sm font-medium text-[#52525B] hover:opacity-80">{{ $appointment->phone }}</a>
                                                </div>
                                                <div class="grid grid-cols-[16px_1fr] md:grid-cols-[20px_1fr] items-center gap-1 relative before:content-[''] before:absolute before:top-1/2 before:left-0 before:-translate-y-1/2 before:size-1.5 before:rounded-full before:bg-[#94A3B8] pl-3 xl:pl-4">
                                                    <img src="{{ asset('assets/icons/admin/mail.svg') }}" loading="lazy" alt="mail" class="max-w-4 md:max-w-5" />

                                                    <a href="mailto:{{ $appointment->email }}" class="text-xs md:text-sm font-semibold text-[#52525B] hover:opacity-80">{{ $appointment->email }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="sm:border-r sm:border-[#E2E8F0] h-full sm:px-3 md:px-4 lg:px-6 xl:px-10 max-sm:col-span-2">
                                        <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                            <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                                {{ \Carbon\Carbon::parse($appointment->date)->format('d F Y (D)') }} | {{ $appointment->time }}
                                            </p>
                                        </div>

                                        @if ($appointment->attend_type == 'inperson')
                                            <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                                <img src="{{ asset('assets/icons/admin/home_health-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5">
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">In-Person</span>
                                            </div>
                                        @else
                                            <div class="flex items-center flex-wrap gap-1 md:mt-2">
                                                <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="video cam icon" class="max-w-4 md:max-w-5" />
                                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Virtual</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center sm:justify-end flex-wrap gap-2 h-full sm:max-md:pr-3 xl:pl-10 max-sm:col-span-2 sm:max-xl:col-span-3">
                                        <a href="{{ route('patient.patientAppointmentDetails', ['id' => $appointment->id]) }}" class="flex items-center justify-center gap-1 text-xs md:text-sm font-medium lg:font-bold text-white max-md:py-2 px-2 lg:px-3.5 h-8 md:h-10 xl:h-11 rounded bg-[#16A34A] hover:opacity-80">
                                            Details
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="flex flex-col justify-center items-center h-full" style="height: 300px;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mb-3 w-12 h-12 text-[#94A3B8]" fill="none" viewBox="0 0 48 48">
                                    <rect width="40" height="28" x="4" y="12" rx="4" fill="#F1F5F9" />
                                    <rect width="36" height="20" x="6" y="16" rx="2" fill="#E2E8F0" />
                                    <path d="M14 8v8M34 8v8" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" />
                                    <rect x="18" y="24" width="12" height="2" rx="1" fill="#94A3B8" />
                                </svg>
                                <p class="text-sm md:text-base font-medium text-[#52525B]">No appointments found</p>
                            </div>
                        @endif

                        <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 mt-6">
                            <div wire:ignore class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                                <select class="niceSelect w-[68px] sortingValue">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                    <option value="100">100</option>
                                </select>
                                <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                                    Rows per page
                                </p>
                            </div>
                            <div class="flex items-center flex-wrap gap-1">
                                {{ $appointments->links('livewire.app-pagination') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
@push('scripts')
    <script type="text/javascript">
        $(function() {
            var start = moment().subtract(29, "days");
            var end = moment();
            // const maxDate =  moment()

            function cb(start, end) {
                $("#dateRangeFilter span").html(
                    start.format("MMM D, YY") + " - " + end.format("MMM D, YY")
                );
            }

            $("#dateRangeFilter").daterangepicker({
                    startDate: start,
                    endDate: end,
                    // maxDate: maxDate,
                    ranges: {
                        Today: [moment(), moment()],
                        Yesterday: [
                            moment().subtract(1, "days"),
                            moment().subtract(1, "days"),
                        ],
                        "Last 7 Days": [moment().subtract(6, "days"), moment()],
                        "Last 30 Days": [moment().subtract(29, "days"), moment()],
                        "This Month": [
                            moment().startOf("month"),
                            moment().endOf("month"),
                        ],
                        "Last Month": [
                            moment().subtract(1, "month").startOf("month"),
                            moment().subtract(1, "month").endOf("month"),
                        ],
                    },
                },
                cb
            );

            cb(start, end);
        });
    </script>
    <script>
        $(document).ready(function() {
            $('.sortingValue').on('change', function() {
                var value = $(this).val();
                @this.set('sortingValue', value);
            });
        });
    </script>
@endpush
