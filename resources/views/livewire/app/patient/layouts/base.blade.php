<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="{{ asset('assets/images/layout/favicon.png') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Patient Dashboard</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('assets/plugin/daisyui/daisyui@5.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/niceSelect/nice-select.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/calender/calender.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/choice/choices.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/noUiSlider/nouislider.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/plugin/dateRangePicker/daterangepicker.min.css') }}" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.css" />
    <link rel="stylesheet" href="{{ asset('assets/style/patient/patient.css') }}" />
    @stack('styles')
    @livewireStyles
</head>

<body class="bg-[var(--color-body)] min-h-dvh ">
    <button type="button" class="flex items-center justify-center fixed bottom-3 lg:bottom-5 right-3 lg:right-5 z-[500] rounded-full border-2 border-[#4C95B2] size-8 bg-[#115069] hover:bg-[#084057]">
        <img src="{{ asset('assets/icons/patient/question_mark.svg') }}" loading="lazy" alt="question mark" class="max-w-5 lg:max-w-6" />
    </button>

    <!-- Header -->
    @livewire('app.patient.layouts.inc.header')
    <!-- Sidebar -->
    @livewire('app.patient.layouts.inc.sidebar')

    <div class="sidebar_overlay fixed top-0 left-0 z-[42] size-full blur-xs transition bg-[#ffffff96] hidden" id="sidebarOverlay"></div>
    <!-- Main Content -->
    {{ $slot }}

    @vite('resources/js/app.js')

    <script src="{{ asset('assets/plugin/jquery/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/lucide/lucide.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/niceSelect/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/calender/datepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/noUiSlider/nouislider.min.js') }}"></script>
     <script src="{{ asset('assets/plugin/moment/moment.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/dateRangePicker/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('assets/plugin/niceSelect/jquery.nice-select.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-notify@0.5.5/dist/simple-notify.min.js"></script>
    <script src="{{ asset('custom-assets/js/custom-toast.js') }}"></script>
    <script src="{{ asset('assets/plugin/choice/choices.min.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/patient/patient.js') }}"></script>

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

    @stack('scripts')
    @livewireScripts
</body>

</html>
