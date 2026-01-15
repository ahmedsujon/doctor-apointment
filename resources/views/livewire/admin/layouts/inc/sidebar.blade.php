<div>
    <aside class="sidebar_wrapper flex flex-col fixed top-0 -left-[var(--sidebar-lg-width)] lg:left-0 z-50 lg:z-40 w-[var(--sidebar-lg-width)] lg:w-[var(--sidebar-width)] transition-all duration-[0.3s] ease-[ease-in-out] h-dvh p-3 border-r-1 border-[#E2E8F0] bg-[var(--color-body)] overflow-y-auto">
        <a href="/admin-dashboard.html" class="shrink-0 block mb-5 hover:opacity-90">
            <img src="{{ asset('assets/images/layout/logo.png') }}" loading="lazy" alt="logo" />
        </a>
        <div class="flex-1 overflow-auto space-y-1 mb-4">
            <a href="{{ route('admin.dashboard') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2.5 px-2 md:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/dashboard') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_20243" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_20243)">
                        <path d="M4 21.1094V9.10938L12 3.10938L20 9.10938V21.1094H14V14.1094H10V21.1094H4Z" fill="currentColor" />
                    </g>
                </svg>
                <span data-label class="block text-base text-[#52525B]">Dashboard</span>
            </a>
            <a href="{{ route('admin.schedules') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/admin-schedules') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_14131" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_14131)">
                        <path
                            d="M5 8.10938H19V6.10938H5V8.10938ZM5 22.1094C4.45 22.1094 3.97917 21.9135 3.5875 21.5219C3.19583 21.1302 3 20.6594 3 20.1094V6.10938C3 5.55938 3.19583 5.08854 3.5875 4.69688C3.97917 4.30521 4.45 4.10938 5 4.10938H6V3.10938C6 2.82604 6.09583 2.58854 6.2875 2.39687C6.47917 2.20521 6.71667 2.10938 7 2.10938C7.28333 2.10938 7.52083 2.20521 7.7125 2.39687C7.90417 2.58854 8 2.82604 8 3.10938V4.10938H16V3.10938C16 2.82604 16.0958 2.58854 16.2875 2.39687C16.4792 2.20521 16.7167 2.10938 17 2.10938C17.2833 2.10938 17.5208 2.20521 17.7125 2.39687C17.9042 2.58854 18 2.82604 18 3.10938V4.10938H19C19.55 4.10938 20.0208 4.30521 20.4125 4.69688C20.8042 5.08854 21 5.55938 21 6.10938V10.7844C21 11.0677 20.9042 11.3052 20.7125 11.4969C20.5208 11.6885 20.2833 11.7844 20 11.7844C19.7167 11.7844 19.4792 11.6885 19.2875 11.4969C19.0958 11.3052 19 11.0677 19 10.7844V10.1094H5V20.1094H10.8C11.0833 20.1094 11.3208 20.2052 11.5125 20.3969C11.7042 20.5885 11.8 20.826 11.8 21.1094C11.8 21.3927 11.7042 21.6302 11.5125 21.8219C11.3208 22.0135 11.0833 22.1094 10.8 22.1094H5ZM18 23.1094C16.6167 23.1094 15.4375 22.6219 14.4625 21.6469C13.4875 20.6719 13 19.4927 13 18.1094C13 16.726 13.4875 15.5469 14.4625 14.5719C15.4375 13.5969 16.6167 13.1094 18 13.1094C19.3833 13.1094 20.5625 13.5969 21.5375 14.5719C22.5125 15.5469 23 16.726 23 18.1094C23 19.4927 22.5125 20.6719 21.5375 21.6469C20.5625 22.6219 19.3833 23.1094 18 23.1094ZM18.5 17.9094V15.6094C18.5 15.476 18.45 15.3594 18.35 15.2594C18.25 15.1594 18.1333 15.1094 18 15.1094C17.8667 15.1094 17.75 15.1594 17.65 15.2594C17.55 15.3594 17.5 15.476 17.5 15.6094V17.8844C17.5 18.0177 17.525 18.1469 17.575 18.2719C17.625 18.3969 17.7 18.5094 17.8 18.6094L19.325 20.1344C19.425 20.2344 19.5417 20.2844 19.675 20.2844C19.8083 20.2844 19.925 20.2344 20.025 20.1344C20.125 20.0344 20.175 19.9177 20.175 19.7844C20.175 19.651 20.125 19.5344 20.025 19.4344L18.5 17.9094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Schedules</span>
            </a>
            <a href="{{ route('admin.appointments') }}" class="grid grid-cols-[24px_1fr_auto] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/admin-appointments') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_21304" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_21304)">
                        <path
                            d="M17 22.1094C15.6167 22.1094 14.4375 21.6219 13.4625 20.6469C12.4875 19.6719 12 18.4927 12 17.1094C12 15.726 12.4875 14.5469 13.4625 13.5719C14.4375 12.5969 15.6167 12.1094 17 12.1094C18.3833 12.1094 19.5625 12.5969 20.5375 13.5719C21.5125 14.5469 22 15.726 22 17.1094C22 18.4927 21.5125 19.6719 20.5375 20.6469C19.5625 21.6219 18.3833 22.1094 17 22.1094ZM18.675 19.4844L19.375 18.7844L17.5 16.9094V14.1094H16.5V17.3094L18.675 19.4844ZM5 21.1094C4.45 21.1094 3.97917 20.9135 3.5875 20.5219C3.19583 20.1302 3 19.6594 3 19.1094V5.10938C3 4.55938 3.19583 4.08854 3.5875 3.69688C3.97917 3.30521 4.45 3.10938 5 3.10938H9.175C9.35833 2.52604 9.71667 2.04688 10.25 1.67188C10.7833 1.29688 11.3667 1.10938 12 1.10938C12.6667 1.10938 13.2625 1.29688 13.7875 1.67188C14.3125 2.04688 14.6667 2.52604 14.85 3.10938H19C19.55 3.10938 20.0208 3.30521 20.4125 3.69688C20.8042 4.08854 21 4.55938 21 5.10938V11.3594C20.7 11.1427 20.3833 10.9594 20.05 10.8094C19.7167 10.6594 19.3667 10.526 19 10.4094V5.10938H17V8.10938H7V5.10938H5V19.1094H10.3C10.4167 19.476 10.55 19.826 10.7 20.1594C10.85 20.4927 11.0333 20.8094 11.25 21.1094H5ZM12 5.10938C12.2833 5.10938 12.5208 5.01354 12.7125 4.82188C12.9042 4.63021 13 4.39271 13 4.10938C13 3.82604 12.9042 3.58854 12.7125 3.39688C12.5208 3.20521 12.2833 3.10938 12 3.10938C11.7167 3.10938 11.4792 3.20521 11.2875 3.39688C11.0958 3.58854 11 3.82604 11 4.10938C11 4.39271 11.0958 4.63021 11.2875 4.82188C11.4792 5.01354 11.7167 5.10938 12 5.10938Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Appointment</span>
            </a>
            <a href="{{ route('admin.doctors') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/doctors*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]"><svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_22974" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_22974)">
                        <path
                            d="M13.5 22.1094C11.7 22.1094 10.1667 21.476 8.9 20.2094C7.63333 18.9427 7 17.4094 7 15.6094V15.0344C5.56667 14.801 4.375 14.1302 3.425 13.0219C2.475 11.9135 2 10.6094 2 9.10938V3.10938H5V2.10938H7V6.10938H5V5.10938H4V9.10938C4 10.2094 4.39167 11.151 5.175 11.9344C5.95833 12.7177 6.9 13.1094 8 13.1094C9.1 13.1094 10.0417 12.7177 10.825 11.9344C11.6083 11.151 12 10.2094 12 9.10938V5.10938H11V6.10938H9V2.10938H11V3.10938H14V9.10938C14 10.6094 13.525 11.9135 12.575 13.0219C11.625 14.1302 10.4333 14.801 9 15.0344V15.6094C9 16.8594 9.4375 17.9219 10.3125 18.7969C11.1875 19.6719 12.25 20.1094 13.5 20.1094C14.75 20.1094 15.8125 19.6719 16.6875 18.7969C17.5625 17.9219 18 16.8594 18 15.6094V13.9344C17.4167 13.7344 16.9375 13.376 16.5625 12.8594C16.1875 12.3427 16 11.7594 16 11.1094C16 10.276 16.2917 9.56771 16.875 8.98438C17.4583 8.40104 18.1667 8.10938 19 8.10938C19.8333 8.10938 20.5417 8.40104 21.125 8.98438C21.7083 9.56771 22 10.276 22 11.1094C22 11.7594 21.8125 12.3427 21.4375 12.8594C21.0625 13.376 20.5833 13.7344 20 13.9344V15.6094C20 17.4094 19.3667 18.9427 18.1 20.2094C16.8333 21.476 15.3 22.1094 13.5 22.1094ZM19 12.1094C19.2833 12.1094 19.5208 12.0135 19.7125 11.8219C19.9042 11.6302 20 11.3927 20 11.1094C20 10.826 19.9042 10.5885 19.7125 10.3969C19.5208 10.2052 19.2833 10.1094 19 10.1094C18.7167 10.1094 18.4792 10.2052 18.2875 10.3969C18.0958 10.5885 18 10.826 18 11.1094C18 11.3927 18.0958 11.6302 18.2875 11.8219C18.4792 12.0135 18.7167 12.1094 19 12.1094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Doctors
                </span>
            </a>
            <a href="{{ route('admin.patients') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/patients*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]"><svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_22998" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_22998)">
                        <path d="M1 19.1094V4.10938H3V14.1094H11V6.10938H19C20.1 6.10938 21.0417 6.50104 21.825 7.28437C22.6083 8.06771 23 9.00938 23 10.1094V19.1094H21V16.1094H3V19.1094H1ZM7 13.1094C6.16667 13.1094 5.45833 12.8177 4.875 12.2344C4.29167 11.651 4 10.9427 4 10.1094C4 9.27604 4.29167 8.56771 4.875 7.98438C5.45833 7.40104 6.16667 7.10938 7 7.10938C7.83333 7.10938 8.54167 7.40104 9.125 7.98438C9.70833 8.56771 10 9.27604 10 10.1094C10 10.9427 9.70833 11.651 9.125 12.2344C8.54167 12.8177 7.83333 13.1094 7 13.1094ZM13 14.1094H21V10.1094C21 9.55937 20.8042 9.08854 20.4125 8.69688C20.0208 8.30521 19.55 8.10938 19 8.10938H13V14.1094ZM7 11.1094C7.28333 11.1094 7.52083 11.0135 7.7125 10.8219C7.90417 10.6302 8 10.3927 8 10.1094C8 9.82604 7.90417 9.58854 7.7125 9.39687C7.52083 9.20521 7.28333 9.10938 7 9.10938C6.71667 9.10938 6.47917 9.20521 6.2875 9.39687C6.09583 9.58854 6 9.82604 6 10.1094C6 10.3927 6.09583 10.6302 6.2875 10.8219C6.47917 11.0135 6.71667 11.1094 7 11.1094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Patients
                </span>
            </a>
            {{-- <a href="{{ route('admin.earnings') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]"><svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_13167" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_13167)">
                        <path
                            d="M11.1 19.1094H12.85V17.8594C13.6833 17.7094 14.4 17.3844 15 16.8844C15.6 16.3844 15.9 15.6427 15.9 14.6594C15.9 13.9594 15.7 13.3177 15.3 12.7344C14.9 12.151 14.1 11.6427 12.9 11.2094C11.9 10.876 11.2083 10.5844 10.825 10.3344C10.4417 10.0844 10.25 9.74271 10.25 9.30938C10.25 8.87604 10.4042 8.53438 10.7125 8.28438C11.0208 8.03438 11.4667 7.90938 12.05 7.90938C12.5833 7.90938 13 8.03854 13.3 8.29688C13.6 8.55521 13.8167 8.87604 13.95 9.25938L15.55 8.60938C15.3667 8.02604 15.0292 7.51771 14.5375 7.08437C14.0458 6.65104 13.5 6.40938 12.9 6.35938V5.10938H11.15V6.35938C10.3167 6.54271 9.66667 6.90937 9.2 7.45937C8.73333 8.00938 8.5 8.62604 8.5 9.30938C8.5 10.0927 8.72917 10.726 9.1875 11.2094C9.64583 11.6927 10.3667 12.1094 11.35 12.4594C12.4 12.8427 13.1292 13.1844 13.5375 13.4844C13.9458 13.7844 14.15 14.176 14.15 14.6594C14.15 15.2094 13.9542 15.6135 13.5625 15.8719C13.1708 16.1302 12.7 16.2594 12.15 16.2594C11.6 16.2594 11.1125 16.0885 10.6875 15.7469C10.2625 15.4052 9.95 14.8927 9.75 14.2094L8.1 14.8594C8.33333 15.6594 8.69583 16.3052 9.1875 16.7969C9.67917 17.2885 10.3167 17.626 11.1 17.8094V19.1094ZM12 22.1094C10.6167 22.1094 9.31667 21.8469 8.1 21.3219C6.88333 20.7969 5.825 20.0844 4.925 19.1844C4.025 18.2844 3.3125 17.226 2.7875 16.0094C2.2625 14.7927 2 13.4927 2 12.1094C2 10.726 2.2625 9.42604 2.7875 8.20937C3.3125 6.99271 4.025 5.93438 4.925 5.03437C5.825 4.13437 6.88333 3.42188 8.1 2.89688C9.31667 2.37187 10.6167 2.10938 12 2.10938C13.3833 2.10938 14.6833 2.37187 15.9 2.89688C17.1167 3.42188 18.175 4.13437 19.075 5.03437C19.975 5.93438 20.6875 6.99271 21.2125 8.20937C21.7375 9.42604 22 10.726 22 12.1094C22 13.4927 21.7375 14.7927 21.2125 16.0094C20.6875 17.226 19.975 18.2844 19.075 19.1844C18.175 20.0844 17.1167 20.7969 15.9 21.3219C14.6833 21.8469 13.3833 22.1094 12 22.1094ZM12 20.1094C14.2333 20.1094 16.125 19.3344 17.675 17.7844C19.225 16.2344 20 14.3427 20 12.1094C20 9.87604 19.225 7.98438 17.675 6.43438C16.125 4.88438 14.2333 4.10938 12 4.10938C9.76667 4.10938 7.875 4.88438 6.325 6.43438C4.775 7.98438 4 9.87604 4 12.1094C4 14.3427 4.775 16.2344 6.325 17.7844C7.875 19.3344 9.76667 20.1094 12 20.1094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Earnings & Payouts
                </span>
            </a> --}}
            <div class="divider divider-start after:h-[1px] font-(family-name:--roboto) text-sm text-[#94A3B8] uppercase py-2 lg:py-2.5 px-2.5 lg:px-3">
                management
            </div>
            <a href="{{ route('admin.users') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/users/*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_13147" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_13147)">
                        <path
                            d="M0 18.1094V16.5344C0 15.8177 0.366667 15.2344 1.1 14.7844C1.83333 14.3344 2.8 14.1094 4 14.1094C4.21667 14.1094 4.425 14.1135 4.625 14.1219C4.825 14.1302 5.01667 14.151 5.2 14.1844C4.96667 14.5344 4.79167 14.901 4.675 15.2844C4.55833 15.6677 4.5 16.0677 4.5 16.4844V18.1094H0ZM6 18.1094V16.4844C6 15.951 6.14583 15.4635 6.4375 15.0219C6.72917 14.5802 7.14167 14.1927 7.675 13.8594C8.20833 13.526 8.84583 13.276 9.5875 13.1094C10.3292 12.9427 11.1333 12.8594 12 12.8594C12.8833 12.8594 13.6958 12.9427 14.4375 13.1094C15.1792 13.276 15.8167 13.526 16.35 13.8594C16.8833 14.1927 17.2917 14.5802 17.575 15.0219C17.8583 15.4635 18 15.951 18 16.4844V18.1094H6ZM19.5 18.1094V16.4844C19.5 16.051 19.4458 15.6427 19.3375 15.2594C19.2292 14.876 19.0667 14.5177 18.85 14.1844C19.0333 14.151 19.2208 14.1302 19.4125 14.1219C19.6042 14.1135 19.8 14.1094 20 14.1094C21.2 14.1094 22.1667 14.3302 22.9 14.7719C23.6333 15.2135 24 15.801 24 16.5344V18.1094H19.5ZM8.125 16.1094H15.9C15.7333 15.776 15.2708 15.4844 14.5125 15.2344C13.7542 14.9844 12.9167 14.8594 12 14.8594C11.0833 14.8594 10.2458 14.9844 9.4875 15.2344C8.72917 15.4844 8.275 15.776 8.125 16.1094ZM4 13.1094C3.45 13.1094 2.97917 12.9135 2.5875 12.5219C2.19583 12.1302 2 11.6594 2 11.1094C2 10.5427 2.19583 10.0677 2.5875 9.68438C2.97917 9.30104 3.45 9.10938 4 9.10938C4.56667 9.10938 5.04167 9.30104 5.425 9.68438C5.80833 10.0677 6 10.5427 6 11.1094C6 11.6594 5.80833 12.1302 5.425 12.5219C5.04167 12.9135 4.56667 13.1094 4 13.1094ZM20 13.1094C19.45 13.1094 18.9792 12.9135 18.5875 12.5219C18.1958 12.1302 18 11.6594 18 11.1094C18 10.5427 18.1958 10.0677 18.5875 9.68438C18.9792 9.30104 19.45 9.10938 20 9.10938C20.5667 9.10938 21.0417 9.30104 21.425 9.68438C21.8083 10.0677 22 10.5427 22 11.1094C22 11.6594 21.8083 12.1302 21.425 12.5219C21.0417 12.9135 20.5667 13.1094 20 13.1094ZM12 12.1094C11.1667 12.1094 10.4583 11.8177 9.875 11.2344C9.29167 10.651 9 9.94271 9 9.10938C9 8.25938 9.29167 7.54688 9.875 6.97188C10.4583 6.39688 11.1667 6.10938 12 6.10938C12.85 6.10938 13.5625 6.39688 14.1375 6.97188C14.7125 7.54688 15 8.25938 15 9.10938C15 9.94271 14.7125 10.651 14.1375 11.2344C13.5625 11.8177 12.85 12.1094 12 12.1094ZM12 10.1094C12.2833 10.1094 12.5208 10.0135 12.7125 9.82188C12.9042 9.63021 13 9.39271 13 9.10938C13 8.82604 12.9042 8.58854 12.7125 8.39688C12.5208 8.20521 12.2833 8.10938 12 8.10938C11.7167 8.10938 11.4792 8.20521 11.2875 8.39688C11.0958 8.58854 11 8.82604 11 9.10938C11 9.39271 11.0958 9.63021 11.2875 9.82188C11.4792 10.0135 11.7167 10.1094 12 10.1094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">
                    User Management</span>
            </a>
            <a href="{{ route('admin.systemConfiguration') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/system/*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_10797" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_10797)">
                        <path d="M7.5 15.1094H9V11.1094H7.5V12.3594H6V13.8594H7.5V15.1094ZM10 13.8594H18V12.3594H10V13.8594ZM15 11.1094H16.5V9.85938H18V8.35938H16.5V7.10938H15V11.1094ZM6 9.85938H14V8.35938H6V9.85938ZM8 21.1094V19.1094H4C3.45 19.1094 2.97917 18.9135 2.5875 18.5219C2.19583 18.1302 2 17.6594 2 17.1094V5.10938C2 4.55938 2.19583 4.08854 2.5875 3.69688C2.97917 3.30521 3.45 3.10938 4 3.10938H20C20.55 3.10938 21.0208 3.30521 21.4125 3.69688C21.8042 4.08854 22 4.55938 22 5.10938V17.1094C22 17.6594 21.8042 18.1302 21.4125 18.5219C21.0208 18.9135 20.55 19.1094 20 19.1094H16V21.1094H8ZM4 17.1094H20V5.10938H4V17.1094Z" fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">System Configuration
                </span>
            </a>
            <a href="{{ route('admin.auditLogs') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('admin/audit-logs/*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_22985" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_22985)">
                        <path
                            d="M15.25 5.10938C14.9 5.10938 14.6042 4.98854 14.3625 4.74688C14.1208 4.50521 14 4.20937 14 3.85938C14 3.50937 14.1208 3.21354 14.3625 2.97188C14.6042 2.73021 14.9 2.60938 15.25 2.60938C15.6 2.60938 15.8958 2.73021 16.1375 2.97188C16.3792 3.21354 16.5 3.50937 16.5 3.85938C16.5 4.20937 16.3792 4.50521 16.1375 4.74688C15.8958 4.98854 15.6 5.10938 15.25 5.10938ZM15.25 21.6094C14.9 21.6094 14.6042 21.4885 14.3625 21.2469C14.1208 21.0052 14 20.7094 14 20.3594C14 20.0094 14.1208 19.7135 14.3625 19.4719C14.6042 19.2302 14.9 19.1094 15.25 19.1094C15.6 19.1094 15.8958 19.2302 16.1375 19.4719C16.3792 19.7135 16.5 20.0094 16.5 20.3594C16.5 20.7094 16.3792 21.0052 16.1375 21.2469C15.8958 21.4885 15.6 21.6094 15.25 21.6094ZM19.25 8.60938C18.9 8.60938 18.6042 8.48854 18.3625 8.24688C18.1208 8.00521 18 7.70937 18 7.35938C18 7.00938 18.1208 6.71354 18.3625 6.47188C18.6042 6.23021 18.9 6.10938 19.25 6.10938C19.6 6.10938 19.8958 6.23021 20.1375 6.47188C20.3792 6.71354 20.5 7.00938 20.5 7.35938C20.5 7.70937 20.3792 8.00521 20.1375 8.24688C19.8958 8.48854 19.6 8.60938 19.25 8.60938ZM19.25 18.1094C18.9 18.1094 18.6042 17.9885 18.3625 17.7469C18.1208 17.5052 18 17.2094 18 16.8594C18 16.5094 18.1208 16.2135 18.3625 15.9719C18.6042 15.7302 18.9 15.6094 19.25 15.6094C19.6 15.6094 19.8958 15.7302 20.1375 15.9719C20.3792 16.2135 20.5 16.5094 20.5 16.8594C20.5 17.2094 20.3792 17.5052 20.1375 17.7469C19.8958 17.9885 19.6 18.1094 19.25 18.1094ZM20.75 13.3594C20.4 13.3594 20.1042 13.2385 19.8625 12.9969C19.6208 12.7552 19.5 12.4594 19.5 12.1094C19.5 11.7594 19.6208 11.4635 19.8625 11.2219C20.1042 10.9802 20.4 10.8594 20.75 10.8594C21.1 10.8594 21.3958 10.9802 21.6375 11.2219C21.8792 11.4635 22 11.7594 22 12.1094C22 12.4594 21.8792 12.7552 21.6375 12.9969C21.3958 13.2385 21.1 13.3594 20.75 13.3594ZM12 22.1094C10.6167 22.1094 9.31667 21.8469 8.1 21.3219C6.88333 20.7969 5.825 20.0844 4.925 19.1844C4.025 18.2844 3.3125 17.226 2.7875 16.0094C2.2625 14.7927 2 13.4927 2 12.1094C2 10.726 2.2625 9.42604 2.7875 8.20937C3.3125 6.99271 4.025 5.93438 4.925 5.03437C5.825 4.13437 6.88333 3.42188 8.1 2.89688C9.31667 2.37187 10.6167 2.10938 12 2.10938V4.10938C9.76667 4.10938 7.875 4.88438 6.325 6.43438C4.775 7.98438 4 9.87604 4 12.1094C4 14.3427 4.775 16.2344 6.325 17.7844C7.875 19.3344 9.76667 20.1094 12 20.1094V22.1094ZM15.3 16.8094L11 12.5094V7.10938H13V11.7094L16.7 15.4094L15.3 16.8094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Audit Logs
                </span>
            </a>
        </div>

        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3">
            <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-10 rounded-full object-cover object-top" />
            <div>
                <p class="font-(family-name:--roboto) text-sm text-[#27272A] font-semibold line-clamp-1">
                    Dr. Darrell Steward
                </p>
                <div class="font-(family-name:--roboto) text-xs text-[#52525B] font-medium line-clamp-1">
                    Admin
                </div>
            </div>
            <div>
                <button class="flex items-center justify-center size-8 lg:size-10 bg-[#4c95b21a] rounded-md lg:rounded-xl cursor-pointer transition-all hover:bg-[#439ec29c]" popovertarget="sidebar-user-info-1" style="anchor-name: --sidebar-user-info-1">
                    <img src="{{ asset('assets/icons/admin/more_horiz.svg') }}" loading="lazy" alt="more icon" />
                </button>
                <div class="dropdown dropdown-top dropdown-center lg:dropdown-start menu min-w-52 lg:min-w-[330px] bg-white rounded-2xl z-50 py-5 px-3 md:p-5 shadow-[0_24px_40px_6px_rgba(30,41,59,0.05)]" popover id="sidebar-user-info-1" style="position-anchor: --sidebar-user-info-1;background:#fff !important;">
                    <!-- User Profile Header -->
                    <div class="pb-3 md:pb-5 border-b border-[#E2E8F0]">
                        <div class="flex items-center gap-3">
                            <div class="size-16 lg:size-20 rounded-full bg-pink-200 flex items-center justify-center">
                                <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                <!-- <span class="text-lg font-bold text-gray-700">JD</span> -->
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                    John Doe
                                </h3>
                                <p class="text-xs md:text-sm font-semibold text-[#94A3B8] line-clamp-1">
                                    johndoe@example.com
                                </p>
                                <div class="inline-block text-xs lg:text-sm font-semibold text-[#1D6886] mt-1 px-3 py-1 bg-[#E2E8F0] rounded-full">
                                    Patient
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Menu Items -->
                    <div class="mt-5">
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('admin.systemGeneralSetups') }}" class="flex items-center gap-2 px-3 py-2 hover:bg-gray-100 rounded-md transition-colors">
                                    <img src="{{ asset('assets/icons/admin/user.svg') }}" loading="lazy" alt="user icon" class="max-w-6 max-h-6" />
                                    <span class="text-sm font-semibold lg:font-black text-[#52525B]">
                                        My Profile
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.systemConfiguration') }}" class="flex items-center gap-2 px-3 py-2 hover:bg-gray-100 rounded-md transition-colors">
                                    <img src="{{ asset('assets/icons/admin/settings.svg') }}" loading="lazy" alt="settings icon" class="max-w-6 max-h-6" />
                                    <span class="text-sm font-semibold lg:font-black text-[#52525B]">
                                        Settings
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="flex items-center gap-2 px-3 py-2 hover:bg-gray-100 rounded-md transition-colors">
                                    <img src="{{ asset('assets/icons/admin/help_outline.svg') }}" loading="lazy" alt="help icon" class="max-w-6 max-h-6" />
                                    <span class="text-sm font-semibold lg:font-black text-[#52525B]">
                                        Help
                                    </span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Logout Button -->
                    <div class="flex justify-end mt-5 pt-2 border-t border-gray-100">
                        <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-1 px-3 md:px-4 py-1 md:py-2 rounded-md md:rounded-xl transition-colors bg-[#115069] hover:bg-[#0c3a4e]">
                            <img src="{{ asset('assets/icons/admin/logout.svg') }}" loading="lazy" alt="logout icon" class="max-w-4 md:max-w-6 max-h-4 md:max-h-6" />
                            <span class="text-sm text-white font-semibold md:font-bold">
                                Log Out</span>
                        </a>
                        <form id="logout-form" style="display: none;" method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>
