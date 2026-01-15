<div>
    <aside  class="sidebar_wrapper flex flex-col fixed top-0 -left-[var(--sidebar-lg-width)] lg:left-0 z-50 lg:z-40 w-[var(--sidebar-lg-width)] lg:w-[var(--sidebar-width)] transition-all duration-[0.3s] ease-[ease-in-out] h-dvh p-3 border-r-1 border-[#E2E8F0] bg-[var(--color-body)] overflow-y-auto">
        <a href="{{ route('patient.dashboard') }}" class="shrink-0 block mb-5 hover:opacity-90">
            <img src="{{ asset('assets/images/layout/logo.png') }}" loading="lazy" alt="logo" />
        </a>
        <div class="flex-1 overflow-auto space-y-1 mb-4">
            <a href="{{ route('patient.dashboard') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2.5 px-2 md:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('patient/dashboard') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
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
            <a href="{{ route('patient.patientAppointments') }}" class="grid grid-cols-[24px_1fr_auto] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('patient/appointments*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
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
            <a href="{{ route('patient.patientDoctors') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('patient/doctors*') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]"><svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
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
            {{-- <a href="{{ route('patient.paymentsHistory') }}" class="grid grid-cols-[24px_1fr] items-center gap-2 py-2 lg:py-2.5 px-2.5 lg:px-3 rounded-sm transition-all hover:bg-gray-200 *:data-icon:max-w-6 {{ request()->is('patient/payments/history') ? 'active' : '' }} [&.active]:*:data-icon:text-[#1D6886] [&.active]:*:data-label:text-[#1D6886] [&.active]:*:data-label:font-bold hover:[&.active]:bg-[#2ba6d656]">
                <svg data-icon width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg" currentColor="#52525B">
                    <mask id="mask0_21598_13167" style="mask-type: alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="25">
                        <rect y="0.109375" width="24" height="24" fill="currentColor" />
                    </mask>
                    <g mask="url(#mask0_21598_13167)">
                        <path
                            d="M11.1 19.1094H12.85V17.8594C13.6833 17.7094 14.4 17.3844 15 16.8844C15.6 16.3844 15.9 15.6427 15.9 14.6594C15.9 13.9594 15.7 13.3177 15.3 12.7344C14.9 12.151 14.1 11.6427 12.9 11.2094C11.9 10.876 11.2083 10.5844 10.825 10.3344C10.4417 10.0844 10.25 9.74271 10.25 9.30938C10.25 8.87604 10.4042 8.53438 10.7125 8.28438C11.0208 8.03438 11.4667 7.90938 12.05 7.90938C12.5833 7.90938 13 8.03854 13.3 8.29688C13.6 8.55521 13.8167 8.87604 13.95 9.25938L15.55 8.60938C15.3667 8.02604 15.0292 7.51771 14.5375 7.08437C14.0458 6.65104 13.5 6.40938 12.9 6.35938V5.10938H11.15V6.35938C10.3167 6.54271 9.66667 6.90937 9.2 7.45937C8.73333 8.00938 8.5 8.62604 8.5 9.30938C8.5 10.0927 8.72917 10.726 9.1875 11.2094C9.64583 11.6927 10.3667 12.1094 11.35 12.4594C12.4 12.8427 13.1292 13.1844 13.5375 13.4844C13.9458 13.7844 14.15 14.176 14.15 14.6594C14.15 15.2094 13.9542 15.6135 13.5625 15.8719C13.1708 16.1302 12.7 16.2594 12.15 16.2594C11.6 16.2594 11.1125 16.0885 10.6875 15.7469C10.2625 15.4052 9.95 14.8927 9.75 14.2094L8.1 14.8594C8.33333 15.6594 8.69583 16.3052 9.1875 16.7969C9.67917 17.2885 10.3167 17.626 11.1 17.8094V19.1094ZM12 22.1094C10.6167 22.1094 9.31667 21.8469 8.1 21.3219C6.88333 20.7969 5.825 20.0844 4.925 19.1844C4.025 18.2844 3.3125 17.226 2.7875 16.0094C2.2625 14.7927 2 13.4927 2 12.1094C2 10.726 2.2625 9.42604 2.7875 8.20937C3.3125 6.99271 4.025 5.93438 4.925 5.03437C5.825 4.13437 6.88333 3.42188 8.1 2.89688C9.31667 2.37187 10.6167 2.10938 12 2.10938C13.3833 2.10938 14.6833 2.37187 15.9 2.89688C17.1167 3.42188 18.175 4.13437 19.075 5.03437C19.975 5.93438 20.6875 6.99271 21.2125 8.20937C21.7375 9.42604 22 10.726 22 12.1094C22 13.4927 21.7375 14.7927 21.2125 16.0094C20.6875 17.226 19.975 18.2844 19.075 19.1844C18.175 20.0844 17.1167 20.7969 15.9 21.3219C14.6833 21.8469 13.3833 22.1094 12 22.1094ZM12 20.1094C14.2333 20.1094 16.125 19.3344 17.675 17.7844C19.225 16.2344 20 14.3427 20 12.1094C20 9.87604 19.225 7.98438 17.675 6.43438C16.125 4.88438 14.2333 4.10938 12 4.10938C9.76667 4.10938 7.875 4.88438 6.325 6.43438C4.775 7.98438 4 9.87604 4 12.1094C4 14.3427 4.775 16.2344 6.325 17.7844C7.875 19.3344 9.76667 20.1094 12 20.1094Z"
                            fill="currentColor" />
                    </g>
                </svg>

                <span data-label class="block text-base text-[#52525B]">Payment History
                </span>
            </a> --}}
        </div>

        <div class="grid grid-cols-[auto_1fr_auto] items-center gap-3">
            <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-10 rounded-full object-cover object-top" />
            <div>
                <p class="font-(family-name:--roboto) text-sm text-[#27272A] font-semibold line-clamp-1">
                    {{ $full_name }}
                </p>
                <div class="font-(family-name:--roboto) text-xs text-[#52525B] font-medium line-clamp-1">
                    {{ $role }}
                </div>
            </div>
            <div>
                <button class="flex items-center justify-center size-8 lg:size-10 bg-[#4c95b21a] rounded-md lg:rounded-xl cursor-pointer transition-all hover:bg-[#439ec29c]" popovertarget="sidebar-user-info-1" style="anchor-name: --sidebar-user-info-1">
                    <img src="{{ asset('assets/icons/admin/more_horiz.svg') }}" loading="lazy" alt="more icon" />
                </button>
                <div class="dropdown dropdown-top dropdown-center lg:dropdown-start menu min-w-52 lg:min-w-[330px] bg-white rounded-2xl z-50 py-5 px-3 md:p-5 shadow-[0_24px_40px_6px_rgba(30,41,59,0.05)]" popover id="sidebar-user-info-1" style="position-anchor: --sidebar-user-info-1;background:#fff !important;"  >
                    <!-- User Profile Header -->
                    <div class="pb-3 md:pb-5 border-b border-[#E2E8F0]">
                        <div class="flex items-center gap-3">
                            <div class="size-16 lg:size-20 rounded-full bg-pink-200 flex items-center justify-center">
                                <img src="{{ asset('assets/images/admin/user.png') }}" loading="lazy" alt="user image" class="size-full object-top" />
                                <!-- <span class="text-lg font-bold text-gray-700">JD</span> -->
                            </div>
                            <div class="flex-1">
                                <h3 class="text-sm md:text-base font-bold lg:font-black text-[#011C28]">
                                    {{ $full_name }}
                                </h3>
                                <p class="text-xs md:text-sm font-semibold text-[#94A3B8] line-clamp-1">
                                    {{ $email }}
                                </p>
                                <div class="inline-block text-xs lg:text-sm font-semibold text-[#1D6886] mt-1 px-3 py-1 bg-[#E2E8F0] rounded-full">
                                    {{ $role }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Menu Items -->
                    <div class="mt-5">
                        <ul class="space-y-1">
                            <li>
                                <a href="{{ route('patient.patientProfile') }}" class="flex items-center gap-2 px-3 py-2 hover:bg-gray-100 rounded-md transition-colors">
                                    <img src="{{ asset('assets/icons/admin/user.svg') }}" loading="lazy" alt="user icon" class="max-w-6 max-h-6" />
                                    <span class="text-sm font-semibold lg:font-black text-[#52525B]">
                                        My Profile
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('patient.patientSettings') }}" class="flex items-center gap-2 px-3 py-2 hover:bg-gray-100 rounded-md transition-colors">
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
                        <a href="{{ route('userLogout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="flex items-center gap-1 px-3 md:px-4 py-1 md:py-2 rounded-md md:rounded-xl transition-colors bg-[#115069] hover:bg-[#0c3a4e]">
                            <img src="{{ asset('assets/icons/admin/logout.svg') }}" loading="lazy" alt="logout icon" class="max-w-4 md:max-w-6 max-h-4 md:max-h-6" />
                            <span class="text-sm text-white font-semibold md:font-bold">
                                Log Out</span>
                        </a>
                        <form id="logout-form" style="display: none;" method="POST" action="{{ route('userLogout') }}">
                            @csrf
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </aside>
</div>
