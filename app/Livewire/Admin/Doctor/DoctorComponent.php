<?php

namespace App\Livewire\Admin\Doctor;

use App\Exports\DoctorsExport;
use App\Models\Review;
use App\Models\SchedulePeriod;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Maatwebsite\Excel\Facades\Excel;

class DoctorComponent extends Component
{
    use WithPagination, WithFileUploads;
    public $designation_name, $searchTerm, $sortingValue = 10, $delete_id, $edit_id, $roles, $all_ids = [];

    public $selectAll = false, $selected_ids = [];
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

    public function exportDoctors()
    {
        $doctorIds = $this->selected_ids;
        if (empty($doctorIds)) {
            $this->dispatch('error', ['message' => 'No doctors selected for export.']);
            return;
        }
        
        // Verify that all selected doctors belong to the admin's clinic
        $clinicId = authAdminId();
        $validDoctorIds = User::where('role', 'doctor')
            ->where('clinic_id', $clinicId)
            ->whereIn('id', $doctorIds)
            ->pluck('id')
            ->toArray();
        
        if (empty($validDoctorIds)) {
            $this->dispatch('error', ['message' => 'No valid doctors selected for export.']);
            return;
        }
        
        return Excel::download(new DoctorsExport(['selected_ids' => $validDoctorIds]), 'doctors.csv');
    }

    public function render()
    {
        $clinicId = authAdminId();

        // Base query for clinic's doctors
        $clinicDoctorsQuery = User::where('role', 'doctor')
            ->where('clinic_id', $clinicId);

        // Calculate total doctors in clinic
        $totalDoctors = (clone $clinicDoctorsQuery)->count();

        // Calculate available doctors today (doctors with schedules for today)
        $today = Carbon::today()->toDateString();
        $clinicDoctorIds = (clone $clinicDoctorsQuery)->pluck('id')->toArray();
        
        $availableDoctorIds = [];
        if (!empty($clinicDoctorIds)) {
            $availableDoctorIds = SchedulePeriod::whereDate('date', $today)
                ->whereIn('user_id', $clinicDoctorIds)
                ->pluck('user_id')
                ->unique()
                ->toArray();
        }
        
        $availableDoctors = count($availableDoctorIds);

        // Calculate doctors on leave (availability = 0 in clinic)
        $leaveDoctors = (clone $clinicDoctorsQuery)
            ->where('availability', 0)
            ->count();

        // Get paginated doctors with search
        $doctorsQuery = (clone $clinicDoctorsQuery);
        
        if ($this->searchTerm) {
            $doctorsQuery->where('full_name', 'like', '%' . $this->searchTerm . '%');
        }
        
        $doctors = $doctorsQuery->orderBy('id', 'DESC')->paginate($this->sortingValue);

        // Attach review summary to each doctor
        $doctors->getCollection()->transform(function ($doctor) {
            $reviews = Review::where('doctor_id', $doctor->id)
                ->where('status', 1)
                ->get();

            $totalReviews = $reviews->count();
            $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

            $doctor->review_summary = [
                'total'   => $totalReviews,
                'average' => $averageRating,
            ];

            return $doctor;
        });

        $this->all_ids = $doctors->pluck('id')->toArray();
        $this->dispatch('reload_scripts');
        return view(
            'livewire.admin.doctor.doctor-component',
            [
                'totalDoctors' => $totalDoctors,
                'availableDoctors' => $availableDoctors,
                'leaveDoctors' => $leaveDoctors,
                'doctors' => $doctors
            ]
        )->layout('livewire.admin.layouts.base');
    }
}
