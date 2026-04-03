<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportAppointmentReminderTasks implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        // $this->start_date = date('Y-m-d', strtotime('-1 day', strtotime($request->export_startDate)));
        $this->start_date = $request->export_startDate;
        $this->end_date = $request->export_endDate;
        // $this->task_status = $request->export_taskStatus;
    }

    public function collection()
    {

        $query = DB::table('tasks_appointment_reminders')
        ->select(
            'tasks_appointment_reminders.task_date',
            'tasks_appointment_reminders.appointment_type',
            'patients.enrolment_date',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'tasks_appointment_reminders.remark',
            'tasks_appointment_reminders.status',
            'tasks_appointment_reminders.created_at',
            'tasks_appointment_reminders.created_by',
            'tasks_appointment_reminders.updated_at',
            'tasks_appointment_reminders.updated_by'
        )
        ->leftJoin('patients', 'patients.id', '=', 'tasks_appointment_reminders.patient_id')
        ->orderBy('tasks_appointment_reminders.task_date');

        // if(!empty($this->start_date)){
        //     $query->where('tasks_appointment_reminders.task_date','>=', $this->start_date.' 00:00:00');
        // }
        // if(!empty($this->end_date)){
        //     $query->where('tasks_appointment_reminders.task_date','<=', $this->end_date.' 23:59:59');
        // }

        // if(!empty($this->task_status)){
        //     $query->where('tasks_appointment_reminders.status', '=' , $this->task_status);
        // }

        if(!empty($this->start_date)){
            $query->where('tasks_appointment_reminders.task_date','>=', $this->start_date);
        }
        if(!empty($this->end_date)){
            $query->where('tasks_appointment_reminders.task_date','<=', $this->end_date);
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

            $i++;
            
        }

        return $data;
    }

    public function headings(): array
    {
        return ["TASK DATE", "APPOINTMENT_TYPE", "ENROLMENT DATE", "PATIENT UID", "FIRSTNAME", "MIDDLENAME", "LASTNAME", "REMARK", "STATUS", "CREATED_AT", "CREATED_BY", "UPDATED_AT", "UPDATED_BY"];
    }
}
