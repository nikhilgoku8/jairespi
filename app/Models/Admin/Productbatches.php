<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Productbatches extends Model
{
    use HasFactory;

    protected $table = 'product_batches';

    protected $fillable = [
        'vendor_id',
        'product_id',
        'manufacture_date',
        'best_before_date',
        'batch_id',
        'qty',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_method(){

        $data = DB::table('product_batches')
        ->select(
            'product_batches.*',
            'vendors.vendor_name',
            'products.id as productId',
            'products.product_name'
        )
        ->join('vendors', 'vendors.id', '=', 'product_batches.vendor_id')
        ->join('products', 'products.id', '=', 'product_batches.product_id')
        ->orderBy('product_batches.id', 'desc')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'vendor_id' => $request['vendor_id'],
            'product_id' => $request['product_id'],
            'manufacture_date' => $request['manufacture_date'],
            'best_before_date' => $request['best_before_date'],
            'batch_id' => $request['batch_id'],
            'qty' => $request['qty'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('product_batches')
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
            DB::table('product_batches')->insert($data);
            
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

            DB::table('product_batches')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Record created'
        );

        return $response;
    }

    public function filterMethod($request){
        $request = $request->all();

        $query = DB::table('product_batches')
        ->select(
            'product_batches.*',
            'vendors.vendor_name',
            'products.id',
            'products.product_name'
        )
        ->join('vendors', 'vendors.id', '=', 'product_batches.vendor_id')
        ->join('products', 'products.id', '=', 'product_batches.product_id')
        ->orderBy('product_batches.id', 'desc');

        if(!empty($request['filter_product'])){
            $query->where('product_batches.product_id','=', $request['filter_product']);
        }

        if(!empty($request['filter_vendor'])){
            $query->where('product_batches.vendor_id','=', $request['filter_vendor']);
        }

        if(!empty($request['filter_productBatchID'])){
            $query->where('product_batches.batch_id','like', '%'.$request['filter_productBatchID'].'%');
        }

        $result = $query->paginate(25);

        $html = '<tr>
            <th class="col-sm-2">Product</th>
            <th class="col-sm-2">Vendor</th>
            <th>MFG Date</th>
            <th>BB Date</th>
            <th>Batch ID</th>
            <th class="col-sm-1">QTY</th>
            <th>Created By</th>
            <th>Updated By</th>
            <th class="action">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr>
                    <td>'.$row->product_name.'</td>
                    <td>'.$row->vendor_name.'</td>
                    <td>'.$row->manufacture_date.'</td>
                    <td>'.$row->best_before_date.'</td>
                    <td>'.$row->batch_id.'</td>
                    <td>'.$row->qty.'</td>
                    <td>'.$row->created_by.' <br> '.$row->created_at.'</td>
                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>
                    <td class="action">
                        <a href="'.url('gdppa/productbatches/edit/'.$row->id).'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span>
                    </td>
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="6" class="no_records">No records found</td>
            </tr>';

        }

        $response = array(
            'success' => true,
            'message' => 'Records found',
            'html' => $html
        );

        return $response;
    }

    
}
