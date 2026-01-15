<?php

namespace App\Livewire\App\Doctor;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardComponent extends Component
{
    public function changeStatus($id, $status)
    {
        $appointment = Appointment::find($id);
        if (!$appointment || $appointment->doctor_id != Auth::id()) {
            $this->dispatch('error', ['message' => 'Appointment not found.']);
            return;
        }

        $appointment->status = $status;
        $appointment->save();

        $this->dispatch('success', ['message' => 'Appointment ' . $status . ' successfully.']);
    }

    public function render()
    {
        $doctorId = Auth::id();

        // Pending appointments for approval
        $appointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        // Today's appointments (approved appointments for today's date)
        $todays_appointments = Appointment::where('doctor_id', $doctorId)
            ->where('status', 'approved')
            ->whereDate('date', Carbon::today())
            ->orderBy('time', 'asc')
            ->get();

        // Total appointments
        $total_appointments = Appointment::where('doctor_id', $doctorId)->count();

        // Total unique patients
        $total_patients = Appointment::where('doctor_id', $doctorId)
            ->distinct('user_id')
            ->count('user_id');

        // Total balance from payments
        // Get patient IDs who have appointments with this doctor
        $patientIds = Appointment::where('doctor_id', $doctorId)
            ->distinct('user_id')
            ->pluck('user_id');
        // Calculate total from payments made by these patients
        $total_balance = Payment::whereIn('user_id', $patientIds)
            ->sum('amount') ?? 0;

        $todays_total = $todays_appointments->count();

        // Calendar data - current week
        $calendarDays = [];
        $startOfWeek = Carbon::now()->startOfWeek();
        for ($i = 0; $i < 7; $i++) {
            $date = $startOfWeek->copy()->addDays($i);
            $calendarDays[] = [
                'day' => $date->format('D'),
                'date' => $date->format('j'),
                'full_date' => $date->format('Y-m-d'),
                'is_today' => $date->isToday(),
                'is_past' => $date->isPast() && !$date->isToday(),
            ];
        }

        return view(
            'livewire.app.doctor.dashboard-component',
            [
                'appointments' => $appointments,
                'todays_appointments' => $todays_appointments,
                'todays_total' => $todays_total,
                'total_appointments' => $total_appointments,
                'total_patients' => $total_patients,
                'total_balance' => $total_balance,
                'calendarDays' => $calendarDays,
            ]
        )->layout('livewire.app.doctor.layouts.base');
    }
}
