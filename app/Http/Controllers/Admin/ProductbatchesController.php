<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Productbatches;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class ProductbatchesController extends Controller
{

    public function index(){
        $productbatchesModel = new Productbatches();
        $commonModel = new Common();
        $this->data['result'] = $productbatchesModel->getData_method();
        $this->data['vendors'] = $commonModel->getData_vendors_method();
        $this->data['products'] = $commonModel->getData_products_method();
        return view('admin/productbatches/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['vendors'] = $commonModel->getData_vendors_method();
        $this->data['products'] = $commonModel->getData_products_method();
        return view('admin/productbatches/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'vendor_id'=>'required',
            'product_id'=>'required',
            'manufacture_date'=>'required',
            'best_before_date'=>'required',
            'batch_id'=>'required',
            'qty'=>'required|numeric'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $productbatchesModel = new Productbatches();
            $response = $productbatchesModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = Productbatches::where('id',$dataID)->get()->first();
        $this->data['vendors'] = $commonModel->getData_vendors_method();
        $this->data['products'] = $commonModel->getData_products_method();
        return view('admin/productbatches/edit', $this->data);
    }

    public function delete(Request $request){
        $productbatchesModel = new Productbatches();
        $response = $productbatchesModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


    public function filter(Request $request){

        $productbatchesModel = new Productbatches();
        $response = $productbatchesModel->filterMethod($request);

        if(array_key_exists('error', $response)){
            return response()->json($response, 422);
        }

        return response($response);
    }


}
