<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Abmmanagers;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportAbmmanagers;

class AbmmanagersController extends Controller
{

    public function index(){
        $abmmanagersModel = new Abmmanagers();
        $this->data['result'] = $abmmanagersModel->getData_method();
        return view('admin/abmmanagers/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        return view('admin/abmmanagers/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'fname'=>'required'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $abmmanagersModel = new Abmmanagers();
            $response = $abmmanagersModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = Abmmanagers::where('id',$dataID)->get()->first();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['cities'] = $commonModel->getData_cities_method($this->data['result']->state_id);
        return view('admin/abmmanagers/edit', $this->data);
    }

    public function delete(Request $request){
        $abmmanagersModel = new Abmmanagers();
        $response = $abmmanagersModel->deleteMethod($request);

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

        $abmmanagersModel = new Abmmanagers();
        $response = $abmmanagersModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportAbmmanagers($request), 'abm_managers.xlsx');
    }

}
