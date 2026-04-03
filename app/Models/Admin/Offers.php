<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Offers extends Model
{
    use HasFactory;

    protected $table = 'product_offers';

    protected $fillable = [
        'title',
        'buy_product_id',
        'buy_product_qty',
        'get_product_1_id',
        'get_product_1_qty',
        'max_product_1_qty',
        'get_product_2_id',
        'get_product_2_qty',
        'max_product_2_qty',
        'get_product_3_id',
        'get_product_3_qty',
        'max_product_3_qty',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at'
    ];

    // public function getData_method(){

    //     $data = DB::table('product_offers')
    //     ->select(
    //         'product_offers.*',
    //         'pb1.product_name',
    //         'pg1.product_name',
    //         'pg2.product_name',
    //         'pg3.product_name'
    //     )
    //     ->join('products pb1','pb1.id=product_offers.buy_product_id')
    //     ->join('products pg1','pg1.id=product_offers.get_product_1_id')
    //     ->join('products pg2','pg2.id=product_offers.get_product_2_id')
    //     ->join('products pg3','pg3.id=product_offers.get_product_3_id')
    //     ->orderBy('product_offers.id','desc')
    //     ->paginate(25);

    //     return $data;
    // }

    public function getData_method(){

        $data = DB::table('product_offers')
        ->select(
            'product_offers.*',
            'pb1.product_name as buy_product',
            'pg1.product_name as get_product_1',
            'pg2.product_name as get_product_2',
            'pg3.product_name as get_product_3'
        )
        ->join('products as pb1', 'pb1.id', '=', 'product_offers.buy_product_id')
        ->join('products as pg1', 'pg1.id', '=', 'product_offers.get_product_1_id')
        ->leftJoin('products as pg2', 'pg2.id', '=', 'product_offers.get_product_2_id')
        ->leftJoin('products as pg3', 'pg3.id', '=', 'product_offers.get_product_3_id')
        ->orderBy('product_offers.id','desc')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'title' => $request['title'],
            'buy_product_id' => $request['buy_product_id'],
            'buy_product_qty' => $request['buy_product_qty'],
            'get_product_1_id' => $request['get_product_1_id'],
            'get_product_1_qty' => $request['get_product_1_qty'],
            'max_product_1_qty' => $request['max_product_1_qty'],
            'get_product_2_id' => $request['get_product_2_id'],
            'get_product_2_qty' => $request['get_product_2_qty'],
            'max_product_2_qty' => $request['max_product_2_qty'],
            'get_product_3_id' => $request['get_product_3_id'],
            'get_product_3_qty' => $request['get_product_3_qty'],
            'max_product_3_qty' => $request['max_product_3_qty'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('product_offers')
            ->where('id', $request['dataID'])
            ->update($data);

            $response = array(
                'success' => true,
                'message' => 'Record created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Record updated');
        }else{
            $data['created_by'] = Session::get('username');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('product_offers')->insert($data);
            
            $response = array(
                'success' => true,
                'message' => 'Record created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Record created');
        }

        

        return $response;
    }


    public function deleteMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('product_offers')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Record created'
        );

        return $response;
    }

    
}
