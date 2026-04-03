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
            'patients.preferred_language',
            'patients.dob',
            'patients.age',
            'patients.gender',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'patients.comm_address',
            // 'patients.comm_state_id',
            // 'patients.comm_city_id',
            'comm_state.name as comm_state_name',
            'comm_city.name as comm_city_name',
            'patients.comm_pincode',
            'patients.same_address',
            'patients.delivery_address',
            // 'patients.delivery_state_id',
            // 'patients.delivery_city_id',
            'delivery_state.name as delivery_state_name',
            'delivery_city.name as delivery_city_name',
            'patients.delivery_pincode',
            'doctors.fname as doctor_name',
            'doc_city.name as doctor_city',
            'doc_state.name as doctor_state',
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
            'patients.non_enrolment_reason',
            'patients.no_demo_reason',
            'patients.created_by',
            'patients.updated_by',
            'patients.created_at',
            'patients.updated_at',
            'pr.rx_file1',
            // Fixed rx_products
            DB::raw('GROUP_CONCAT(
                DISTINCT CONCAT_WS(",", 
                    COALESCE(p1.product_name, ""), 
                    COALESCE(p2.product_name, ""), 
                    COALESCE(p3.product_name, ""), 
                    COALESCE(p4.product_name, ""), 
                    COALESCE(p5.product_name, "")
                )
                SEPARATOR ",") as rx_products'),
            // Fixed rx_devices
            DB::raw('GROUP_CONCAT(
                DISTINCT CONCAT_WS(",", 
                    COALESCE(d1.device, ""), 
                    COALESCE(d2.device, "")
                )
                SEPARATOR ",") as rx_devices')
        )
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->leftJoin('cities as doc_city', 'doctors.clinic_city_id', '=', 'doc_city.id')
        ->leftJoin('cities as comm_city', 'patients.comm_city_id', '=', 'comm_city.id')
        ->leftJoin('cities as delivery_city', 'patients.delivery_city_id', '=', 'delivery_city.id')
        ->leftJoin('states as doc_state', 'doctors.clinic_state_id', '=', 'doc_state.id')
        ->leftJoin('states as comm_state', 'patients.comm_state_id', '=', 'comm_state.id')
        ->leftJoin('states as delivery_state', 'patients.delivery_state_id', '=', 'delivery_state.id')
        ->leftJoin('dropout_reasons', 'dropout_reasons.id', '=', 'patients.dropout_reason_id')
        ->leftJoin('patients_rx as pr', 'pr.patient_id', '=', 'patients.id')
        ->leftJoin('products as p1', 'p1.id', '=', 'pr.rx_product_id_1')
        ->leftJoin('products as p2', 'p2.id', '=', 'pr.rx_product_id_2')
        ->leftJoin('products as p3', 'p3.id', '=', 'pr.rx_product_id_3')
        ->leftJoin('products as p4', 'p4.id', '=', 'pr.rx_product_id_4')
        ->leftJoin('products as p5', 'p5.id', '=', 'pr.rx_product_id_5')
        ->leftJoin('devices as d1', 'd1.id', '=', 'pr.rx_device_id_1')
        ->leftJoin('devices as d2', 'd2.id', '=', 'pr.rx_device_id_2');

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

        $data = $query->groupBy('patients.id')->get();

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

            if(!empty($row->rx_products) && $row->rx_products!=NULL){
                $export_data[$i]->rx_products = trim(preg_replace('/,{2,}/', ',', $row->rx_products),',');  // Remove multiple commas
            }

            if(!empty($row->rx_devices) && $row->rx_devices!=NULL){
                $export_data[$i]->rx_devices = trim(preg_replace('/,{2,}/', ',', $row->rx_devices),',');  // Remove multiple commas
            }

            if($row->dropout_status=='yes'){
                $export_data[$i]->status = 'Dropout';
            }else if($row->dropout_approval=='waiting'){
                $export_data[$i]->status = 'Dropout Request';
            }else if($row->reject_status=='yes'){
                $export_data[$i]->status = 'Rejected';
            }else if($row->approval_status=='yes' ){
                $export_data[$i]->status = 'Active';
            }else if($row->for_approval=='sent' && $row->approval_status=='no' ){
                $export_data[$i]->status = 'Waiting for approval';
            }else if($row->for_approval==null && $row->approval_status=='no' ){
                $export_data[$i]->status = 'Registered';
            }else if($row->for_approval==null && $row->approval_status=='yes' ){
                $export_data[$i]->status = 'Edited';
            }

            $i++;
            
        }

        return collect($export_data);
    }

    public function headings(): array
    {
        return ["ID","UID","ENROLMENT_DATE","FNAME","MNAME","LNAME","GUARDIAN_NAME","PREFERRED_LANGUAGE","DOB","AGE","GENDER","MOBILE_NO","MOBILE_ALT_NO","EMAIL","COMM_ADDRESS","COMM_STATE","COMM_CITY","COMM_PINCODE","SAME_ADDRESS","DELIVERY_ADDRESS","DELIVERY_STATE","DELIVERY_CITY","DELIVERY_PINCODE","DOCTOR_NAME","DOCTOR_CITY","DOCTOR_STATE","FOR_APPROVAL","APPROVAL_STATUS","REJECT_STATUS","DROPOUT_APPROVAL","DROPOUT_STATUS","DROPOUT_REASON_ID","DROPOUT_REASON","DROPOUT_REMARK","DROPOUT_DATE","DROPOUT_REJECT_REMARK","NON_ENROLMENT_REASON","NO_DEMO_REASON","CREATED_BY","UPDATED_BY","CREATED_AT","UPDATED_AT","RX_FILE","RX_PRODUCTS","RX_DEVICES","STATUS"];
    }
}
