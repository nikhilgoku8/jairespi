<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Appointments;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAppointments;

class AppointmentsController extends Controller
{

    public function getData_timeSlots(Request $request){
        $request = $request->all();
        $appointmentsModel = new Appointments();
        $timeslots = $appointmentsModel->getData_timeSlots_method($request);
        return $timeslots;
    }

    public function index(){
        $appointmentsModel = new Appointments();
        $this->data['result'] = $appointmentsModel->getData_method();
        return view('admin/appointments/index', $this->data);
    }

    public function book($patientID){
        $commonModel = new Common();
        $appointmentsModel = new Appointments();
        $this->data['result'] = $commonModel->getData_patient_basic($patientID);
        $this->data['appointment_types'] = $appointmentsModel->getData_patient_appointment_types($patientID);
        return view('admin/appointments/book', $this->data);
    }

    public function pending(){
        $appointmentsModel = new Appointments();
        $this->data['result'] = $appointmentsModel->getData_pending_method();
        return view('admin/appointments/index', $this->data);
    }

    public function completed(){
        $appointmentsModel = new Appointments();
        $this->data['result'] = $appointmentsModel->getData_completed_method();
        return view('admin/appointments/index', $this->data);
    }

    public function store(Request $request){

        $rules = array(
            'patientID'=>'required',
            'appointment_type'=>'required',
            'appointment_date'=>'required',
            'appointment_time'=>'required'
        );

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $appointmentsModel = new Appointments();
            $response = $appointmentsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $appointmentsModel = new Appointments();
        $this->data['result'] = $appointmentsModel->getData_ByID_method($dataID);
        $this->data['appointment_types'] = $appointmentsModel->getData_patient_appointment_types($this->data['result']->patient_id);
        return view('admin/appointments/edit', $this->data);
    }


    public function export(Request $request){
        return Excel::download(new ExportAppointments($request), 'appointments.xlsx');
    }

}
