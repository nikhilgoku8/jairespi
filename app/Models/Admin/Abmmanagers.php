<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Abmmanagers extends Model
{
    use HasFactory;

    protected $table = 'abm_managers';

    protected $fillable = [
        'fname',
        'address',
        'mobile',
        'email',
        'state_id',
        'city_id',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_method(){

        $data = DB::table('abm_managers')
        ->select(
            'abm_managers.*',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('cities', 'cities.id', '=', 'abm_managers.city_id')
        ->leftJoin('states', 'states.id', '=', 'abm_managers.state_id')
        ->orderBy('abm_managers.fname')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'fname' => $request['fname'],
            'address' => $request['address'],
            'mobile' => $request['mobile'],
            'email' => $request['email'],
            'state_id' => $request['state_id'],
            'city_id' => $request['city_id'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('abm_managers')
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
            DB::table('abm_managers')->insert($data);
            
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

            DB::table('abm_managers')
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

        $query = DB::table('abm_managers')
        ->select(
            'abm_managers.*',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('cities', 'cities.id', '=', 'abm_managers.city_id')
        ->leftJoin('states', 'states.id', '=', 'abm_managers.state_id')
        ->orderBy('abm_managers.fname');

        if(!empty($request['filter_fname'])){
            $query->where('abm_managers.fname','like', '%'.$request['filter_fname'].'%');
        }

        if(!empty($request['filter_mobile'])){
            $query->where('abm_managers.mobile','like', '%'.$request['filter_mobile'].'%');
        }

        $result = $query->get();

        $html = '<tr>
            <th>Name</th>
            <th>Address</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>Location</th>
            <th>Created By</th>
            <th>Updated By</th>
            <th class="action">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr>
                    <td>'.$row->fname.'</td>
                    <td>'.$row->address.'</td>
                    <td>'.$row->mobile.'</td>
                    <td>'.$row->email.'</td>
                    <td>'.$row->city.', '.$row->state.'</td>
                    <td>'.$row->created_by.' <br> '.$row->created_at.'</td>
                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>
                    <td class="action">
                        <a href="'.url('gdppa/abmmanagers/edit/'.$row->id).'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span>
                    </td>
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="8" class="no_records">No records found</td>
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
