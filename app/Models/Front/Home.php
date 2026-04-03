<?php

namespace App\Models\Front;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

class Home extends Model
{
    use HasFactory;

    public function getData_timeSlots_method($appointment_date){


        $query = DB::table('time_slots')
        ->select(
            'time_slots.time_slot',
            'time_slots.title',
        )
        ->whereNotIn('time_slot', function($query2) use ($appointment_date){
            $query2->select('appointment_time')
            ->from('appointments')
            ->where('appointment_type', 'device_demo')
            ->where('appointment_date', $appointment_date);
        });

        if($appointment_date == date('Y-m-d')){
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

    public function register_process_Method($request){
        $request = $request->all();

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
            // 'device_demo_date' => $request['device_demo_date'],
            // 'device_demo_time' => $request['device_demo_time'],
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
            'class' => 'alert alert-success'
        );
        Session::flash('success','Record created');

        return $response;
    }



    
}
