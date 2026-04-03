<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Offers;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class OffersController extends Controller
{

    public function index(){
        $offersModel = new Offers();
        $this->data['result'] = $offersModel->getData_method();
        return view('admin/offers/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['products'] = $commonModel->getData_products_method();
        return view('admin/offers/create', $this->data);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'title'=>'required',
            'buy_product_id'=>'required',
            'buy_product_qty'=>'required|numeric|min:1',
            'get_product_1_id'=>'required',
            'get_product_1_qty'=>'required|numeric|min:1',
            'max_product_1_qty'=>'required|numeric|min:1',
        ]);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $offersModel = new Offers();
            $response = $offersModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = offers::where('id',$dataID)->get()->first();
        $this->data['products'] = $commonModel->getData_products_method();
        return view('admin/offers/edit', $this->data);
    }

    public function delete(Request $request){
        $offersModel = new Offers();
        $response = $offersModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }


}
