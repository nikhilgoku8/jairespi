<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Sendemail;
use Illuminate\Support\Facades\Crypt;

class RuntestController extends Controller
{

    public function testmail(){
        $sendemailModel = new Sendemail();
        $mail_status = $sendemailModel->sendTestmail_method();
    }


    // public function patients_encrpt(){
        
    //     // $email = Crypt::encryptString('karjavkarpravin@gmail.com');
    //     // $decrypted = Crypt::decryptString($email);

    //     $data = DB::table('patients')
    //     ->select(
    //         'patients.*'
    //     )
    //     ->where('patients.id', '>', '16631')
    //     ->orderBy('patients.id', 'asc')
    //     ->get();

    //     // ->skip(8000)->take(2000)

    //     foreach($data as $row){

    //         $encrpt_data = array();

    //        if(!empty($row->fname) OR  $row->fname!=NULL){
    //             $encrpt_data['fname'] = Crypt::encryptString($row->fname);
    //        }
    //        if(!empty($row->mname) OR  $row->mname!=NULL){
    //             $encrpt_data['mname'] = Crypt::encryptString($row->mname);
    //        }
    //        if(!empty($row->lname) OR  $row->lname!=NULL){
    //             $encrpt_data['lname'] = Crypt::encryptString($row->lname);
    //        }
    //        if(!empty($row->mobile_no) OR  $row->mobile_no!=NULL){
    //             $encrpt_data['mobile_no'] = Crypt::encryptString($row->mobile_no);
    //        }
    //        if(!empty($row->mobile_alt_no) OR  $row->mobile_alt_no!=NULL){
    //             $encrpt_data['mobile_alt_no'] = Crypt::encryptString($row->mobile_alt_no);
    //        }
    //        if(!empty($row->email) OR  $row->email!=NULL){
    //             $encrpt_data['email'] = Crypt::encryptString($row->email);
    //        }

    //         DB::table('patients')
    //         ->where('id', $row->id)
    //         ->update($encrpt_data);

    //     }

    //     echo 'Done';
        
    // }


    // public function orders_encrpt(){

    //     $data = DB::table('orders')
    //     ->select(
    //         'orders.*'
    //     )
    //     ->orderBy('orders.id', 'asc')
    //     ->get();

    //     foreach($data as $row){

    //         $encrpt_data = array();

    //        if(!empty($row->patient_fname) OR  $row->patient_fname!=NULL){
    //             $encrpt_data['patient_fname'] = Crypt::encryptString($row->patient_fname);
    //        }
    //        if(!empty($row->patient_mobile_no) OR  $row->patient_mobile_no!=NULL){
    //             $encrpt_data['patient_mobile_no'] = Crypt::encryptString($row->patient_mobile_no);
    //        }
    //        if(!empty($row->patient_alt_mobile_no) OR  $row->patient_alt_mobile_no!=NULL){
    //             $encrpt_data['patient_alt_mobile_no'] = Crypt::encryptString($row->patient_alt_mobile_no);
    //        }

    //         DB::table('orders')
    //         ->where('id', $row->id)
    //         ->update($encrpt_data);

    //     }

    //     echo 'Done';
        
    // }


    // public function update_patient_locations(){

    //     $p_data = DB::table('patients')
    //     ->select(
    //         'patients.id',
    //         'patients.comm_address',
    //     )
    //     ->where('patients.id', '>', '16631')
    //     ->orderBy('patients.id', 'asc')
    //     ->get();

    //     // ->skip(8000)->take(2000)

    //     if($p_data->count() > 0){

    //         foreach($p_data as $p_row){

    //             $c_data = DB::table('cities')
    //             ->select(
    //                 'cities.id',
    //                 'cities.state_id',
    //             )
    //             ->where('cities.name', $p_row->comm_address)
    //             ->get()->first();


    //             if(!empty($c_data->id)){
    //                 $location_data = array(
    //                     'comm_state_id' => $c_data->state_id,
    //                     'comm_city_id' => $c_data->id,
    //                     'delivery_state_id' => $c_data->state_id,
    //                     'delivery_city_id' => $c_data->id,
    //                 );
    //                 DB::table('patients')
    //                 ->where('id', $p_row->id)
    //                 ->update($location_data);
    //             }                

    //         }

    //     }

    //     echo 'Done';
        
    // }


    // public function update_doctors_locations(){

