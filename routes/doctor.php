<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\App\Doctor\DashboardComponent;
use App\Livewire\App\Doctor\Profile\ProfileComponent;
use App\Livewire\App\Doctor\Patients\PatientComponent;
use App\Livewire\App\Doctor\Schedule\ScheduleComponent;
use App\Livewire\App\Doctor\Settings\SettingsComponent;
use App\Livewire\App\Doctor\Profile\EditProfileComponent;
use App\Livewire\App\Doctor\Patients\EditPatientComponent;
use App\Livewire\App\Doctor\Patients\CreatePatientComponent;
use App\Livewire\App\Doctor\Settings\NotificationsComponent;
use App\Livewire\App\Doctor\Patients\DetailsPatientComponent;
use App\Livewire\App\Doctor\Schedule\CreateScheduleComponent;
use App\Livewire\App\Doctor\Appointments\AppointmentComponent;
use App\Livewire\App\Doctor\Payments\PaymentsHistoryComponent;
use App\Livewire\App\Doctor\Schedule\ScheduleDetailsComponent;
use App\Livewire\App\Doctor\Settings\AccountSecurityComponent;

Route::middleware(['auth', 'authDoctor'])->group(function () {
    Route::get('doctor', DashboardComponent::class);
    Route::prefix('doctor/')->name('doctor.')->group(function () {
        Route::get('dashboard', DashboardComponent::class)->name('dashboard');

        Route::get('appointments', AppointmentComponent::class)->name('appointmentList');

        Route::get('schedule', ScheduleComponent::class)->name('doctorSchedule');
        Route::get('schedule/create-new-schedule', CreateScheduleComponent::class)->name('createNewSchedule');
        Route::get('schedule/{schedule_id}/details', ScheduleDetailsComponent::class)->name('scheduleDetails');

        // Payments History Routes
        Route::get('payments/history', PaymentsHistoryComponent::class)->name('paymentsHistory');

        // Patient Routes
        Route::get('patients-list', PatientComponent::class)->name('doctorPatientList');
        Route::get('doctor-patient-new', CreatePatientComponent::class)->name('createPatients');
        Route::get('doctor-patient/details/{id}', DetailsPatientComponent::class)->name('patientDetails');
        Route::get('doctor-patient/edit/{id}', EditPatientComponent::class)->name('patientEdit');

        // Profile Routes
        Route::get('profile', ProfileComponent::class)->name('doctorProfile');
        Route::get('profile/edit', EditProfileComponent::class)->name('editDoctorProfile');

        // Settings Routes
        Route::get('settings', SettingsComponent::class)->name('doctorSettings');
        Route::get('accounts/security', AccountSecurityComponent::class)->name('doctorAccountsSecurity');
        Route::get('notifications/settings', NotificationsComponent::class)->name('doctorNotificationsSettings');
    });
});
