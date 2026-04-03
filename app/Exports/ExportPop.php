<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportPop implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        $this->start_date = date('Y-m-d', strtotime('-1 day', strtotime($request->export_startDate)));
        $this->end_date = $request->export_endDate;
        $this->task_status = $request->export_taskStatus;
    }


    public function collection()
    {

        $query = DB::table('patients_pop')
        ->select(
            'patients_pop.pop_date',
            'patients_pop.pop_file1',
            'patients_pop.pop_qty',
            'patients_pop.order_qty',
            'patients_pop.approval_status',
            'patients_pop.approval_status_date',
            'patients_pop.created_by',
            'patients_pop.updated_by',
            'patients_pop.created_at',
            'patients_pop.updated_at',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.lname',
            'product_offers.title as offer',
        )
        ->leftJoin('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->orderBy('patients_pop.created_at','desc');

        if(!empty($this->start_date)){
            $query->where('patients_pop.created_at','>=', $this->start_date.' 00:00:00');
        }
        if(!empty($this->end_date)){
            $query->where('patients_pop.created_at','<=', $this->end_date.' 23:59:59');
        }

        $data = $query->get();

        $i = 0;
        foreach($data as $row){

            if(!empty($row->fname) && $row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if(!empty($row->lname) && $row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }

            $i++;
            
        }

        return $data;
    }

    public function headings(): array
    {
        return ["POP DATE","POP FILE","POP QTY","ORDER QTY","APPROVAL STATUS","APPROVAL STATUS DATE","CREATED BY","UPDATED BY","CREATED AT","UPDATED AT","PATIENT_UID","FNAME","LNAME","OFFER"];
    }
}
