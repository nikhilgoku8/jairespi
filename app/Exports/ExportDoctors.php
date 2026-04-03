<?php

namespace App\Exports;

use App\Models\Admin\Doctors;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class ExportDoctors implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        $this->fname = $request->name;
        $this->mobile = $request->mobile;
    }


    public function collection()
    {

        $query = DB::table('doctors')
        ->select(
            'doctors.id',
            'doctors.fname',
            'doctors.mobile',
            'doctors.speciality',
            'doctors.clinic_name',
            'doctors.clinic_address',
            // 'doctors.clinic_state_id',
            'states.name as state_name',
            // 'doctors.clinic_city_id',
            'cities.name as city_name',
            'doctors.clinic_pincode',
            'doctors.created_at',
            'abm.fname as abm_name'
        )
        ->leftJoin('abm', 'abm.id', '=', 'doctors.abm_id')
        ->leftJoin('states', 'doctors.clinic_state_id', '=', 'states.id')
        ->leftJoin('cities', 'doctors.clinic_city_id', '=', 'cities.id');

        if(!empty($this->fname)){
            $query->where('doctors.fname','like', '%'.$this->fname.'%');
        }
        if(!empty($this->mobile)){
            $query->where('doctors.mobile','like', '%'.$this->mobile.'%');
        }

        $data = $query->get();

        return $data;
    }

    public function headings(): array
    {
        return ["ID","Name", "Mobile", "Speciality", "Clinic Name", "Clinic Address", "Clinic State", "Clinic City", "Clinic Pincode", "Created At", "ABM NAME"];
    }
}
