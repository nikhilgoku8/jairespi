<?php

namespace App\Exports;

use App\Models\Admin\Adverse;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportAdverse implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        $this->start_date = $request->export_startDate;
        $this->end_date = $request->export_endDate;
        $this->patient_uid = $request->export_patientUID;
        $this->adverse_status = $request->export_adverseStatus;
    }


    public function collection()
    {

        $query = DB::table('adverse_events')
        ->select(
            'adverse_events.id as adverse_id',
            'adverse_events.created_at as adverse_date',
            'patients.uid as patient_uid',
            'patients.fname as patient_fname',
            'patients.lname as patient_lname',
            'adverse_events.event_awareness_date',
            'adverse_events.event_reporting_date',
            'adverse_events.event_narrative',
            'adverse_events.reject_reason',
            'adverse_events.approval_status',
            'adverse_events.reject_status',
            'adverse_events.summary',
            'adverse_events.acknowledgement_id',
            'adverse_events.acknowledgement_date',
            'adverse_events.executive_name',
            'adverse_events.interaction_step',
        )
        ->leftJoin('patients', 'adverse_events.patient_id', '=', 'patients.id')
        ->orderBy('adverse_events.id', 'desc');

        if(!empty($this->start_date)){
            $query->where('adverse_events.created_at','>=', $this->start_date.' 00:00:00');
        }
        if(!empty($this->end_date)){
            $query->where('adverse_events.created_at','<=', $this->end_date.' 23:59:59');
        }
        if(!empty($this->patient_uid)){
            $query->where('patients.uid', $this->patient_uid);
        }

        if(!empty($this->adverse_status)){
            if($this->adverse_status=='Pending'){
                $query->where('adverse_events.approval_status', '=' , 'no');
            }
            if($this->adverse_status=='Approved'){
                $query->where('adverse_events.approval_status', '=' , 'yes');
            }
            if($this->adverse_status=='Rejected'){
                $query->where('adverse_events.reject_status', '=' , 'no');
            }
        }

        $data = $query->get();
        
        $i = 0;
        $export_data = array();
        foreach($data as $row){

            $export_data[] = $row;

            if($row->patient_fname!=NULL){
                $patient_fname = Crypt::decryptString($row->patient_fname);
                $export_data[$i]->patient_fname = $patient_fname;
            }
            if($row->patient_fname!=NULL){
                $patient_lname = Crypt::decryptString($row->patient_lname);
                $export_data[$i]->patient_lname = $patient_lname;
            }

            $i++;
            
        }

        return collect($export_data);
    }

    public function headings(): array
    {
        return ["ID","DATE","PATIENT_UID","PATIENT_FNAME","PATIENT_LNAME","EVENT_AWARENESS_DATE","EVENT_REPORTING_DATE","NARRATIVE","LAST_REJECT_REASON","APPROVAL_STATUS","REJECT_STATUS","SUMMARY","ACKNOWLEDGEMENT_ID","ACKNOWLEDGEMENT_DATE","EXECUTIVE_NAME","INTERACTION_STEP"];
    }
}
