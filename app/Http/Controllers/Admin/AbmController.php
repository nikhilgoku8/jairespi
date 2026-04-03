<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Abm;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAbm;

class AbmController extends Controller
{

    public function index(){
        $abmModel = new Abm();
        $this->data['result'] = $abmModel->getData_method();
        return view('admin/abm/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $abmModel = new Abm();
        $this->data['managers'] = $abmModel->getData_abmmanagers_method();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        return view('admin/abm/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'abm_manager_id'=>'required',
            'fname'=>'required',
            'mobile'=>'required|digits:10|unique:abm,mobile|regex:/^[1-9][0-9]*$/',
            'email'=>'required|email',
            'state_id'=>'required',
            'city_id'=>'required'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $abmModel = new Abm();
            $response = $abmModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $abmModel = new Abm();
        $this->data['result'] = Abm::where('id',$dataID)->get()->first();
        $this->data['managers'] = $abmModel->getData_abmmanagers_method();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['cities'] = $commonModel->getData_cities_method($this->data['result']->state_id);
        return view('admin/abm/edit', $this->data);
    }

    public function delete(Request $request){
        $abmModel = new Abm();
        $response = $abmModel->deleteMethod($request);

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

        $abmModel = new Abm();
        $response = $abmModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportAbm($request), 'abm.xlsx');
    }

}
