<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Products;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class ProductsController extends Controller
{

    public function index(){
        $productsModel = new Products();
        $commonModel = new Common();
        $this->data['result'] = $productsModel->getData_method();
        $this->data['categories'] = $commonModel->getData_productcategories_method();
        return view('admin/products/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['categories'] = $commonModel->getData_productcategories_method();
        return view('admin/products/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'category_id'=>'required',
            'product_name'=>'required',
            'status'=>'required'
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $productsModel = new Products();
            $response = $productsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = Products::where('id',$dataID)->get()->first();
        $this->data['categories'] = $commonModel->getData_productcategories_method();
        return view('admin/products/edit', $this->data);
    }

    public function delete(Request $request){
        $productsModel = new Products();
        $response = $productsModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


    public function filter(Request $request){

        $productsModel = new Products();
        $response = $productsModel->filterMethod($request);

        if(array_key_exists('error', $response)){
            return response()->json($response, 422);
        }

        return response($response);
    }


}
