<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/layout/favicon.png') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Doctor Appointment Booking - Patient</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('assets/plugin/daisyui/daisyui@5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/niceSelect/nice-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/calender/calender.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/style/patient/patient.css') }}" />
    @stack('styles')
</head>

<body class="bg-[var(--color-body)] min-h-dvh lg:[&.sidebar-active]">
    <div class="flex justify-between flex-col gap-4 min-h-dvh">
        @livewire('app.web.layouts.inc.header')
        {{ $slot }}
        @livewire('app.web.layouts.inc.footer')
    </div>
    @vite('resources/js/app.js')
    <script src="{{ asset('assets/plugin/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/lucide/lucide.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/niceSelect/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/calender/datepicker.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/patient/patient.js') }}"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (window.skipDefaultDatepickerInit) {
                return;
            }

            const pickerElement = document.getElementById("calenderPicker");
            if (!pickerElement || typeof CustomDatePicker === "undefined") {
                return;
            }

            const datepickerConfig = {
                timezone: "Asia/Dhaka",
                prevIconPath: "/assets/icons/admin/chevron-left-solid.svg",
                nextIconPath: "/assets/icons/admin/chevron-right-solid.svg",
                allowPreviousMonths: false,
                allowPreviousDates: false,
                preSelectedDatesClickable: false,
                disabledWeekdays: [0],
                preSelectedDates: ["2025-07-25", "2025-07-28", "2025-07-01"],
                disabledDates: ["2025-07-29"],
                disabledDateRanges: [{
                    from: "2025-07-30",
                    to: "2025-08-02",
                }, ],
                onDateSelect: function(eventData) {
                    console.log("Date selected:", eventData);
                },
                onMonthChange: function(monthData) {
                    console.log("Month changed:", monthData);
                },
            };

            pickerElement.dataset.initialized = "1";
            window.bookingDatePicker = new CustomDatePicker("#calenderPicker", datepickerConfig);
        });
    </script>
    
    @stack('scripts')
</body>

</html>
