<?php

namespace App\Livewire\App\Patient\Appointments;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Appointment;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class AppointmentComponent extends Component
{
    use WithPagination;
    public $id, $status, $searchTerm, $sortingValue = 10, $delete_id, $edit_id, $filter_status = 'pending';

    public $appointmentDetails;
    public function viewAppointmentDetails($id)
    {
        $this->appointmentDetails = Appointment::find($id);
    }

    public function changeApproveStatus($id)
    {
        $data = Appointment::find($id);
        $data->status = 'approved';
        $data->save();
        $this->dispatch('success', ['message' => 'Status changed successfully.']);
    }

    public function changeCancelStatus($id)
    {
        $data = Appointment::find($id);
        $data->status = 'canceled';
        $data->save();
        $this->dispatch('success', ['message' => 'Status changed successfully.']);
    }

    public function setFilterStatus($status)
    {
        $this->filter_status = $status;
        $this->resetPage();
    }

    public function render()
    {
        $perPage = $this->sortingValue ?? 10;
        $now = Carbon::now();
        $dtExpr = DB::raw("STR_TO_DATE(CONCAT(`date`, ' ', `time`), '%Y-%m-%d %H:%i')");
        $status = $this->filter_status ?? 'pending';

        $appointmentsQuery = Appointment::query();

        $appointmentsQuery->where('user_id', authUserId());
        if ($status === 'active') {
            $appointmentsQuery
                ->where('status', 'approved')
                ->where($dtExpr, '>=', $now)
                ->orderBy($dtExpr, 'asc');
        } elseif ($status === 'cancelled') {
            $appointmentsQuery
                ->where('status', 'canceled')
                ->orderBy($dtExpr, 'desc');
        } elseif ($status === 'pending') {
            $appointmentsQuery
                ->where('status', 'pending')
                ->orderBy($dtExpr, 'asc');
        } elseif ($status === 'past') {
            $appointmentsQuery
                ->where(function ($q) use ($dtExpr, $now) {
                    $q->where('status', 'completed')
                        ->orWhere(function ($q2) use ($dtExpr, $now) {
                            $q2->where($dtExpr, '<', $now)
                                ->where('status', '!=', 'canceled');
                        });
                })
                ->orderBy($dtExpr, 'desc');
        } else {
            $appointmentsQuery->orderBy($dtExpr, 'desc');
        }

        $appointments = $appointmentsQuery->paginate($perPage);

        $this->dispatch('reload_scripts');
        return view('livewire.app.patient.appointments.appointment-component', [
            'appointments' => $appointments,
        ])->layout('livewire.app.patient.layouts.base');
    }
}
