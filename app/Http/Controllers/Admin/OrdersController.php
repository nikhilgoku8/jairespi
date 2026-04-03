<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Orders;
use App\Models\Admin\Common;
use App\Models\Admin\Patients;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportOrders;

class OrdersController extends Controller
{
    public function __construct()
    {
        $this->patientsModel = new Patients();
    }

    public function placeOrder(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'product_id'=>'required',
            'product_name'=>'required',
            'offer'=>'required',
            'offer_id'=>'required',
            'order_qty'=>'required|numeric|min:1'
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
            $ordersModel = new Orders();
            $response = $ordersModel->placeOrderMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function index(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_method();

        $patientIDs = array();
        foreach ($this->data['result'] as $key => $value) {
            // $patientIDs[] = ['id' => $value->id];
            $patientObject = new \stdClass(); // Create a new stdClass object
            $patientObject->id = $value->patient_id; // Assign the id
            $patientIDs[] = $patientObject; // Append the object to the array
        }

        $this->data['patients_rx'] = $this->patientsModel->getData_rxByID_method($patientIDs);
        $this->data['patients_pop'] = $this->patientsModel->getData_popByID_method($patientIDs);
        return view('admin/orders/all', $this->data);
    }

    public function placed(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_placed_method();
        return view('admin/orders/pending', $this->data);
    }

    public function pending(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_pending_method();
        
        $patientIDs = array();
        foreach ($this->data['result'] as $key => $value) {
            // $patientIDs[] = ['id' => $value->id];
            $patientObject = new \stdClass(); // Create a new stdClass object
            $patientObject->id = $value->patient_id; // Assign the id
            $patientIDs[] = $patientObject; // Append the object to the array
        }
        $this->data['patients_rx'] = $this->patientsModel->getData_rxByID_method($patientIDs);
        $this->data['patients_pop'] = $this->patientsModel->getData_popByID_method($patientIDs);
        return view('admin/orders/pending', $this->data);
    }

    public function dispatched(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_dispatched_method();
        
        $patientIDs = array();
        foreach ($this->data['result'] as $key => $value) {
            // $patientIDs[] = ['id' => $value->id];
            $patientObject = new \stdClass(); // Create a new stdClass object
            $patientObject->id = $value->patient_id; // Assign the id
            $patientIDs[] = $patientObject; // Append the object to the array
        }
        $this->data['patients_rx'] = $this->patientsModel->getData_rxByID_method($patientIDs);
        $this->data['patients_pop'] = $this->patientsModel->getData_popByID_method($patientIDs);
        return view('admin/orders/dispatched', $this->data);
    }

    public function delivered(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_delivered_method();
        
        $patientIDs = array();
        foreach ($this->data['result'] as $key => $value) {
            // $patientIDs[] = ['id' => $value->id];
            $patientObject = new \stdClass(); // Create a new stdClass object
            $patientObject->id = $value->patient_id; // Assign the id
            $patientIDs[] = $patientObject; // Append the object to the array
        }
        $this->data['patients_rx'] = $this->patientsModel->getData_rxByID_method($patientIDs);
        $this->data['patients_pop'] = $this->patientsModel->getData_popByID_method($patientIDs);
        return view('admin/orders/delivered', $this->data);
    }

    public function cancelled(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_cancelled_method();
        
        $patientIDs = array();
        foreach ($this->data['result'] as $key => $value) {
            // $patientIDs[] = ['id' => $value->id];
            $patientObject = new \stdClass(); // Create a new stdClass object
            $patientObject->id = $value->patient_id; // Assign the id
            $patientIDs[] = $patientObject; // Append the object to the array
        }
        $this->data['patients_rx'] = $this->patientsModel->getData_rxByID_method($patientIDs);
        $this->data['patients_pop'] = $this->patientsModel->getData_popByID_method($patientIDs);
        return view('admin/orders/cancelled', $this->data);
    }

    public function ordered_one(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_ordered_one_method();
        return view('admin/orders/ordered_one', $this->data);
    }

    public function ordered_two(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_ordered_two_method();
        return view('admin/orders/ordered_two', $this->data);
    }

    public function waitingApprovalsOrders(){
        $ordersModel = new Orders();
        $this->data['result'] = $ordersModel->getData_waitingApprovalsorders_method();
        $this->data['orders_rx'] = $ordersModel->getData_rxByID_method($this->data['result']);
        $this->data['orders_pop'] = $ordersModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $ordersModel->getData_ordersByID_method($this->data['result']);
        return view('admin/orders/waiting_approvals', $this->data);
    }

    public function store(Request $request){

        $rules = array(
            'dispatch_via'=>'required',
            'awb_no'=>'required',
            'dispatch_date'=>'required',
            'status'=>'required'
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
            $ordersModel = new Orders();
            $response = $ordersModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $ordersModel = new Orders();
        $commonModel = new Common();
        $this->data['result'] = $ordersModel->getData_orderDetails_method($dataID);
        $this->data['order_status'] = $commonModel->getData_orderStatus_method();
        return view('admin/orders/edit', $this->data);
    }

    public function view($dataID){
        $ordersModel = new Orders();
        $commonModel = new Common();
        $this->data['result'] = $ordersModel->getData_orderDetails_method($dataID);
        $this->data['products'] = $ordersModel->getData_orderProducts_method($this->data['result']->order_ref_id);
        $this->data['doctor'] = $ordersModel->getData_doctorDetails_method($this->data['result']->doctor_id);
        $this->data['order_status'] = $commonModel->getData_orderStatus_method();
        return view('admin/orders/view', $this->data);
    }

    
    public function cancelOrder(Request $request){

        $rules = array(
            'order_ref_id'=>'required'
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
            $ordersModel = new Orders();
            $response = $ordersModel->cancelOrderMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    
    public function approveOrder(Request $request){

        $rules = array(
            'order_ref_id'=>'required'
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
            $ordersModel = new Orders();
            $response = $ordersModel->approveOrderMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function editDelivery($dataID){
        $ordersModel = new Orders();
        $commonModel = new Common();
        $this->data['result'] = $ordersModel->getData_orderDetails_method($dataID);
        $this->data['order_status'] = $commonModel->getData_orderStatus_method();
        return view('admin/orders/editDelivery', $this->data);
    }

    public function updateDelivery(Request $request){

        $rules = array(
            'order_ref_id'=>'required',
            'delivery_date'=>'required',
            'delivery_confirmation_through'=>'required',
            'status'=>'required'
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
            $ordersModel = new Orders();
            $response = $ordersModel->updateDeliveryMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }
    
    public function filter(Request $request){

        $ordersModel = new Orders();
        $response = $ordersModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportOrders($request), 'orders.xlsx');
    }

}
