<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\States;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class StatesController extends Controller
{

    public function index(){
        $statesModel = new States();
        $this->data['result'] = $statesModel->getData_method();
        return view('admin/states/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['countries'] = $commonModel->getData_countries_method();
        return view('admin/states/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'country_id'=>'required',
            'state'=>'required'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $statesModel = new States();
            $response = $statesModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = States::where('id',$dataID)->get()->first();
        $this->data['countries'] = $commonModel->getData_countries_method();
        return view('admin/states/edit', $this->data);
    }

    public function delete(Request $request){
        $statesModel = new States();
        $response = $statesModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }

    public function filter(Request $request){

        $statesModel = new States();
        $response = $statesModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }


}
