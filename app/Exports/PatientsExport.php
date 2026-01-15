<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\User;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class PatientsExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $patients = User::select('id', 'full_name', 'email', 'gender', 'created_at')->whereIn('id', $this->data['selected_ids'])->get();
        foreach ($patients as $key => $optWord) {
            $optWord->created_at = Carbon::parse($optWord->created_at)->format('F j, g:i A');
        }
        return $patients;
    }

    public function headings(): array
    {
        return [
            'Id',
            'Full Name',
            'Email',
            'Gender',
            'Created At',
        ];
    }
}
