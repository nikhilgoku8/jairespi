<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Doctors;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportDoctors;

class DoctorsController extends Controller
{

    public function index(){
        $doctorsModel = new Doctors();
        $this->data['result'] = $doctorsModel->getData_method();
        return view('admin/doctors/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $doctorsModel = new Doctors();
        $this->data['abm'] = $doctorsModel->getData_abm_method();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        return view('admin/doctors/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'fname'=>'required',
            'mobile'=>'required|digits:10',
            'speciality'=>'required',
            'clinic_name'=>'required',
            'clinic_address'=>'required',
            'state_id'=>'required',
            'city_id'=>'required',
            'clinic_pincode'=>'required|digits:6',
            'abm_id'=>'required'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $doctorsModel = new Doctors();
            $response = $doctorsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $doctorsModel = new Doctors();
        $this->data['result'] = doctors::where('id',$dataID)->get()->first();
        $this->data['abm'] = $doctorsModel->getData_abm_method();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['cities'] = $commonModel->getData_cities_method($this->data['result']->clinic_state_id);
        return view('admin/doctors/edit', $this->data);
    }

    public function delete(Request $request){
        $doctorsModel = new Doctors();
        $response = $doctorsModel->deleteMethod($request);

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


    public function filter(Request $request){

        $doctorsModel = new Doctors();
        $response = $doctorsModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportDoctors($request), 'doctors.xlsx');
    }

}
