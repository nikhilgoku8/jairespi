<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Cities;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class CitiesController extends Controller
{

    public function index(){
        $citiesModel = new Cities();
        $this->data['result'] = $citiesModel->getData_method();
        return view('admin/cities/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['countries'] = $commonModel->getData_countries_method();
        return view('admin/cities/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'country_id'=>'required',
            'state_id'=>'required',
            'city'=>'required'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $citiesModel = new Cities();
            $response = $citiesModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = cities::where('id',$dataID)->get()->first();
        $this->data['countries'] = $commonModel->getData_countries_method();
        $this->data['states'] = $commonModel->getData_states_method($this->data['result']->country_id);
        return view('admin/cities/edit', $this->data);
    }

    public function delete(Request $request){
        $citiesModel = new Cities();
        $response = $citiesModel->deleteMethod($request);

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

    public function filter(Request $request){

        $citiesModel = new Cities();
        $response = $citiesModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }


}
