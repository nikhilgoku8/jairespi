<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportTasks implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        // $this->start_date = date('Y-m-d', strtotime('-1 day', strtotime($request->export_startDate)));
        $this->start_date = $request->export_startDate;
        $this->end_date = $request->export_endDate;
        $this->task_status = $request->export_taskStatus;
    }


    public function collection()
    {

        $query = DB::table('tasks')
        ->select(
            'tasks.task_date',
            'patients.enrolment_date',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'doctors.fname as doctor',
            'tasks.remark',
            'tasks.status',
            'tasks.created_at',
            'tasks.created_by',
            'tasks.updated_at',
            'tasks.updated_by'
        )
        ->leftJoin('patients', 'patients.id', '=', 'tasks.patient_id')
        ->leftJoin('doctors', 'patients.doctor_id', '=', 'doctors.id')
        ->orderBy('tasks.task_date');

        // if(!empty($this->start_date)){
        //     $query->where('tasks.task_date','>=', $this->start_date.' 00:00:00');
        // }
        // if(!empty($this->end_date)){
        //     $query->where('tasks.task_date','<=', $this->end_date.' 23:59:59');
        // }

        if(!empty($this->task_status)){
            $query->where('tasks.status', '=' , $this->task_status);
        }

        if(!empty($this->start_date)){
            $query->where('tasks.task_date','>=', $this->start_date);
        }
        if(!empty($this->end_date)){
            $query->where('tasks.task_date','<=', $this->end_date);
        }

        $data = $query->get();

        $i = 0;
        foreach($data as $row){

            if(!empty($row->fname) && $row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if(!empty($row->mname) && $row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if(!empty($row->lname) && $row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if(!empty($row->mobile_no) && $row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if(!empty($row->mobile_alt_no) && $row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }

            $i++;
            
        }

        return $data;
    }

    public function headings(): array
    {
        return ["TASK DATE", "ENROLMENT DATE", "PATIENT UID", "FIRSTNAME", "MIDDLENAME", "LASTNAME", "MOBILE", "MOBILE ALT", "DOCTOR NAME", "REMARK", "STATUS", "CREATED_AT", "CREATED_BY", "UPDATED_AT", "UPDATED_BY"];
    }
}
