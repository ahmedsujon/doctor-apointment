<div>
    <div class="container mx-auto px-4">
        <form class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[0.8fr_1fr_0.8fr] items-start gap-x-2 gap-y-4 rounded-lg lg:rounded-xl xl:rounded-2xl shadow-[var(--box-shadow-md)] bg-white">
            <div class="px-3 py-4 md:p-5 lg:p-6 xl:p-8 space-y-4 md:space-y-5 xl:space-y-6 sm:border-r sm:border-[#E2E8F0] h-full">
                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                    Appointment Summary
                </p>
                <div class="grid grid-cols-[auto_1fr_auto] items-start gap-2 md:gap-3">
                    <div class="flex items-center justify-center size-10 md:size-14 xl:size-[72px] rounded-full bg-gray-200 overflow-hidden">
                        <img src="{{ asset('assets/images/admin/doctor.png') }}" loading="lazy" alt="doctor image" class="size-full object-top" />
                    </div>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            Dr. John Doe
                        </p>
                        <div class="mt-0.5">
                            <div class="flex items-center flex-wrap mt-1">
                                <img src="{{ asset('assets/icons/admin/neurology.svg') }}" loading="lazy" alt="neurology" class="max-w-4 md:max-w-5" />
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Neurologist</span>
                            </div>
                            <div class="flex items-center flex-wrap gap-1 mt-1">
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-3 md:max-w-4" />
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-3 md:max-w-4" />
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-3 md:max-w-4" />
                                <img src="{{ asset('assets/icons/admin/star.svg') }}" loading="lazy" alt="star" class="max-w-3 md:max-w-4" />
                                <img src="{{ asset('assets/icons/admin/star_half.svg') }}" loading="lazy" alt="star" class="max-w-3 md:max-w-4" />
                                <span class="text-xs md:text-sm font-semibold text-[#52525B]">3.5(23)</span>
                            </div>
                        </div>
                    </div>
                    <div>
                        <button class="flex items-center justify-center rounded-full size-9 lg:size-10 transition-colors bg-[#E2E8F0] hover:bg-[#d8dde4]" popovertarget="appointment-doctor-1" style="anchor-name: --appointment-doctor-1">
                            <i data-lucide="chevron-down"></i>
                        </button>
                        <div class="dropdown dropdown-end menu w-60 rounded-box bg-base-100 shadow-sm mt-1" popover id="appointment-doctor-1" style="position-anchor: --appointment-doctor-1">
                            <div class="relative">
                                <img src="/{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-1.5 left-2" />

                                <input name="search" type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-9 transition text-sm font-medium placeholder-[#94A3B8] focus:outline focus:outline-[var(--color-primary)] pl-9 pr-3" />
                            </div>
                            <div class="max-h-60 space-y-1 mt-4 overflow-auto">
                                <button class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        <!-- If the image is null  -->
                                        <!-- <span
                    class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6"
                    >JD</span
                  > -->
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">Dr. John Doe</span>
                                </button>
                                <button class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        <!-- If the image is null  -->
                                        <!-- <span
                    class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6"
                    >JD</span
                  > -->
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">Dr. John Doe</span>
                                </button>
                                <button class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        <!-- If the image is null  -->
                                        <!-- <span
                    class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6"
                    >JD</span
                  > -->
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">Dr. John Doe</span>
                                </button>
                                <button class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        <!-- If the image is null  -->
                                        <!-- <span
                    class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6"
                    >JD</span
                  > -->
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">Dr. John Doe</span>
                                </button>
                                <button class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        <!-- If the image is null  -->
                                        <!-- <span
                    class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6"
                    >JD</span
                  > -->
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">Dr. John Doe</span>
                                </button>
                                <button class="grid grid-cols-[auto_1fr] items-center gap-1.5 px-2.5 py-2 rounded w-full transition-colors hover:bg-gray-200">
                                    <div class="flex items-center justify-center size-6 rounded-full overflow-hidden">
                                        <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user icon" class="w-full h-6 object-top" />
                                        <!-- If the image is null  -->
                                        <!-- <span
                    class="flex items-center justify-center text-xs font-semibold text-white bg-cyan-600 w-full h-6"
                    >JD</span
                  > -->
                                    </div>
                                    <span class="text-sm font-medium text-[#011C28] text-start line-clamp-1 w-full">Dr. John Doe</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <p class="text-sm md:text-base font-semibold text-[#011C28s]">
                        Patient Info
                    </p>
                    <div class="rounded-md lg:rounded-xl border border-[#E2E8F0] px-2 py-3 md:p-3 lg:p-4 mt-2">
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            John Doe
                        </p>
                        <p class="text-sm md:text-base font-medium text-[#52525B]">
                            Email
                            <a href="mailto:johndoe@example.com" class="underline underline-offset-2 hover:opacity-90">johndoe@example.com</a>
                        </p>
                        <p>
                            Phone
                            <a href="tel:(671) 555-0110" class="underline underline-offset-2 hover:opacity-90">(671) 555-0110</a>
                        </p>
                    </div>
                </div>
                <div>
                    <p class="text-sm md:text-base font-semibold text-[#011C28s]">
                        More Info
                    </p>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" loading="lazy" alt="videocam icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                Virtual
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Attend Appointment
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/hourglass.svg') }}" loading="lazy" alt="hourglass icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                Slot Duration
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                30 Minutes
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/language.svg') }}" loading="lazy" alt="language icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                America/Monterreys
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Time Zone
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2 mt-3 lg:mt-4">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" loading="lazy" alt="calender clock icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                24 Jan 2025 (TUE)
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                10:00 AM - 10:30 AM
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="sm:border-r sm:border-[#E2E8F0] px-3 py-4 md:p-5 lg:p-6 xl:p-8 h-full">
                <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28] mb-4 md:mb-5 xl:mb-6">
                    Billing Information
                </p>
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center flex-wrap gap-2 lg:gap-3">
                        <label for="masterPaymentMethod" class="relative flex items-center justify-center rounded border border-[#E2E8F0] p-1.5 w-11 lg:w-[51px] h-9 lg:h-10 cursor-pointer transition-colors hover:bg-[#eceef1] has-checked:border-[#16A34A] has-checked:pointer-events-none">
                            <input type="radio" name="payment" class="peer hidden" id="masterPaymentMethod" checked />
                            <img src="{{ asset('assets/icons/patient/Mastercard.svg') }}" loading="lazy" alt="master icon" class="max-w-6 lg:max-w-[35px]" />
                            <img src="{{ asset('assets/icons/patient/checked-circle.svg') }}" loading="lazy" alt="checked circle icon" class="absolute -top-2 -left-2 max-w-3 lg:max-w-[18px] hidden peer-checked:block" />
                        </label>
                        <label for="visaPaymentMethod" class="relative flex items-center justify-center rounded border border-[#E2E8F0] p-1.5 w-11 lg:w-[51px] h-9 lg:h-10 cursor-pointer transition-colors hover:bg-[#eceef1] has-checked:border-[#16A34A] has-checked:pointer-events-none">
                            <input type="radio" name="payment" class="peer hidden" id="visaPaymentMethod" />
                            <img src="{{ asset('assets/icons/patient/visa.svg') }}" loading="lazy" alt="visa icon" class="max-w-6 lg:max-w-[35px]" />
                            <img src="{{ asset('assets/icons/patient/checked-circle.svg') }}" loading="lazy" alt="checked circle icon" class="absolute -top-2 -left-2 max-w-3 lg:max-w-[18px] hidden peer-checked:block" />
                        </label>
                        <label for="amexPaymentMethod" class="relative flex items-center justify-center rounded border border-[#E2E8F0] p-1.5 w-11 lg:w-[51px] h-9 lg:h-10 cursor-pointer transition-colors hover:bg-[#eceef1] has-checked:border-[#16A34A] has-checked:pointer-events-none">
                            <input type="radio" name="payment" class="peer hidden" id="amexPaymentMethod" />
                            <img src="{{ asset('assets/icons/patient/amex.svg') }}" loading="lazy" alt="amex icon" class="max-w-6 lg:max-w-[35px]" />
                            <img src="{{ asset('assets/icons/patient/checked-circle.svg') }}" loading="lazy" alt="checked circle icon" class="absolute -top-2 -left-2 max-w-3 lg:max-w-[18px] hidden peer-checked:block" />
                        </label>
                        <label for="discoverPaymentMethod" class="relative flex items-center justify-center rounded border border-[#E2E8F0] p-1.5 w-11 lg:w-[51px] h-9 lg:h-10 cursor-pointer transition-colors hover:bg-[#eceef1] has-checked:border-[#16A34A] has-checked:pointer-events-none">
                            <input type="radio" name="payment" class="peer hidden" id="discoverPaymentMethod" />
                            <img src="{{ asset('assets/icons/patient/discover.svg') }}" loading="lazy" alt="discover icon" class="max-w-6 lg:max-w-[35px]" />
                            <img src="{{ asset('assets/icons/patient/checked-circle.svg') }}" loading="lazy" alt="checked circle icon" class="absolute -top-2 -left-2 max-w-3 lg:max-w-[18px] hidden peer-checked:block" />
                        </label>
                    </div>
                    <select class="rounded-md border-[var(--color-input-border)] h-9 lg:h-10 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2 py-2">
                        <option value="" selected>Credit Card</option>
                        <option value="29">29</option>
                        <option value="29">40</option>
                        <option value="29">50</option>
                    </select>
                </div>
                <div class="mt-5 space-y-4 md:space-y-5">
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Card Number*</label>
                        <div class="relative">
                            <input id="creditCard" type="text" placeholder="Enter card number" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 pr-10 lg:pr-12" />
                            <img src="{{ asset('assets/icons/patient/Mastercard.svg') }}" loading="lazy" alt="master icon" class="absolute top-3.5 right-2 max-w-6 lg:max-w-[35px]" />
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Card holder name*</label>
                        <input type="text" placeholder="Enter card holder name" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 " />
                    </div>
                    <div class="grid sm:grid-cols-2 items-center gap-y-4 md:gap-y-5 gap-x-4">
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Expiration*</label>
                            <div class="relative">
                                <input id="expirationDate" type="text" placeholder="MM/YY" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 pr-10 lg:pr-12" />
                                <img src="{{ asset('assets/icons/patient/event.svg') }}" loading="lazy" alt="event icon" class="absolute top-2.5 right-2 max-w-5 lg:max-w-6" />
                            </div>
                        </div>
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">CVC*</label>
                            <div class="relative">
                                <input id="cvcInput" type="text" placeholder="CVC" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 pr-10 lg:pr-12" />
                                <img src="{{ asset('assets/icons/patient/CVC.svg') }}" loading="lazy" alt="event icon" class="absolute top-2.5 right-2 max-w-5 lg:max-w-6" />
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Billing address</label>
                        <select class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2 py-2">
                            <option value="" selected>Select Country</option>
                            <option value="29">Bangladesh</option>
                            <option value="29">Nepal</option>
                            <option value="29">Thailand</option>
                        </select>
                    </div>
                    <div class="grid sm:grid-cols-2 items-center gap-y-4 md:gap-y-5 gap-x-4">
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">Zip code*</label>
                            <input type="text" placeholder="Ex. 73923" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 pr-10 lg:pr-12" />
                        </div>
                        <div class="flex flex-col gap-1 md:gap-2">
                            <label for="" class="text-sm md:text-base font-medium text-[#27272A]">City</label>
                            <select class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-2 py-2">
                                <option value="" selected>Select City</option>
                                <option value="29">29</option>
                                <option value="29">40</option>
                                <option value="29">50</option>
                            </select>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="checkbox" checked="checked" class="checkbox checkbox-success" id="saveCardCheckbox" />
                        <label for="saveCardCheckbox" class="text-xs md:text-sm font-bold text-[#52525B]">
                            Save this card for future payments
                        </label>
                    </div>
                </div>
            </div>
            <div class="flex flex-col justify-between px-3 py-4 md:p-5 lg:p-6 xl:p-8 sm:max-lg:border-r sm:max-lg:border-[#E2E8F0] h-full">
                <div>
                    <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28] mb-4 md:mb-5 xl:mb-6">
                        Payment Details
                    </p>
                    <div class="mt-2">
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                            <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                Item
                            </p>
                            <p class="text-xs md:text-sm font-medium text-[#52525B] text-end">
                                Price
                            </p>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                            <p class="text-sm md:text-base font-medium text-[#52525B]">
                                Consultation Fee
                            </p>
                            <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                $80.00
                            </p>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                            <p class="text-sm md:text-base font-medium text-[#52525B]">
                                Service Charge (if any)
                            </p>
                            <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                $5.00
                            </p>
                        </div>
                        <div class="grid grid-cols-[auto_1fr] items-center gap-2 py-1 md:py-2 xl:py-3 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                            <p class="text-sm md:text-base font-medium text-[#52525B]">
                                Total
                            </p>
                            <p class="text-sm md:text-base font-bold text-[#52525B] text-end">
                                $85.00
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-center gap-2 mt-8 md:mt-10 xl:mt-[50px]">
                    <button type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 min-w-16 md:min-w-[104px] h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-black border border-[#E2E8F0] hover:bg-[#E2E8F0] disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Back</span>
                    </button>
                    <button type="submit" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Pay $85.00 Now</span>
                        <i data-lucide="chevron-right" class="text-white max-w-4 lg:max-w-5"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
