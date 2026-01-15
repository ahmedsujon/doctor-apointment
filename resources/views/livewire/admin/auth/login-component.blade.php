<div>
    <section class="grid lg:grid-cols-[1fr_auto] lg:gap-4 min-h-dvh bg-[#F4F4F5]">
        <div class="flex flex-col">
            <a href="#" class="block p-3 max-w-60 hover:opacity-80">
                <img src="{{ asset('assets/images/layout/logo.png') }}" loading="lazy" alt="logo" />
            </a>
            <div class="flex items-center justify-center flex-col grow-1 max-w-[420px] w-full mx-auto max-md:px-5">
                <h2 class="text-lg font-semibold md:text-2xl lg:font-black mb-4">
                    Sign Up to Doctor Appointment
                </h2>
                @if (session()->has('error'))
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                        <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ session('error') }}</span>
                    </div>
                @endif
                <form wire:submit.prevent="adminLogin" class="w-full space-y-2.5 mt-2.5">
                    <div class="relative">
                        <img src="{{ asset('assets/icons/auth/email.svg') }}" loading="lazy" alt="user icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                        <input id="email" wire:model.blur='email' name="email" type="email" placeholder="Enter your email" class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                        <div class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3">
                            <div class="tooltip tooltip-right cursor-pointer" data-tip="Type your email">
                                <svg class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500" width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.498 2.25C6.97805 2.25 2.49805 6.73 2.49805 12.25C2.49805 17.77 6.97805 22.25 12.498 22.25C18.018 22.25 22.498 17.77 22.498 12.25C22.498 6.73 18.018 2.25 12.498 2.25ZM13.498 17.25H11.498V11.25H13.498V17.25ZM13.498 9.25H11.498V7.25H13.498V9.25Z" fill="#A1A1AA" />
                                </svg>
                            </div>
                        </div>
                        @error('email')
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                                <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    <div class="relative">
                        <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                        <input id="password" wire:model.blur='password' name="password" type="password" placeholder="Enter Password" class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                        <button type="button" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3" data-password-toggle>
                            <i data-lucide="eye" data-eye class="hidden"></i>
                            <i data-lucide="eye-off" data-eye-off></i>
                        </button>
                        @error('password')
                            <div class="flex items-center gap-2">
                                <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                                <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="text-sm md:text-base font-semibold md:font-black text-white bg-[#115069] w-full h-[46px] md:h-12 rounded-md md:rounded-xl mt-5 hover:opacity-80">
                        {!! loadingStateWithText('adminLogin', 'Sign In',"white") !!}
                    </button>
                    <div class="text-sm md:text-[15px] text-[#52525B] text-center mt-2">
                        Forget Password?
                        <a href="{{ route('admin.resetPassword') }}" class="md:text-base text-[#27272A] font-bold hover:opacity-80">
                            Reset Here</a>
                    </div>
                </form>
            </div>
        </div>
        <img src="{{ asset('assets/images/auth/auth-layout.png') }}" loading="lazy" alt="auth image" class="max-w-[480px] h-dvh hidden lg:block" />
    </section>
</div>
