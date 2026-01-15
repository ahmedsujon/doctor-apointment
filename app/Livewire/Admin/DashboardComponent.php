<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\User;
use App\Models\Payment;
use App\Models\Department;
use Carbon\Carbon;

class DashboardComponent extends Component
{
    public $selectedYear;

    public function mount()
    {
        $this->selectedYear = Carbon::now()->year;
    }

    public function render()
    {
        $clinicId = authAdminId();
        
        // Get clinic's doctor IDs
        $clinicDoctorIds = User::where('role', 'doctor')
            ->where('clinic_id', $clinicId)
            ->pluck('id')
            ->toArray();

        // Get clinic's patient IDs
        $clinicPatientIds = User::where('role', 'patient')
            ->where('clinic_id', $clinicId)
            ->pluck('id')
            ->toArray();

        // Filter data by clinic
        $totalDoctors = count($clinicDoctorIds);
            
        $totalPatients = count($clinicPatientIds);
            
        // Get appointments for clinic (appointments where doctor is in clinic OR patient is in clinic)
        $totalAppointments = Appointment::where(function($query) use ($clinicDoctorIds, $clinicPatientIds) {
                if (!empty($clinicDoctorIds)) {
                    $query->whereIn('doctor_id', $clinicDoctorIds);
                }
                if (!empty($clinicPatientIds)) {
                    if (!empty($clinicDoctorIds)) {
                        $query->orWhereIn('user_id', $clinicPatientIds);
                    } else {
                        $query->whereIn('user_id', $clinicPatientIds);
                    }
                }
                // If both are empty, return no results
                if (empty($clinicDoctorIds) && empty($clinicPatientIds)) {
                    $query->whereRaw('1 = 0');
                }
            })
            ->count();
        
        // Calculate total balance from payments for clinic's patients
        // Payments are linked to users (patients), so sum payments for clinic's patients
        $totalBalance = 0;
        if (!empty($clinicPatientIds)) {
            $totalBalance = Payment::whereIn('user_id', $clinicPatientIds)->sum('amount') ?? 0;
        }

        // Get available years from clinic's appointments
        $availableYearsQuery = Appointment::selectRaw('YEAR(created_at) as year')
            ->where(function($query) use ($clinicDoctorIds, $clinicPatientIds) {
                if (!empty($clinicDoctorIds)) {
                    $query->whereIn('doctor_id', $clinicDoctorIds);
                }
                if (!empty($clinicPatientIds)) {
                    if (!empty($clinicDoctorIds)) {
                        $query->orWhereIn('user_id', $clinicPatientIds);
                    } else {
                        $query->whereIn('user_id', $clinicPatientIds);
                    }
                }
                if (empty($clinicDoctorIds) && empty($clinicPatientIds)) {
                    $query->whereRaw('1 = 0');
                }
            });
            
        $availableYears = $availableYearsQuery->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        // If no appointments, show current year
        if (empty($availableYears)) {
            $availableYears = [Carbon::now()->year];
        }

        // Calculate appointment status counts for selected year
        $appointmentStatusData = $this->getAppointmentStatusData($this->selectedYear, $clinicDoctorIds, $clinicPatientIds);

        // Get time vs appointment chart data
        $timeAppointmentData = $this->getTimeAppointmentData($clinicDoctorIds, $clinicPatientIds);

        // Get top 5 most visited clinical areas (departments)
        $mostVisitedAreas = $this->getMostVisitedClinicalAreas($clinicDoctorIds);

        return view('livewire.admin.dashboard-component', [
            'totalAppointments' => $totalAppointments,
            'totalPatients' => $totalPatients,
            'totalDoctors' => $totalDoctors,
            'totalBalance' => $totalBalance,
            'availableYears' => $availableYears,
            'appointmentStatusData' => $appointmentStatusData,
            'timeAppointmentData' => $timeAppointmentData,
            'mostVisitedAreas' => $mostVisitedAreas,
        ])->layout('livewire.admin.layouts.base');
    }

    private function getAppointmentStatusData($year, $clinicDoctorIds, $clinicPatientIds)
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $data = [];

        foreach ($months as $index => $month) {
            $monthNumber = $index + 1;
            $startDate = Carbon::create($year, $monthNumber, 1)->startOfMonth();
            $endDate = Carbon::create($year, $monthNumber, 1)->endOfMonth();

            $appointmentsQuery = Appointment::whereBetween('created_at', [$startDate, $endDate])
                ->where(function($query) use ($clinicDoctorIds, $clinicPatientIds) {
                    if (!empty($clinicDoctorIds)) {
                        $query->whereIn('doctor_id', $clinicDoctorIds);
                    }
                    if (!empty($clinicPatientIds)) {
                        if (!empty($clinicDoctorIds)) {
                            $query->orWhereIn('user_id', $clinicPatientIds);
                        } else {
                            $query->whereIn('user_id', $clinicPatientIds);
                        }
                    }
                    if (empty($clinicDoctorIds) && empty($clinicPatientIds)) {
                        $query->whereRaw('1 = 0');
                    }
                });

            $data[] = [
                'month' => $month,
                'pending' => (clone $appointmentsQuery)->where('status', 'pending')->count(),
                'approved' => (clone $appointmentsQuery)->where('status', 'approved')->count(),
                'completed' => (clone $appointmentsQuery)->where('status', 'completed')->count(),
                'canceled' => (clone $appointmentsQuery)->where('status', 'canceled')->count(),
            ];
        }

