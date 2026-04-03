<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Export;
use Illuminate\Support\Facades\Hash;

class ExportController extends Controller
{

    public function create(){
        return view('admin/export/create');
    }

    public function store(Request $request){

        $rules = array(
            'country'=>'required|unique:export,name'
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
            $exportModel = new Export();
            $response = $exportModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $this->data['result'] = export::where('id',$dataID)->get()->first();
        return view('admin/export/edit', $this->data);
    }

    public function delete(Request $request){
        $exportModel = new Export();
        $response = $exportModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


}
