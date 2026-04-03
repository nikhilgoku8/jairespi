<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Adverse;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAdverse;

class AdverseController extends Controller
{

    public function index(){
        $adverseModel = new Adverse();
        $this->data['result'] = $adverseModel->getData_method();
        return view('admin/adverse/index', $this->data);
    }

    public function pending(){
        $adverseModel = new Adverse();
        $this->data['result'] = $adverseModel->getData_pending_method();
        return view('admin/adverse/index', $this->data);
    }

    public function approved(){
        $adverseModel = new Adverse();
        $this->data['result'] = $adverseModel->getData_approved_method();
        return view('admin/adverse/index', $this->data);
    }

    public function create(){
        return view('admin/adverse/create');
    }

    public function store(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'patient_name'=>'required',
            'summary'=>'required',
            'event_awareness_date'=>'required',
            'event_reporting_date'=>'required',
            'interaction_step'=>'required',
            'event_narrative'=>'required'
        );

        if(empty($request['pdf_file1_exist'])){
            $rules['pdf_file1'] = 'required|mimes:jpeg,png,jpg,pdf|max:1000';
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
            $adverseModel = new Adverse();
            $response = $adverseModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }

    }

    public function storeAcknowledgement(Request $request){

        $rules = array(
            'acknowledgement_id'=>'required',
            'acknowledgement_date'=>'required',
        );

        if(empty($request['acknowledgement_file_exist'])){
            $rules['acknowledgement_file'] = 'required|mimes:jpeg,png,jpg,pdf|max:1000';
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
            $adverseModel = new Adverse();
            $response = $adverseModel->storeAcknowledgementMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }

    }

    public function patientDetails($patientID){
        $adverseModel = new Adverse();
        $this->data['result'] = $adverseModel->getData_adverse_method($patientID);
        $this->data['patientID'] = $patientID;
        return view('admin/adverse/patientDetails', $this->data);
    }

    public function edit($dataID){
        $adverseModel = new Adverse();
        $this->data['result'] = $adverseModel->getData_byID_method($dataID);
        return view('admin/adverse/edit', $this->data);
    }

    public function view($dataID){
        $adverseModel = new Adverse();
        $this->data['result'] = $adverseModel->getData_byID_method($dataID);
        return view('admin/adverse/view', $this->data);
    }

    public function delete(Request $request){
        $adverseModel = new Adverse();
        $response = $adverseModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }

    public function deleteFile(Request $request){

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
            $adverseModel = new Adverse();
            $response = $adverseModel->deleteFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function fetchPatient(Request $request){

        $rules = array(
            'patient_uid'=>'required'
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
            $adverseModel = new Adverse();
            $response = $adverseModel->fetchPatientMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    
    public function approve(Request $request){

        $rules = array(
            'adverse_id'=>'required',
            'patient_id'=>'required',
            'patient_uid'=>'required',
            'patient_name'=>'required',
            'pdf_file1'=>'required'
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
            $adverseModel = new Adverse();
            $response = $adverseModel->approveMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }


    public function reject(Request $request){

        $rules = array(
            'adverse_id'=>'required',
            'patient_id'=>'required',
            'reject_reason'=>'required'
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
            $adverseModel = new Adverse();
            $response = $adverseModel->rejectMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function export(Request $request){
        return Excel::download(new ExportAdverse($request), 'adverse.xlsx');
    }


}
