<?php

namespace App\Livewire\App\Patient\Doctors;

use App\Models\User;
use App\Models\Review;
use Livewire\Component;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Schedule;
use App\Models\SchedulePeriod;
use Livewire\WithPagination;

class DoctorComponent extends Component
{
    use WithPagination;
    public $searchTerm, $sortingValue = 20, $delete_id, $edit_id, $roles, $all_ids = [];
    public $department_id;
    public $filterAttendType, $filterDate, $filterRating, $filterSpecialty = [], $filterMinPrice = 10, $filterMaxPrice = 1000, $searchSpecialty;

    public function mount()
    {
        $this->department_id = request()->get('department_id', null);
    }

    public function toggleAttendType($attendType)
    {
        $this->filterAttendType = $attendType;
    }
    public function resetFilters()
    {
        $this->reset(['searchSpecialty', 'filterSpecialty', 'filterMinPrice', 'filterMaxPrice', 'filterRating', 'apply_filters']);
    }
    public $apply_filters = false;
    public function applyFilters()
    {
        $this->apply_filters = true;
    }

    /**
     * Format days serially (e.g., "Mon - Fri" for consecutive days)
     */
    private function formatDaysSerially($dayNums, $weekdayNames)
    {
        if (empty($dayNums)) {
            return '';
        }

        sort($dayNums);
        $result = [];
        $start = $dayNums[0];
        $end = $dayNums[0];

        for ($i = 1; $i < count($dayNums); $i++) {
            if ($dayNums[$i] == $end + 1) {
                // Consecutive day
                $end = $dayNums[$i];
            } else {
                // Break in sequence
                if ($start == $end) {
                    $result[] = $weekdayNames[$start];
                } else {
                    $result[] = $weekdayNames[$start] . ' - ' . $weekdayNames[$end];
                }
                $start = $dayNums[$i];
                $end = $dayNums[$i];
            }
        }

        // Add the last sequence
        if ($start == $end) {
            $result[] = $weekdayNames[$start];
        } else {
            $result[] = $weekdayNames[$start] . ' - ' . $weekdayNames[$end];
        }

        return implode(', ', $result);
    }

