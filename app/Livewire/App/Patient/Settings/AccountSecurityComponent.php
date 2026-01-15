<?php

namespace App\Livewire\App\Patient\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class AccountSecurityComponent extends Component
{
    public $current_password, $new_password, $confirm_password;

    // Password recovery properties
    public $recovery_email, $recovery_otp, $recovery_new_password, $recovery_confirm_password;
    public $recovery_step = 1; // 1: email, 2: OTP verification, 3: new password
    public $showRecoveryModal = false;

    public function mount()
    {
        $this->recovery_email = user()->email;
    }

    public function updated($fields)
    {
        $this->validateOnly($fields, [
            'current_password' => 'required',
            'new_password'     => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);
    }

    public function changePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:8',
            'confirm_password' => 'required|same:new_password',
        ]);

        $user = User::find(authUserId());
        if (!Hash::check($this->current_password, $user->password)) {
            $this->dispatch('error', ['message' => 'Current password is incorrect']);
            return;
        }
        $user->password = Hash::make($this->new_password);
        $user->save();

        $this->reset(['current_password', 'new_password', 'confirm_password']);
        $this->dispatch('success', ['message' => 'Password changed successfully']);
    }

    public function openRecoveryModal()
    {
        $this->showRecoveryModal = true;
        $this->recovery_step = 1;
        $this->reset(['recovery_otp', 'recovery_new_password', 'recovery_confirm_password']);
    }

    public function closeRecoveryModal()
    {
        $this->showRecoveryModal = false;
        $this->recovery_step = 1;
        $this->reset(['recovery_email', 'recovery_otp', 'recovery_new_password', 'recovery_confirm_password']);
    }

    public function sendRecoveryOTP()
    {
        $this->validate([
            'recovery_email' => 'required|email',
        ]);

        $user = User::where('email', $this->recovery_email)->first();
        if (!$user) {
            $this->dispatch('error', ['message' => 'Email not found.']);
            return;
        }

        if ($user->id != authUserId()) {
            $this->dispatch('error', ['message' => 'Email does not match your account.']);
            return;
        }

        // Generate 6-digit OTP
        $otp = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP in session (expires in 10 minutes)
        Session::put('password_recovery_otp', $otp);
        Session::put('password_recovery_email', $this->recovery_email);
        Session::put('password_recovery_expires', now()->addMinutes(10));

        // Send OTP via email
        $data = [
            'full_name' => $user->full_name,
            'email'     => $this->recovery_email,
            'otp'       => $otp,
        ];

        Mail::send('emails.password-recovery-otp', $data, function ($message) use ($data) {
            $message->to($data['email'])
                ->subject('Password Recovery OTP');
        });

        $this->recovery_step = 2;
        $this->dispatch('success', ['message' => 'OTP has been sent to your email.']);
    }

    public function verifyRecoveryOTP()
    {
        $this->validate([
            'recovery_otp' => 'required|numeric|digits:6',
        ]);

        $storedOtp = Session::get('password_recovery_otp');
        $storedEmail = Session::get('password_recovery_email');
        $expires = Session::get('password_recovery_expires');

        if (!$storedOtp || !$storedEmail || !$expires) {
            $this->dispatch('error', ['message' => 'OTP session expired. Please request a new OTP.']);
            $this->recovery_step = 1;
            return;
        }

        if (now()->gt($expires)) {
            $this->dispatch('error', ['message' => 'OTP has expired. Please request a new OTP.']);
            Session::forget(['password_recovery_otp', 'password_recovery_email', 'password_recovery_expires']);
            $this->recovery_step = 1;
            return;
        }

        if ($this->recovery_otp !== $storedOtp || $this->recovery_email !== $storedEmail) {
            $this->dispatch('error', ['message' => 'Invalid OTP. Please try again.']);
            return;
        }

        $this->recovery_step = 3;
        $this->dispatch('success', ['message' => 'OTP verified successfully.']);
    }

    public function resetPasswordWithOTP()
    {
        $this->validate([
            'recovery_new_password'     => 'required|min:8',
            'recovery_confirm_password' => 'required|same:recovery_new_password',
        ]);

        $storedEmail = Session::get('password_recovery_email');
        if (!$storedEmail || $this->recovery_email !== $storedEmail) {
            $this->dispatch('error', ['message' => 'Session expired. Please start over.']);
            $this->closeRecoveryModal();
            return;
        }

        $user = User::where('email', $this->recovery_email)->first();
        if (!$user) {
            $this->dispatch('error', ['message' => 'User not found.']);
            return;
        }

        $user->password = Hash::make($this->recovery_new_password);
        $user->save();

        // Clear session
        Session::forget(['password_recovery_otp', 'password_recovery_email', 'password_recovery_expires']);

        $this->closeRecoveryModal();
        $this->dispatch('success', ['message' => 'Password reset successfully.']);
    }

    public function render()
    {
        return view('livewire.app.patient.settings.account-security-component')->layout('livewire.app.patient.layouts.base');
    }
}
