<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="javascript:history.back()" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Apps & Integration
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('admin.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.systemConfiguration') }}">configuration</a>
                                </li>
                                <li class="text-[#52525B]">Apps & Integration</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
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
                </div>
            </div>
            <div data-tabs>
                <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 mt-5 md:mt-8">
                    <div class="flex items-center flex-wrap gap-0.5 rounded-md md:rounded-lg p-1 bg-[#E2E8F0]">
                        <button type="button" data-tab="all" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 active [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            All
                        </button>
                        <button type="button" data-tab="connected" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Connected(12)
                        </button>
                        <button type="button" data-tab="available" class="text-sm md:text-base font-medium text-[#52525B] py-1 px-3 rounded-lg md:rounded-xl transition-all hover:bg-gray-300 [&.active]:bg-[#FFF] [&.active]:text-[#011C28] [&.active]:font-bold [&.active]:pointer-events-none disabled:text-[#94A3B8] disabled:bg-gray-300 disabled:pointer-events-none">
                            Available
                        </button>
                    </div>
                    <div class="flex items-center sm:flex-wrap gap-3 xl:gap-4">
                        <button type="button" class="flex items-center flex-wrap gap-1 px-2 sm:px-3 xl:px-3.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg border border-[#E2E8F0] transition-colors hover:bg-gray-300" onclick="customApiDialog.showModal()">
                            <img src="{{ asset('assets/icons/admin/extension.svg') }}" loading="lazy" alt="extension icon" class="max-w-5 md:max-w-6" />
                            <span class="text-sm font-medium text-[#011C28]">Custom Integration (API)</span>
                        </button>
                    </div>
                </div>
                <div data-tab-contents class="mt-6">
                    <div data-tab-content="all" class="active">
                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 items-start gap-4">
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/Google-Calendar.svg') }}" loading="lazy" alt="google calender" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Calendar
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync doctor schedules with Google Calendar to avoid double
                                        bookings
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <button type="button" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </button>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_google-meet.svg') }}" loading="lazy" alt="google meet" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Meet
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Add Meet links to virtual consultations for a smooth video
                                        experience.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="inactive rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/Zoom.svg') }}" loading="lazy" alt="zoom calender" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Zoom
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Automatically create video links for online appointments
                                        and telehealth sessions.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Not Connected
                                        </p>
                                        <input type="checkbox" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/devicon_twilio.svg') }}" loading="lazy" alt="twillio icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Twilio (SMS Gateway)
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Send SMS reminders and alerts to patients about their
                                        appointments.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_mailgun-icon.svg') }}" loading="lazy" alt="mailgun icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Mailgun (Email Service)
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Deliver email notifications, confirmations, and
                                        newsletters reliably.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Active
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_stripe.svg') }}" loading="lazy" alt="stripe icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Stripe online payments
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Accept secure online payments from patients for
                                        appointments and services.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/simple-icons_quickbooks.svg') }}" loading="lazy" alt="quickBooks icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        QuickBooks
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync financial data and invoices for easy accounting and
                                        reporting.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/simple-icons_hubspot.svg') }}" loading="lazy" alt="hubSpot icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        HubSpot
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync patient information and appointment history with your
                                        CRM for better relationship management.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_google-analytics.svg') }}" loading="lazy" alt="analytics icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Analytics
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Track usage and performance metrics of your appointment
                                        platform.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div data-tab-content="connected">
                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 items-start gap-4">
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/Google-Calendar.svg') }}" loading="lazy" alt="google calender" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Calendar
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync doctor schedules with Google Calendar to avoid double
                                        bookings
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <button type="button" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </button>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_google-meet.svg') }}" loading="lazy" alt="google meet" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Meet
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Add Meet links to virtual consultations for a smooth video
                                        experience.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="inactive rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/Zoom.svg') }}" loading="lazy" alt="zoom calender" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Zoom
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Automatically create video links for online appointments
                                        and telehealth sessions.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Not Connected
                                        </p>
                                        <input type="checkbox" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/devicon_twilio.svg') }}" loading="lazy" alt="twillio icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Twilio (SMS Gateway)
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Send SMS reminders and alerts to patients about their
                                        appointments.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_mailgun-icon.svg') }}" loading="lazy" alt="mailgun icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Mailgun (Email Service)
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Deliver email notifications, confirmations, and
                                        newsletters reliably.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Active
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_stripe.svg') }}" loading="lazy" alt="stripe icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Stripe online payments
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Accept secure online payments from patients for
                                        appointments and services.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/simple-icons_quickbooks.svg') }}" loading="lazy" alt="quickBooks icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        QuickBooks
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync financial data and invoices for easy accounting and
                                        reporting.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/simple-icons_hubspot.svg') }}" loading="lazy" alt="hubSpot icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        HubSpot
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync patient information and appointment history with your
                                        CRM for better relationship management.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_google-analytics.svg') }}" loading="lazy" alt="analytics icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Analytics
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Track usage and performance metrics of your appointment
                                        platform.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div data-tab-content="available">
                        <div class="grid sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4 items-start gap-4">
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/Google-Calendar.svg') }}" loading="lazy" alt="google calender" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Calendar
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync doctor schedules with Google Calendar to avoid double
                                        bookings
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <button type="button" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </button>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_google-meet.svg') }}" loading="lazy" alt="google meet" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Meet
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Add Meet links to virtual consultations for a smooth video
                                        experience.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="inactive rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/Zoom.svg') }}" loading="lazy" alt="zoom calender" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Zoom
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Automatically create video links for online appointments
                                        and telehealth sessions.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Not Connected
                                        </p>
                                        <input type="checkbox" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/devicon_twilio.svg') }}" loading="lazy" alt="twillio icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Twilio (SMS Gateway)
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Send SMS reminders and alerts to patients about their
                                        appointments.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_mailgun-icon.svg') }}" loading="lazy" alt="mailgun icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Mailgun (Email Service)
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Deliver email notifications, confirmations, and
                                        newsletters reliably.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Active
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_stripe.svg') }}" loading="lazy" alt="stripe icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Stripe online payments
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Accept secure online payments from patients for
                                        appointments and services.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/simple-icons_quickbooks.svg') }}" loading="lazy" alt="quickBooks icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        QuickBooks
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync financial data and invoices for easy accounting and
                                        reporting.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/simple-icons_hubspot.svg') }}" loading="lazy" alt="hubSpot icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        HubSpot
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Sync patient information and appointment history with your
                                        CRM for better relationship management.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                            <div class="rounded-lg lg:rounded-xl border lg:border-2 border-white bg-[#F8FAFC]">
                                <div class="px-3 py-4 md:p-5 xl:p-6">
                                    <img src="{{ asset('assets/icons/platform/logos_google-analytics.svg') }}" loading="lazy" alt="analytics icon" class="inline-block mb-1 [.inactive_&]:opacity-60" />
                                    <p class="text-base md:text-xl font-bold lg:font-black text-[#27272A] [.inactive_&]:text-[#94A3B8]">
                                        Google Analytics
                                    </p>
                                    <p class="text-sm font-medium text-[#52525B] mt-1 lg:mt-2 [.inactive_&]:text-[#94A3B8]">
                                        Track usage and performance metrics of your appointment
                                        platform.
                                    </p>
                                </div>
                                <div class="flex items-center justify-between flex-wrap gap-3 px-3 py-4 md:p-5 xl:p-6 bg-[#F1F5F9]">
                                    <a href="#" class="text-sm font-semibold lg:font-bold text-[#011C28] rounded-md lg:rounded-lg px-3 lg:px-4 py-2 lg:py-2.5 bg-[#E2E8F0] transition-all hover:opacity-80 [.inactive_&]:opacity-60 [.inactive_&]:pointer-events-none">
                                        Setup
                                    </a>
                                    <div class="flex justify-end items-center flex-wrap gap-1">
                                        <p class="font-(family-name:--roboto) text-sm font-normal text-[#52525B]">
                                            Connected
                                        </p>
                                        <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!--  Custom Api  Dialog -->
        <dialog id="customApiDialog" class="modal">
            <div class="modal-box rounded-md lg:rounded-xl border lg:border-2 border-[#FAFAFA] p-0 shadow-[0 20px 55px 20px rgba(0, 0, 0, 0.07)] max-w-[400px]">
                <div class="grid grid-cols-[1fr_auto] items-center gap-2 p-3 md:p-4 xl:p-5 bg-[#F1F5F9]">
                    <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28] text-start">
                        Custom Integration (API)
                    </h3>
                    <form method="dialog">
                        <button class="flex items-center justify-center rounded-md lg:rounded-lg size-8 lg:shadow-[var(--box-shadow-md)] transition-all bg-[#FAFAFA] hover:bg-[#f7f7f7]">
                            <img src="{{ asset('assets/icons/admin/x.svg') }}" loading="lazy" alt="x icon" class="max-w-3 lg:max-w-5" />
                        </button>
                    </form>
                </div>
                <form action="" class="p-3 md:p-4 xl:p-5 space-y-4 lg:space-y-6">
                    <div class="flex flex-col gap-1 md:gap-2">
                        <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">API Name</label>
                        <input name="name" type="text" placeholder="Enter api name" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <div class="flex items-center justify-between flex-wrap gap-1">
                            <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">API Key</label>
                            <button type="button" class="flex items-center gap-1 hover:opacity-80">
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Copy</span>
                                <img src="{{ asset('assets/icons/admin/content_copy.svg') }}" loading="lazy" alt="copy icon" class="max-w-5 lg:max-w-6" />
                            </button>
                        </div>
                        <div class="relative">
                            <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-2 left-3" />

                            <input type="password" placeholder="Enter Api Key" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] pl-9 md:pl-10 pr-9 md:pr-10" />
                            <button type="button" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-2.5 right-3" data-password-toggle>
                                <i data-lucide="eye" data-eye class="hidden"></i>
                                <i data-lucide="eye-off" data-eye-off></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 md:gap-2">
                        <div class="flex items-center justify-between flex-wrap gap-1">
                            <label for="" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Secret Key</label>
                            <button type="button" class="flex items-center gap-1 hover:opacity-80">
                                <span class="text-xs md:text-sm font-medium text-[#52525B]">Copy</span>
                                <img src="{{ asset('assets/icons/admin/content_copy.svg') }}" loading="lazy" alt="copy icon" class="max-w-5 lg:max-w-6" />
                            </button>
                        </div>
                        <div class="relative">
                            <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-2 left-3" />

                            <input type="password" placeholder="Enter Api Key" required class="rounded-md border-[var(--color-input-border)] w-full h-[41px] lg:h-11 transition text-sm lg:text-base font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] pl-9 md:pl-10 pr-9 md:pr-10" />
                            <button type="button" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-2.5 right-3" data-password-toggle>
                                <i data-lucide="eye" data-eye class="hidden"></i>
                                <i data-lucide="eye-off" data-eye-off></i>
                            </button>
                        </div>
                    </div>
                </form>
                <div class="modal-action p-3 md:p-4 xl:p-5 mt-0 bg-[#F1F5F9]">
                    <button class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-10 rounded-md md:rounded-lg transition-colors text-black bg-[#E2E8F0] hover:bg-gray-300 disabled:bg-gray-400 disabled:text-black">
                        <i data-lucide="history" class="max-w-5 lg:max-w-6"></i>
                        <span class="text-sm font-medium lg:font-bold">Regenerate</span>
                    </button>

                    <button type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-10 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Save</span>
                    </button>
                </div>
            </div>
            <form method="dialog" class="modal-backdrop">
                <button>close</button>
            </form>
        </dialog>
    </main>
</div>
