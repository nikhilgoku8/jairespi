<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin\Psychologist;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAppointments;

class PsychologistController extends Controller
{

    public function index(){
        $psychologistModel = new Psychologist();
        $this->data['result'] = $psychologistModel->getData_method();
        return view('admin/psychologist/index', $this->data);
    }

    public function pending(){
        $psychologistModel = new Psychologist();
        $this->data['result'] = $psychologistModel->getData_pending_method();
        return view('admin/psychologist/index', $this->data);
    }

    public function completed(){
        $psychologistModel = new Psychologist();
        $this->data['result'] = $psychologistModel->getData_completed_method();
        return view('admin/psychologist/index', $this->data);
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
            'patient_concern'=>'required',
            'intervention'=>'required',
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
            $psychologistModel = new Psychologist();
            $response = $psychologistModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $psychologistModel = new Psychologist();
        $this->data['result'] = $psychologistModel->getData_ByID_method($dataID);
        return view('admin/psychologist/edit', $this->data);
    }


    public function deleteChartFile(Request $request){

        $rules = array(
            'data_id'=>'required',
            'data_file'=>'required',
            'data_field'=>'required'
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
            $psychologistModel = new Psychologist();
            $response = $psychologistModel->deleteChartFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function filter(Request $request){

        $psychologistModel = new Psychologist();
        $response = $psychologistModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportAppointments($request), 'psychologist_appointments.xlsx');
    }
}
