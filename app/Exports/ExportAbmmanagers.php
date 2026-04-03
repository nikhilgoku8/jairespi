<?php

namespace App\Exports;

use App\Models\Abmmanagers;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class ExportAbmmanagers implements FromCollection, WithHeadings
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

        $query = DB::table('abm_managers')
        ->select(
            'abm_managers.id',
            'abm_managers.fname',
            'abm_managers.address',
            'abm_managers.mobile',
            'abm_managers.email',
            'abm_managers.state_id',
            'abm_managers.city_id'
        );


        $data = $query->get();

        return $data;
    }

    public function headings(): array
    {
        return ["ID","Name", "Address", "Mobile", "Email", "State ID", "City ID"];
    }
}
