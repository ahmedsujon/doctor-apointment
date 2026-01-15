<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\App\Web\IndexComponent;
use App\Livewire\App\Auth\LoginComponent;
use App\Livewire\App\Auth\LogoutComponent;
use App\Livewire\App\Auth\RegistrationComponent;
use App\Livewire\App\Web\Booking\DateSlotComponent;
use App\Livewire\App\Web\Review\AddReviewComponent;
use App\Livewire\App\Web\Booking\PaymentInfoComponent;
use App\Livewire\App\Web\Booking\PersonalInfoComponent;
use App\Livewire\App\Web\Booking\PaymentSuccessComponent;

Route::get('/login', LoginComponent::class)->name('login')->middleware('guest');
Route::get('/register', RegistrationComponent::class)->name('register')->middleware('guest');
Route::post('logout', [LogoutComponent::class, 'userLogout'])->name('userLogout')->middleware('auth');

Route::get('/', IndexComponent::class)->name('home');

// Appointment Booking Route
Route::get('appointment-booking/schedule/{type}/{user_id}', DateSlotComponent::class)->name('bookAppointmentSchedule');
Route::get('appointment-booking/personal-info/{type}/{user_id}', PersonalInfoComponent::class)->name('bookAppointmentPersonalInfo');
Route::get('appointment-booking/payment/{type}/{user_id}', PaymentInfoComponent::class)->name('bookAppointmentPaymentInfo');
Route::get('appointment-booking/success/{appointment_id}', PaymentSuccessComponent::class)->name('bookAppointmentSuccess');

Route::get('appointments/{appointment_id}/add-review', AddReviewComponent::class)->name('addReview');

//Call Route Files
require __DIR__ . '/admin.php';
require __DIR__ . '/doctor.php';
require __DIR__ . '/patient.php';
