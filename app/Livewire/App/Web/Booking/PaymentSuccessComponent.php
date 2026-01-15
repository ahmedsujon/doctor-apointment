<?php

namespace App\Livewire\App\Web\Booking;

use App\Models\Appointment;
use App\Models\User;
use Livewire\Component;

class PaymentSuccessComponent extends Component
{
    public $appointment_id, $details;
    public function mount($appointment_id)
    {
        $this->appointment_id = $appointment_id;

        $appointment = Appointment::find($this->appointment_id);
        $doctor = User::find($appointment->doctor_id);

        $this->details = [
            'doctor_name'           => $doctor->full_name,
            'doctor_specialization' => $doctor->specialization,
            'patient_name'          => $appointment->name,
            'patient_email'         => $appointment->email,
            'patient_phone'         => $appointment->phone,
            'attend_type'           => $appointment->attend_type == 'inperson' ? 'In-Person' : 'Virtual',
            'date'                  => $appointment->date,
            'time'                  => $appointment->time,
            'timezone'              => $appointment->timezone,
            'schedule_slot'         => $appointment->schedule_slot,
            'slot_duration'         => $appointment->slot_duration,
        ];

        session()->forget(['doctorId', 'scheduleId', 'slotId', 'date', 'attendType', 'timezone']);
    }

    public function render()
    {
        return view('livewire.app.web.booking.payment-success-component')->layout('livewire.app.web.layouts.base');
    }
}
