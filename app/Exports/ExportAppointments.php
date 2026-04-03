<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportAppointments implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        $this->appointment_type = $request->appointment_type;
        $this->start_date = date('Y-m-d', strtotime('-1 day', strtotime($request->export_startDate)));
        $this->end_date = $request->export_endDate;
        $this->appointment_status = $request->export_status;
    }


    public function collection()
    {

        $query = DB::table('appointments')
        ->select(
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.lname',
            'doctors.fname as doctor_name',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.chart_file1',
            'appointments.patient_concern',
            'appointments.intervention',
            'patients.dropout_status',
            'appointments.remarks',
            'appointments.status',
            'appointments.created_at',
            'appointments.updated_at',
            'appointments.created_by',
            'appointments.updated_by'
        )
        ->leftJoin('patients', 'patients.id', '=', 'appointments.patient_id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->orderBy('appointments.appointment_date', 'asc');

        if(!empty($this->start_date)){
            $query->where('appointments.appointment_date','>=', $this->start_date.' 00:00:00');
        }
        if(!empty($this->end_date)){
            $query->where('appointments.appointment_date','<=', $this->end_date.' 23:59:59');
        }

        if(!empty($this->appointment_type)){
            $query->where('appointments.appointment_type', '=' , $this->appointment_type);

            // Add additional fields if appointment_type is 'device_demo'
            if ($this->appointment_type == 'device_demo') {
                $query->addSelect(
                    'appointments.demo_on_time',
                    'appointments.understood_technique',
                    'appointments.repeat_procedure',
                    'appointments.queries_answered',
                    'appointments.overall_satisfaction',
                    'appointments.feedback_date'
                );
            }
        }

        if(!empty($this->appointment_status)){
            $query->where('appointments.status', '=' , $this->appointment_status);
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
        $headings = ["PATIENT UID", "PATIENT FNAME", "PATIENT LNAME", "DOCTOR", "APPOINTMENT TYPE", "APPOINTMENT DATE", "APPOINTMENT TIME", "CHART FILE", "PATIENT CONCERN", "SUGGESTION PROVIDED", "DROPOUT", "REMARKS", "STATUS", "CREATED AT", "UPDATED AT", "CREATED BY", "UPDATED BY"];

        // Add additional headings if appointment_type is 'device_demo'
        if ($this->appointment_type == 'device_demo') {
            $headings = array_merge($headings, [
                "Demo On Time", "Understood Technique", "Repeat Procedure", "Queries Answered", "Overall Satisfaction", "Feedback Date"
            ]);
        }

        return $headings;
    }
}
