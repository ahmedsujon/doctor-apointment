<div>
    <header class="py-2 md:py-3 border-b border-[#E2E8F0]">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-[auto_1fr] md:grid-cols-[auto_1fr_auto] items-center gap-3 md:gap-2">
                <a href="{{ route('home') }}" class="max-w-36 max-h-10">
                    <img src="{{ asset('assets/images/layout/logo.svg') }}" loading="lazy" alt="logo" />
                </a>
                @if (!request()->is('appointments/*/add-review'))
                    <div class="flex items-center justify-center max-md:col-span-2">
                        <div class="flex items-center justify-center flex-wrap gap-5 lg:gap-8 rounded-md lg:rounded-xl px-3 py-2 bg-[#E2E8F0]">
                            <a href="javascript:void(0)" class="relative flex items-center gap-1 after:absolute after:top-0 after:-right-2.5 lg:after:-right-4 after:w-[1px] after:h-4 after:bg-[#94A3B8] last:after:hidden active [&.active]:*:data-icon:opacity-100 [&.active]:*:data-label:font-bold [&.active]:*:data-label:text-[#52525B]">
                                <img data-icon src="{{ asset('assets/icons/admin/schedule-fill.svg') }}" loading="lazy" alt="schedule icon" class="mx-w-4 lg:max-w-5 opacity-60" />
                                <span data-label class="text-sm font-medium text-[#94A3B8]">Schedule</span>
                            </a>
                            <a href="javascript:void(0)" class="relative flex items-center gap-1 after:absolute after:top-0 after:-right-2.5 lg:after:-right-4 after:w-[1px] after:h-4 after:bg-[#94A3B8] last:after:hidden [&.active]:*:data-icon:opacity-100 [&.active]:*:data-label:font-bold [&.active]:*:data-label:text-[#52525B] {{ request()->is('appointment-booking/personal-info') || request()->is('appointment-booking/personal-info/*') || request()->is('appointment-booking/success') || request()->is('appointment-booking/success/*') ? 'active' : '' }}">
                                <img data-icon src="{{ asset('assets/icons/admin/hotel-gray.svg') }}" loading="lazy" alt="hotel icon icon" class="mx-w-4 lg:max-w-5 opacity-60" />
                                <span data-label class="text-sm font-medium text-[#94A3B8]">Patient Info</span>
                            </a>
                            {{-- <a href="javascript:void(0)" class="relative flex items-center gap-1 after:absolute after:top-0 after:-right-2.5 lg:after:-right-4 after:w-[1px] after:h-4 after:bg-[#94A3B8] last:after:hidden [&.active]:*:data-icon:opacity-100 [&.active]:*:data-label:font-bold [&.active]:*:data-label:text-[#52525B]">
                                <img data-icon src="{{ asset('assets/icons/admin/paid.svg') }}" loading="lazy" alt="paid icon icon" class="mx-w-4 lg:max-w-5 opacity-60" />
                                <span data-label class="text-sm font-medium text-[#94A3B8]">Payment</span>
                            </a> --}}
                            <a href="javascript:void(0)" class="relative flex items-center gap-1 after:absolute after:top-0 after:-right-2.5 lg:after:-right-4 after:w-[1px] after:h-4 after:bg-[#94A3B8] last:after:hidden [&.active]:*:data-icon:opacity-100 [&.active]:*:data-label:font-bold [&.active]:*:data-label:text-[#52525B] {{ request()->is('appointment-booking/success') || request()->is('appointment-booking/success/*') ? 'active' : '' }}">
                                <img data-icon src="{{ asset('assets/icons/admin/check.svg') }}" loading="lazy" alt="check circle icon" class="mx-w-4 lg:max-w-5 opacity-60" />
                                <span data-label class="text-sm font-medium text-[#94A3B8]">Complete</span>
                            </a>
                        </div>
                    </div>
                @endif
                <div class="flex justify-end max-md:row-start-1 max-md:col-start-2">
                    @auth
                        @php
                            $dRoute = route('patient.dashboard');
                            $userImage = 'custom-assets/images/place-holder.png';
                            if (admin()) {
                                $dRoute = route('admin.dashboard');
                                $userImage = admin()->avatar ?? 'custom-assets/images/place-holder.png';
                            } else {
                                if (user()->role == 'doctor') {
                                    $dRoute = route('doctor.dashboard');
                                } else {
                                    $dRoute = route('patient.dashboard');
                                }
                                $userImage = user()->avatar ?? 'custom-assets/images/place-holder.png';
                            }
                        @endphp
                        <a href="{{ $dRoute }}" class="flex items-center gap-2 rounded-md lg:rounded-xl px-2 py-1 md:p-2 transition-colors bg-[#E2E8F0] hover:bg-[#dee3ec]">
                            <img src="{{ asset($userImage) }}" loading="lazy" alt="user image" class="rounded-full size-6" />
                            <span class="text-sm font-bold text-[#52525B] mr-2">Dashboard</span>
                        </a>
                    @else
                    @endauth

                </div>
            </div>
        </div>
    </header>
</div>
