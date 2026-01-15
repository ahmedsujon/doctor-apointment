<div>
    <div class="container mx-auto px-4">
        <div class="rounded-lg lg:rounded-xl p-2 max-w-[540px] w-full mx-auto bg-white" id="contentToPrint">
            <div class="flex flex-col justify-center items-center gap-3 md:gap-4 lg:gap-5 text-center rounded-md lg:rounded-lg px-4 md:px-5 lg:px-6 xl:px-8 py-5 md:py-6 lg:py-8 xl:py-10 bg-[#DCFCE7]">
                <div>
                    <img src="{{ asset('assets/icons/patient/Check.svg') }}" alt="check icon" />
                </div>
                <div>
                    <p class="text-xl lg:text-2xl font-bold text-[#15803D]">
                        This appointment is scheduled
                    </p>
                    <p class="text-xs md:text-sm font-semibold text-[#052E16] mt-1">
                        We sent an email with a calendar invitation with the details.
                    </p>
                </div>
                {{-- <div class="no-print flex items-center justify-center gap-2">
                    <button type="button" class="flex items-center justify-center gap-2 rounded border border-[#86EFAC] px-3 h-9 lg:h-10 transition-colors hover:bg-[#86EFAC] disabled:opacity-60" id="btnPrint">
                        <img src="{{ asset('assets/icons/patient/print.svg') }}" loading="lazy" alt="print icon" class="max-w-5 lg:max-w-6" />
                        <span class="text-sm md:text-base font-semibold text-[#011C28]">Print</span>
                    </button>
                </div> --}}
            </div>
            <div class="p-4 md:p-5 lg:p-6 xl:p-8 space-y-2 md:space-y-4 lg:space-y-5 xl:space-y-6">
                <div class="grid sm:grid-cols-[0.5fr_1fr] items-start gap-2 sm:gap-4 pb-2 md:pb-3 lg:pb-5 xl:pb-6 border-b border-[#E2E8F0]">
                    <p class="text-xs md:text-base font-semibold text-[#011C28]">
                        Doctor Info
                    </p>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            {{ $details['doctor_name'] ?? 'N/A' }}
                        </p>
                        <div class="flex items-center gap-1 mt-1">
                            <span class="text-xs md:text-sm font-medium text-[#52525B]">{{ $details['doctor_specialization'] ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <div class="grid sm:grid-cols-[0.5fr_1fr] items-start gap-2 sm:gap-4 pb-2 md:pb-3 lg:pb-5 xl:pb-6 border-b border-[#E2E8F0]">
                    <p class="text-xs md:text-base font-semibold text-[#011C28]">
                        Patient Info
                    </p>
                    <div>
                        <p class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                            {{ $details['patient_name'] ?? 'N/A' }}
                        </p>
                        <div class="space-y-[2px] mt-1">
                            <p class="text-sm md:text-base font-medium text-[#52525B]">
                                Email: 
                                <a href="mailto:{{ $details['patient_email'] ?? 'N/A' }}" class="underline ring-offset-2 hover:opacity-90">{{ $details['patient_email'] ?? 'N/A' }}</a>
                            </p>
                            <p class="text-sm md:text-base font-medium text-[#52525B]">
                                Phone:
                                <a href="tel:{{ $details['patient_phone'] ?? 'N/A' }}" class="underline ring-offset-2 hover:opacity-90">{{ $details['patient_phone'] ?? 'N/A' }}</a>
                            </p>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-y-4 md:gap-y-5 xl:gap-y-6 gap-x-4 md:gap-x-6 xl:gap-x-8 pb-2 md:pb-3 lg:pb-5 xl:pb-6 border-b border-[#E2E8F0]">
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/videocam-2.svg') }}" alt="videocam icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                {{ $details['attend_type'] ?? 'N/A' }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Attend Appointment
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/hourglass.svg') }}" alt="hourglass icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                {{ $details['slot_duration'] ?? 'N/A' }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Slot Duration
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/calendar_clock.svg') }}" alt="calender clock icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                {{ $details['date'] ?? 'N/A' }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                {{ $details['schedule_slot'] ?? 'N/A' }}
                            </p>
                        </div>
                    </div>
                    <div class="grid grid-cols-[auto_1fr] items-start gap-2">
                        <div class="flex items-center justify-center rounded-md lg:rounded-lg size-9 lg:size-10 border border-[#E2E8F0]">
                            <img src="{{ asset('assets/icons/admin/language.svg') }}" alt="language icon" class="max-w-4 lg:max-w-5" />
                        </div>
                        <div>
                            <p class="text-sm md:text-base font-medium lg:font-bold text-[#011C28]">
                                {{ $details['timezone'] ?? 'N/A' }}
                            </p>
                            <p class="text-xs md:text-sm font-semibold text-[#52525B]">
                                Time Zone
                            </p>
                        </div>
                    </div>
                </div>
                {{-- <div class="flex items-center justify-center flex-wrap gap-2">
                    <p class="text-sm md:text-base font-semibold text-[#011C28]">
                        Add to calendars
                    </p>
                    <button type="button" class="flex items-center justify-center rounded-full size-8 transition-colors hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/patient/Google-Calendar.svg') }}" alt="google calender" class="max-w-5 lg:max-w-6" />
                    </button>
                    <button type="button" class="flex items-center justify-center rounded-full size-8 transition-colors hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/patient/microsoft-outlook.svg') }}" alt="outlook" class="max-w-5 lg:max-w-6" />
                    </button>
                </div>
                <div class="no-print flex items-center justify-center flex-wrap gap-2 rounded-md lg:rounded-lg px-3 py-4 md:p-4 lg:p-5 xl:p-6 bg-[#F1F5F9]">
                    <p class="text-xs md:text-sm font-semibold text-[#011C28] max-sm:w-full max-sm:text-center">
                        Need to make a change?
                    </p>
                    <button type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-10 rounded-md md:rounded-lg transition-colors text-black border border-[#E2E8F0] hover:bg-[#E2E8F0] disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Cancel</span>
                    </button>
                    <p class="text-xs md:text-sm font-semibold text-[#011C28]">Or</p>
                    <button type="button" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-10 rounded-md md:rounded-lg transition-colors text-black border border-[#E2E8F0] hover:bg-[#E2E8F0] disabled:bg-gray-400 disabled:text-black">
                        <span class="text-sm font-medium lg:font-bold">Reschedule</span>
                    </button>
                </div> --}}
            </div>
        </div>
    </div>
</div>
@push('scripts')
    <script>
        $("#btnPrint").on("click", function() {
            $("#contentToPrint").print({
                globalStyles: true,
                mediaPrint: true,
                noPrintSelector: ".no-print",
                title: "My Printed Document",
                deferred: $.Deferred(function(deferred) {
                    setTimeout(function() {
                        // Apply background color fix inside print iframe
                        $("iframe#printFrame").contents().find("head").append(`
          <style>
            * {
              -webkit-print-color-adjust: exact !important;
              print-color-adjust: exact !important;
            }
          </style>
        `);
                        deferred.resolve();
                    }, 500);
                }),
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const creditCard = new Cleave("#creditCard", {
                creditCard: true,
                onCreditCardTypeChanged: function(type) {
                    // update UI ...
                },
            });
            const expirationDate = new Cleave("#expirationDate", {
                date: true,
                delimiter: "/",
                datePattern: ["m", "Y"],
            });
            const cvcInput = new Cleave("#cvcInput", {
                blocks: [3],
                numericOnly: true,
            });
        });
    </script>
@endpush
