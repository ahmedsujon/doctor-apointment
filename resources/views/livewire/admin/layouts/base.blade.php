<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/layout/favicon.png') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('assets/plugin/daisyui/daisyui@5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/niceSelect/nice-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/swiper/swiper.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/swiper/navigation.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/dateRangePicker/daterangepicker.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/choice/choices.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/style/admin/admin.css') }}" />
</head>

<style>
    /* Remove number input arrows */
    .no-spinner::-webkit-outer-spin-button,
    .no-spinner::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

    .no-spinner {
        -moz-appearance: textfield;
        /* Firefox */
    }
</style>

<body class="bg-[var(--color-body)] min-h-dvh ">
    <!-- Header -->
    @livewire('admin.layouts.inc.header')
    <!-- Sidebar -->
    @livewire('admin.layouts.inc.sidebar')


    <div class="sidebar_overlay fixed top-0 left-0 z-[42] size-full blur-xs transition bg-[#ffffff96] hidden" id="sidebarOverlay"></div>

    <!-- Main Content -->
    {{ $slot }}
    @vite('resources/js/app.js')
    <script src="{{ asset('assets/plugin/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/lucide/lucide.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/applexChart/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/niceSelect/jquery.nice-select.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.js"></script>
    <script src="{{ asset('custom-assets/js/custom-toast.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>
    <script src="{{ asset('assets/plugin/dateRangePicker/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/choice/choices.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/pikaday/pikaday.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/admin/admin.js') }}"></script>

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
        window.addEventListener('reload_scripts', event => {
            $('.delete_btn').on('click', function(event) {
                $(this).html('<span class="spinner-border spinner-border-xs align-middle" role="status" aria-hidden="true"></span>');
            });
            $('.edit_btn').on('click', function(event) {
                $(this).html('<span class="spinner-border spinner-border-xs align-middle" role="status" aria-hidden="true"></span>');
            });
        });
        $(document).ready(function() {
            $('.delete_btn').on('click', function(event) {
                $(this).html('<span class="spinner-border spinner-border-xs align-middle" role="status" aria-hidden="true"></span>');
            });
            $('.edit_btn').on('click', function(event) {
                $(this).html('<span class="spinner-border spinner-border-xs align-middle" role="status" aria-hidden="true"></span>');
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
                    height: 350,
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
                        columnWidth: "45%",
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

            //Time vs Appointment Chart
            function generateData(count, {
                min,
                max
            }) {
                const data = [];
                for (let i = 0; i < count; i++) {
                    data.push(Math.floor(Math.random() * (max - min + 1)) + min);
                }
                return data;
            }

            const heatMapOptions = {
                series: [{
                        name: "10 AM - 12 PM",
                        data: generateData(7, {
                            min: -30,
                            max: 55,
                        }),
                    },
                    {
                        name: "12 PM - 02 PM",
                        data: generateData(7, {
                            min: -30,
                            max: 55,
                        }),
                    },
                    {
                        name: "02 PM - 04 PM",
                        data: generateData(7, {
                            min: -30,
                            max: 55,
                        }),
                    },
                    {
                        name: "06 PM - 08 PM",
                        data: generateData(7, {
                            min: -30,
                            max: 55,
                        }),
                    },
                    {
                        name: "08 PM - 10 PM",
                        data: generateData(7, {
                            min: -30,
                            max: 55,
                        }),
                    },
                    {
                        name: "10 PM - 12 PM",
                        data: generateData(7, {
                            min: -30,
                            max: 55,
                        }),
                    },
                ],
                chart: {
                    height: 350,
                    type: "heatmap",
                },
                plotOptions: {
                    heatmap: {
                        shadeIntensity: 0.5,
                        radius: 0,
                        useFillColorAsStroke: true,
                        colorScale: {
                            ranges: [{
                                    from: -30,
                                    to: 5,
                                    name: "Low",
                                    color: "#F44336",
                                },
                                {
                                    from: 6,
                                    to: 20,
                                    name: "Medium",
                                    color: "#1D6886",
                                },
                                {
                                    from: 21,
                                    to: 45,
                                    name: "High",
                                    color: "#9C27B0",
                                },
                                {
                                    from: 46,
                                    to: 55,
                                    name: "Extreme",
                                    color: "#22C55E",
                                },
                            ],
                        },
                    },
                },
                xaxis: {
                    categories: ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"],
                    labels: {
                        style: {
                            fontSize: "14px",
                            fontWeight: 500,
                            textColor: "#52525B",
                        },
                    },
                    tickPlacement: "on",
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    width: 1,
                },
            };
if(document.querySelector("#timeAppointmentChart")){
    var timeAppointmentChart = new ApexCharts(
        document.querySelector("#timeAppointmentChart"),
        heatMapOptions
    );
    timeAppointmentChart.render();
}
        });
    </script>

    @stack('scripts')
</body>

</html>
