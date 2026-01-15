<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Payment History
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('patient.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Payment History</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-2">
                    <div class="flex items-center gap-1 max-sm:col-span-2 cursor-pointer border border-[#E2E8F0] rounded-md md:rounded-lg px-2 md:px-3 h-9 lg:h-11 transition-colors hover:bg-gray-300" id="dateRangeFilter">
                        <img src="{{ asset('assets/icons/admin/calendar_today.svg') }}" loading="lazy" alt="calender icon" class="max-w-4 lg:max-w-6" />
                        <span class="text-sm font-medium text-[#011C28]"></span>
                        <i data-lucide="chevron-down" class="max-w-4 lg:max-w-5 xl:ml-1"></i>
                    </div>
                    <a href="/admin-assign-schedule.html" class="flex items-center justify-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/download-white.svg') }}" loading="lazy" alt="download icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Export</span>
                    </a>
                </div>
            </div>
            <div class="p-2 rounded-md md:rounded-xl lg:rounded-2xl border border-[#F8FAFC] bg-white mt-6">
                <div class="overflow-x-auto">
                    <table class="table">
                        <!-- head -->
                        <thead>
                            <tr class="border-none bg-[#F1F5F9]">
                                <th class="px-2 py-2 rounded-tl md:rounded-tl-[8px] rounded-bl md:rounded-bl-[8px]">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 md:pl-3">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <span class="text-sm font-semibold text-[#011C28]">Invoices No.</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Date</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Activity</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Status</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="px-2 py-2">
                                    <div class="flex items-center justify-end flex-wrap gap-2">
                                        <span class="text-sm font-semibold text-[#011C28]">Amount</span>
                                        <button type="button" class="flex items-center justify-center rounded-full size-8 transition-all hover:bg-gray-300">
                                            <svg width="10" height="19" viewBox="0 0 10 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <!-- For Actve Short
                           replace it fill="#94A3B8"
                          -->
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
                                                <!-- For Actve Short
                           replace it  fill="#011C28"
                          -->
                                                <path d="M9.32337 10.6094H0.675781L4.99943 18.6091L9.32337 10.6094Z" fill="#94A3B8" />
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th align="right" class="px-2 py-2 rounded-tr md:rounded-tr-[8px] rounded-br md:rounded-br-[8px]">
                                    <span class="inline-block text-sm font-semibold text-[#011C28] text-end pr-2">Action</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($paymentHistory as $item)
                                <tr>
                                    <td class="p-2 md:p-3">
                                        <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                            <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                            <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                                INV{{ $item->id }}
                                            </p>
                                        </div>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                            {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y, h:ia') }}
                                        </p>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-28">
                                            Appointment Fee
                                        </p>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <div class="flex min-w-24">
                                            <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#00b93e29] px-2.5 py-1 bg-[#00b93e14]">
                                                <span class="inline-block basis-2 size-2 rounded-full bg-[#16A34A]"></span>
                                                <span class="text-xs md:text-sm font-bold text-[#15803D]">Success</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <p class="text-xs md:text-sm font-bold text-[#15803D] text-end min-w-24">
                                            +${{ $item->amount }}
                                        </p>
                                    </td>
                                    <td class="p-2 md:p-3">
                                        <div class="flex justify-end flex-wrap gap-1 min-w-[70px] lg:min-w-[84px]">
                                            <button type="button" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                <img src="{{ asset('assets/icons/admin/download.svg') }}" loading="lazy" alt="download icon" class="max-w-5 lg:max-w-6" />
                                            </button>
                                            <a href="#" class="flex items-center justify-center rounded size-8 lg:size-10 transition-colors bg-[#F1F5F9] hover:bg-gray-200">
                                                <img src="{{ asset('assets/icons/admin/visibility.svg') }}" loading="lazy" alt="visiblity icon" class="max-w-5 lg:max-w-6" />
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                    {{-- <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                        <select class="niceSelect w-[68px]">
                            <option selected>10</option>
                            <option>20</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                        <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                            Rows per page
                        </p>
                    </div> --}}
                    <div class="flex items-center flex-wrap gap-1">
                        {{-- {{ $paymentHistory->links('livewire.app-pagination') }} --}}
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
@endpush
