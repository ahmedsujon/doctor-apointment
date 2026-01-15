<?php

namespace App\Exports;

use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DoctorsExport implements FromCollection, WithHeadings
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
        $doctors = User::select('id', 'full_name', 'email', 'created_at')->whereIn('id', $this->data['selected_ids'])->get();
        foreach ($doctors as $key => $optWord) {
            $optWord->created_at = Carbon::parse($optWord->created_at)->format('F j, g:i A');
        }
        return $doctors;
    }

    public function headings(): array
    {
        return [
            'Id',
            'Full Name',
            'Email',
            'Created At',
        ];
    }
}
