<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Physio;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAppointments;

class PhysioController extends Controller
{

    public function index(){
        $physioModel = new Physio();
        $this->data['result'] = $physioModel->getData_method();
        return view('admin/physio/index', $this->data);
    }

    public function pending(){
        $physioModel = new Physio();
        $this->data['result'] = $physioModel->getData_pending_method();
        return view('admin/physio/index', $this->data);
    }

    public function completed(){
        $physioModel = new Physio();
        $this->data['result'] = $physioModel->getData_completed_method();
        return view('admin/physio/index', $this->data);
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
            $physioModel = new Physio();
            $response = $physioModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $physioModel = new Physio();
        $this->data['result'] = $physioModel->getData_ByID_method($dataID);
        return view('admin/physio/edit', $this->data);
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
            $physioModel = new Physio();
            $response = $physioModel->deleteChartFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function filter(Request $request){

        $physioModel = new Physio();
        $response = $physioModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportAppointments($request), 'physio_appointments.xlsx');
    }

}