        return $data;
    }

    private function getTimeAppointmentData($clinicDoctorIds, $clinicPatientIds)
    {
        // Time slots for heatmap
        $timeSlots = [
            ['name' => '10 AM - 12 PM', 'start' => 10, 'end' => 12],
            ['name' => '12 PM - 02 PM', 'start' => 12, 'end' => 14],
            ['name' => '02 PM - 04 PM', 'start' => 14, 'end' => 16],
            ['name' => '04 PM - 06 PM', 'start' => 16, 'end' => 18],
            ['name' => '06 PM - 08 PM', 'start' => 18, 'end' => 20],
            ['name' => '08 PM - 10 PM', 'start' => 20, 'end' => 22],
        ];

        // Days of week (0 = Sunday, 6 = Saturday)
        $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $data = [];

        // Get appointments for the clinic
        $appointmentsQuery = Appointment::where(function($query) use ($clinicDoctorIds, $clinicPatientIds) {
                if (!empty($clinicDoctorIds)) {
                    $query->whereIn('doctor_id', $clinicDoctorIds);
                }
                if (!empty($clinicPatientIds)) {
                    if (!empty($clinicDoctorIds)) {
                        $query->orWhereIn('user_id', $clinicPatientIds);
                    } else {
                        $query->whereIn('user_id', $clinicPatientIds);
                    }
                }
                if (empty($clinicDoctorIds) && empty($clinicPatientIds)) {
                    $query->whereRaw('1 = 0');
                }
            })
            ->whereNotNull('date')
            ->whereNotNull('time');
            
        $appointments = $appointmentsQuery->get();

        foreach ($timeSlots as $slot) {
            $slotData = [];
            
            foreach ($daysOfWeek as $dayIndex => $dayName) {
                $count = 0;
                
                foreach ($appointments as $appointment) {
                    try {
                        $appointmentDate = Carbon::parse($appointment->date);
                        $appointmentDayOfWeek = $appointmentDate->dayOfWeek; // 0 = Sunday, 6 = Saturday
                        $appointmentTime = Carbon::parse($appointment->time);
                        $appointmentHour = $appointmentTime->hour;
                        
                        // Check if day matches and time is within slot range
                        if ($appointmentDayOfWeek == $dayIndex && 
                            $appointmentHour >= $slot['start'] && 
                            $appointmentHour < $slot['end']) {
                            $count++;
                        }
                    } catch (\Exception $e) {
                        // Skip invalid dates/times
                        continue;
                    }
                }
                
                $slotData[] = $count;
            }
            
            $data[] = [
                'name' => $slot['name'],
                'data' => $slotData,
            ];
        }

        return $data;
    }

    private function getMostVisitedClinicalAreas($clinicDoctorIds)
    {
        // Return empty collection if no doctors
        if (empty($clinicDoctorIds)) {
            return collect([]);
        }

        // Get appointments with their doctors and departments
        $appointments = Appointment::selectRaw('
                appointments.doctor_id,
                users.department_id,
                departments.name as department_name,
                departments.icon as department_icon,
                COUNT(appointments.id) as appointment_count
            ')
            ->join('users', 'appointments.doctor_id', '=', 'users.id')
            ->leftJoin('departments', 'users.department_id', '=', 'departments.id')
            ->whereIn('appointments.doctor_id', $clinicDoctorIds)
            ->whereNotNull('appointments.doctor_id')
            ->groupBy('appointments.doctor_id', 'users.department_id', 'departments.name', 'departments.icon')
            ->get();

        // Group by department and sum counts
        $grouped = [];
        foreach ($appointments as $appointment) {
            $deptId = $appointment->department_id ?? 'other';
            $deptName = $appointment->department_name ?? 'Other';
            $deptIcon = $appointment->department_icon ?? 'assets/icons/admin/stethoscope.svg';

            if (!isset($grouped[$deptId])) {
                $grouped[$deptId] = [
                    'name' => $deptName,
                    'icon' => $deptIcon,
                    'count' => 0,
                ];
            }
            $grouped[$deptId]['count'] += $appointment->appointment_count;
        }

        // Sort by count and take top 5
        usort($grouped, function($a, $b) {
            return $b['count'] - $a['count'];
        });

        return collect(array_slice($grouped, 0, 5));
    }
}
