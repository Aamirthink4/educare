<?php

namespace App\Exports;

use App\Models\ApplyNow;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ApplyNowExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return ApplyNow::select(
            'name',
            'father_name',
            'dob',
            'gender',
            'nationality',
            'category',
            'is_pwd',
            'phone',
            'email',
            'parent_mobile',
            'aadhaar_number',
            'permanent_address',
            'correspondence_address',
            'state',
            'district',
            'pincode',
            'class10_board',
            'class10_year',
            'class10_percentage',
            'class12_board',
            'class12_year',
            'class12_percentage',
            'subjects'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Name',
            'Father Name',
            'DOB',
            'Gender',
            'Nationality',
            'Category',
            'PwD',
            'Phone',
            'Email',
            'Parent Mobile',
            'Aadhaar Number',
            'Permanent Address',
            'Correspondence Address',
            'State',
            'District',
            'Pincode',
            'Class 10 Board',
            'Class 10 Year',
            'Class 10 Percentage',
            'Class 12 Board',
            'Class 12 Year',
            'Class 12 Percentage',
            'Subjects'
        ];
    }
}