<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\App\Patient\DashboardComponent;
use App\Livewire\App\Auth\ResetPasswordComponent;
use App\Livewire\App\Auth\ForgetPasswordComponent;
use App\Livewire\App\Patient\Doctors\DoctorComponent;
use App\Livewire\App\Patient\Profile\ProfileComponent;
use App\Livewire\App\Auth\PasswordResetSuccessComponent;
use App\Livewire\App\Patient\Settings\SettingsComponent;
use App\Livewire\App\Patient\Doctors\DoctorProfileComponent;
use App\Livewire\App\Patient\Profile\EditMyProfileComponent;
use App\Livewire\App\Patient\Settings\NotificationsComponent;
use App\Livewire\App\Patient\Appointments\AppointmentComponent;
use App\Livewire\App\Patient\Appointments\AppointmentDetailsComponent;
use App\Livewire\App\Patient\Payments\PaymentsHistoryComponent;
use App\Livewire\App\Patient\Settings\AccountSecurityComponent;

Route::middleware(['auth', 'authPatient'])->group(function () {
    Route::get('patient', DashboardComponent::class);
    Route::prefix('patient/')->name('patient.')->group(function () {
        Route::get('dashboard', DashboardComponent::class)->name('dashboard');

        // Profile Routes
        Route::get('profile', ProfileComponent::class)->name('patientProfile');
        Route::get('profile/edit-my', EditMyProfileComponent::class)->name('patientProfileEdit');

        // Appointments Routes
        Route::get('appointments', AppointmentComponent::class)->name('patientAppointments');
        Route::get('appointments/{id}/details', AppointmentDetailsComponent::class)->name('patientAppointmentDetails');

        // Doctors Routes
        Route::get('doctors', DoctorComponent::class)->name('patientDoctors');
        Route::get('doctors/{id}', DoctorProfileComponent::class)->name('doctorsDetails');
        // Route::get('doctor/{id}', DoctorByDepartmentComponent::class)->name('doctorsByDepartment');

        // Settings Routes
        Route::get('settings', SettingsComponent::class)->name('patientSettings');
        Route::get('accounts/security', AccountSecurityComponent::class)->name('patientAccountsSecurity');
        Route::get('notifications/settings', NotificationsComponent::class)->name('notificationsSettings');

        // Payments History Routes
        Route::get('payments/history', PaymentsHistoryComponent::class)->name('paymentsHistory');
    });
});

// Forget Password
Route::get('user/password/reset', ForgetPasswordComponent::class)->name('patient.resetPassword');
Route::get('user/change/password', ResetPasswordComponent::class)->name('patient.changePassword');
Route::get('user/password/reset/success', PasswordResetSuccessComponent::class)->name('patient.changePasswordSuccess');
