<?php

use App\Models\Admin;
use App\Models\Designation;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\SchedulePeriod;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

function admin()
{
    return Auth::guard('admin')->user();
}
function authAdminId()
{
    return Auth::guard('admin')->user()->id;
}
function getAdminNameByID($id)
{
    return Admin::where('id', $id)->value('name') ?? '---';
}
function getAdminByID($id)
{
    return Admin::find($id);
}

function user()
{
    return Auth::guard('web')->user();
}

function authUserId()
{
    return Auth::guard('web')->user()->id;
}

function getUserNameByID($id)
{
    return User::where('id', $id)->value('full_name') ?? '---';
}

function getUserByID($id)
{
    return User::find($id);
}

function getDesignationByID($id)
{
    return Designation::find($id);
}

function getDoctorReviewsByID($id)
{
    return Review::where('doctor_id', $id)->get();
}

function getDoctorTotalReviewByID($id)
{
    return Review::where('doctor_id', $id)->count();
}

function getDoctorAverageReviewByID($id)
{
    return Review::find($id);
}

function uploadFile($type, $ratio, $directory, $uploaded_by, $file)
{
    if ($type == 'image') {
        $image = Image::make($file)->resize($ratio, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        })->encode('webp', 75);

        $file_directory = '/' . $directory;

        $fileName = uniqid() . Carbon::now()->timestamp . '.webp';
        Storage::disk('public_path')->put($file_directory . $fileName, $image->getEncoded());

        return $file_directory . $fileName;
    } else {
        return 'unsupported';
    }
}

function deleteFile($file)
{
    if ($file && Storage::disk('public_path')->exists($file)) {
        Storage::disk('public_path')->delete($file);
    }
}

function loadingStateWithText2($key, $title, $color = '#000')
{
    $loadingSpinner = '
        <div wire:loading wire:target="' . $key . '" wire:key="' . $key . '">
            <svg aria-hidden="true" class="inline w-4 h-4 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="' . $color . '"/>
                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
            </svg>
        </div> ' . $title . '
    ';

    return $loadingSpinner;
}

function loadingStateWithText($key, $title, $color = '#000')
{
    $loadingSpinner = '
            <svg wire:loading wire:target="' . $key . '" wire:key="' . $key . '" xmlns="http://www.w3.org/2000/svg" width="24" height="24" style="margin-top: -2px; margin-left: 0px;" viewBox="0 0 50 50" aria-label="Loading">
                <style>
                    .fa-like {
                        color: ' . $color . ';
                        display: inline-block;
                    }

                    .ring {
                        fill: none;
                        stroke: currentColor;
                        opacity: .2;
                        stroke-width: 3;
                    }

                    .notch {
                        fill: none;
                        stroke: currentColor;
                        stroke-width: 3;
                        stroke-linecap: round;
                        stroke-dasharray: 36 188;
                        transform-origin: 25px 25px;
                        animation: spin 1s linear infinite;
                    }

                    @keyframes spin {
                        to {
                            transform: rotate(360deg);
                        }
                    }
                </style>

                <g class="fa-like">
                    <circle class="ring" cx="25" cy="25" r="13" />
                    <circle class="notch" cx="25" cy="25" r="13" />
                </g>
            </svg> <span style="color: ' . $color . ';">' . $title . '</span>
    ';

    return $loadingSpinner;
}

function loadingStateWithTextXs($key, $title)
{
    $loadingSpinner = '
        <div wire:loading wire:target="' . $key . '" wire:key="' . $key . '">
            <svg aria-hidden="true" class="inline w-4 h-4 text-gray-200 animate-spin dark:text-gray-600 fill-blue-600" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="currentColor"/>
                <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentFill"/>
            </svg>
        </div> ' . $title . '
    ';

    return $loadingSpinner;
}

/**
 * Format days serially (e.g., "Mon - Fri" for consecutive days)
 */
function format_days_serially($dayNums, $weekdayNames)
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

/**
 * Get doctor schedule display text
 * 
 * @param int $doctorId Doctor ID
 * @return string Schedule display text
 */
