<div>
    <section class="grid lg:grid-cols-[1fr_auto] lg:gap-4 min-h-dvh bg-[#F4F4F5]">
        <div class="flex flex-col">
            <a href="#" class="block p-3 max-w-60 hover:opacity-80">
                <img src="{{ asset('assets/images/layout/logo.png') }}" loading="lazy" alt="logo" />
            </a>
            <div class="flex items-center justify-center flex-col grow-1 max-w-[420px] w-full mx-auto max-md:px-5">
                <img src="/assets/images/auth/success-icon.png" loading="lazy" alt="success icon">
                <h2 class="text-lg font-medium md:text-2xl lg:font-bold mt-5 mb-2">
                    Password Reset Successfully!
                </h2>
                <p class="text-sm text-[#52525B] text-center">
                    Your new password is active. Please use it to access your account.
                </p>
                <a href="{{ route('admin.login') }}">
                    <button type="submit" class="flex justify-between items-center flex-wrap gap-2 text-sm font-bold text-white bg-[#115069] h-[36px] md:h-10 rounded-md md:rounded-xl mt-5 px-4 hover:opacity-80">
                        Continue
                        <img src="{{ asset('assets//icons/auth/chevron_right_white.svg') }}" loading="lazy" alt="arrow  icon">
                    </button>
                </a>

            </div>
        </div>
        <img src="{{ asset('assets/images/auth/auth-layout.png') }}" loading="lazy" alt="auth image" class="max-w-[480px] h-dvh hidden lg:block" />
    </section>
</div>
