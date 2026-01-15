<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/layout/favicon.png') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Doctor Dashboard</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('assets/plugin/niceSelect/nice-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/daisyui/daisyui@5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/choice/choices.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/dateRangePicker/daterangepicker.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/calender/calender.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/style/doctor/doctor.css') }}" />
</head>

<body class="bg-[var(--color-body)] min-h-dvh ">

    <!-- Header -->
    @livewire('app.doctor.layouts.inc.header')
    <!-- Sidebar -->
    @livewire('app.doctor.layouts.inc.sidebar')

    <div class="sidebar_overlay fixed top-0 left-0 z-[42] size-full blur-xs transition bg-[#ffffff96] hidden" id="sidebarOverlay"></div>

    <!-- Main Content -->
    {{ $slot }}
    @vite('resources/js/app.js')
    <script src="{{ asset('assets/plugin/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/lucide/lucide.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/applexChart/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/niceSelect/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/choice/choices.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.js"></script>
    <script src="{{ asset('custom-assets/js/custom-toast.js') }}"></script>
    <script src="{{ asset('assets/plugin/dateRangePicker/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/calender/datepicker.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/doctor/doctor.js') }}"></script>

    <script>
        window.addEventListener('success', event => {
            successMsg(event.detail[0].message);
        });
        window.addEventListener('warning', event => {
            warningMsg(event.detail[0].message);
        });
        window.addEventListener('error', event => {
            errorMsg(event.detail[0].message);
        });
        window.addEventListener('info', event => {
            infoMsg(event.detail.message);
        });
        @if (Session::has('success'))
            successMsg("{{ Session::get('success') }}");
        @endif
        @if (Session::has('error'))
            errorMsg("{{ Session::get('error') }}");
        @endif
        @if (Session::has('info'))
            infoMsg("{{ Session::get('info') }}");
        @endif
        @if (Session::has('warning'))
            warningMsg("{{ Session::get('warning') }}");
        @endif

        //login
        @if (Session::has('login_success'))
            successMsg("{{ Session::get('login_success') }}");
            '<?php echo session()->forget('login_success'); ?>'
        @endif

        //Delete conf.
        window.addEventListener('show_delete_confirmation', event => {
            $('#deleteDataModal').modal('show');
        });
        window.addEventListener('action_btn_click_error', event => {
            $('.delete_btn').html('<i class="bx bx-trash font-size-13 align-middle"></i>');
            $('#deleteDataModal').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                html: 'Something went wrong! <br> Please try again.'
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            // Appointment Status Chart
            const colors = [
                "#22C55E",
                "#E91E63",
                "#56cbf2d7",
                "#9C27B0",
                "#F44336",
                "#1D6886",
                "#9C27B0",
                "#F44336",
                "#1229a7fd",
                "#6fcf97e8",
            ];
            const barChartOptions = {
                series: [{
                    name: "Appointment",
                    data: [
                        200, 500, 700, 1200, 1500, 900, 800, 1300, 2000, 2500, 2600,
                        3000,
                    ],
                }, ],
                chart: {
                    height: 300,
                    type: "bar",
                    width: "100%",
                    events: {
                        click: function(chart, w, e) {
                            // console.log(chart, w, e)
                        },
                    },
                },
                colors: colors,
                plotOptions: {
                    bar: {
                        columnWidth: "75%",
                        distributed: true,
                        borderTopLeftRadius: 10,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                legend: {
                    show: false,
                },
                xaxis: {
                    categories: [
                        "JAN",
                        "FEB",
                        "MAR",
                        "APR",
                        "MAY",
                        "JUN",
                        "JUL",
                        "AUG",
                        "SEP",
                        "OCT",
                        "NOV",
                        "DEC",
                    ],
                    labels: {
                        style: {
                            colors: colors,
                            fontSize: "14px",
                            fontWeight: 500,
                        },
                    },
                    tickPlacement: "on",
                },
            };

            if(document.querySelector("#appointmentChart")){
                const appointmentChart = new ApexCharts(
                    document.querySelector("#appointmentChart"),
                    barChartOptions
                );

                appointmentChart.render();
            }

            //Schedule Chart
            const scheduleChartOptions = {
                series: [50], // percentage of total (example: 3h out of 6h = 50%)
                chart: {
                    type: "radialBar",
                    offsetY: 0,
                    sparkline: {
                        enabled: true,
                    },
                },
                plotOptions: {
                    radialBar: {
                        startAngle: -90,
                        endAngle: 90,
                        hollow: {
                            margin: 0,
                            size: "60%",
                        },
                        track: {
                            background: "#E2E8F0", // gray-200
                            strokeWidth: "100%",
                        },
                        dataLabels: {
                            name: {
                                show: false,
                            },
                            value: {
                                fontSize: "24px",
                                fontWeight: "700",
                                offsetY: -10,
                                formatter: function() {
                                    return "3:00h"; // custom middle text
                                },
                            },
                        },
                    },
                },
                fill: {
                    colors: ["#3B82F6"], // Tailwind blue-500
                },
            };

            if(document.querySelector("#scheduleChart")){
                var scheduleChartEl = new ApexCharts(
                    document.querySelector("#scheduleChart"),
                    scheduleChartOptions
                );
                scheduleChartEl.render();
            }
        });
    </script>
    @stack('scripts')
</body>

</html>
