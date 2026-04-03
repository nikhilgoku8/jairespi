<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Abm extends Model
{
    use HasFactory;

    protected $table = 'abm';

    protected $fillable = [
        'abm_manager_id',
        'fname',
        'address',
        'mobile',
        'email',
        'state_id',
        'city_id',
        'assiciate_distributor',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_abmmanagers_method(){

        $data = DB::table('abm_managers')
        ->select(
            'abm_managers.*'
        )
        ->orderBy('abm_managers.fname')
        ->get();

        return $data;
    }

    public function getData_method(){

        $data = DB::table('abm')
        ->select(
            'abm.*',
            'abm_managers.fname as abm_manager',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('abm_managers', 'abm_managers.id', '=', 'abm.abm_manager_id')
        ->leftJoin('cities', 'cities.id', '=', 'abm.city_id')
        ->leftJoin('states', 'states.id', '=', 'abm.state_id')
        ->orderBy('abm.fname')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'abm_manager_id' => $request['abm_manager_id'],
            'fname' => $request['fname'],
            'address' => $request['address'],
            'mobile' => $request['mobile'],
            'email' => $request['email'],
            'state_id' => $request['state_id'],
            'city_id' => $request['city_id'],
            'associate_distributor' => $request['associate_distributor'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('abm')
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
            DB::table('abm')->insert($data);
            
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

            DB::table('abm')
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

        $query = DB::table('abm')
        ->select(
            'abm.*',
            'abm_managers.fname as abm_manager',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('abm_managers', 'abm_managers.id', '=', 'abm.abm_manager_id')
        ->leftJoin('cities', 'cities.id', '=', 'abm.city_id')
        ->leftJoin('states', 'states.id', '=', 'abm.state_id')
        ->orderBy('abm.fname');

        if(!empty($request['filter_fname'])){
            $query->where('abm.fname','like', '%'.$request['filter_fname'].'%');
        }

        if(!empty($request['filter_mobile'])){
            $query->where('abm.mobile','like', '%'.$request['filter_mobile'].'%');
        }

        $result = $query->get();

        $html = '<tr>
            <th>Name</th>
            <th>Address</th>
            <th>Mobile</th>
            <th>Email</th>
            <th>Location</th>
            <th>Manager</th>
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
                    <td>'.$row->city.' <br> '.$row->state.'</td>
                    <td>'.$row->abm_manager.'</td>
                    <td>'.$row->created_by.' <br> '.$row->created_at.'</td>
                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>
                    <td class="action">
                        <a href="'.url('gdppa/abm/edit/'.$row->id).'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span>
                    </td>
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="9" class="no_records">No records found</td>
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
