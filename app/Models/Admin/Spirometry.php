<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;
use DateTime;

class Spirometry extends Model
{
    use HasFactory;

    public function getData_method(){

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'doctors.fname as doctor_name'
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('patients.dropout_status', 'no')
        ->where('appointments.appointment_type', 'spirometry')
        ->where('appointments.appointment_date', '>=', date('Y-m-d'))
        ->orderBy('appointments.appointment_date', 'asc')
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

    // public function getData_pending_method(){

    //     $data = DB::table('tasks')
    //     ->select(
    //         'tasks.*',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname'
    //     )
    //     ->join('patients', 'patients.id', '=', 'tasks.patient_id')
    //     ->where('tasks.task_date', '<=' , date('Y-m-d'))
    //     ->where('tasks.status', 'pending' )
    //     ->orderBy('tasks.id', 'desc')
    //     ->paginate(25);

    //     return $data;
    // }

    // public function getData_completed_method(){

    //     $data = DB::table('tasks')
    //     ->select(
    //         'tasks.*',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname'
    //     )
    //     ->join('patients', 'patients.id', '=', 'tasks.patient_id')
    //     ->where('tasks.status', 'completed' )
    //     ->orderBy('tasks.id', 'desc')
    //     ->paginate(25);

    //     return $data;
    // }


    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){

            DB::table('appointments')
            ->where('id', $request['dataID'])
            ->update($data);


            $response = array(
                'success' => true,
                'message' => 'Details Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Details Updated');

        }

        return $response;
    }


    public function getData_ByID_method($dataID){

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('appointments.id', $dataID)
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

    
}
