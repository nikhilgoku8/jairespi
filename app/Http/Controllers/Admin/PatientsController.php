<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Patients;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportPatients;
use Illuminate\Support\Facades\Crypt;

class PatientsController extends Controller
{
    public function hashEncryptedValues()
    {
        $columnsToProcess = ['fname', 'mname', 'lname', 'mobile_no', 'mobile_alt_no', 'email'];
        $batchSize = 200;

        DB::table('patients')
            ->orderBy('id')
            ->chunk($batchSize, function ($users) use ($columnsToProcess) {
                $rowsToUpsert = [];

                foreach ($users as $user) {
                    $row = ['id' => $user->id];
                    $changed = false;

                    foreach ($columnsToProcess as $column) {
                        $newColumnName = "{$column}_hashed";

                        // skip if already hashed
                        if (!empty($user->{$newColumnName})) {
                            continue;
                        }

                        $encryptedValue = $user->{$column};

                        if (empty($encryptedValue)) {
                            continue;
                        }

                        try {
                            $decryptedValue = Crypt::decryptString($encryptedValue);
                        } catch (\Exception $e) {
                            \Log::error("Decryption failed for patient ID {$user->id} column {$column}: {$e->getMessage()}");
                            continue;
                        }

                        $hashedValue = hash('sha256', $decryptedValue);
                        $row[$newColumnName] = $hashedValue;
                        $changed = true;
                    }

                    if ($changed) {
                        $rowsToUpsert[] = $row;
                    }
                }

                if (!empty($rowsToUpsert)) {
                    // Get all unique columns across all rows
                    $allColumns = collect($rowsToUpsert)
                        ->flatMap(fn($row) => array_keys($row))
                        ->unique()
                        ->values()
                        ->toArray();

                    // Fill missing columns in each row
                    $normalizedRows = [];
                    foreach ($rowsToUpsert as $row) {
                        foreach ($allColumns as $column) {
                            if (!array_key_exists($column, $row)) {
                                $row[$column] = null;
                            }
                        }
                        $normalizedRows[] = $row;
                    }

                    // Remove ID from columns-to-update
                    $columnsToUpdate = array_filter($allColumns, fn($col) => $col !== 'id');

                    DB::table('patients')->upsert(
                        $normalizedRows,
                        ['id'],
                        $columnsToUpdate
                    );

                    \Log::info("Upserted " . count($normalizedRows) . " rows.");
                }
            });

        echo 'Done';
    }

    public function index(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['doctors'] = $commonModel->getData_doctors_method();
        return view('admin/patients/create', $this->data);
    }

    public function getData_timeSlots(Request $request){
        $request = $request->all();
        $patientsModel = new Patients();
        $timeslots = $patientsModel->getData_timeSlots_method($request['device_demo_date']);
        return $timeslots;
    }

    public function offers($id){
        // $request = $request->all();
        $patientsModel = new Patients();
        $this->data['patient_info'] = $patientsModel->getData_byID_method($id);
        $this->data['available_offers'] = $patientsModel->getData_offers_method($id);
        $this->data['all_offers'] = $patientsModel->getData_allOffers_method();
        $this->data['usedOfferProducts'] = $patientsModel->usedOfferProducts_method($id);
        // $this->data['doctors'] = $commonModel->getData_doctors_method();
        return view('admin/patients/offers', $this->data);
    }

