<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Followups extends Model
{
    use HasFactory;

    protected $table = 'followups';

    protected $fillable = [
        'patient_id',
        'followup_date',
        'feedback',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_method(){

        $data = DB::table('followups')
        ->select(
            'followups.*',
            'patients.id as patient_id',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients','patients.id','=', 'followups.patient_id')
        ->orderBy('followups.created_at','desc')
        ->paginate(50);

        return $data;
    }

    public function getData_patient_method($patientID){

        $data = DB::table('patients')
        ->select(
            'patients.id',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->where('patients.id', $patientID)
        ->orderBy('patients.fname','asc')
        ->get()->first();

        return $data;
    }

    public function getData_followups_method($patientID){

        $data = DB::table('followups')
        ->select(
            'followups.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients','patients.id','=', 'followups.patient_id')
        ->where('followups.patient_id', $patientID)
        ->orderBy('followups.created_at','desc')
        ->paginate(50);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'patient_id' => $request['patient_id'],
            'followup_date' => $request['followup_date'],
            'feedback' => $request['feedback'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){
            DB::table('followups')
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
            DB::table('followups')->insert($data);
            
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

            DB::table('followups')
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