    public function render()
    {
        $doctors = User::query()
            ->selectRaw('users.*, 
                AVG(reviews.rating) as avg_rating, 
                COUNT(reviews.id) as reviews_count,
                schedules.in_person_charge,
                schedules.virtual_charge,
                schedules.in_person,
                schedules.virtual')
            ->leftJoin('reviews', function ($join) {
                $join->on('users.id', '=', 'reviews.doctor_id')
                    ->where('reviews.status', 1);
            })
            ->leftJoin('schedule_periods', 'users.id', '=', 'schedule_periods.user_id')
            ->join('schedules', function ($join) {
                $join->on('users.id', '=', 'schedules.user_id')
                    ->where('schedules.status', 1);
            })
            ->when($this->department_id, function ($query) {
                $query->where('users.department_id', $this->department_id);
            })
            ->where('users.role', 'doctor')
            ->where('users.status', 1)
            ->when($this->searchTerm, function ($query) {
                $query->where('users.full_name', 'like', '%' . $this->searchTerm . '%');
            });

        if ($this->apply_filters) {

            if ($this->filterSpecialty) {
                $doctors->whereIn('users.designation_id', $this->filterSpecialty);
                
            }

            if ($this->filterMinPrice) {
                $doctors->where(function ($query) {
                    $query->where('schedules.in_person_charge', '>=', $this->filterMinPrice)
                        ->orWhere('schedules.virtual_charge', '>=', $this->filterMinPrice);
                });
            }
            if ($this->filterMaxPrice) {
                $doctors->where(function ($query) {
                    $query->where('schedules.in_person_charge', '<=', $this->filterMaxPrice)
                        ->orWhere('schedules.virtual_charge', '<=', $this->filterMaxPrice);
                });
            }
            if ($this->filterAttendType) {
                if ($this->filterAttendType == 'inPerson') {
                    $doctors->where('schedules.in_person', 1);
                } elseif ($this->filterAttendType == 'virtual') {
                    $doctors->where('schedules.virtual', 1);
                }
            }

            // Use aggregated rating filter if specified
            if ($this->filterRating) {
                $doctors->having('avg_rating', '>=', $this->filterRating);
            }

            if ($this->filterDate) {
                $doctors->where('schedule_periods.date', $this->filterDate);
            }
        }

        $doctors = $doctors
            ->groupBy('users.id')
            ->paginate($this->sortingValue);

        $doctors->getCollection()->transform(function ($doctor) {
            $reviews = Review::where([
                ['doctor_id', $doctor->id],
                ['status', 1],
            ])->get();

            $total = $reviews->count();
            $average = $total ? round($reviews->avg('rating'), 1) : 0;

            $stars = [];
            for ($i = 5; $i >= 1; $i--) {
                $stars[$i] = $reviews->where('rating', $i)->count();
            }

            $doctor->review_summary = [
                'total'   => $total,
                'average' => $average,
                'stars'   => $stars,
            ];

            // Get schedule information
            $schedule = Schedule::where('user_id', $doctor->id)
                ->where('status', 1)
                ->first();

            // Get schedule periods for weekday and time information
            $schedulePeriods = SchedulePeriod::where('user_id', $doctor->id)
                ->whereNotNull('day_of_week')
                ->orderBy('day_of_week')
                ->get()
                ->groupBy('day_of_week');

            // Format schedule display
            $scheduleDisplay = 'Not Available';
            $minFee = 0;
            $inPersonFee = null;
            $virtualFee = null;
            $hasInPerson = false;
            $hasVirtual = false;

            if ($schedule) {
                // Get both pricing options
                if ($schedule->in_person && $schedule->in_person_charge > 0) {
                    $inPersonFee = $schedule->in_person_charge;
                    $hasInPerson = true;
                }
                if ($schedule->virtual && $schedule->virtual_charge > 0) {
                    $virtualFee = $schedule->virtual_charge;
                    $hasVirtual = true;
                }
                
                // Calculate minimum fee
                $fees = array_filter([$inPersonFee, $virtualFee]);
                $minFee = !empty($fees) ? min($fees) : 0;

                // Format weekday and time display
                $weekdayMap = [
                    'sunday' => ['short' => 'Sun', 'num' => 0],
                    'monday' => ['short' => 'Mon', 'num' => 1],
                    'tuesday' => ['short' => 'Tue', 'num' => 2],
                    'wednesday' => ['short' => 'Wed', 'num' => 3],
                    'thursday' => ['short' => 'Thu', 'num' => 4],
                    'friday' => ['short' => 'Fri', 'num' => 5],
                    'saturday' => ['short' => 'Sat', 'num' => 6],
                ];
                
                $weekdayNums = ['Sun' => 0, 'Mon' => 1, 'Tue' => 2, 'Wed' => 3, 'Thu' => 4, 'Fri' => 5, 'Sat' => 6];
                $weekdayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

                if ($schedulePeriods->isNotEmpty()) {
                    $dayNums = [];
                    $times = [];

                    foreach ($schedulePeriods as $dayOfWeek => $periods) {
                        // Handle both string and numeric day_of_week
                        $dayKey = is_numeric($dayOfWeek) ? array_keys($weekdayMap)[$dayOfWeek] ?? '' : strtolower($dayOfWeek);
                        $dayInfo = $weekdayMap[$dayKey] ?? null;
                        
                        if ($dayInfo) {
                            $dayNum = $dayInfo['num'];
                            if (!in_array($dayNum, $dayNums)) {
                                $dayNums[] = $dayNum;
                            }
                        }

                        foreach ($periods as $period) {
                            if ($period->start && $period->end) {
                                try {
                                    $startTime = date('g:i A', strtotime($period->start));
                                    $endTime = date('g:i A', strtotime($period->end));
                                    $timeRange = $startTime . ' - ' . $endTime;
                                    if (!in_array($timeRange, $times)) {
                                        $times[] = $timeRange;
                                    }
                                } catch (\Exception $e) {
                                    // Skip invalid time formats
                                }
                            }
                        }
                    }

                    if (!empty($dayNums)) {
                        sort($dayNums);
                        $daysStr = $this->formatDaysSerially($dayNums, $weekdayNames);
                        
                        if (!empty($times)) {
                            $timeStr = $times[0]; // Use first time range
                            $scheduleDisplay = $daysStr . ' (' . $timeStr . ')';
                        } else {
                            $scheduleDisplay = $daysStr;
                        }
                    }
                } else {
                    // Fallback: try to use schedule weekdays if available
                    if ($schedule->weekdays) {
                        $weekdaysArray = json_decode($schedule->weekdays, true);
                        if (is_array($weekdaysArray) && !empty($weekdaysArray)) {
                            sort($weekdaysArray);
                            $daysStr = $this->formatDaysSerially($weekdaysArray, $weekdayNames);
                            if ($daysStr) {
                                $scheduleDisplay = $daysStr;
                            }
                        }
                    }
                    
                    if ($scheduleDisplay === 'Not Available') {
                        $scheduleDisplay = 'Available';
                    }
                }
            }

            $doctor->schedule_display = $scheduleDisplay;
            $doctor->min_fee = $minFee;
            $doctor->max_fee = !empty($fees) ? max($fees) : 0;
            $doctor->in_person_fee = $inPersonFee;
            $doctor->virtual_fee = $virtualFee;
            $doctor->has_in_person = $hasInPerson;
            $doctor->has_virtual = $hasVirtual;

            return $doctor;
        });

        $specialties = Designation::when($this->searchSpecialty, function ($query) {
            $query->where('designation_name', 'like', '%' . $this->searchSpecialty . '%');
        })
            ->select('id', 'designation_name as name')
            ->distinct('designation_name')
            ->get();

        $this->dispatch('reload_scripts');
        return view('livewire.app.patient.doctors.doctor-component', [
            'doctors'     => $doctors,
            'specialties' => $specialties,
        ])->layout('livewire.app.patient.layouts.base');
    }
}
