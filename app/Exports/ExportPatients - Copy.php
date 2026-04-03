<?php

namespace App\Exports;

use App\Models\Admin\Patients;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportPatients implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        $this->start_date = $request->export_startDate;
        $this->end_date = $request->export_endDate;
        $this->fulfillment = $request->export_fulfillment;
    }


    public function collection()
    {

        $query = DB::table('patients')
        ->select(
            'patients.id',
            'patients.uid',
            'patients.enrolment_date',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.guardian_name',
            'patients.dob',
            'patients.age',
            'patients.gender',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'patients.comm_address',
            'patients.comm_state_id',
            'patients.comm_city_id',
            'patients.comm_pincode',
            'patients.same_address',
            'patients.delivery_address',
            'patients.delivery_state_id',
            'patients.delivery_city_id',
            'patients.delivery_pincode',
            'doctors.fname as doctor_name',
            'cities.name as doctor_city',
            'patients.for_approval',
            'patients.approval_status',
            'patients.reject_status',
            'patients.dropout_approval',
            'patients.dropout_status',
            'patients.dropout_reason_id',
            'dropout_reasons.reason',
            'patients.dropout_remark',
            'patients.dropout_date',
            'patients.dropout_reject_remark',
            'patients.created_by',
            'patients.updated_by',
            'patients.created_at',
            'patients.updated_at'
        )
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->leftJoin('cities', 'doctors.clinic_city_id', '=', 'cities.id')
        ->leftJoin('dropout_reasons', 'dropout_reasons.id', '=', 'patients.dropout_reason_id');

        if(!empty($this->start_date)){
            $query->where('patients.created_at','>=', $this->start_date.' 00:00:00');
        }
        if(!empty($this->end_date)){
            $query->where('patients.created_at','<=', $this->end_date.' 23:59:59');
        }

        if(!empty($this->fulfillment)){
            if($this->fulfillment=='Enrolled'){
                $query->where('patients.uid', '!=' , null);
            }
            if($this->fulfillment=='Registered'){
                $query->where('patients.uid', '=' , null);
            }
            if($this->fulfillment=='WaitingApproval'){
                $query->where('patients.for_approval', 'sent');
                $query->where('patients.approval_status', 'no');
            }
            if($this->fulfillment=='Dropout'){
                $query->where('patients.dropout_status', 'yes');
            }
        }

        $data = $query->get();

        $i = 0;
        $export_data = array();
        foreach($data as $row){

            $export_data[] = $row;

            if(!empty($row->fname) && $row->fname!=NULL){
                $export_data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if(!empty($row->mname) && $row->mname!=NULL){
                $export_data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if(!empty($row->lname) && $row->lname!=NULL){
                $export_data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if(!empty($row->mobile_no) && $row->mobile_no!=NULL){
                $export_data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if(!empty($row->mobile_alt_no) && $row->mobile_alt_no!=NULL){
                $export_data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if(!empty($row->email) && $row->email!=NULL){
                $export_data[$i]->email = Crypt::decryptString($row->email);
            }

            if($row->dropout_status=='yes'){
                $export_data[$i]->status = 'Dropout';
            }else if($row->dropout_approval=='waiting'){
                $export_data[$i]->status = 'Dropout Request';
            }else if($row->reject_status=='yes'){
                $export_data[$i]->status = 'Rejected';
            }else if($row->for_approval=='sent' && $row->approval_status=='yes' ){
                $export_data[$i]->status = 'Active';
            }else if($row->for_approval=='sent' && $row->approval_status=='no' ){
                $export_data[$i]->status = 'Waiting for approval';
            }else if($row->for_approval==null && $row->approval_status=='no' ){
                $export_data[$i]->status = 'Registered';
            }

            $i++;
            
        }

        return collect($export_data);
    }

    public function headings(): array
    {
        return ["ID","UID","ENROLMENT_DATE","FNAME","MNAME","LNAME","GUARDIAN_NAME","DOB","AGE","GENDER","MOBILE_NO","MOBILE_ALT_NO","EMAIL","COMM_ADDRESS","COMM_STATE_ID","COMM_CITY_ID","COMM_PINCODE","SAME_ADDRESS","DELIVERY_ADDRESS","DELIVERY_STATE_ID","DELIVERY_CITY_ID","DELIVERY_PINCODE","DOCTOR_NAME","DOCTOR_CITY","FOR_APPROVAL","APPROVAL_STATUS","REJECT_STATUS","DROPOUT_APPROVAL","DROPOUT_STATUS","DROPOUT_REASON_ID","DROPOUT_REASON","DROPOUT_REMARK","DROPOUT_DATE","DROPOUT_REJECT_REMARK","CREATED_BY","UPDATED_BY","CREATED_AT","UPDATED_AT","STATUS"];
    }
}