    public function store(Request $request){

        $rules = array(
            'fname'=>'required',
            'lname'=>'required',
            'gender'=>'required',
            'comm_address'=>'required',
            'comm_state_id'=>'required',
            'comm_city_id'=>'required',
            'comm_pincode'=>'required|digits:6',
            'doctor_id'=>'required',
            'indication'=>'required',
            'preferred_language'=>'required'
        );

        $messages = array();

        if(!empty($request['dob'])){
            $rules['dob'] = 'required';
        }

        if(!empty($request['age'])){
            $rules['age'] = 'numeric';
        }

        if(!empty($request['existing_mobile_no']) && $request['existing_mobile_no']==$request['mobile_no']){
            $rules['mobile_no'] = 'required|digits:10|regex:/^[1-9][0-9]*$/';
        }else{
            $rules['mobile_no'] = 'required|digits:10|unique:patients,mobile_no|regex:/^[1-9][0-9]*$/';
            $messages['mobile_no.unique'] = 'Mobile no already exist';
        }

        if(!empty($request['mobile_alt_no'])){            
            $rules['mobile_alt_no'] = 'required|digits:10|regex:/^[1-9][0-9]*$/';
        }

        if(!empty($request['email'])){
            $rules['email'] = 'email';
        }

        if($request['same_address']!='yes'){
            $rules['delivery_address'] = 'required';
            $rules['delivery_state_id'] = 'required';
            $rules['delivery_city_id'] = 'required';
            $rules['delivery_pincode'] = 'required|digits:6';
        }

        $validator = Validator::make($request->all(), $rules, $messages);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $patientsModel = new Patients();
            $response = $patientsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function updateNonEnrolment(Request $request){

        $rules = array(
            'non_enrolment_reason'=>'required'
        );

        // $messages = array();

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $patientsModel = new Patients();
            $response = $patientsModel->updateNonEnrolmentMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function updateNoDemo(Request $request){

        $rules = array(
            'no_demo_reason'=>'required'
        );

        // $messages = array();

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $patientsModel = new Patients();
            $response = $patientsModel->updateNoDemoMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $patientsModel = new Patients();
        $commonModel = new Common();
        //$this->data['result'] = Patients::where('id',$dataID)->get()->first();
        $this->data['result'] = $patientsModel->getData_byID_method($dataID);
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['comm_cities'] = $commonModel->getData_cities_method($this->data['result']->comm_state_id);
        $this->data['delivery_cities'] = $commonModel->getData_cities_method($this->data['result']->delivery_state_id);
        $this->data['doctors'] = $commonModel->getData_doctors_method();
        $this->data['patient_rx'] = $patientsModel->getData_rx_method($this->data['result']->id);
        $this->data['count_editedRx'] = $patientsModel->getData_count_editedRx_method($this->data['result']->id);
        $this->data['devices'] = $commonModel->getData_devices_method();
        $this->data['appointments'] = $commonModel->getData_appointments_method($this->data['result']->id);
        $this->data['products'] = $commonModel->getData_products_method();
        // $this->data['patient_recording'] = $patientsModel->getData_recording_method($this->data['result']->id);
        $this->data['patient_pop'] = $patientsModel->getData_pop_method($this->data['result']->id);
        $this->data['dropout_reasons'] = $commonModel->getData_dropout_reasons_method();
        $this->data['task_count'] = $commonModel->getData_task_count_method($dataID);
        return view('admin/patients/edit', $this->data);
    }

    public function view($dataID){
        $patientsModel = new Patients();
        $commonModel = new Common();
        $this->data['result'] = $patientsModel->getData_byID_method($dataID);
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['comm_cities'] = $commonModel->getData_cities_method($this->data['result']->comm_state_id);
        $this->data['delivery_cities'] = $commonModel->getData_cities_method($this->data['result']->delivery_state_id);
        $this->data['doctors'] = $commonModel->getData_doctors_method();
        $this->data['patient_rx'] = $patientsModel->getData_rx_method($this->data['result']->id);
        $this->data['devices'] = $commonModel->getData_devices_method();
        $this->data['appointments'] = $commonModel->getData_appointments_method($this->data['result']->id);
        $this->data['products'] = $commonModel->getData_products_method();
        // $this->data['patient_recording'] = $patientsModel->getData_recording_method($this->data['result']->id);
        $this->data['patient_pop'] = $patientsModel->getData_pop_method($this->data['result']->id);
        $this->data['task_count'] = $commonModel->getData_task_count_method($dataID);
        return view('admin/patients/view', $this->data);
    }

    public function delete(Request $request){
        $patientsModel = new Patients();
        $response = $patientsModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }

    public function getData_states(Request $request){
        $request = $request->all();
        $commonModel = new Common();
        $states = $commonModel->getData_states_method($request['country_id']);
        return $states;
    }

    public function getData_cities(Request $request){
        $request = $request->all();
        $commonModel = new Common();
        $cities = $commonModel->getData_cities_method($request['state_id']);
        return $cities;
    }


    public function storeRx(Request $request){

        $rules = array(
            'patientID'=>'required',
            'rx_date'=>'required',
            'rx_product_id_1'=>'required|numeric',
            'rx_validity_1'=>'required|numeric',
            'rx_dosage_1'=>'required|numeric',
            'rx_device_id_1'=>'required|numeric',
        );

        if(empty($request['rx_file1_exist'])){
            $rules['rx_file1'] = 'required|mimes:jpeg,png,jpg,pdf|max:1000';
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
            $patientsModel = new Patients();
            $response = $patientsModel->storeRxMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function deleteRx(Request $request){
        $patientsModel = new Patients();
        $response = $patientsModel->deleteRxMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }



    public function deleteRxFile(Request $request){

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
            $patientsModel = new Patients();
            $response = $patientsModel->deleteRxFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }


    public function storeRecording(Request $request){

        $rules = array(
            'patientID'=>'required',
            'call_date'=>'required'
        );

        if(empty($request['recording_file1_exist'])){
            $rules['recording_file1'] = 'required|mimetypes:audio/x-wav|max:20000';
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
            $patientsModel = new Patients();
            $response = $patientsModel->storeRecordingMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function deleteRecording(Request $request){
        $patientsModel = new Patients();
        $response = $patientsModel->deleteRecordingMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }



    public function deleteRecordingFile(Request $request){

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
            $patientsModel = new Patients();
            $response = $patientsModel->deleteRecordingFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }





    public function storePOP(Request $request){

        $rules = array(
            'patientID'=>'required',
            'qty'=>'required',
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
            $patientsModel = new Patients();
            $response = $patientsModel->storePOPMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }    

    public function deletePOP(Request $request){
        $patientsModel = new Patients();
        $response = $patientsModel->deletePOPMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }

    public function deletePOPFile(Request $request){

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
            $patientsModel = new Patients();
            $response = $patientsModel->deletePOPFileMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function patientSbmtForAppr(Request $request){

        $rules = array(
            'patient_id'=>'required'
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
            $patientsModel = new Patients();
            $response = $patientsModel->patientSbmtForApprMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function patientAppr(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'patient_name'=>'required',
            'doctor_zone'=>'required'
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
            $patientsModel = new Patients();
            $response = $patientsModel->patientApprMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function rejectPatient(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'patient_name'=>'required',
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
            $patientsModel = new Patients();
            $response = $patientsModel->rejectPatientMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }


    public function dropoutRequest(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'dropout_reason'=>'required',
            'dropout_remark'=>'required'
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
            $patientsModel = new Patients();
            $response = $patientsModel->dropoutRequestMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function dropoutRequests(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_dropoutRequests_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/index', $this->data);
    }

    public function editDropoutRequest($dataID){
        $patientsModel = new Patients();
        $commonModel = new Common();
        $this->data['result'] = Patients::where('id',$dataID)->get()->first();
        $this->data['dropout_reasons'] = $commonModel->getData_dropout_reasons_method();
        return view('admin/patients/dropout', $this->data);
    }

    public function dropout(Request $request){

        $rules = array(
            'patient_id'=>'required',
            'dropout_approval'=>'required'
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
            $patientsModel = new Patients();
            $response = $patientsModel->dropoutMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }
    
    public function activePatients(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_activePatients_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/enrolled', $this->data);
    }
    
    public function viaLinkPatients(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_viaLinkPatients_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/via_link_patients', $this->data);
    }
    
    public function enrolledPatients(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_enrolledPatients_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/enrolled', $this->data);
    }

    public function registeredPatients(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_registeredPatients_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/registered', $this->data);
    }

    public function dropoutPatients(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_dropoutPatients_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/registered', $this->data);
    }

    public function waitingApprovalsPatients(){
        $patientsModel = new Patients();
        $this->data['result'] = $patientsModel->getData_waitingApprovalsPatients_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result']);
        return view('admin/patients/waiting_approvals', $this->data);
    }


    public function filter(Request $request){

        $patientsModel = new Patients();
        $response = $patientsModel->filterMethod($request);

        if(array_key_exists('error', $response)){
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportPatients($request), 'patients.xlsx');
    }


}
