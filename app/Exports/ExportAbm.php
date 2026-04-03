<?php

namespace App\Exports;

use App\Models\Admin\Abm;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;

class ExportAbm implements FromCollection, WithHeadings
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

        $query = DB::table('abm')
        ->select(
            'abm.id',
            'abm_managers.fname as abm_manager',
            'abm.fname',
            'abm.address',
            'abm.mobile',
            'abm.email',
            'abm.associate_distributor'
        )
        ->leftJoin('abm_managers', 'abm_managers.id', '=', 'abm.abm_manager_id');

        if(!empty($this->fname) && $this->fname!='undefined'){
            $query->where('abm.fname','like', '%'.$this->fname.'%');
        }
        if(!empty($this->mobile) && $this->mobile!='undefined'){
            $query->where('abm.mobile','like', '%'.$this->mobile.'%');
        }

        $data = $query->get();

        return $data;
    }

    public function headings(): array
    {
        return ["ID","ABM Manager","Name","Address","Mobile", "Email", "Associate Distributor"];
    }
}