function get_doctor_schedule_display($doctorId)
{
    $schedule = Schedule::where('user_id', $doctorId)
        ->where('status', 1)
        ->first();

    if (!$schedule) {
        return 'Not Available';
    }

    $schedulePeriods = SchedulePeriod::where('user_id', $doctorId)
        ->whereNotNull('day_of_week')
        ->orderBy('day_of_week')
        ->get()
        ->groupBy('day_of_week');

    $weekdayMap = [
        'sunday' => ['short' => 'Sun', 'num' => 0],
        'monday' => ['short' => 'Mon', 'num' => 1],
        'tuesday' => ['short' => 'Tue', 'num' => 2],
        'wednesday' => ['short' => 'Wed', 'num' => 3],
        'thursday' => ['short' => 'Thu', 'num' => 4],
        'friday' => ['short' => 'Fri', 'num' => 5],
        'saturday' => ['short' => 'Sat', 'num' => 6],
    ];
    
    $weekdayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

    if ($schedulePeriods->isNotEmpty()) {
        $dayNums = [];
        $times = [];

        foreach ($schedulePeriods as $dayOfWeek => $periods) {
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
            $daysStr = format_days_serially($dayNums, $weekdayNames);
            
            if (!empty($times)) {
                $timeStr = $times[0];
                return $daysStr . ' (' . $timeStr . ')';
            } else {
                return $daysStr;
            }
        }
    } else {
        // Fallback: try to use schedule weekdays if available
        if ($schedule->weekdays) {
            $weekdaysArray = json_decode($schedule->weekdays, true);
            if (is_array($weekdaysArray) && !empty($weekdaysArray)) {
                sort($weekdaysArray);
                $daysStr = format_days_serially($weekdaysArray, $weekdayNames);
                if ($daysStr) {
                    return $daysStr;
                }
            }
        }
        return 'Available';
    }

    return 'Not Available';
}

/**
 * Get doctor pricing data
 * 
 * @param int $doctorId Doctor ID
 * @return array Pricing data array
 */
function get_doctor_pricing_data($doctorId)
{
    $schedule = Schedule::where('user_id', $doctorId)
        ->where('status', 1)
        ->first();

    $minFee = 0;
    $maxFee = 0;
    $inPersonFee = null;
    $virtualFee = null;
    $hasInPerson = false;
    $hasVirtual = false;

    if ($schedule) {
        if ($schedule->in_person && $schedule->in_person_charge > 0) {
            $inPersonFee = $schedule->in_person_charge;
            $hasInPerson = true;
        }
        if ($schedule->virtual && $schedule->virtual_charge > 0) {
            $virtualFee = $schedule->virtual_charge;
            $hasVirtual = true;
        }
        
        $fees = array_filter([$inPersonFee, $virtualFee]);
        $minFee = !empty($fees) ? min($fees) : 0;
        $maxFee = !empty($fees) ? max($fees) : 0;
    }

    return [
        'min_fee' => $minFee,
        'max_fee' => $maxFee,
        'in_person_fee' => $inPersonFee,
        'virtual_fee' => $virtualFee,
        'has_in_person' => $hasInPerson,
        'has_virtual' => $hasVirtual,
    ];
}

/**
 * Render doctor schedule display HTML
 * 
 * @param int $doctorId Doctor ID
 * @param string $iconClass Optional custom icon class
 * @param string $textClass Optional custom text class
 * @return string HTML string
 */
function doctor_schedule_display($doctorId, $iconClass = 'max-w-4 md:max-w-5', $textClass = 'text-xs md:text-sm font-medium text-[#52525B]')
{
    $scheduleDisplay = get_doctor_schedule_display($doctorId);
    $iconPath = asset('assets/icons/admin/schedule.svg');
    
    return '
        <div class="grid grid-cols-[auto_1fr] max-xl:items-start xl:items-center gap-1 mt-1">
            <img src="' . $iconPath . '" loading="lazy" alt="schedule icon" class="' . $iconClass . '" />
            <span class="' . $textClass . '">' . htmlspecialchars($scheduleDisplay) . '</span>
        </div>
    ';
}

/**
 * Render doctor pricing display HTML
 * 
 * @param int $doctorId Doctor ID
 * @param string $priceClass Optional custom price class
 * @return string HTML string
 */
function doctor_pricing_display($doctorId, $priceClass = 'text-sm md:text-base font-medium lg:font-semibold text-[#011C28]')
{
    $pricing = get_doctor_pricing_data($doctorId);
    $pricingHtml = '';
    
    if ($pricing['has_in_person'] && $pricing['has_virtual'] && $pricing['min_fee'] != $pricing['max_fee']) {
        // Show range when both are available and prices differ
        $pricingHtml = '$' . number_format($pricing['min_fee'], 2) . ' - $' . number_format($pricing['max_fee'], 2);
    } elseif ($pricing['has_in_person']) {
        // Show in-person price only
        $pricingHtml = '$' . number_format($pricing['in_person_fee'], 2);
    } elseif ($pricing['has_virtual']) {
        // Show virtual price only
        $pricingHtml = '$' . number_format($pricing['virtual_fee'], 2);
    } else {
        // Fallback to minimum fee
        $pricingHtml = '$' . number_format($pricing['min_fee'], 2);
    }
    
    return '<div class="' . $priceClass . '">' . $pricingHtml . '</div>';
}
