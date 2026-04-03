<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Followups;
use Illuminate\Support\Facades\Hash;

class FollowupsController extends Controller
{

    public function index(){
        $followupsModel = new Followups();
        $this->data['result'] = $followupsModel->getData_method();
        return view('admin/followups/index', $this->data);
    }

    public function create($patientID){
        $followupsModel = new Followups();
        $this->data['result'] = $followupsModel->getData_patient_method($patientID);
        return view('admin/followups/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'patient_id'=>'required',
            'followup_date'=>'required',
            'feedback'=>'required',
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $followupsModel = new followups();
            $response = $followupsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function view($patientID){
        $followupsModel = new Followups();
        $this->data['result'] = $followupsModel->getData_followups_method($patientID);
        $this->data['patientID'] = $patientID;
        return view('admin/followups/index', $this->data);
    }

    // public function edit($dataID){
    //     $this->data['result'] = followups::where('id',$dataID)->get()->first();
    //     return view('admin/followups/edit', $this->data);
    // }

    public function delete(Request $request){
        $followupsModel = new followups();
        $response = $followupsModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


}
