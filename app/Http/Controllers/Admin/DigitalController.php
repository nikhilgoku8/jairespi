<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Digital;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAppointments;

class DigitalController extends Controller
{

    public function index(){
        $digitalModel = new Digital();
        $this->data['result'] = $digitalModel->getData_method();
        return view('admin/digital/index', $this->data);
    }

    public function others(){
        $digitalModel = new Digital();
        $this->data['result'] = $digitalModel->getDataOthers_method();
        return view('admin/digital/index', $this->data);
    }

    public function pending(){
        $digitalModel = new digital();
        $this->data['result'] = $digitalModel->getData_pending_method();
        return view('admin/digital/index', $this->data);
    }

    public function completed(){
        $digitalModel = new Digital();
        $this->data['result'] = $digitalModel->getData_completed_method();
        return view('admin/digital/index', $this->data);
    }

    public function getData_ApmtTimeSlots(Request $request){
        $request = $request->all();
        $commonModel = new Common();
        $timeslots = $commonModel->getData_ApmtTimeSlots_method($request['apmt_type'], $request['apmt_date']);
        return $timeslots;
    }

    public function store(Request $request){

        $rules = array(
            'appointment_date'=>'required',
            'appointment_time'=>'required',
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
            $digitalModel = new digital();
            $response = $digitalModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function storeFeedback(Request $request){

        $rules = array(
            'demo_on_time'=>'required',
            'understood_technique'=>'required',
            'repeat_procedure'=>'required',
            'queries_answered'=>'required',
            'overall_satisfaction'=>'required',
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
            $digitalModel = new Digital();
            $response = $digitalModel->storeFeedbackMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $digitalModel = new digital();
        $this->data['result'] = $digitalModel->getData_ByID_method($dataID);
        return view('admin/digital/edit', $this->data);
    }

    public function feedback($dataID){
        $digitalModel = new Digital();
        $this->data['result'] = $digitalModel->getData_ByID_method($dataID);
        return view('admin/digital/feedback', $this->data);
    }

    public function filter(Request $request){

        $digitalModel = new digital();
        $response = $digitalModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportAppointments($request), 'devicedemo_appointments.xlsx');
    }

}
