<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Productcategories;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class ProductcategoriesController extends Controller
{

    public function index(){
        $productcategoriesModel = new Productcategories();
        $this->data['result'] = $productcategoriesModel->getData_method();
        return view('admin/productcategories/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['categories'] = $commonModel->getData_productcategories_method();
        return view('admin/productcategories/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'parent_id'=>'required',
            'category'=>'required',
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
            $productcategoriesModel = new Productcategories();
            $response = $productcategoriesModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = Productcategories::where('id',$dataID)->get()->first();
        $this->data['categories'] = $commonModel->getData_productcategories_method();
        return view('admin/productcategories/edit', $this->data);
    }

    public function delete(Request $request){
        $productcategoriesModel = new Productcategories();
        $response = $productcategoriesModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


}
