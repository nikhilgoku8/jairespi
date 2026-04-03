<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;
use App\Models\Admin\Sendemail;
use DateTime;

class Patients extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'fname',
        'mname',
        'lname',
        'guardian_name',
        'dob',
        'gender',
        'mobile_no',
        'mobile_alt_no',
        'email',
        'comm_address',
        'comm_state_id',
        'comm_city_id',
        'comm_pincode',
        'delivery_address',
        'delivery_state_id',
        'delivery_city_id',
        'delivery_pincode',
        'doctor_id',
        'status',
        'non_enrolment_reason',
        'no_demo_reason',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];



    public function logEntry_method($log_data){
        $log_data['created_at'] = date('Y-m-d H:i:s');
        $log_data['created_by'] = Session::get('username');
        DB::table('log_activities')->insert($log_data);
    }

    public function getData_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->leftJoin('states', 'states.id', '=', 'patients.comm_state_id')
        ->orderBy('patients.id', 'desc')
        ->paginate(10);

        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_offers_method($id){
        $data = DB::table('patients')
        ->select(
            'patients.id',
            'patients.uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'products.product_name',
            'patients_pop_products.product_id',
            'product_offers.title as product_offer_title',
            'product_offers.buy_product_qty',
            'product_offers.get_product_1_id',
            'product_offers.get_product_1_qty',
            // 'patients_pop_products.product_qty',
            DB::raw('SUM(patients_pop_products.product_qty) as total_product_qty')
        )
        ->join('patients_pop', 'patients.id', '=', 'patients_pop.patient_id')
        ->join('patients_pop_products', 'patients_pop_products.pop_id', '=', 'patients_pop.id')
        ->join('products', 'products.id', '=', 'patients_pop_products.product_id')
        ->leftJoin('product_offers', 'product_offers.buy_product_id', '=', 'patients_pop_products.product_id')
        ->where('patients_pop.approval_status', 'yes')
        ->where('patients.id', $id)
        ->groupBy('patients_pop_products.product_id')
        ->get();

        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            $i++;
        }

        return $data;
    }

    public function getData_allOffers_method(){

        $data = DB::table('product_offers')
        ->select(
            'product_offers.*',
            'pb1.product_name as buy_product',
            'pg1.product_name as get_product_1',
            'pg2.product_name as get_product_2',
            'pg3.product_name as get_product_3'
        )
        ->join('products as pb1', 'pb1.id', '=', 'product_offers.buy_product_id')
        ->join('products as pg1', 'pg1.id', '=', 'product_offers.get_product_1_id')
        ->leftJoin('products as pg2', 'pg2.id', '=', 'product_offers.get_product_2_id')
        ->leftJoin('products as pg3', 'pg3.id', '=', 'product_offers.get_product_3_id')
        ->orderBy('product_offers.id','desc')
        ->get();

        return $data;
    }

    public function usedOfferProducts_method($id){
        $data = DB::table('orders')
        ->select(
            // 'orders.patient_id',
            'orders.scheme_id',
            'product_offers.buy_product_id',
            'product_offers.buy_product_qty',
            DB::raw('SUM(orders.order_qty) as total_order_qty'),
            DB::raw('SUM(orders.order_qty * product_offers.buy_product_qty) as qty_availed_for_offer')
        )
        ->join('product_offers', 'orders.scheme_id', '=', 'product_offers.id')
        ->where('orders.patient_id', $id)
        ->where('orders.status', '!=', '5')
        ->groupBy('orders.scheme_id')
        ->get();

        return $data;
    }

    public function getData_timeSlots_method($device_demo_date){  

        $query = DB::table('time_slots')
        ->select(
            'time_slots.time_slot',
            'time_slots.title',
        )
        ->whereNotIn('time_slot', function($query2) use ($device_demo_date){
            $query2->select('device_demo_time')
            ->from('patients')
            ->where('device_demo_date', $device_demo_date);
        });

        if($device_demo_date == date('Y-m-d')){
            $current_hour = date('H');
            //$current_hour = 14;
            $buffer_hour = $current_hour + 3;
            $buffer_hour_12HF  = date("g", strtotime($buffer_hour.":00"));

            if($buffer_hour <= 18){
                $query->where('time_slots.time_slot' ,'>', $buffer_hour_12HF);
            }else{
                $query->where('time_slots.time_slot' ,'=', 0);
            }
        }


        $data = $query->get();

        return $data;
    }


    public function generateUID($doctor_zone){
        $year = date('Y');
        $zone = $doctor_zone;
        
        $patient_data = DB::table('patients')
        ->select('uid')
        ->where('uid', '!=', null)
        ->orderBy('uid_suffix', 'desc')
        ->get();

        if($patient_data->count() > 0){
            $row = $patient_data->first();
            $numericId = substr($row->uid, -5);
            $numericId = $numericId + 1;
            $numericId = str_pad($numericId, 5, "0", STR_PAD_LEFT);
            $uid = $year.$zone.$numericId;
            $uid_suffix = $numericId;
        }else{
            $uid = $year.$zone.'00001';
            $uid_suffix = '00001';
        }

        $data_uid = array('uid'=>$uid, 'uid_suffix'=>$uid_suffix);

        return $data_uid;
    }

    public function storeMethod($request){
        $request = $request->all();

        if(empty($request['same_address'])){
            $same_address = 'no';
        }else{
            $same_address = $request['same_address'];
        }

        if(!empty($request['service_device_education'])){
            if($request['service_device_education']=='yes'){
                $service_device_education = $request['service_device_education'];
                $service_device_education_freq = $request['service_device_education_freq'];
            }
        }else{
            $service_device_education = NULL;
            $service_device_education_freq = NULL;
        }
        
        if(!empty($request['service_disease_awareness'])){
            if($request['service_disease_awareness']=='yes'){
                $service_disease_awareness = $request['service_disease_awareness'];
                $service_disease_awareness_freq = $request['service_disease_awareness_freq'];
            }
        }else{
            $service_disease_awareness = NULL;
            $service_disease_awareness_freq = NULL;
        }

        if(!empty($request['service_lifestyle_management'])){
            if($request['service_lifestyle_management']=='yes'){
                $service_lifestyle_management = $request['service_lifestyle_management'];
                $service_lifestyle_management_freq = $request['service_lifestyle_management_freq'];
            }
        }else{
            $service_lifestyle_management = NULL;
            $service_lifestyle_management_freq = NULL;
        }

        if(!empty($request['service_medical_adherence'])){
            if($request['service_medical_adherence']=='yes'){
                $service_medical_adherence = $request['service_medical_adherence'];
                $service_medical_adherence_freq = $request['service_medical_adherence_freq'];
            }
        }else{
            $service_medical_adherence = NULL;
            $service_medical_adherence_freq = NULL;
        }

        $data = array(
            'fname' => Crypt::encryptString($request['fname']),
            'mname' => Crypt::encryptString($request['mname']),
            'lname' => Crypt::encryptString($request['lname']),
            'guardian_name' => $request['guardian_name'],
            'preferred_language' => $request['preferred_language'],
            'dob' => $request['dob'],
            'age' => $request['age'],
            'gender' => $request['gender'],
            'mobile_no' => Crypt::encryptString($request['mobile_no']),
            'mobile_alt_no' => Crypt::encryptString($request['mobile_alt_no']),
            'email' => Crypt::encryptString($request['email']),
            'comm_address' => $request['comm_address'],
            'comm_state_id' => $request['comm_state_id'],
            'comm_city_id' => $request['comm_city_id'],
            'comm_pincode' => $request['comm_pincode'],
            'same_address' => $same_address,
            'doctor_id' => $request['doctor_id'],
            'indication' => $request['indication'],
            'preferred_language' => $request['preferred_language'],
            'service_device_education' => $service_device_education,
            'service_device_education_freq' => $service_device_education_freq,
            'service_disease_awareness' => $service_disease_awareness,
            'service_disease_awareness_freq' => $service_disease_awareness_freq,
            'service_lifestyle_management' => $service_lifestyle_management,
            'service_lifestyle_management_freq' => $service_lifestyle_management_freq,
            'service_medical_adherence' => $service_medical_adherence,
            'service_medical_adherence_freq' => $service_medical_adherence_freq,
            'is_edited' => 'yes',
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if($same_address=='yes'){
            $data['delivery_address'] = $request['comm_address'];
            $data['delivery_state_id'] = $request['comm_state_id'];
            $data['delivery_city_id'] = $request['comm_city_id'];
            $data['delivery_pincode'] = $request['comm_pincode'];
        }else{
            $data['delivery_address'] = $request['delivery_address'];
            $data['delivery_state_id'] = $request['delivery_state_id'];
            $data['delivery_city_id'] = $request['delivery_city_id'];
            $data['delivery_pincode'] = $request['delivery_pincode'];
        }

        if(!empty($request['dataID'])){

            /*****Generate UID****/
            if(empty($request['patient_uid'])){
                $data_uid = $this->generateUID($request['doctor_zone']);
                $data['uid'] = $data_uid['uid'];
                $data['uid_suffix'] = $data_uid['uid_suffix'];
            }
            /*****End Generate UID****/

            $data['for_approval'] = NULL;
            $data['for_approval_date'] = NULL;

            DB::table('patients')
            ->where('id', $request['dataID'])
            ->update($data);
            

            /*********log entry*********/
            $log_data = array(
                'message'=>'Patient modified'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/


            $response = array(
                'success' => true,
                'message' => 'Record created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Record updated - Send for approval');

        }else{

            /*****Generate UID****/
            $data_uid = $this->generateUID($request['doctor_zone']);
            $data['uid'] = $data_uid['uid'];
            $data['uid_suffix'] = $data_uid['uid_suffix'];
            /*****End Generate UID****/

            $data['created_by'] = Session::get('username');
            $data['created_at'] = date('Y-m-d H:i:s');
            $patient_id = DB::table('patients')->insertGetId($data);

            // Create an appointment for device demo
            if(!empty($request['device_demo_date']) && !empty($request['device_demo_time'])){
                $device_demo = array(
                    'patient_id'=>$patient_id,
                    'appointment_type'=>'device_demo',
                    'appointment_date'=>$request['device_demo_date'],
                    'appointment_time'=>$request['device_demo_time'],
                    'created_by'=>Session::get('username'),
                    'created_at' => date('Y-m-d H:i:s')
                );
                DB::table('appointments')->insert($device_demo);
            }

            /*********log entry*********/
            $log_data = array(
                'message'=>'New patient added'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/
            
            $response = array(
                'success' => true,
                'message' => 'Record created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Record created');
        }

        return $response;
    }

    public function updateNonEnrolmentMethod($request){
        $request = $request->all();

        $data = array(
            'non_enrolment_reason' => $request['non_enrolment_reason'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('patients')
        ->where('id', $request['dataID'])
        ->update($data);
        

        /*********log entry*********/
        $log_data = array(
            'message'=>'Patient Non-Enrolment Reason Updated'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        $response = array(
            'success' => true,
            'message' => 'Record created',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Non-Enrolment Reason Updated');

        return $response;
    }

    public function updateNoDemoMethod($request){
        $request = $request->all();

        $data = array(
            'no_demo_reason' => $request['no_demo_reason'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('patients')
        ->where('id', $request['dataID'])
        ->update($data);
        

        /*********log entry*********/
        $log_data = array(
            'message'=>'Patient No Demo Reason Updated'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        $response = array(
            'success' => true,
            'message' => 'Record created',
            'class' => 'alert alert-success'
        );
        Session::flash('success','No Demo Reason Updated');

        return $response;
    }

    public function getData_byID_method($dataID){

        $data = DB::table('patients')
        ->select(
            'patients.*'
        )
        ->where('patients.id', $dataID)
        ->get()->first();
        
        if($data->fname!=NULL){
            $data->fname = Crypt::decryptString($data->fname);
        }
        if($data->mname!=NULL){
            $data->mname = Crypt::decryptString($data->mname);
        }
        if($data->lname!=NULL){
            $data->lname = Crypt::decryptString($data->lname);
        }
        if($data->mobile_no!=NULL){
            $data->mobile_no = Crypt::decryptString($data->mobile_no);
        }
        if($data->mobile_alt_no!=NULL){
            $data->mobile_alt_no = Crypt::decryptString($data->mobile_alt_no);
        }
        if($data->email!=NULL){
            $data->email = Crypt::decryptString($data->email);
        }

        return $data;
    }


    public function deleteMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('patients')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Record deleted'
        );

        Session::flash('success','Record deleted');

        return $response;
    }

    public function getData_ordersByID_method($result){

        $patientIDs = array();
        foreach($result as $row){
            $patientIDs[] = $row->id;
        }

        $data = DB::table('orders')
        ->select(
            'orders.id',
            'orders.order_ref_id',
            'orders.patient_id',
            'orders.created_at',
        )
        ->whereIn('patient_id', $patientIDs)
        ->orderBy('orders.id', 'desc')
        ->get(2);

        return $data;
    }


    /********************************Start RX*********************************************/

    public function getData_rx_method($patientID){

        $data = DB::table('patients_rx')
        ->select(
            'patients_rx.*',
            'p1.product_name as rx_product_1',
            'p2.product_name as rx_product_2',
            'p3.product_name as rx_product_3',
            'p4.product_name as rx_product_4',
            'p5.product_name as rx_product_5',
            'd1.device as rx_device_1',
            'p5.product_name as rx_device_2',
        )
        ->leftJoin('products as p1', 'p1.id', '=', 'patients_rx.rx_product_id_1')
        ->leftJoin('products as p2', 'p2.id', '=', 'patients_rx.rx_product_id_2')
        ->leftJoin('products as p3', 'p3.id', '=', 'patients_rx.rx_product_id_3')
        ->leftJoin('products as p4', 'p4.id', '=', 'patients_rx.rx_product_id_4')
        ->leftJoin('products as p5', 'p5.id', '=', 'patients_rx.rx_product_id_5')
        ->leftJoin('devices as d1', 'd1.id', '=', 'patients_rx.rx_device_id_1')
        ->leftJoin('devices as d2', 'd2.id', '=', 'patients_rx.rx_device_id_2')
        ->where('patients_rx.patient_id', $patientID)
        ->orderBy('patients_rx.id', 'desc')
        ->get();

        return $data;
    }

    public function getData_count_editedRx_method($patientID){

        $countRx = DB::table('patients_rx')
        ->select(
            'patients_rx.id'
        )
        ->where('patients_rx.patient_id', $patientID)
        ->where('patients_rx.is_edited', 'yes')
        ->get()->count();

        return $countRx;
    }

    public function getData_rxByID_method($result){

        $patientIDs = array();
        foreach($result as $row){
            $patientIDs[] = $row->id;
        }

        $data = DB::table('patients_rx')
        ->select(
            'patients_rx.patient_id',
            'patients_rx.rx_date',
            'patients_rx.rx_product_id_1',
            'patients_rx.rx_validity_1',
            'patients_rx.rx_dosage_1',
            'patients_rx.rx_product_id_2',
            'patients_rx.rx_validity_2',
            'patients_rx.rx_dosage_2',
            'patients_rx.rx_product_id_3',
            'patients_rx.rx_validity_3',
            'patients_rx.rx_dosage_3',
            'patients_rx.rx_product_id_4',
            'patients_rx.rx_validity_4',
            'patients_rx.rx_dosage_4',
            'patients_rx.rx_product_id_5',
            'patients_rx.rx_validity_5',
            'patients_rx.rx_dosage_5',
            'patients_rx.rx_file1',
            'patients_rx.updated_at',
        )
        ->whereIn('patient_id', $patientIDs)
        ->orderBy('patients_rx.id', 'desc')
        ->get();

        return $data;
    }

    public function storeRxMethod($request){
        $request = $request->all();

        if(!empty($request['rx_file1_exist'])){
            $filename1 = $request['rx_file1_exist'];
        }else{
            $filename1 = time().'_'.$request['rx_file1']->getClientOriginalName();
            $request['rx_file1']->move('uploads/rx', $filename1);
        }

        if(!empty($request['yoga_session'])){ $yoga_session = 'yes'; }else{ $yoga_session = NULL; }
        if(!empty($request['dietician'])){ $dietician = 'yes'; }else{ $dietician = NULL; }
        if(!empty($request['pulmonary_physiotherapist'])){ $pulmonary_physiotherapist = 'yes'; }else{ $pulmonary_physiotherapist = NULL; }
        if(!empty($request['spirometry'])){ $spirometry = 'yes'; }else{ $spirometry = NULL; }
        if(!empty($request['psychologist'])){ $psychologist = 'yes'; }else{ $psychologist = NULL; }

        $data = array(
            'patient_id' => $request['patientID'],
            'rx_date' => $request['rx_date'],
            'rx_file1' => $filename1,
            'rx_product_id_1' => $request['rx_product_id_1'],
            'rx_validity_1' => $request['rx_validity_1'],
            'rx_dosage_1' => $request['rx_dosage_1'],
            'rx_product_id_2' => $request['rx_product_id_2'],
            'rx_validity_2' => $request['rx_validity_2'],
            'rx_dosage_2' => $request['rx_dosage_2'],
            'rx_product_id_3' => $request['rx_product_id_3'],
            'rx_validity_3' => $request['rx_validity_3'],
            'rx_dosage_3' => $request['rx_dosage_3'],
            'rx_product_id_4' => $request['rx_product_id_4'],
            'rx_validity_4' => $request['rx_validity_4'],
            'rx_dosage_4' => $request['rx_dosage_4'],
            'rx_product_id_5' => $request['rx_product_id_5'],
            'rx_validity_5' => $request['rx_validity_5'],
            'rx_dosage_5' => $request['rx_dosage_5'],
            'rx_device_id_1' => $request['rx_device_id_1'],
            'rx_device_id_2' => $request['rx_device_id_2'],
            'yoga_session' => $yoga_session,
            'dietician' => $dietician,
            'pulmonary_physiotherapist' => $pulmonary_physiotherapist,
            'spirometry' => $spirometry,
            'psychologist' => $psychologist,
            'is_edited' => 'yes',
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['rxDataID'])){

            DB::table('patients_rx')
            ->where('id', $request['rxDataID'])
            ->update($data);

            /*reset approval*/
            $patient_data['for_approval'] = null;
            $patient_data['for_approval_date'] = null;
            DB::table('patients')
            ->where('id', $request['patientID'])
            ->update($patient_data);
            /*reset approval*/

            /*********log entry*********/
            $log_data = array(
                'message'=>'RX updated'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/

            $response = array(
                'success' => true,
                'message' => 'RX updated',
                'class' => 'alert alert-success'
            );
            Session::flash('rx_success','RX updated');

        }else{

            $data['created_by'] = Session::get('username');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('patients_rx')->insert($data);

            /*********log entry*********/
            $log_data = array(
                'message'=>'RX added'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/
            
            $response = array(
                'success' => true,
                'message' => 'RX uploaded',
                'class' => 'alert alert-success'
            );
            Session::flash('rx_success','RX uploaded');
        }

        return $response;
    }


    public function deleteRxMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('patients_rx')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Records removed'
        );

        Session::flash('rx_success','Records removed');

        return $response;
    }


    public function deleteRxFileMethod($request){
        $request = $request->all();

        $data_id = $request['data_id'];
        $data_file = $request['data_file'];
        $data_field = $request['data_field'];


        $data = DB::table('patients_rx')
        ->select($data_field)
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $row = $data->first();
            $filename = $row->$data_field;
            File::delete('uploads/rx/'.$filename);

            DB::table('patients_rx')
            ->where('id', $data_id)
            ->update(array($data_field=>NULL));

            $response = array(
                'success' => true,
                'message' => 'File removed',
                'class' => 'alert alert-success'
            );
            Session::flash('rx_success','File removed');
        }else{
            $response = array(
                'error' => true,
                'message' => 'Invalid request',
                'class' => 'alert alert-success'
            );
            Session::flash('rx_error','Invalid request');
        }
        
        return $response;
        
    }

    /********************************End RX*********************************************/


    /********************************Start Recording*********************************************/

    public function getData_recording_method($patientID){

        $data = DB::table('patients_recording')
        ->select(
            'patients_recording.*'
        )
        ->where('patient_id', $patientID)
        ->orderBy('patients_recording.id', 'desc')
        ->paginate(25);

        return $data;
    }

    public function getData_recordingByID_method($result){

        $patientIDs = array();
        foreach($result as $row){
            $patientIDs[] = $row->id;
        }

        $data = DB::table('patients_recording')
        ->select(
            'patients_recording.call_date',
            'patients_recording.recording_file1',
        )
        ->whereIn('patient_id', $patientIDs)
        ->orderBy('patients_recording.id', 'desc')
        ->paginate(2);

        return $data;
    }

    public function storeRecordingMethod($request){
        $request = $request->all();

        if(!empty($request['recording_file1_exist'])){
            $filename1 = $request['recording_file1_exist'];
        }else{
            $filename1 = time().'_'.$request['recording_file1']->getClientOriginalName();
            $request['recording_file1']->move('uploads/recording', $filename1);
        }        

        $data = array(
            'patient_id' => $request['patientID'],
            'call_date' => $request['call_date'],
            'recording_file1' => $filename1,
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['recordingDataID'])){

            DB::table('patients_recording')
            ->where('id', $request['recordingDataID'])
            ->update($data);

            /*reset approval*/
            $patient_data['for_approval'] = NULL;
            $patient_data['for_approval_date'] = NULL;
            DB::table('patients')
            ->where('id', $request['patientID'])
            ->update($patient_data);
            /*reset approval*/

            /*********log entry*********/
            $log_data = array(
                'message'=>'Recording updated'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/

            $response = array(
                'success' => true,
                'message' => 'Recording updated',
                'class' => 'alert alert-success'
            );
            Session::flash('recording_success','Recording updated');

        }else{

            $data['created_by'] = Session::get('username');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('patients_recording')->insert($data);

            /*********log entry*********/
            $log_data = array(
                'message'=>'Recording added'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/
            
            $response = array(
                'success' => true,
                'message' => 'Recording uploaded',
                'class' => 'alert alert-success'
            );
            Session::flash('recording_success','Recording uploaded');
        }

        return $response;
    }


    public function deleteRecordingMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('patients_recording')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Records removed'
        );

        Session::flash('recording_success','Records removed');

        return $response;
    }


    public function deleteRecordingFileMethod($request){
        $request = $request->all();

        $data_id = $request['data_id'];
        $data_file = $request['data_file'];
        $data_field = $request['data_field'];


        $data = DB::table('patients_recording')
        ->select($data_field)
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $row = $data->first();
            $filename = $row->$data_field;
            File::delete('uploads/recording/'.$filename);

            DB::table('patients_recording')
            ->where('id', $data_id)
            ->update(array($data_field=>NULL));

            $response = array(
                'success' => true,
                'message' => 'File removed',
                'class' => 'alert alert-success'
            );
            Session::flash('recording_success','File removed');
        }else{
            $response = array(
                'error' => true,
                'message' => 'Invalid request',
                'class' => 'alert alert-success'
            );
            Session::flash('recording_error','Invalid request');
        }
        
        return $response;
        
    }

    /********************************End Recording*********************************************/



    /********************************Start POP*********************************************/

    public function getData_pop_method($patientID){

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*'
        )
        ->where('patient_id', $patientID)
        ->orderBy('patients_pop.id', 'desc')
        ->paginate(25);

        return $data;
    }

    // public function getData_popByID_method($result){

    //     $patientIDs = array();
    //     foreach($result as $row){
    //         $patientIDs[] = $row->id;
    //     }

    //     $data = DB::table('patients_pop')
    //     ->select(
    //         'patients_pop.patient_id',
    //         'patients_pop.pop_date',
    //         'patients_pop.pop_file1',
    //     )
    //     ->whereIn('patient_id', $patientIDs)
    //     ->orderBy('patients_pop.id', 'desc')
    //     ->get(2);

    //     return $data;
    // }

    public function getData_popByID_method($result){

        $patientIDs = array();
        foreach($result as $row){
            $patientIDs[] = $row->id;
        }

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.patient_id',
            'patients_pop.pop_date',
            'patients_pop_files.pop_file1',
        )
        ->join('patients_pop_files','patients_pop.id', '=','patients_pop_files.pop_id')
        ->whereIn('patients_pop.patient_id', $patientIDs)
        ->orderBy('patients_pop.id', 'desc')
        ->get(2);

        return $data;
    }

    public function storePOPMethod($request){
        $request = $request->all();

        if(!empty($request['pop_file1_exist'])){
            $filename1 = $request['pop_file1_exist'];
        }else{
            $filename1 = time().'_'.$request['pop_file1']->getClientOriginalName();
            $request['pop_file1']->move('uploads/pop', $filename1);
        }
        
        $data = array(
            'patient_id' => $request['patientID'],
            'qty' => $request['qty'],
            'pop_date' => $request['pop_date'],
            'pop_file1' => $filename1,
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['POPDataID'])){
            DB::table('patients_pop')
            ->where('id', $request['POPDataID'])
            ->update($data);

            $response = array(
                'success' => true,
                'message' => 'POP updated',
                'class' => 'alert alert-success'
            );
            Session::flash('pop_success','POP updated');
        }else{
            $data['created_by'] = Session::get('username');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('patients_pop')->insert($data);
            
            $response = array(
                'success' => true,
                'message' => 'POP uploaded',
                'class' => 'alert alert-success'
            );
            Session::flash('pop_success','POP uploaded');
        }

        return $response;
    }


    public function deletePOPMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('patients_pop')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Records removed'
        );

        Session::flash('pop_success','Records removed');

        return $response;
    }


    public function deletePOPFileMethod($request){
        $request = $request->all();

        $data_id = $request['data_id'];
        $data_file = $request['data_file'];
        $data_field = $request['data_field'];


        $data = DB::table('patients_pop')
        ->select($data_field)
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $row = $data->first();
            $filename = $row->$data_field;
            File::delete('uploads/pop/'.$filename);

            DB::table('patients_pop')
            ->where('id', $data_id)
            ->update(array($data_field=>NULL));

            $response = array(
                'success' => true,
                'message' => 'File removed',
                'class' => 'alert alert-success'
            );
            Session::flash('pop_success','File removed');
        }else{
            $response = array(
                'error' => true,
                'message' => 'Invalid request',
                'class' => 'alert alert-success'
            );
            Session::flash('pop_error','Invalid request');
        }
        
        return $response;
        
    }

    /********************************End Recording*********************************************/


    public function patientSbmtForApprMethod($request){
        $request = $request->all();

        $data = array(
            'for_approval' => 'sent',
            'for_approval_date' => date('Y-m-d H:i:s'),
            'approval_status' => 'no',
            'approval_status_date' => NULL,
            'reject_status' => 'no',
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('patients')
        ->where('id', $request['patient_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Approval needed - Patient info submitted'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/
        
        /*********Send email notifications*********/
        $email_query = DB::table('admins')
        ->select('email')
        ->where('role', '=', 'manager')        
        ->get();

        $toCC_ids = array();
        foreach($email_query as $email_row){
            $toCC_ids = $email_row->email;
        }

        $mail_data = array(
            'to' =>'karjavkarpravin@gmail.com',
            'toCC' => $toCC_ids,
            'subject' => 'For Manager - Need Patient Approval',
            'template' => 'need_patient_approval',
            'body' => array(
                'patientID'=>$request['patient_id'],
                'patientName'=>$request['patient_name']
            )
        );

        $sendemailModel = new Sendemail();
        //$mail_status = $sendemailModel->sendmail_method($mail_data);
        /*********End Send email notifications*********/

        $response = array(
            'success' => true,
            'message' => 'Submitted for manager approval',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Submitted for manager approval');

        return $response;
    }

    public function createTaskMethod($data){
        DB::table('tasks')->insert($data);
    }

    public function patientApprMethod($request){
        $request = $request->all();

        $data = array(
            'approval_status' => 'yes',
            'approval_status_date' => date('Y-m-d H:i:s'),
            'reject_status' => 'no',
            'reject_reason' => NULL,
            'non_enrolment_reason' => NULL,
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(empty($request['enrolment_date'])){
           $data['enrolment_date'] = date('Y-m-d H:i:s');
        }

        // if($request['taskcount']==0){
        //     $data['enrolment_date'] = date('Y-m-d H:i:s');
        // }

        DB::table('patients')
        ->where('id', $request['patient_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Patient approved by manager'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        /****************Create Tasks*******************/
        // if( $request['taskcount']==0 ){

        //     $task_data = array(
        //         'patient_id' => $request['patient_id'],
        //         'created_at' => date('Y-m-d H:i:s'),
        //         'updated_at' => date('Y-m-d H:i:s'),
        //         'created_by' => Session::get('username'),
        //         'updated_by' => Session::get('username')
        //     );

        //     $today = date('Y-m-d');
        //     $task_data['task_date'] = date('Y-m-d', strtotime('+35 days', strtotime($today)));
        //     $task_data['call_type'] = 'Task';
        //     $this->createTaskMethod($task_data);

        //     $task_data['task_date'] = date('Y-m-d', strtotime('+45 days', strtotime($today)));
        //     $task_data['call_type'] = 'Task';
        //     $this->createTaskMethod($task_data);

        //     $task_data['task_date'] = date('Y-m-d', strtotime('+100 days', strtotime($today)));
        //     $task_data['call_type'] = 'Feedback';
        //     $this->createTaskMethod($task_data);


        // }
        /****************Create Tasks*******************/


        /*********Send email notifications*********/
        $email_query = DB::table('admins')
        ->select('email')
        ->where('role', '=', 'executive')        
        ->get();

        $toCC_ids = array();
        foreach($email_query as $email_row){
            $toCC_ids = $email_row->email;
        }

        $mail_data = array(
            'to' =>'karjavkarpravin@gmail.com',
            'toCC' => $toCC_ids,
            'subject' => 'For Executive - Patient '.$request['patient_name'].' approved',
            'template' => 'patient_approved',
            'body' => array(
                'patientID'=>$request['patient_id'],
                'patientName'=>$request['patient_name']
            )
        );

        $sendemailModel = new Sendemail();
        //$mail_status = $sendemailModel->sendmail_method($mail_data);
        /*********End Send email notifications*********/


        $response = array(
            'success' => true,
            'message' => 'Patient approved',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Patient approved');

        return $response;
    }


    public function rejectPatientMethod($request){
        $request = $request->all();

        $data = array(
            'for_approval' => NULL,
            'approval_status' => 'no',
            'reject_status' => 'yes',
            'reject_reason' => $request['reject_reason'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('patients')
        ->where('id', $request['patient_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Patient rejected by manager'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        /*********Send email notifications*********/
        $email_query = DB::table('admins')
        ->select('email')
        ->where('role', '=', 'executive')        
        ->get();

        $toCC_ids = array();
        foreach($email_query as $email_row){
            $toCC_ids = $email_row->email;
        }

        $mail_data = array(
            'to' =>'karjavkarpravin@gmail.com',
            'toCC' => $toCC_ids,
            'subject' => 'For Executive - Patient '.$request['patient_name'].' rejected',
            'template' => 'patient_rejected',
            'body' => array(
                'patientID'=>$request['patient_id'],
                'patientName'=>$request['patient_name']
            )
        );

        $sendemailModel = new Sendemail();
        //$mail_status = $sendemailModel->sendmail_method($mail_data);
        /*********End Send email notifications*********/


        $response = array(
            'success' => true,
            'message' => 'Patient has been rejected',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Patient has been rejected');

        return $response;
    }

    public function dropoutRequestMethod($request){
        $request = $request->all();

        $data = array(
            'dropout_approval' => 'waiting',
            'dropout_reason_id' => $request['dropout_reason'],
            'dropout_remark' => $request['dropout_remark'],
            'dropout_date' => date('Y-m-d H:i:s'),
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('patients')
        ->where('id', $request['patient_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Patient dropout request'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        /*********Send email notifications*********/
        $email_query = DB::table('admins')
        ->select('email')
        ->where('role', '=', 'manager')        
        ->get();

        $toCC_ids = array();
        foreach($email_query as $email_row){
            $toCC_ids = $email_row->email;
        }

        $mail_data = array(
            'to' =>'karjavkarpravin@gmail.com',
            'toCC' => $toCC_ids,
            'subject' => 'For Manager - Patient '.$request['patient_name'].' dropout request',
            'template' => 'patient_rejected',
            'body' => array(
                'patientID'=>$request['patient_id'],
                'patientName'=>$request['patient_name']
            )
        );

        $sendemailModel = new Sendemail();
        //$mail_status = $sendemailModel->sendmail_method($mail_data);
        /*********End Send email notifications*********/


        $response = array(
            'success' => true,
            'message' => 'Patient dropout request sent',
            'class' => 'alert alert-success'
        );
        Session::flash('dropout_success','Patient dropout request sent');

        return $response;
    }

    public function dropoutMethod($request){
        $request = $request->all();

        $data = array(
            'dropout_approval' => $request['dropout_approval'],
            'dropout_reject_remark' => $request['dropout_reject_remark'],            
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if($request['dropout_approval']=='approved'){
            $data['dropout_status'] = 'yes';
        }else if($request['dropout_approval']=='rejected'){
            $data['dropout_status'] = 'no';
        }

        DB::table('patients')
        ->where('id', $request['patient_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Patient has been dropout'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/

        $response = array(
            'success' => true,
            'message' => 'Patient has been dropout',
            'class' => 'alert alert-success'
        );
        Session::flash('dropout_success','Patient has been dropout');

        return $response;
    }

    public function getData_activePatients_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->join('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->join('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.uid', '!=' , NULL)
        ->where('patients.dropout_status', '=' , 'no')
        ->orderBy('patients.id', 'desc')
        ->paginate(50);

        $i = 0;
        foreach($data as $row){            

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_viaLinkPatients_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->leftJoin('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.registered_by', 'Link')
        ->orderBy('patients.id', 'desc')
        ->paginate(10);

        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_enrolledPatients_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->join('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->join('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.uid', '!=' ,NULL)
        ->orderBy('patients.id', 'desc')
        ->paginate(50);

        $i = 0;
        foreach($data as $row){            

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_registeredPatients_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->join('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->join('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.uid', NULL)
        ->orderBy('patients.id', 'desc')
        ->paginate(50);

        $i = 0;
        foreach($data as $row){            

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_dropoutPatients_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->leftJoin('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.dropout_status', '=' , 'yes')
        ->orderBy('patients.id', 'desc')
        ->paginate(50);

        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_waitingApprovalsPatients_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->join('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->join('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'no')
        ->orderBy('patients.id', 'desc')
        ->paginate(50);

        $i = 0;
        foreach($data as $row){            

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_dropoutRequests_method(){

        $data = DB::table('patients')
        ->select(
            'patients.*',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('cities', 'cities.id', '=', 'patients.comm_city_id')
        ->leftJoin('states', 'states.id', '=', 'patients.comm_state_id')
        ->where('patients.dropout_approval', '=', 'waiting')
        ->orderBy('patients.id', 'desc')
        ->paginate(50);

        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function filterMethod($request){
        // $request = $request->all();

        // $query = DB::table('patients')
        // ->select(
        //     'patients.*',
        //     'cities.name as city',
        //     'states.name as state'
        // )
        // ->leftJoin('cities', 'cities.id', '=', 'patients.comm_city_id')
        // ->leftJoin('states', 'states.id', '=', 'patients.comm_state_id')
        // ->orderBy('patients.id','desc');

        // if(!empty($request['filter_uid'])){
        //     $query->where('patients.uid','=', $request['filter_uid']);
        // }
        // if(!empty($request['filter_startDate'])){
        //     $query->where('patients.created_at','>=', $request['filter_startDate'].' 00:00:00');
        // }
        // if(!empty($request['filter_endDate'])){
        //     $query->where('patients.created_at','<=', $request['filter_endDate'].' 23:59:59');
        // }
        // // if(!empty($request['filter_fname'])){
        // //     $query->where('patients.fname','like', '%'.$request['filter_fname'].'%');
        // // }
        // // if(!empty($request['filter_mobile'])){        
        // //     $query->where('patients.mobile_no','like', '%'.$request['filter_mobile'].'%');
        // // }
        // if(!empty($request['filter_fulfillment'])){
        //     if($request['filter_fulfillment']=='Enrolled'){
        //         $query->where('patients.uid', '!=' , NULL);
        //     }
        //     if($request['filter_fulfillment']=='Registered'){
        //         $query->where('patients.uid', '=' , NULL);
        //     }
        //     if($request['filter_fulfillment']=='WaitingApproval'){
        //         $query->where('patients.for_approval', 'sent');
        //         $query->where('patients.approval_status', 'no');
        //     }
        //     if($request['filter_fulfillment']=='Dropout'){
        //         $query->where('patients.dropout_status', 'yes');
        //     }
        // }

        // $result = $query->get();

        // $i = 0;
        // foreach($result as $row){

        //     if($row->fname!=NULL){
        //         $result[$i]->fname = Crypt::decryptString($row->fname);
        //     }
        //     if($row->mname!=NULL){
        //         $result[$i]->mname = Crypt::decryptString($row->mname);
        //     }
        //     if($row->lname!=NULL){
        //         $result[$i]->lname = Crypt::decryptString($row->lname);
        //     }
        //     if($row->mobile_no!=NULL){
        //         $result[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
        //     }
        //     if($row->mobile_alt_no!=NULL){
        //         $result[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
        //     }
        //     if($row->email!=NULL){
        //         $result[$i]->email = Crypt::decryptString($row->email);
        //     }

        //     $i++;
        // }
        // $data =  collect($result);
        
        // $filter_data = array();
        // $i = 0;
        // foreach($data as $row){

        //     if(!empty($request['filter_fname'])){
        //         if(str_contains(strtolower($row->fname), strtolower($request['filter_fname']))){
        //             $filter_data[] = $row;
        //         }
        //     }else if(!empty($request['filter_mobile'])){
        //         if(str_contains($row->mobile_no, $request['filter_mobile'])){
        //             $filter_data[] = $row;
        //         }
        //     }else{
        //         $filter_data[] = $row;
        //     }
        //     $i++;
        // }

        // $filter_data =  collect($filter_data);

        $request = $request->all();

        $batchSize = 5000;
        $page = 0;
        $all_results = [];

        do {
            // Base query with non-encrypted filters
            $query = DB::table('patients')
                ->select(
                    'patients.*',
                    'cities.name as city',
                    'states.name as state'
                )
                ->leftJoin('cities', 'cities.id', '=', 'patients.comm_city_id')
                ->leftJoin('states', 'states.id', '=', 'patients.comm_state_id')
                ->orderBy('patients.id', 'desc');

            if (!empty($request['filter_uid'])) {
                $query->where('patients.uid', '=', $request['filter_uid']);
            }
            if (!empty($request['filter_startDate'])) {
                $query->where('patients.created_at', '>=', $request['filter_startDate'] . ' 00:00:00');
            }
            if (!empty($request['filter_endDate'])) {
                $query->where('patients.created_at', '<=', $request['filter_endDate'] . ' 23:59:59');
            }
            if (!empty($request['filter_fulfillment'])) {
                if ($request['filter_fulfillment'] == 'Enrolled') {
                    $query->whereNotNull('patients.uid');
                }
                if ($request['filter_fulfillment'] == 'Registered') {
                    $query->whereNull('patients.uid');
                }
                if ($request['filter_fulfillment'] == 'WaitingApproval') {
                    $query->where('patients.for_approval', 'sent')
                          ->where('patients.approval_status', 'no');
                }
                if ($request['filter_fulfillment'] == 'Dropout') {
                    $query->where('patients.dropout_status', 'yes');
                }
            }

            // Limit and offset for batching
            $results = $query
                ->offset($page * $batchSize)
                ->limit($batchSize)
                ->get();

            // Decrypt fields
            foreach ($results as $row) {
                try {
                    if ($row->fname != null) {
                        $row->fname = Crypt::decryptString($row->fname);
                    }
                    if ($row->mname != null) {
                        $row->mname = Crypt::decryptString($row->mname);
                    }
                    if ($row->lname != null) {
                        $row->lname = Crypt::decryptString($row->lname);
                    }
                    if ($row->mobile_no != null) {
                        $row->mobile_no = Crypt::decryptString($row->mobile_no);
                    }
                    if ($row->mobile_alt_no != null) {
                        $row->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
                    }
                    if ($row->email != null) {
                        $row->email = Crypt::decryptString($row->email);
                    }
                } catch (\Exception $e) {
                    // skip rows with invalid encryption
                    continue;
                }
            }

            // Filter decrypted fields if needed
            foreach ($results as $row) {
                $addRow = false;

                if (!empty($request['filter_fname'])) {
                    if (str_contains(strtolower($row->fname ?? ''), strtolower($request['filter_fname']))) {
                        $addRow = true;
                    }
                } elseif (!empty($request['filter_mobile'])) {
                    if (str_contains($row->mobile_no ?? '', $request['filter_mobile'])) {
                        $addRow = true;
                    }
                } else {
                    $addRow = true;
                }

                if ($addRow) {
                    $all_results[] = $row;
                }
            }

            $page++;

        } while (count($results) > 0);

        $filter_data = collect($all_results);

        $patients_rx = $this->getData_rxByID_method($filter_data);
        $patients_pop = $this->getData_popByID_method($filter_data);
        $orders = $this->getData_ordersByID_method($filter_data);

        $html = '<tr>
            <th class="col-sm-1">#UID</th>
            <th class="col-sm-2">USER DETAILS</th>
            <th class="col-sm-1">LOCATION</th>
            <th class="col-sm-2 center">RX</th>
            <th class="col-sm-1 center">POP</th>
            <th class="col-sm-1 center">ORDERS</th>
            <th class="col-sm-1 center">STATUS</th>
            <th>REG DATE</th>
            <th class="center">ACTION</th>
        </tr>';

        if($filter_data->count() > 0){

            foreach($filter_data as $row){
                $html .= '<tr class="ajaxRow">

                    <td>'.$row->uid.'</td>
                    <td>
                        <strong style="text-decoration: underline;">'.$row->fname.' '.$row->mname.' '.$row->lname.'</strong><br>
                        <strong>Enrolment Date</strong> : ';

                        if(!empty($row->enrolment_date)){
                $html .= date('d-m-Y', strtotime($row->enrolment_date));
                        }


                $html .= '<br><br>
                        <strong>Guardian Name</strong>: '.$row->guardian_name.'<br>
                        <strong>DOB</strong>: '.$row->dob.' |';

                        $from = new DateTime($row->dob);
                        $to   = new DateTime('today');
                        $age = $from->diff($to)->y;                        

                $html .= '<strong>Age</strong>: '.$age.'<br>
                        <strong>Gender</strong>: '.$row->gender.'<br>
                        <strong>Communication</strong>:<br>
                        '.$row->comm_address.' <br> '.$row->city.' <br> '.$row->state.' '.$row->comm_pincode.'<br>

                        <strong>Mobile</strong> : '.$row->mobile_no.' <br>
                        <strong>Alt Mobile</strong> :  '.$row->mobile_alt_no.' <br>
                        <strong>Email</strong> : '.$row->email.'

                    </td>
                    <td>'.$row->city.' <br> '.$row->state.'</td>';

                $html .= '<td>
                        <div class="rx_details">';

                            if(!empty($patients_rx) && count($patients_rx) > 0){
                                $i=1;
                                foreach($patients_rx as $patient_rx){
                                    if($patient_rx->patient_id==$row->id){
                                        if($i==1){ $html .= '<div class="sub_head">Showing Last 2</div>'; }

                                        $html .= '<div class="box">
                                            <span>'.date('d-M-Y', strtotime($patient_rx->updated_at)).'</span> /
                                            <span><a href="uploads/rx/'.$patient_rx->rx_file1.'" target="_blank">View</a></span>
                                        </div>';

                                        $i++;
                                    }
                                }
                                if($i==1){ $html .= '-'; }
                            }else{
                $html .=        '-';
                            }
                            
                $html .= '</div>
                        </div>
                    </td>
                    <td>
                        <div class="pop_details">';
                            
                            if(count($patients_pop) > 0){
                                $i=1;
                                foreach($patients_pop as $patient_pop){
                                    if($patient_pop->patient_id==$row->id){
                                        if($i==1){ $html .= '<div class="sub_head">Showing Last 2</div>'; }

                                        $html .= '<div class="box">
                                            <span>'.date('d-M-Y', strtotime($patient_pop->pop_date)).'</span> /
                                            <span><a href="uploads/pop/'.$patient_pop->pop_file1.'" target="_blank">View</a></span>
                                        </div>';

                                        $i++;
                                    }
                                }
                                if($i==1){ $html .= '-'; }
                            }else{
                $html .=        '-';
                            }

                $html .= ' </div>
                        </div>
                    </td>
                    <td>
                        <div class="order_details">';
                            
                            if(count($orders) > 0){
                                $i=1;
                                foreach($orders as $order){
                                    if($order->patient_id==$row->id){
                                        if($i==1){ $html .= '<div class="sub_head">Showing Last 2</div>'; }

                                        $html .= '<div class="box">
                                            <span>'.date('d-M-Y', strtotime($order->created_at)).'</span> /
                                            <span><a href="gdppa/orders/view/'.$order->id.'" target="_blank">View</a></span>
                                        </div>';

                                        $i++;
                                    }
                                }
                                if($i==1){ $html .= '-'; }
                            }else{
                $html .=        '-';
                            }
                            
                $html .= ' </div>
                        </div>
                    </td>';

                $html .= ' <td class="center">';

                if(!empty($row->enrolment_date)){
                    $to_date = time();
                    $from_date = strtotime($row->enrolment_date);
                    $day_diff = $to_date - $from_date;
                    $completed_days = floor($day_diff/(60*60*24));
                }else{
                    $completed_days = 0;
                }

                        
                        if($row->dropout_status=='yes'){
                $html .= ' <span class="inactive">Dropout</span>';
                        }else if($row->dropout_approval=='waiting'){
                $html .= ' <a href="'.url('gdppa/patients/editDropoutRequest/'.$row->id).'"><span class="inactive">Dropout <br>Request</span></a>';
                        }else if($row->reject_status=='yes'){
                $html .= ' <span class="inactive">Rejected</span> <br><br><span>'.$row->reject_reason.'</span>';
                        }else if($row->for_approval=='sent' && $row->approval_status=='yes' ){ 
                $html .= ' <span class="active">Active</span>';
                        }else if($row->for_approval=='sent' && $row->approval_status=='no' ){
                $html .= ' <span class="pending">Waiting <br>for approval</span>';
                        }else if($row->for_approval==NULL && $row->approval_status=='no' ){
                $html .= ' <span class="pending">Registered</span>';
                        }else if($row->for_approval==NULL && $row->approval_status=='yes' ){
                $html .= ' <span class="pending">Edited</span>';
                        }

                $html .= ' </td>';

                $html .= ' <td>
                        Created by<br>
                        '.$row->created_by.'<br>
                        '.date('d-M-Y', strtotime($row->created_at)).'<br><br>

                        Updated by<br>
                        '.$row->updated_by.'<br>
                        '.date('d-M-Y', strtotime($row->updated_at)).'<br><br>
                    </td>';

                $html .= ' <td class="center">
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span><br>
                        <a href="'.url('gdppa/patients/view/'.$row->id).'" class="view_details">View</a><br>
                        <a href="'.url('gdppa/patients/edit/'.$row->id).'" class="edit_details">Edit</a>
                        <a href="'.url('gdppa/pop/patientDetails/'.$row->id).'" target="_blank" class="pop_details">POP</a>
                        <a href="'.url('gdppa/patients/offers/'.$row->id).'" target="_blank" class="followup_details">Offers</a>';
                        
                        if($row->approval_status=='yes' && !in_array(Session::get('userType'), array('superadmin','manager'))){
                            $html .= ' <a href="'.url('gdppa/appointments/book/'.$row->id).'" target="_blank" class="book_appointment">Book Appointment</a>';
                            $html .= ' ';
                        }
                        
                $html .= ' </td>
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="9" class="no_records">No records found</td>
            </tr>';

        }

        $response = array(
            'success' => true,
            'message' => 'Records found',
            'html' => $html
        );

        return $response;
    }

    
}
