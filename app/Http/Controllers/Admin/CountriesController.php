<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Countries;
use Illuminate\Support\Facades\Hash;

class CountriesController extends Controller
{

    public function index(){
        $countriesModel = new Countries();
        $this->data['result'] = $countriesModel->getData_method();
        return view('admin/countries/index', $this->data);
    }

    public function create(){
        return view('admin/countries/create');
    }

    public function store(Request $request){

        $rules = array(
            'country'=>'required|unique:countries,name'
        );

        $messages = array();
        $messages['country.unique'] = 'Country already exist';

        $validator = Validator::make($request->all(), $rules, $messages);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $countriesModel = new Countries();
            $response = $countriesModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $this->data['result'] = Countries::where('id',$dataID)->get()->first();
        return view('admin/countries/edit', $this->data);
    }

    public function delete(Request $request){
        $countriesModel = new Countries();
        $response = $countriesModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


}
