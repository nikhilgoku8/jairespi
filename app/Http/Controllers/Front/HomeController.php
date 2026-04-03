<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Front\Home;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{

    public function getData_timeSlots(Request $request){
        $request = $request->all();
        $homeModel = new Home();
        $timeslots = $homeModel->getData_timeSlots_method($request['appointment_date']);
        return $timeslots;
    }

    public function index(){
        return redirect('https://jairespi.com/');
        // return view('front/home');
    }

    public function register_process(Request $request){

        $rules = array(
            'language'=>'required',
            'fname'=>'required|alpha',
            'lname'=>'required|alpha',
            'mobile_no'=>'required|digits:10|unique:patients,mobile_no|regex:/^[1-9][0-9]*$/',
            // 'device_demo_date'=>'required|date',
            // 'device_demo_time'=>'required',
            'i_agree'=>'required',
            'prescription_file'=>'required|mimes:jpeg,png,jpg,pdf|max:2048'
        );

        $messages = array(
            'fname.required' => 'First Name is required',
            'lname.required' => 'Last Name is required',
            'mobile_no.unique' => 'Mobile no already exist'
        );


        $validator = Validator::make($request->all(), $rules, $messages);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{
            $homeModel = new Home();
            $response = $homeModel->register_process_Method($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function thankyou(){
        return view('front/thankyou');
    }

    public function logout(Request $request){
        $request->session()->flush();
        return redirect('admin/login');
    }


}
