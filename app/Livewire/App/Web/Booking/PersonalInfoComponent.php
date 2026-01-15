<?php

namespace App\Livewire\App\Web\Booking;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\Appointment;
use Illuminate\Support\Str;
use App\Models\ScheduleSlot;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PersonalInfoComponent extends Component
{
    public $doctorId, $scheduleId, $slotId, $date, $targetDate, $attendType, $timezone, $type, $user_id, $doctorInfo, $scheduleInfo, $slotInfo;
    public $patientName, $age, $email, $phone, $reason, $gender, $patientInfo;

    public function mount($type, $user_id)
    {
        $this->doctorId = session()->get('doctorId');
        $this->scheduleId = session()->get('scheduleId');
        $this->slotId = session()->get('slotId');
        $this->date = session()->get('date');
        $this->targetDate = session()->get('targetDate');
        $this->attendType = session()->get('attendType');
        $this->timezone = session()->get('timezone');
        $this->type = $type;
        $this->user_id = $user_id;

        if (!$this->doctorId || !$this->scheduleId || !$this->slotId || !$this->date || !$this->attendType || !$this->timezone) {
            return redirect()->route('bookAppointmentSchedule', ['type' => $this->type, 'user_id' => $this->user_id]);
        }

        $this->doctorInfo = User::find($this->doctorId);
        $this->scheduleInfo = Schedule::where('id', $this->scheduleId)->first();
        $this->slotInfo = ScheduleSlot::where('id', $this->slotId)->first();

        $patientId = request()->get('patient_id');
        if ($patientId) {
            $this->patientInfo = User::find($patientId);
        } else {
            if (user() && user()->role == 'patient') {
                $this->patientInfo = user();
            }
        }
        if ($this->patientInfo) {
            $this->patientName = $this->patientInfo->full_name;
            $this->email = $this->patientInfo->email;
            $this->phone = $this->patientInfo->phone;
            $this->gender = $this->patientInfo->gender;
            $this->age = Carbon::parse($this->patientInfo->date_of_birth)->age;
        }
    }

    public function updated($fields)
    {
        $this->validateOnly($fields, [
            'patientName' => 'required',
            'age'         => 'required',
            'email'       => 'required|email',
            'phone'       => 'required',
            'gender'      => 'required',
            'reason'      => 'required',
        ]);
    }

    public function submitPersonalInfo()
    {
        $this->validate([
            'patientName' => 'required',
            'age'         => 'required',
            'email'       => 'required|email',
            'phone'       => 'required',
            'gender'      => 'required',
            'reason'      => 'required',
        ]);

        $patient = User::where('email', $this->email)->first();
        if (!$patient) {
            $newPatient = new User();
            $newPatient->full_name = $this->patientName;
            $newPatient->email = $this->email;
            $newPatient->phone = $this->phone;
            $newPatient->gender = $this->gender ?? 'unknown';
            $newPatient->role = 'patient';
            $newPatient->password = Hash::make($this->phone);
            $newPatient->save();

            $patientId = $newPatient->id;
        } else {
            $patientId = $patient->id;
        }

        $scheduleSlot = ScheduleSlot::where('id', $this->slotId)->first();

        $appointment = new Appointment();
        $appointment->user_id = $patientId;
        $appointment->doctor_id = $this->doctorId;
        $appointment->schedule_id = $this->scheduleId;
        $appointment->slot_id = $this->slotId;
        $appointment->schedule_slot = $scheduleSlot->slot_start_time . ' - ' . $scheduleSlot->slot_end_time;
        $appointment->name = $this->patientName;
        $appointment->age = $this->age;
        $appointment->gender = $this->gender ?? 'unknown';
        $appointment->email = $this->email;
        $appointment->phone = $this->phone;
        $appointment->date = $this->targetDate;
        $appointment->time = $scheduleSlot->slot_start_time;
        $appointment->timezone = $this->timezone;

        $appointment->slot_duration = $this->scheduleInfo->duration ?? null;

        $appointment->attend_type = $this->attendType;
        $appointment->visit_reason = $this->reason;
        $appointment->save();

        ScheduleSlot::where('id', $this->slotId)->update([
            'is_booked' => 1,
        ]);

        // Generate random password
        $randomPassword = Str::random(8);
        // Prepare data for email
        $data = [
            'full_name' => $appointment->patientName,
            'email'     => $appointment->email,
            'password'  => $randomPassword,
        ];

        // Send email with credentials
        Mail::send('emails.user-registration-email', $data, function ($message) use ($data) {
            $message->to($data['email'])
                ->subject('Your Account Credentials for Doctor Appointment System');
        });

        $this->reset(['patientName', 'email']);

        return redirect()->route('bookAppointmentSuccess', ['appointment_id' => $appointment->id]);
    }

    public function render()
    {
        return view('livewire.app.web.booking.personal-info-component')->layout('livewire.app.web.layouts.base');
    }
}
