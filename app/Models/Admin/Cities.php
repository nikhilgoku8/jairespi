<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Cities extends Model
{
    use HasFactory;

    protected $table = 'cities';

    protected $fillable = [
        'name',
        'state_id',
        'country_id',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_method(){

        $data = DB::table('cities')
        ->select(
            'cities.*',
            'states.name as state',
            'countries.name as country'
        )
        ->join('states', 'states.id', '=', 'cities.state_id')
        ->join('countries', 'countries.id', '=', 'cities.country_id')
        ->orderBy('cities.name')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'name' => $request['city'],
            'state_id' => $request['state_id'],
            'country_id' => $request['country_id'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('cities')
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
            DB::table('cities')->insert($data);
            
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

            DB::table('cities')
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

        $query = DB::table('cities')
        ->select(
            'cities.*',
            'states.name as state',
            'countries.name as country'
        )
        ->join('states', 'states.id', '=', 'cities.state_id')
        ->join('countries', 'countries.id', '=', 'cities.country_id')
        ->orderBy('cities.name');

        if(!empty($request['filter_city'])){
            $query->where('cities.name','like', '%'.$request['filter_city'].'%');
        }

        $result = $query->get();

        $html = '<tr>
            <th>City</th>
            <th>State</th>
            <th>Country</th>
            <th>Created By</th>
            <th>Updated By</th>
            <th class="action">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr>
                    <td>'.$row->name.'</td>
                    <td>'.$row->state.'</td>
                    <td>'.$row->country.'</td>
                    <td>'.$row->created_by.' <br> '.$row->created_at.'</td>
                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>
                    <td class="action">
                        <a href="'.url('gdppa/cities/edit/'.$row->id).'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span>
                    </td>
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="5" class="no_records">No records found</td>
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
