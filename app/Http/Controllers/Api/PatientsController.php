<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Front\Home;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class PatientsController extends Controller
{
    
    public function getAppointmentSlots(Request $request){

        $request = $request->all();
        $homeModel = new Home();
        $timeslots = $homeModel->getData_timeSlots_method($request['appointment_date']);

        $response = array(
            'success' => true,
            'timeslots' => $timeslots,
        );

        return response()->json($response);

    }

    public function store(Request $request){
        

        $rules = array(
            'language'=>'required',
            'fname'=>'required',
            'lname'=>'required',
            'state'=>'required',
            'device_demo_date'=>'required',
            'device_demo_time'=>'required'
        );

        $messages = array();

        $rules['mobile_no'] = 'required|digits:10|unique:patients,mobile_no|regex:/^[1-9][0-9]*$/';
        $messages['mobile_no.unique'] = 'Mobile no already exist';

        if(!empty($request['prescription_file'])){
            $rules['prescription_file'] = 'mimes:jpeg,png,jpg,pdf|max:2048';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{
            
            if(!empty($request['prescription_file'])){
                $filename1 = time().'_'.$request['prescription_file']->getClientOriginalName();
                $request['prescription_file']->move('uploads/rx', $filename1);
            }else{
                $filename1 = NULL;
            }

            $data = array(
                'fname' => Crypt::encryptString($request['fname']),
                'lname' => Crypt::encryptString($request['lname']),
                'mobile_no' => Crypt::encryptString($request['mobile_no']),
                'preferred_language' => $request['language'],
                'comm_state_id' => $request['state'],
                'device_demo_date' => $request['device_demo_date'],
                'device_demo_time' => $request['device_demo_time'],
                'registered_by' => 'Link',
                'created_by' => 'Link',
                'created_at' => date('Y-m-d H:i:s')
            );

            $patient_id = DB::table('patients')->insertGetId($data);

            $rx_data = array(
                'patient_id' => $patient_id,
                'rx_file1' => $filename1,
                'created_by' => 'Link',
                'created_at' => date('Y-m-d H:i:s')
            );
            DB::table('patients_rx')->insert($rx_data);


            $response = array(
                'success' => true,
                'message' => 'Record created',
            );

            return response()->json($response);

        }        

    }

}
