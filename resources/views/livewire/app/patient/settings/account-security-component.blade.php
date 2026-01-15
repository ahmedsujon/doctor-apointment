<div>
    <main class="main_content_wrapper mt-[calc(var(--main-content-outer-max-lg-space)+var(--header-height-max-lg))] lg:mt-[calc(var(--main-content-outer-space)+var(--header-height))] ml-[var(--main-content-outer-max-lg-space)] lg:ml-[calc(var(--main-content-outer-space)+var(--sidebar-width))] mb-6 lg:mb-8 mr-[var(--main-content-outer-max-lg-space)] lg:mr-[var(--main-content-outer-space)] transition-all">
        <section>
            <div class="flex justify-between sm:items-center max-sm:flex-col flex-wrap gap-4 border-b border-[#E2E8F0] pb-3 md:pb-4 xl:pb-5">
                <div class="grid grid-cols-[auto_1fr] items-center gap-2 lg:gap-4">
                    <a href="{{ route('patient.patientSettings') }}" class="flex items-center justify-center size-10 lg:size-12 xl:size-14 rounded-full transition-colors bg-[#E2E8F0] hover:bg-gray-200">
                        <img src="{{ asset('assets/icons/admin/arrow_back.svg') }}" loading="lazy" alt="arrow back" class="max-w-5 md:max-w-6" />
                    </a>
                    <div>
                        <h3 class="text-xl lg:text-2xl font-bold lg:font-black text-[#27272A]">
                            Account Security
                        </h3>
                        <div class="breadcrumbs text-sm text-[#94A3B8] p-0 mt-1">
                            <ul>
                                <li>
                                    <a href="{{ route('patient.dashboard') }}">Home</a>
                                </li>
                                <li>
                                    <a href="{{ route('patient.patientSettings') }}">Account Settings</a>
                                </li>
                                <li class="text-[#52525B]">Security</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-[1fr_auto] sm:flex items-center sm:flex-wrap gap-3 lg:gap-4">
                    {{-- <div class="relative sm:max-w-56">
                        <img src="{{ asset('assets/icons/admin/search.svg') }}" loading="lazy" alt="search icon" class="absolute top-2 lg:top-2.5 left-2" />

                        <input name="search" type="search" placeholder="Search" required class="rounded-md border-[#CBD5E1] w-full h-[41px] lg:h-11
                        transition text-sm font-medium placeholder-[#94A3B8] focus:outline
                        focus:outline-[var(--color-primary)] pl-9 pr-2" />
                    </div> --}}
                    {{-- <a href="/admin-assign-schedule.html" class="flex items-center flex-wrap gap-1 px-2.5 py-2 lg:py-[9.5px] rounded-md md:rounded-lg transition-colors bg-[#115069] hover:bg-teal-700">
                        <img src="{{ asset('assets/icons/admin/support.svg') }}" loading="lazy" alt="support icon" class="max-w-6" />
                        <span class="text-sm font-medium text-white md:mr-2">Need Help?</span>
                    </a> --}}
                </div>
            </div>
            <div class="max-w-[720px] w-full mx-auto mt-12 lg:mt-16 xl:mt-[88px] space-y-4 lg:space-y-5">
                <div class="collapse collapse-arrow group p-0 rounded-md lg:rounded-xl shadow-[var(--box-shadow-sm)] bg-white">
                    <input type="radio" name="account-security-2" checked="checked" class="!p-0" />
                    <div class="collapse-title grid grid-cols-[auto_1fr_auto] items-start gap-2 lg:gap-3 px-3 py-3 md:py-3 lg:p-5 xl:p-6 bg-[#E2E8F0] after:!hidden">
                        <div class="flex items-center justify-center size-10 lg:size-11 xl:size-12 rounded-full bg-[#4c95b233]">
                            <img src="{{ asset('assets/icons/admin/password.svg') }}" loading="lazy" alt="password icon" class="max-w-5 lg:max-w-6" />
                        </div>
                        <div>
                            <p class="text-base xl:text-lg font-bold lg:font-black text-[#011C28]">
                                Change Password
                            </p>
                            <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                Change your current password for security
                            </p>
                        </div>
                        {{-- <div class="flex items-center justify-center size-10 lg:size-11 xl:size-12 rounded-full bg-white">
                            <span wire:ignore>
                                <i data-lucide="chevron-down" class="inline-block max-w-5 lg:max-w-6 transition-all -rotate-180"></i>
                            </span>
                        </div> --}}
                    </div>
                    <div class="collapse-content p-0">
                        <form wire:submit.prevent='changePassword'>
                            <div class="space-y-3 lg:space-y-4 px-3 py-3 md:py-3 lg:p-5 xl:p-6">
                                <div class="flex flex-col gap-1 md:gap-2">
                                    <label for="current_password" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Previous password</label>
                                    <div class="relative">
                                        <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                                        <input id="current_password" wire:model.blur="current_password" name="current_password" type="password" autocomplete='off' placeholder="Enter current password" class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                                        <button type="button" data-password-toggle="current_password" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3 hover:opacity-80 transition-opacity" wire:ignore>
                                            <i data-lucide="eye" data-eye-icon class="hidden"></i>
                                            <i data-lucide="eye-off" data-eye-off-icon></i>
                                        </button>
                                        @error('current_password')
                                            <p style="font-size: 11.5px; color: red;">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1 md:gap-2">
                                    <label for="new_password" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">New password</label>
                                    <div class="relative">
                                        <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                                        <input id="new_password" wire:model.blur="new_password" name="new_password" type="password" autocomplete='off' placeholder="Enter new password" class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                                        <button type="button" data-password-toggle="new_password" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3 hover:opacity-80 transition-opacity" wire:ignore>
                                            <i data-lucide="eye" data-eye-icon class="hidden"></i>
                                            <i data-lucide="eye-off" data-eye-off-icon></i>
                                        </button>
                                        @error('new_password')
                                            <p style="font-size: 11.5px; color: red;">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1 md:gap-2">
                                    <label for="confirm_password" class="text-sm md:text-base font-medium lg:font-bold text-[#27272A]">Re-Enter password</label>
                                    <div class="relative">
                                        <img src="{{ asset('assets/icons/auth/lock.svg') }}" loading="lazy" alt="lock icon" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 left-3" />

                                        <input id="confirm_password" wire:model.blur="confirm_password" name="confirm_password" type="password" autocomplete='off' placeholder="Enter new password again" class="px-3 py-3 md:px-4 md:py-[13px] rounded-md md:rounded-xl bg-white border border-[#E2E8F0] w-full transition text-sm font-medium placeholder-[#94A3B8] focus:outline-none pl-9 md:pl-10 pr-9 md:pr-10" />
                                        <button type="button" data-password-toggle="confirm_password" class="max-w-5 md:max-w-6 max-h-5 md:max-h-6 text-gray-500 absolute top-3 right-3 hover:opacity-80 transition-opacity" wire:ignore>
                                            <i data-lucide="eye" data-eye-icon class="hidden"></i>
                                            <i data-lucide="eye-off" data-eye-off-icon></i>
                                        </button>
                                        @error('confirm_password')
                                            <p style="font-size: 11.5px; color: red;">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between flex-wrap gap-2 px-3 py-2 lg:p-5 xl:p-6 border-t border-[#E2E8F0]">
                                <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                    Forget your password ?
                                    <button type="button" wire:click="openRecoveryModal" class="text-sm md:text-base font-bold lg:font-black text-[#2563EB] hover:opacity-80">Recover</button>
                                </p>
                                <button type="submit" class="flex items-center justify-center flex-wrap gap-1 px-3 lg:px-4 h-9 lg:h-11 rounded-md md:rounded-lg transition-colors text-white bg-[#115069] hover:bg-teal-700 disabled:bg-gray-400 disabled:text-black">
                                    <span class="text-sm font-medium lg:font-bold">{!! loadingStateWithText('changePassword', 'Change Password', '#fff') !!}</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- <div class="collapse collapse-arrow group p-0 rounded-md lg:rounded-xl shadow-[var(--box-shadow-sm)] bg-white">
                    <input type="radio" name="account-security-2" class="!p-0" />
                    <div class="collapse-title grid grid-cols-[auto_1fr_auto] items-start gap-2 lg:gap-3 px-3 py-2 md:py-3 lg:p-5 xl:p-6 bg-[#E2E8F0] after:!hidden">
                        <div class="flex items-center justify-center size-10 lg:size-11 xl:size-12 rounded-full bg-[#4c95b233]">
                            <img src="{{ asset('assets/icons/doctor/check-rectangle.svg') }}" loading="lazy" alt="check rectangle icon" class="max-w-5 lg:max-w-6" />
                        </div>
                        <div>
                            <p class="text-base xl:text-lg font-bold lg:font-black text-[#011C28]">
                                2 Step Verification
                            </p>
                            <p class="text-xs md:text-sm font-medium text-[#52525B]">
                                Add extra security to your account
                            </p>
                        </div>
                        <div class="flex items-center justify-center size-10 lg:size-11 xl:size-12 rounded-full bg-white">
                            <i data-lucide="chevron-down" class="inline-block max-w-5 lg:max-w-6 transition-all"></i>
                        </div>
                    </div>
                    <div class="collapse-content p-0">
                        <div class="grid grid-cols-[1fr_auto] items-center gap-2 px-3 py-3 md:py-3 lg:p-5 xl:p-6 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                            <p lass="text-xs md:text-sm font-semibold text-[#52525B]">
                                Get OTP on mobile number +880*******272
                            </p>
                            <input type="checkbox" checked="checked" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                        </div>
                        <div class="grid grid-cols-[1fr_auto] items-center gap-2 px-3 py-3 md:py-3 lg:p-5 xl:p-6 [&:not(:last-child)]:border-b [&:not(:last-child)]:border-[#E2E8F0]">
                            <p lass="text-xs md:text-sm font-semibold text-[#52525B]">
                                Get OTP on email john******@example.com
                            </p>
                            <input type="checkbox" class="toggle toogle-appointment border-gray-300 bg-gray-300 checked:border-[#22C55E] checked:bg-[#22C55E] checked:text-white" />
                        </div>
                    </div>
                </div> --}}
            </div>
        </section>
    </main>

    <!-- Password Recovery Modal -->
    @if ($showRecoveryModal)
        <div class="fixed top-0 left-0 right-0 bottom-0 w-full h-full z-50 flex items-center justify-center bg-black bg-opacity-50 transition-opacity duration-300" wire:click.self="closeRecoveryModal" wire:ignore.self style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(0, 0, 0, 0.5);">
            <div class="bg-white rounded-lg shadow-xl max-w-sm w-full mx-4 animate-modal-pop-in" style="width: 36rem !important;" wire:ignore.self>
                <div class="flex items-center justify-between p-4 md:p-6 border-b border-[#E2E8F0]">
                    <h3 class="text-lg md:text-xl font-bold text-[#27272A]">Password Recovery</h3>
                    <button type="button" wire:click="closeRecoveryModal" class="text-gray-400 hover:text-gray-600 text-2xl font-bold">&times;</button>
                </div>

                <div class="p-4 md:p-6">
                    @if ($recovery_step == 1)
                        <!-- Step 1: Email Input -->
                        <div class="space-y-4">
                            <p class="text-sm text-[#52525B]">Enter your email address to receive an OTP code.</p>
                            <div class="flex flex-col gap-2">
                                <label for="recovery_email" class="text-sm font-medium text-[#27272A]">Email Address</label>
                                <input id="recovery_email" wire:model.blur="recovery_email" type="email" placeholder="Enter your email" value="{{ $recovery_email }}" class="rounded-md border-[var(--color-input-border)] w-full h-11 transition text-sm font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                @error('recovery_email')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-center justify-end gap-2 pt-2">
                                <button type="button" wire:click="closeRecoveryModal" class="px-4 py-2 text-sm font-medium text-[#52525B] hover:opacity-80">Cancel</button>
                                <button type="button" wire:click="sendRecoveryOTP" class="px-4 py-2 text-sm font-medium text-white bg-[#115069] hover:bg-teal-700 rounded-md transition-colors">
                                    {!! loadingStateWithText('sendRecoveryOTP', 'Send OTP', '#fff') !!}
                                </button>
                            </div>
                        </div>
                    @elseif ($recovery_step == 2)
                        <!-- Step 2: OTP Verification -->
                        <div class="space-y-4">
                            <p class="text-sm text-[#52525B]">Enter the 6-digit OTP code sent to <strong>{{ $recovery_email }}</strong></p>
                            <div class="flex flex-col gap-2">
                                <label for="recovery_otp" class="text-sm font-medium text-[#27272A]">OTP Code</label>
                                <input id="recovery_otp" wire:model.blur="recovery_otp" type="text" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="000000" class="rounded-md border-[var(--color-input-border)] w-full h-11 transition text-sm font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2 text-center text-2xl tracking-widest" />
                                @error('recovery_otp')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <button type="button" wire:click="recovery_step = 1" class="px-4 py-2 text-sm font-medium text-[#52525B] hover:opacity-80">Back</button>
                                <button type="button" wire:click="verifyRecoveryOTP" class="px-4 py-2 text-sm font-medium text-white bg-[#115069] hover:bg-teal-700 rounded-md transition-colors">
                                    {!! loadingStateWithText('verifyRecoveryOTP', 'Verify OTP', '#fff') !!}
                                </button>
                            </div>
                        </div>
                    @elseif ($recovery_step == 3)
                        <!-- Step 3: New Password -->
                        <div class="space-y-4">
                            <p class="text-sm text-[#52525B]">Create a new password for your account.</p>
                            <div class="flex flex-col gap-2">
                                <label for="recovery_new_password" class="text-sm font-medium text-[#27272A]">New Password</label>
                                <div class="relative">
                                    <input id="recovery_new_password" wire:model.blur="recovery_new_password" type="password" placeholder="Enter new password" class="rounded-md border-[var(--color-input-border)] w-full h-11 transition text-sm font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                </div>
                                @error('recovery_new_password')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex flex-col gap-2">
                                <label for="recovery_confirm_password" class="text-sm font-medium text-[#27272A]">Confirm Password</label>
                                <div class="relative">
                                    <input id="recovery_confirm_password" wire:model.blur="recovery_confirm_password" type="password" placeholder="Confirm new password" class="rounded-md border-[var(--color-input-border)] w-full h-11 transition text-sm font-semibold placeholder-[#94A3B8] focus:outline-none focus:border-[var(--color-ring)] px-3 lg:px-4 py-2" />
                                </div>
                                @error('recovery_confirm_password')
                                    <p class="text-danger" style="font-size: 11.5px;">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="flex items-center justify-between pt-2">
                                <button type="button" wire:click="recovery_step = 2" class="px-4 py-2 text-sm font-medium text-[#52525B] hover:opacity-80">Back</button>
                                <button type="button" wire:click="resetPasswordWithOTP" class="px-4 py-2 text-sm font-medium text-white bg-[#115069] hover:bg-teal-700 rounded-md transition-colors">
                                    {!! loadingStateWithText('resetPasswordWithOTP', 'Reset Password', '#fff') !!}
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
    <style>
        @keyframes modal-pop-in {
            0% {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }

            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .animate-modal-pop-in {
            animation: modal-pop-in 0.3s ease-out;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Password toggle functionality that works with Livewire
        function initPasswordToggles() {
            document.querySelectorAll('[data-password-toggle]').forEach(button => {
                // Remove existing listeners by cloning
                if (button.hasAttribute('data-initialized')) {
                    return;
                }

                button.setAttribute('data-initialized', 'true');
                const inputId = button.getAttribute('data-password-toggle');
                const input = document.getElementById(inputId);
                const eyeIcon = button.querySelector('[data-eye-icon]');
                const eyeOffIcon = button.querySelector('[data-eye-off-icon]');

                if (input && eyeIcon && eyeOffIcon) {
                    // Ensure initial state
                    if (input.type === 'password') {
                        eyeIcon.classList.add('hidden');
                        eyeOffIcon.classList.remove('hidden');
                    } else {
                        eyeIcon.classList.remove('hidden');
                        eyeOffIcon.classList.add('hidden');
                    }

                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        if (input.type === 'password') {
                            input.type = 'text';
                            eyeIcon.classList.remove('hidden');
                            eyeOffIcon.classList.add('hidden');
                        } else {
                            input.type = 'password';
                            eyeIcon.classList.add('hidden');
                            eyeOffIcon.classList.remove('hidden');
                        }
                    });
                }
            });
        }

        // Initialize on page load
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initPasswordToggles);
        } else {
            initPasswordToggles();
        }

        // Re-initialize after Livewire updates
        document.addEventListener('livewire:init', function() {
            Livewire.hook('morph.updated', () => {
                // Clear initialization flags
                document.querySelectorAll('[data-password-toggle]').forEach(btn => {
                    btn.removeAttribute('data-initialized');
                });
                setTimeout(initPasswordToggles, 50);
            });
        });

        // Also handle if Livewire is already initialized
        if (typeof Livewire !== 'undefined' && Livewire.hook) {
            Livewire.hook('morph.updated', () => {
                document.querySelectorAll('[data-password-toggle]').forEach(btn => {
                    btn.removeAttribute('data-initialized');
                });
                setTimeout(initPasswordToggles, 50);
            });
        }

        // Auto-focus OTP input when step changes to 2
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morph.updated', () => {
                setTimeout(() => {
                    const otpInput = document.getElementById('recovery_otp');
                    if (otpInput) {
                        otpInput.focus();
                    }
                }, 100);
            });
        });
    </script>
@endpush
