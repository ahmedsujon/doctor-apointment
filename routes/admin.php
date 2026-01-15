<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\DashboardComponent;
use App\Livewire\App\Auth\LogoutComponent;
use App\Livewire\Admin\Auth\LoginComponent;
use App\Livewire\Admin\Users\UserComponent;
use App\Livewire\Admin\Doctor\DoctorComponent;
use App\Livewire\Admin\Patient\PatientComponent;
use App\Livewire\Admin\Doctor\EditDoctorComponent;
use App\Livewire\Admin\Earnings\EarningsComponent;
use App\Livewire\Admin\Users\UserDetailsComponent;
use App\Livewire\Admin\Auth\ResetPasswordComponent;
use App\Livewire\Admin\Schedules\ScheduleComponent;
use App\Livewire\Admin\Users\UserActivityComponent;
use App\Livewire\Admin\Users\UserOverviewComponent;
use App\Livewire\Admin\Appointments\Booking\StepOne;
use App\Livewire\Admin\Appointments\Booking\StepTwo;
use App\Livewire\Admin\AuditLogs\AuditLogsComponent;
use App\Livewire\Admin\Auth\ForgetPasswordComponent;
use App\Livewire\Admin\Doctor\CreateDoctorComponent;
use App\Livewire\Admin\Patient\EditPatientComponent;
use App\Livewire\Admin\Doctor\DoctorDetailsComponent;
use App\Livewire\Admin\Users\UserAppoinmentComponent;
use App\Livewire\Admin\Appointments\Booking\StepThree;
use App\Livewire\Admin\Patient\CreatePatientComponent;
use App\Livewire\Admin\Patient\PatientDetailsComponent;
use App\Livewire\Admin\Appointments\AppointmentComponent;
use App\Livewire\Admin\Schedules\AssignScheduleComponent;
use App\Livewire\Admin\AuditLogs\AuditLogDetailsComponent;
use App\Livewire\Admin\Auth\PasswordResetSuccessComponent;
use App\Livewire\Admin\Schedules\ScheduleDetailsComponent;
use App\Livewire\Admin\SystemConfig\GeneralSetupComponent;
use App\Livewire\Admin\RolePermissions\PermissionsComponent;
use App\Livewire\Admin\SystemConfig\AppoinmentSetupComponent;
use App\Livewire\Admin\SystemConfig\AppsIntrigationComponent;
use App\Livewire\Admin\RolePermissions\RolePermissionComponent;
use App\Livewire\Admin\SystemConfig\NotificationSetupComponent;
use App\Livewire\Admin\SystemConfig\SystemConfigarationComponent;

Route::get('admin/login', LoginComponent::class)->name('admin.login')->middleware('guest:admin');

Route::get('admin', DashboardComponent::class)->middleware('auth:admin');
Route::prefix('admin/')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::post('logout', [LogoutComponent::class, 'adminLogout'])->name('logout');

    Route::get('dashboard', DashboardComponent::class)->name('dashboard');

    // Scheduling Routes
    Route::get('admin-schedules', ScheduleComponent::class)->name('schedules');
    Route::get('admin-schedules/{schedule_id}/details', ScheduleDetailsComponent::class)->name('scheduleDetails');
    Route::get('admin-assign-schedules', AssignScheduleComponent::class)->name('assignSchedules');

    // Appointment Routes
    Route::get('admin-appointments', AppointmentComponent::class)->name('appointments');

    // Doctor Routes
    Route::get('doctors', DoctorComponent::class)->name('doctors');
    Route::get('doctors/new', CreateDoctorComponent::class)->name('createDoctors');
    Route::get('doctors/{id}', DoctorDetailsComponent::class)->name('doctorsDetails');
    Route::get('doctors/edit/{id}', EditDoctorComponent::class)->name('doctorEdit');

    // Patient Routes
    Route::get('patients', PatientComponent::class)->name('patients');
    Route::get('patients/new', CreatePatientComponent::class)->name('createPatients');
    Route::get('patients/details/{id}', PatientDetailsComponent::class)->name('patientDetails');
    Route::get('patients/edit/{id}', EditPatientComponent::class)->name('patientEdit');

    // User Management Routes
    Route::get('users/management', UserComponent::class)->name('users');
    Route::get('users/overview/{id}', UserOverviewComponent::class)->name('usersOverview');
    Route::get('users/appointments/{id}', UserAppoinmentComponent::class)->name('usersAppoinments');
    Route::get('users/activity-logs/{id}', UserActivityComponent::class)->name('usersActivityLogs');

    // Role & Permission Routes
    Route::get('admin-users/roles', RolePermissionComponent::class)->name('userRoles');
    Route::get('admin-users/roles/{role_id}/permissions', PermissionsComponent::class)->name('rolesPermissions');


    // Earnings & payouts Routes
    Route::get('admin-users/earnings-payouts', EarningsComponent::class)->name('earnings');

    // System Configuration Routes
    Route::get('system/configuration', SystemConfigarationComponent::class)->name('systemConfiguration');
    Route::get('system/general-setups', GeneralSetupComponent::class)->name('systemGeneralSetups');
    Route::get('system/notifications', NotificationSetupComponent::class)->name('systemNotifications');
    Route::get('system/appointments', AppoinmentSetupComponent::class)->name('systemAppoinments');
    Route::get('system/apps-integration', AppsIntrigationComponent::class)->name('systemAppsIntrigations');

    // Audit Logs Routes
    Route::get('audit-logs', AuditLogsComponent::class)->name('auditLogs');
    Route::get('audit-logs/details/{id}', AuditLogDetailsComponent::class)->name('auditLogsDetails');
});

// Forget Password
Route::get('admin/password/reset', ForgetPasswordComponent::class)->name('admin.resetPassword');
Route::get('admin/change/password', ResetPasswordComponent::class)->name('admin.changePassword');
Route::get('admin/password/success', PasswordResetSuccessComponent::class)->name('admin.changePasswordSuccess');
