<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportRegisteredPatientTasks implements FromCollection, WithHeadings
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

        $query = DB::table('tasks_registered_patients')
        ->select(
            'tasks_registered_patients.task_date',
            'tasks_registered_patients.attempts_done',
            'patients.enrolment_date',
            'patients.uid as patient_uid',
            'patients.mobile_no',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'tasks_registered_patients.remark',
            'tasks_registered_patients.status',
            'tasks_registered_patients.created_at',
            'tasks_registered_patients.created_by',
            'tasks_registered_patients.updated_at',
            'tasks_registered_patients.updated_by'
        )
        ->leftJoin('patients', 'patients.id', '=', 'tasks_registered_patients.patient_id')
        ->orderBy('tasks_registered_patients.task_date')
        ->where('patients.dropout_status', 'no');

        // if(!empty($this->start_date)){
        //     $query->where('tasks_registered_patients.task_date','>=', $this->start_date.' 00:00:00');
        // }
        // if(!empty($this->end_date)){
        //     $query->where('tasks_registered_patients.task_date','<=', $this->end_date.' 23:59:59');
        // }

        if(!empty($this->task_status)){
            $query->where('tasks_registered_patients.status', '=' , $this->task_status);
        }

        if(!empty($this->start_date)){
            $query->where('tasks_registered_patients.task_date','>=', $this->start_date);
        }
        if(!empty($this->end_date)){
            $query->where('tasks_registered_patients.task_date','<=', $this->end_date);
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

            $i++;
            
        }

        return $data;
    }

    public function headings(): array
    {
        return ["TASK DATE", "ATTEMPTS_DONE", "ENROLMENT DATE", "PATIENT UID", "MOBILE_NO", "FIRSTNAME", "MIDDLENAME", "LASTNAME", "REMARK", "STATUS", "CREATED_AT", "CREATED_BY", "UPDATED_AT", "UPDATED_BY"];
    }
}
