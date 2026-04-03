<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Dietician;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAppointments;

class DieticianController extends Controller
{

    public function index(){
        $dieticianModel = new Dietician();
        $this->data['result'] = $dieticianModel->getData_method();
        return view('admin/dietician/index', $this->data);
    }

    public function pending(){
        $dieticianModel = new Dietician();
        $this->data['result'] = $dieticianModel->getData_pending_method();
        return view('admin/dietician/index', $this->data);
    }

    public function completed(){
        $dieticianModel = new Dietician();
        $this->data['result'] = $dieticianModel->getData_completed_method();
        return view('admin/dietician/index', $this->data);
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

        if(empty($request['chart_file1_exist'])){
            if(!empty($request['chart_file1'])){
                $rules['chart_file1'] = 'mimes:jpeg,png,jpg,pdf|max:1000';
            }
        }

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $dieticianModel = new Dietician();
            $response = $dieticianModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $dieticianModel = new Dietician();
        $this->data['result'] = $dieticianModel->getData_ByID_method($dataID);
        return view('admin/dietician/edit', $this->data);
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
            $dieticianModel = new Dietician();
            $response = $dieticianModel->deleteChartFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function filter(Request $request){

        $dieticianModel = new Dietician();
        $response = $dieticianModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportAppointments($request), 'dietician_appointments.xlsx');
    }

}
