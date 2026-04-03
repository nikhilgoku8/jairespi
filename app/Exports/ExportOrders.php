<?php

namespace App\Exports;

use App\Models\Admin\Orders;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class ExportOrders implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct($request) {
        $this->start_date = date('Y-m-d', strtotime('-1 day', strtotime($request->export_startDate)));        
        $this->end_date = $request->export_endDate;
        $this->order_ref_id = $request->export_orderRefID;
        $this->patient_uid = $request->export_patientUID;
        $this->order_status = $request->export_orderStatus;
    }


    public function collection()
    {

        $query = DB::table('orders')
        ->select(
            'orders.created_at as order_date',
            'orders.order_ref_id',
            'patients.uid as patient_uid',
            'orders.patient_fname',
            'orders.patient_mobile_no',
            'orders.patient_alt_mobile_no',
            'orders.patient_delivery_address',
            'cities.name as city',
            'states.name as state',
            'orders.patient_delivery_pincode',
            'orders.doctor_id',
            // 'orders.doctor_fname',
            'doctors.fname',
            // 'orders.doctor_address',
            'doctors.clinic_address',
            'orders.scheme',
            'orders.dispatch_via',
            'orders.awb_no',
            'orders.dispatch_date',
            'orders.delivery_date',
            'orders.delivery_confirmation_through',
            'orders.delivery_comment',
            'order_status.order_status',
			'patients_pop.pop_qty',
			'patients_pop.order_qty'
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_pop', 'orders.patient_pop_id', '=', 'patients_pop.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'orders.doctor_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->orderBy('orders.id', 'desc');

        if(!empty($this->start_date)){
            $query->where('orders.created_at','>=', $this->start_date.' 00:00:00');
        }
        if(!empty($this->end_date)){
            $query->where('orders.created_at','<=', $this->end_date.' 23:59:59');
        }
        if(!empty($this->order_ref_id)){
            $query->where('orders.order_ref_id', $this->order_ref_id);
        }
        if(!empty($this->patient_uid)){
            $query->where('patients.uid', $this->patient_uid);
        }

        if(!empty($this->order_status)){
            if($this->order_status=='Waiting'){
                $query->where('orders.status', '=' , 1);
            }
            if($this->order_status=='Processing'){
                $query->where('orders.status', '=' , 2);
            }
            if($this->order_status=='Dispatched'){
                $query->where('orders.status', '=' , 3);
            }
            if($this->order_status=='Delivered'){
                $query->where('orders.status', '=' , 4);
            }
            if($this->order_status=='Cancelled'){
                $query->where('orders.status', '=' , 5);
            }
        }

        $data = $query->get();

        $i = 0;
        $export_data = array();
        foreach($data as $row){

            $export_data[] = $row;

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $export_data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $export_data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $export_data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }


        // return collect($export_data);
        return $data;
    }

    public function headings(): array
    {
        return ["ORDER_DATE","ORDER_REF_ID","PATIENT_UID","PATIENT_NAME","MOBILE_NO","MOBILE_ALT_NO","DELIVERY_ADDRESS","DELIVERY_CITY","DELIVERY_STATE","DELIVERY_PINCODE","DOCTOR_ID","DOCTOR_NAME","DOCTOR_ADDRESS","SCHEME","DISPATCH_VIA","AWB_NO","DISPATCH_DATE","DELIVERY_DATE","DELIVERY_CONFIRMATION_THROUGH","DELIVERY_COMMENT","ORDER_STATUS","POP_QTY","ORDER_QTY"];
    }
}
