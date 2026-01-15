<div>
    <section class="grid lg:grid-cols-[1fr_auto] lg:gap-4 min-h-dvh bg-[#F4F4F5]">
        <div class="flex flex-col">
            <a href="#" class="block p-3 max-w-60 hover:opacity-80">
                <img src="{{ asset('assets/images/layout/logo.png') }}" loading="lazy" alt="logo" />
            </a>
            <div class="flex items-center justify-center flex-col grow-1 max-w-[420px] w-full mx-auto max-md:px-5">
                <a href="#" class="flex items-center justify-center self-start flex-wrap gap-1 py-1.5 md:py-2 px-3 md:px-4 bg-[#E2E8F0] rounded-lg mb-4 hover:bg-[#dee0e2]">
                    <img src="{{ asset('assets/icons/auth/chevron_left.svg') }}" loading="lazy" alt="left arrow icon" />
                    <span class="text-sm md:text-base font-medium md:font-bold text-[#52525B]">Back</span>
                </a>
                <h2 class="text-lg font-medium md:text-2xl lg:font-bold self-start mb-4">
                    Reset Your Password
                </h2>
                <p class="text-sm text-[#52525B] max-w-[360px] w-full self-start">
                    Your new password must be different to previously <br />
                    used password.
                </p>
                <div class="w-full space-y-2.5 mt-5">
                    @if (session()->has('error'))
                        <div class="flex items-center gap-2 pt-2">
                            <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                            <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ session('error') }}</span>
                        </div>
                    @endif
                    @if (session()->has('success'))
                        <div class="flex items-center gap-2">
                            <img src="/assets/icons/auth/tik-success.svg" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                            <span class="text-sm font-medium lg:font-semibold text-[#16A34A]">{{ session('success') }}</span>
                        </div>
                    @endif
                </div>
                <form wire:submit.prevent='changePassword' class="w-full space-y-2.5 mt-5">
                    <div class="relative">
                        <img src="/assets/icons/auth/email-02.svg" loading="lazy" alt="user icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                        <input id="email" name="email" wire:model.blur="email" type="email" placeholder="Enter your email" required class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                        <button type="button" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3" data-password-toggle>
                            <i data-lucide="eye" data-eye class="hidden"></i>
                            <i data-lucide="eye-off" data-eye-off></i>
                        </button>
                        @error('email')
                            <div class="flex items-center gap-2 pt-2">
                                <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                                <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>

                    <div class="relative">
                        <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                        <input id="password" name="password" wire:model.blur="password" type="password" placeholder="New Password" required class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                        <button type="button" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3" data-password-toggle>
                            <i data-lucide="eye" data-eye class="hidden"></i>
                            <i data-lucide="eye-off" data-eye-off></i>
                        </button>
                        @error('password')
                            <div class="flex items-center gap-2 pt-2">
                                <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                                <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    <div class="relative">
                        <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                        <input id="password" name="confirm_password" wire:model.blur="confirm_password" type="password" placeholder="Confirm New Password" required class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                        <button type="button" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3" data-password-toggle>
                            <i data-lucide="eye" data-eye class="hidden"></i>
                            <i data-lucide="eye-off" data-eye-off></i>
                        </button>
                        @error('confirm_password')
                            <div class="flex items-center gap-2 pt-2">
                                <img src="{{ asset('assets/icons/auth/tik-error.svg') }}" loading="lazy" alt="tick success" class="max-w-5 ld:max-w-6 max-h-5 ld:max-h-6" />
                                <span class="text-sm font-medium lg:font-semibold text-[#F87171]">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    <button type="submit" class="flex justify-between items-center flex-wrap gap-2 text-sm font-bold text-white bg-[#115069] w-full h-[46px] md:h-12 rounded-md md:rounded-xl mt-5 py-2.5 px-4 hover:opacity-80">
                        {!! loadingStateWithText('changePassword', 'Continue') !!}
                        <img src="{{ asset('assets/icons/auth/arrow_forward.svg') }}" loading="lazy" alt="arrow forward icon" />
                    </button>
                </form>
            </div>
        </div>
        <img src="{{ asset('assets/images/auth/auth-layout.png') }}" loading="lazy" alt="auth image" class="max-w-[480px] h-dvh hidden lg:block" />
    </section>
</div>
