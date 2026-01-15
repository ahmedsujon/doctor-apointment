<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <!-- Doctor Overview Section  -->
        <section class="grid sm:grid-cols-3 gap-3">
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#56ccf280]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/add_card.svg') }}" loading="lazy" alt="add card icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        <span class="font-medium lg:font-semibold">$ </span>12,250
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Total Earnings
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#ffe37e80]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/payment_arrow_down.svg') }}" loading="lazy" alt="payment arrow icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        <span class="font-medium lg:font-semibold">$ </span> 10,000
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Total Payouts
                    </p>
                </div>
            </div>
            <div class="grid grid-cols-[auto_1fr] items-center gap-3 p-3 md:p-4 xl:p-6 rounded-md md:rounded-xl lg:rounded-2xl bg-[#6fcf9780]">
                <div class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full bg-white">
                    <img src="{{ asset('assets/icons/admin/account_balance_wallet.svg') }}" loading="lazy" alt="wallet icon" class="max-lg:max-w-5" />
                </div>
                <div>
                    <div class="text-2xl lg:text-[28px] font-bold lg:font-black text-[#011C28]">
                        <span class="font-medium lg:font-semibold">$ </span> 2,250
                    </div>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] mt-0.5">
                        Balance Available for Use
                    </p>
                </div>
            </div>
        </section>

        <!-- Doctor List Table Section  -->
        <section class="mt-5 lg:mt-6">
            <div class="relative flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4">
                <div>
                    <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                        Earnings & Payouts
                    </h3>
                    <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                        <ul>
                            <li>
                                <a href="{{ route('admin.dashboard') }}">Home</a>
                            </li>
                            <li class="text-[#52525B]">Earnings & Payouts</li>
                        </ul>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-2">
                    <div class="relative sm:max-w-40 md:max-w-48 xl:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search" type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-2" />
                    </div>
                    <button type="button" class="flex items-center flex-wrap gap-1 px-2 sm:px-3 xl:px-3.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300 max-sm:absolute max-sm:top-0 max-sm:right-12">
                        <img src="{{ asset('assets/icons/admin/download.svg') }}" loading="lazy" alt="download icon" class="max-w-5 md:max-w-6" />
                        <span class="text-sm font-medium text-[#011C28]">Export</span>
                    </button>
                    <a href="/admin-assign-schedule.html" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/paid-white.svg') }}" loading="lazy" alt="paid icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Withdraw Balance</span>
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
                                                <path d="M9.32337 8.60938H0.675781L4.99943 0.609606L9.32337 8.60938Z" fill="#011C28" />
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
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
                                        +$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-28">
                                        Appointment Fee
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <div class="flex min-w-24">
                                        <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#fdca2129] px-2.5 py-1 bg-[#fdca2114]">
                                            <span class="inline-block basis-2 size-2 rounded-full bg-[#D97706]"></span>
                                            <span class="text-xs md:text-sm font-bold text-[#D97706]">Pending</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] text-end min-w-24">
                                        +$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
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
                                    <p class="text-xs md:text-sm font-bold text-[#EF4444] text-end min-w-24">
                                        -$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-28">
                                        Appointment Fee
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <div class="flex min-w-24">
                                        <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#b9001229] px-2.5 py-1 bg-[#b9001214]">
                                            <span class="inline-block basis-2 size-2 rounded-full bg-[#F87171]"></span>
                                            <span class="text-xs md:text-sm font-bold text-[#EF4444]">Cancelled</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] text-end min-w-24">
                                        +$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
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
                                        +$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-28">
                                        Appointment Fee
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <div class="flex min-w-24">
                                        <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#fdca2129] px-2.5 py-1 bg-[#fdca2114]">
                                            <span class="inline-block basis-2 size-2 rounded-full bg-[#D97706]"></span>
                                            <span class="text-xs md:text-sm font-bold text-[#D97706]">Pending</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] text-end min-w-24">
                                        +$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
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
                                    <p class="text-xs md:text-sm font-bold text-[#EF4444] text-end min-w-24">
                                        -$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-28">
                                        Appointment Fee
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <div class="flex min-w-24">
                                        <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#b9001229] px-2.5 py-1 bg-[#b9001214]">
                                            <span class="inline-block basis-2 size-2 rounded-full bg-[#F87171]"></span>
                                            <span class="text-xs md:text-sm font-bold text-[#EF4444]">Cancelled</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] text-end min-w-24">
                                        +$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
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
                                    <p class="text-xs md:text-sm font-bold text-[#EF4444] text-end min-w-24">
                                        -$20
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
                            <tr>
                                <td class="p-2 md:p-3">
                                    <div class="flex items-center flex-wrap gap-3 pl-2 min-w-[250px] md:min-w-40">
                                        <input type="checkbox" class="checkbox w-4 md:w-5 h-4 md:h-5 rounded-[2px] border-2 border-[#3F3F46]" />
                                        <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-20">
                                            INV2554825
                                        </p>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] min-w-32">
                                        12/11/2024, 11:03PM
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-medium text-[#52525B] min-w-28">
                                        Appointment Fee
                                    </p>
                                </td>
                                <td class="p-2 md:p-3">
                                    <div class="flex min-w-24">
                                        <div class="flex items-center gap-1 rounded-md md:rounded-lg border border-[#b9001229] px-2.5 py-1 bg-[#b9001214]">
                                            <span class="inline-block basis-2 size-2 rounded-full bg-[#F87171]"></span>
                                            <span class="text-xs md:text-sm font-bold text-[#EF4444]">Cancelled</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-2 md:p-3">
                                    <p class="text-xs md:text-sm font-semibold text-[#52525B] text-end min-w-24">
                                        +$20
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
                        </tbody>
                    </table>
                </div>
                <div class="flex justify-between items-center flex-wrap max-sm:flex-col gap-4 border-t border-[#E2E8F0] pt-6 lg:pt-7 pl-4 lg:pl-5 pr-4 lg:pr-5 pb-4 lg:pb-5">
                    <div class="flex items-center flex-wrap gap-2 lg:gap-3 max-sm:order-2">
                        <select class="niceSelect w-[68px]">
                            <option selected>10</option>
                            <option>20</option>
                            <option>50</option>
                            <option>100</option>
                        </select>
                        <p class="text-sm md:text-base font-bold lg:font-semibold text-[#52525B]">
                            Rows per page
                        </p>
                    </div>
                    <div class="flex items-center flex-wrap gap-1">
                        <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none" disabled>
                            <i data-lucide="chevron-left" class="max-lg:max-w-4"></i>
                        </button>
                        <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] active [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                            1
                        </a>
                        <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                            2
                        </a>
                        <div class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden pointer-events-none">
                            ...
                        </div>
                        <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                            9
                        </a>
                        <a href="#" class="flex items-center justify-center text-xs md:text-sm font-medium lg:font-bold text-[#52525B] size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-gray-200 [&.active]:bg-[#4c95b233] [&.active]:text-[#011C28] [&.active]:pointer-events-none">
                            10
                        </a>
                        <button type="button" class="flex items-center justify-center size-8 lg:size-10 rounded border border-[#E2E8F0] overflow-hidden transition-all hover:bg-[var(--color-primary)] hover:text-white disabled:text-[#94A3B8] disabled:border disabled:border-[#E2E8F0] disabled:bg-transparent disabled:pointer-events-none">
                            <i data-lucide="chevron-right" class="max-lg:max-w-4"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>
