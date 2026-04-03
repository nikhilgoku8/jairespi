<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Pop;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportPop;

class PopController extends Controller
{

    public function index(){
        $popModel = new Pop();
        $this->data['result'] = $popModel->getData_method();
        return view('admin/pop/index', $this->data);
    }

    public function all(){
        $popModel = new Pop();
        $this->data['result'] = $popModel->getData_all_method();
        return view('admin/pop/index', $this->data);
    }

    public function pending(){
        $popModel = new Pop();
        $this->data['result'] = $popModel->getData_pending_method();
        return view('admin/pop/index', $this->data);
    }

    public function approved(){
        $popModel = new Pop();
        $this->data['result'] = $popModel->getData_approved_method();
        return view('admin/pop/index', $this->data);
    }

    public function pop_one(){
        $popModel = new Pop();
        $this->data['result'] = $popModel->getData_pop_one_method();
        return view('admin/pop/index', $this->data);
    }

    public function pop_two(){
        $popModel = new Pop();
        $this->data['result'] = $popModel->getData_pop_two_method();
        return view('admin/pop/index', $this->data);
    }

    public function create($patient_id=0){
        $popModel = new pop();
        $this->data['result'] = $popModel->getData_patient_method($patient_id);
        $this->data['result_rx'] = $popModel->getData_rxByIDs_method($patient_id);
        $this->data['result_schemes'] = $popModel->getData_schemes_method();
        return view('admin/pop/create', $this->data);
    }

    public function view($dataID){
        $popModel = new pop();
        $this->data['result'] = $popModel->getData_byID_method($dataID);
        $this->data['result_product_qty_status'] = $popModel->getData_productQty_method($this->data['result']->offer_id);
        $this->data['result_rx'] = $popModel->getData_rxByIDs_method($this->data['result']->patient_id);
        $this->data['result_pop_files'] = $popModel->getData_popFiles_method($dataID,  $this->data['result']->patient_id);
        $this->data['result_schemes'] = $popModel->getData_schemes_method();
        $this->data['pop_products'] = $popModel->getData_popProducts_method($dataID);
        return view('admin/pop/view', $this->data);
    }

    public function edit($dataID){
        $popModel = new pop();
        $this->data['result'] = $popModel->getData_byID_method($dataID);
        $this->data['result_rx'] = $popModel->getData_rxByIDs_method($this->data['result']->patient_id);
        $this->data['result_pop_files'] = $popModel->getData_popFiles_method($dataID,  $this->data['result']->patient_id);
        $this->data['result_schemes'] = $popModel->getData_schemes_method();
        $this->data['pop_products'] = $popModel->getData_popProducts_method($dataID);
        return view('admin/pop/edit', $this->data);
    }

    public function getData_productsByRx(Request $request){
        $rx_id = $request['rx_id'];
        $popModel = new pop();  
        $rx_products = $popModel->getData_productsByRx_method($rx_id);
        
        // echo $rx_products;
        // echo count($rx_products);
        // var_dump($rx_products);

        if ( count($rx_products) ) {
            return response()->json($rx_products);

        } else {
            return response()->json([
                'error' => true,
                'error_type' => 'invalid_Rx',
                'message' => 'Invalid Rx',
                    'class' => 'alert alert-danger',
                'errors' => ['Rx'=>'Invalid Rx'],
            ], 422);

        }
    }

    public function store(Request $request){

        $rules = array(
            'patient_id'=>'required',
            // 'rx_id'=>'required',
            'rx_product_id_1'=>'required',
            'rx_qty_1'=>'required',
            'pop_date'=>'required'
        );

        if(empty($request['pop_file1_exist'])){
            $rules['pop_file1'] = 'required|mimes:jpeg,png,jpg,pdf|max:1000';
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
            $popModel = new Pop();
            $response = $popModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }

    }

    public function storePopFile(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'pop_id'=>'required',
            'pop_file1'=>'required|mimes:jpeg,png,jpg,pdf|max:1000',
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
            $popModel = new Pop();
            $response = $popModel->storePopFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }

    }


    public function sendApproval(Request $request){

        $rules = array(
            'data_id'=>'required'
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
            $popModel = new Pop();
            $response = $popModel->sendApprovalMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }


    public function patientDetails($patientID){
        $popModel = new pop();
        $this->data['patientInfo'] = $popModel->getData_patientById_method($patientID);        
        $this->data['result'] = $popModel->getData_pop_method($patientID);        
        $this->data['patientID'] = $patientID;
        return view('admin/pop/patientDetails', $this->data);
    }

    public function delete(Request $request){
        $popModel = new pop();
        $response = $popModel->deleteMethod($request);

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
            $popModel = new Pop();
            $response = $popModel->deleteFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function deleteCanisterFile(Request $request){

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
            $popModel = new Pop();
            $response = $popModel->deleteCanisterFileMethod($request);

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
            $popModel = new Pop();
            $response = $popModel->fetchPatientMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    
    public function approve(Request $request){

        $rules = array(
            'pop_id'=>'required',
            'patient_id'=>'required',
            // 'offer'=>'required',
            // 'offer_id'=>'required',
            // 'order_qty'=>'required',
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
            $popModel = new Pop();
            $response = $popModel->approveMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function filter(Request $request){

        $popModel = new Pop();
        $response = $popModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportPop($request), 'pop.xlsx');
    }


}
