<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Vendors;
use Illuminate\Support\Facades\Hash;

class VendorsController extends Controller
{

    public function index(){
        $vendorsModel = new Vendors();
        $this->data['result'] = $vendorsModel->getData_method();
        return view('admin/vendors/index', $this->data);
    }

    public function create(){
        return view('admin/vendors/create');
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'vendor_name'=>'required',
            'status'=>'required',
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $vendorsModel = new Vendors();
            $response = $vendorsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $this->data['result'] = Vendors::where('id',$dataID)->get()->first();
        return view('admin/vendors/edit', $this->data);
    }

    public function delete(Request $request){
        $vendorsModel = new Vendors();
        $response = $vendorsModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


    public function filter(Request $request){

        $vendorsModel = new Vendors();
        $response = $vendorsModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

}