    //     $p_data = DB::table('doctors')
    //     ->select(
    //         'doctors.id',
    //         'doctors.clinic_address',
    //     )
    //     ->where('doctors.id', '>', '0')
    //     ->orderBy('doctors.id', 'asc')
    //     ->get();

    //     if($p_data->count() > 0){

    //         foreach($p_data as $p_row){

    //             $c_data = DB::table('cities')
    //             ->select(
    //                 'cities.id',
    //                 'cities.state_id',
    //             )
    //             ->where('cities.name', $p_row->clinic_address)
    //             ->get()->first();


    //             if(!empty($c_data->id)){
    //                 $location_data = array(
    //                     'clinic_state_id' => $c_data->state_id,
    //                     'clinic_city_id' => $c_data->id,
    //                 );

    //                 DB::table('doctors')
    //                 ->where('id', $p_row->id)
    //                 ->update($location_data);
    //             }                

    //         }

    //     }

    //     echo 'Done';
        
    // }


    // public function update_patient_doctors(){

    //     $p_data = DB::table('patients')
    //     ->select(
    //         'patients.id',
    //         'patients.delete_doctor_name',
    //     )
    //     ->where('patients.id', '<', '16830')
    //     ->orderBy('patients.id', 'asc')
	// 	->skip(16000)->take(2000)
    //     ->get();

    //     if($p_data->count() > 0){

    //         foreach($p_data as $p_row){

    //             $c_data = DB::table('doctors')
    //             ->select(
    //                 'doctors.id',
    //             )
    //             ->where('doctors.fname', $p_row->delete_doctor_name)
    //             ->get()->first();


    //             if(!empty($c_data->id)){
    //                 $doctors_data = array(
    //                     'doctor_id' => $c_data->id,
    //                 );
    //                 DB::table('patients')
    //                 ->where('id', $p_row->id)
    //                 ->update($doctors_data);
    //             }                

    //         }

    //     }

    //     echo 'Done';
        
    // }


    // public function update_appointment_patients(){

    //     $a_data = DB::table('appointments')
    //     ->select(
    //         'appointments.id',
    //         'appointments.patient_uid',
    //     )
    //     ->skip(8000)->take(2000)
    //     ->orderBy('appointments.id', 'asc')
    //     ->get();
        

    //     if($a_data->count() > 0){

    //         foreach($a_data as $a_row){

    //             $c_data = DB::table('patients')
    //             ->select(
    //                 'patients.id',
    //             )
    //             ->where('patients.uid', $a_row->patient_uid)
    //             ->get()->first();


    //             if(!empty($c_data->id)){
    //                 $appointments_data = array(
    //                     'patient_id' => $c_data->id,
    //                 );
    //                 DB::table('appointments')
    //                 ->where('id', $a_row->id)
    //                 ->update($appointments_data);
    //             }                

    //         }

    //     }

    //     echo 'Done';
        
    // }


    // public function update_dropout_patients(){

    //     $a_data = DB::table('tmp_patients')
    //     ->select(
    //         'tmp_patients.id',
    //         'tmp_patients.uid',
    //         'tmp_patients.dropout_approval',
    //         'tmp_patients.dropout_status',
    //         'tmp_patients.dropout_reason_id',
    //         'tmp_patients.dropout_remark',
    //         'tmp_patients.dropout_date',
    //     )
    //     ->orderBy('tmp_patients.id', 'asc')
    //     ->skip(2000)->take(2000)
    //     ->get();

    //     if($a_data->count() > 0){

    //         foreach($a_data as $a_row){

    //             $c_data = DB::table('patients')
    //             ->select(
    //                 'patients.id',
    //             )
    //             ->where('patients.uid', $a_row->uid)
    //             ->get()->first();


    //             if(!empty($c_data->id)){
    //                 $dropout_data = array(
    //                     'dropout_approval' => $a_row->dropout_approval,
    //                     'dropout_status' => $a_row->dropout_status,
    //                     'dropout_reason_id' => $a_row->dropout_reason_id,
    //                     'dropout_remark' => $a_row->dropout_remark,
    //                     'dropout_date' => $a_row->dropout_date,
    //                 );
    //                 DB::table('patients')
    //                 ->where('id', $c_data->id)
    //                 ->update($dropout_data);
    //             }                

    //         }

    //     }

    //     echo 'Done';
        
    // }


}
