<?php

namespace App\Livewire\Admin\Patient;

use App\Exports\PatientsExport;
use App\Models\User;
use App\Models\Appointment;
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
        $this->reset(['selectAll', 'selected_ids']);
    }

    public function updatedSortingValue()
    {
        $this->resetPage();
    }

    public function exportPatients()
    {
        $patientIds = $this->selected_ids;
        if (empty($patientIds)) {
            $this->dispatch('error', ['message' => 'No patients selected for export.']);
            return;
        }
        
        // Verify that all selected patients have appointments with clinic's doctors
        $clinicId = authAdminId();
        $clinicDoctorIds = User::where('role', 'doctor')
            ->where('clinic_id', $clinicId)
            ->pluck('id')
            ->toArray();
        
        $clinicPatientIds = Appointment::whereIn('doctor_id', $clinicDoctorIds)
            ->distinct()
            ->pluck('user_id')
            ->toArray();
        
        $validPatientIds = array_intersect($patientIds, $clinicPatientIds);
        
        if (empty($validPatientIds)) {
            $this->dispatch('error', ['message' => 'No valid patients selected for export.']);
            return;
        }
        
        return Excel::download(new PatientsExport(['selected_ids' => $validPatientIds]), 'patients.csv');
    }

    public function render()
    {
        $clinicId = authAdminId();
        
        // Get clinic's doctor IDs
        $clinicDoctorIds = User::where('role', 'doctor')
            ->where('clinic_id', $clinicId)
            ->pluck('id')
            ->toArray();
        
        // Get patient IDs who have appointments with clinic's doctors
        $clinicPatientIds = [];
        if (!empty($clinicDoctorIds)) {
            $clinicPatientIds = Appointment::whereIn('doctor_id', $clinicDoctorIds)
                ->distinct()
                ->pluck('user_id')
                ->toArray();
        }
        $clinicUserIds = User::where('clinic_id', $clinicId)->pluck('id')->toArray();

        $clinicPatientIdsAll = array_merge($clinicPatientIds, $clinicUserIds);
        
        // Base query for patients
        $patientsQuery = User::where('role', 'patient');
        
        // Filter by clinic's patients (patients who have appointments with clinic's doctors)
        if (!empty($clinicPatientIds)) {
            $patientsQuery->whereIn('id', $clinicPatientIdsAll);
        } else {
            // If no patients found, return empty results
            $patientsQuery->whereRaw('1 = 0');
        }
        
        // Apply search filter
        if ($this->searchTerm) {
            $patientsQuery->where('full_name', 'like', '%' . $this->searchTerm . '%');
        }
        
        // Get patients with last visit date
        $patients = $patientsQuery->orderBy('id', 'DESC')->paginate($this->sortingValue);
        
        // Attach last visit date to each patient
        foreach ($patients as $patient) {
            $patient->last_visit = null;
            
            if (!empty($clinicDoctorIds)) {
                $lastAppointment = Appointment::where('user_id', $patient->id)
                    ->whereIn('doctor_id', $clinicDoctorIds)
                    ->where('status', '!=', 'canceled')
                    ->orderBy('date', 'DESC')
                    ->orderBy('time', 'DESC')
                    ->first();
                
                $patient->last_visit = $lastAppointment ? $lastAppointment->date : null;
            }
        }
        
        // Counts - only count patients who have appointments with clinic's doctors
        $countQuery = User::where('role', 'patient');
        if (!empty($clinicPatientIds)) {
            $countQuery->whereIn('id', $clinicPatientIds);
        } else {
            $countQuery->whereRaw('1 = 0');
        }
        
        $totalPatients = (clone $countQuery)->count();
        $malePatients = (clone $countQuery)->where('gender', 'male')->count();
        $femalePatients = (clone $countQuery)->where('gender', 'female')->count();

        $this->all_ids = $patients->pluck('id')->toArray();
        $this->dispatch('reload_scripts');

        return view('livewire.admin.patient.patient-component', [
            'patients'       => $patients,
            'totalPatients'  => $totalPatients,
            'malePatients'   => $malePatients,
            'femalePatients' => $femalePatients,
        ])->layout('livewire.admin.layouts.base');
    }
}
