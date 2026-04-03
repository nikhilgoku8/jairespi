<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Doctors extends Model
{
    use HasFactory;

    protected $table = 'doctors';

    protected $fillable = [
        'fname',
        'mobile',
        'speciality',
        'clinic_name',
        'clinic_address',
        'clinic_state_id',
        'clinic_city_id',
        'clinic_pincode',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_abm_method(){

        $data = DB::table('abm')
        ->select(
            'abm.*'
        )
        ->orderBy('abm.fname')
        ->get();

        return $data;
    }

    public function getData_method(){

        $data = DB::table('doctors')
        ->select(
            'doctors.*',
            'abm.fname as abm',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('abm', 'abm.id', '=', 'doctors.abm_id')
        ->join('cities', 'cities.id', '=', 'doctors.clinic_city_id')
        ->join('states', 'states.id', '=', 'doctors.clinic_state_id')
        ->orderBy('doctors.fname')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'fname' => $request['fname'],
            'mobile' => $request['mobile'],
            'speciality' => $request['speciality'],
            'clinic_name' => $request['clinic_name'],
            'clinic_address' => $request['clinic_address'],
            'clinic_state_id' => $request['state_id'],
            'clinic_city_id' => $request['city_id'],
            'clinic_pincode' => $request['clinic_pincode'],
            'abm_id' => $request['abm_id'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('doctors')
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
            DB::table('doctors')->insert($data);
            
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

            DB::table('doctors')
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

        $query = DB::table('doctors')
        ->select(
            'doctors.*',
            'abm.fname as abm',
            'cities.name as city',
            'states.name as state'
        )
        ->leftJoin('abm', 'abm.id', '=', 'doctors.abm_id')
        ->join('cities', 'cities.id', '=', 'doctors.clinic_city_id')
        ->join('states', 'states.id', '=', 'doctors.clinic_state_id')
        ->orderBy('doctors.fname','asc');

        if(!empty($request['filter_fname'])){
            $query->where('doctors.fname','like', '%'.$request['filter_fname'].'%');
        }

        if(!empty($request['filter_mobile'])){
            $query->where('doctors.mobile','like', '%'.$request['filter_mobile'].'%');
        }

        $result = $query->get();

        $html = '<tr>
            <th>Doctor</th>
            <th>Mobile</th>
            <th>Clinic</th>
            <th>ABM</th>
            <th>Created By</th>
            <th>Updated By</th>
            <th class="action">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr>
                    <td>'.$row->fname.'</td>
                    <td>'.$row->mobile.'</td>
                    <td>'.$row->mobile.' <br> '.$row->clinic_address.' <br> '.$row->city.' <br> '.$row->state.'</td>
                    <td>'.$row->abm.'</td>
                    <td>'.$row->created_by.' <br> '.$row->created_at.'</td>
                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>
                    <td class="action">
                        <a href="'.url('gdppa/doctors/edit/'.$row->id).'"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span>
                    </td>
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="7" class="no_records">No records found</td>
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
