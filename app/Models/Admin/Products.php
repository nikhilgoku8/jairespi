<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Products extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'product_name',
        'status',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_method(){

        $data = DB::table('products')
        ->select(
            'products.*',
            'product_categories.category'
        )
        ->join('product_categories', 'product_categories.id', '=', 'products.category_id')
        ->orderBy('products.product_name')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'category_id' => $request['category_id'],
            'product_name' => $request['product_name'],
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('products')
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
            DB::table('products')->insert($data);
            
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

            DB::table('products')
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

        $query = DB::table('products')
        ->select(
            'products.*',
            'product_categories.category'
        )
        ->join('product_categories', 'product_categories.id', '=', 'products.category_id')
        ->orderBy('products.product_name');

        if(!empty($request['filter_productName'])){
            $query->where('products.product_name','like', '%'.$request['filter_productName'].'%');
        }

        if(!empty($request['filter_productCategory'])){
            $query->where('products.category_id','=', $request['filter_productCategory']);
        }

        $result = $query->get();

        $html = '<tr>
            <th>Product</th>
            <th>Category</th>
            <th>Status</th>
            <th>Created By</th>
            <th>Updated By</th>
            <th class="action">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr>

                    <td>'.$row->product_name.'</td>
                    <td>'.$row->category.'</td>
                    <td>';
                        if($row->status=='s_act'){ $html .='Active'; }else{ $html .='Inactive';  }
                $html .= '</td>';
                
                $html .= '<td>'.$row->created_by.' <br> '.$row->created_at.'</td>
                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>';

                $html .= ' <td class="action">
                        <a href="'.url('gdppa/products/edit/'.$row->id).'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span>';
                        
                $html .= ' </td>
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
