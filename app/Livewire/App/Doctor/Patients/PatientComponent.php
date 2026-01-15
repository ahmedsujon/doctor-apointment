<?php

namespace App\Livewire\App\Doctor\Patients;

use App\Exports\PatientsExport;
use App\Models\Appointment;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class PatientComponent extends Component
{
    use WithPagination;
    public $sortingValue = 10, $searchTerm;
    public $selectAll = false, $selected_ids = [];
    public $delete_id, $edit_id, $roles, $all_ids = [];

    public function updatedSelectAll()
    {
        if ($this->selectAll) {
            $this->selected_ids = array_map('strval', $this->all_ids);
        } else {
            $this->selected_ids = [];
        }
    }

    public function updatedSelectedIds()
    {
        $this->selectAll = empty(array_diff($this->all_ids, $this->selected_ids));
    }

    public function updatedPage()
    {
        $this->reset(['selectAll', 'selected_ids', 'sortingValue']);
    }

    public function exportPatients()
    {
        $patientIds = $this->selected_ids;
        if (empty($patientIds)) {
            $this->dispatch('error', ['message' => 'No patients selected for export.']);
            return;
        }
        return Excel::download(new PatientsExport(['selected_ids' => $patientIds]), 'patients.csv');
    }

    public function render()
    {
        $myPatientIds = Appointment::where('doctor_id', user()->id)->pluck('user_id')->toArray();

        // Patients list with search + pagination
        $patients = User::where('role', 'patient')->orderBy('id', 'DESC')
            ->where('full_name', 'like', '%' . $this->searchTerm . '%')
            ->where(function ($q) use ($myPatientIds) {
                $q->whereIn('id', $myPatientIds)
                    ->orWhere('doctor_id', user()->id);
            })
            ->paginate($this->sortingValue);

        // Counts - only count patients who have appointments with this doctor
        $totalPatients = User::where('role', 'patient')->where(function ($q) use ($myPatientIds) {
            $q->whereIn('id', $myPatientIds)
                ->orWhere('doctor_id', user()->id);
        })->count();
        $malePatients = User::where('role', 'patient')->where('gender', 'male')->where(function ($q) use ($myPatientIds) {
            $q->whereIn('id', $myPatientIds)
                ->orWhere('doctor_id', user()->id);
        })->count();
        $femalePatients = User::where('role', 'patient')->where('gender', 'female')->where(function ($q) use ($myPatientIds) {
            $q->whereIn('id', $myPatientIds)
                ->orWhere('doctor_id', user()->id);
        })->count();

        $this->all_ids = $patients->pluck('id')->toArray();
        $this->dispatch('reload_scripts');

        return view('livewire.app.doctor.patients.patient-component', [
            'patients'       => $patients,
            'totalPatients'  => $totalPatients,
            'malePatients'   => $malePatients,
            'femalePatients' => $femalePatients,
        ])->layout('livewire.app.doctor.layouts.base');
    }
}
