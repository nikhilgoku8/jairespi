<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;
use DateTime;

class Digital extends Model
{
    use HasFactory;

    public function getData_method(){

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.chart_file1',
            'appointments.remarks',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'patients.dropout_status',
            'doctors.fname as doctor_name'
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('appointments.appointment_type', 'device_demo')
        ->where('appointments.appointment_date', '>=', date('Y-m-d'))
        ->orderBy('appointments.appointment_date', 'asc')
        ->paginate(10);


        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getDataOthers_method(){

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.chart_file1',
            'appointments.remarks',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'patients.dropout_status',
            'doctors.fname as doctor_name'
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('appointments.appointment_type', 'device_demo')
        ->where('appointments.appointment_date', '<', date('Y-m-d'))
        ->where('appointments.status', '!=', 'completed')
        ->orderBy('appointments.appointment_date', 'desc')
        ->paginate(10);


        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_completed_method(){

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.chart_file1',
            'appointments.remarks',
            'appointments.demo_on_time',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'patients.dropout_status',
            'doctors.fname as doctor_name'
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('appointments.appointment_type', 'device_demo')
        ->where('appointments.status', '=', 'completed')
        ->orderBy('appointments.appointment_date', 'desc')
        ->paginate(50);


        $i = 0;
        foreach($data as $row){

            if($row->fname!=NULL){
                $data[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $data[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $data[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $data[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
            
        }

        return $data;
    }


    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'status' => $request['status'],
            'remarks' => $request['remarks'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){

            DB::table('appointments')
            ->where('id', $request['dataID'])
            ->update($data);


            $response = array(
                'success' => true,
                'message' => 'Details Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Details Updated');

        }

        return $response;
    }


    public function storeFeedbackMethod($request){
        $request = $request->all();

        $data = array(
            'demo_on_time' => $request['demo_on_time'],
            'understood_technique' => $request['understood_technique'],
            'repeat_procedure' => $request['repeat_procedure'],
            'queries_answered' => $request['queries_answered'],
            'overall_satisfaction' => $request['overall_satisfaction'],
            'feedback_date' => now(),
            'updated_by' => Session::get('username'),
            'updated_at' => now()
        );

        if(!empty($request['dataID'])){

            DB::table('appointments')
            ->where('id', $request['dataID'])
            ->update($data);


            $response = array(
                'success' => true,
                'message' => 'Feedback Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Feedback Updated');

        }

        return $response;
    }


    public function getData_ByID_method($dataID){

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.chart_file1',
            'appointments.remarks',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'doctors.fname as doctor_name'
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('appointments.id', $dataID)
        ->where('appointments.appointment_type', 'device_demo')
        ->get()->first();


        if($data->fname!=NULL){
            $data->fname = Crypt::decryptString($data->fname);
        }
        if($data->mname!=NULL){
            $data->mname = Crypt::decryptString($data->mname);
        }
        if($data->lname!=NULL){
            $data->lname = Crypt::decryptString($data->lname);
        }
        if($data->mobile_no!=NULL){
            $data->mobile_no = Crypt::decryptString($data->mobile_no);
        }
        if($data->mobile_alt_no!=NULL){
            $data->mobile_alt_no = Crypt::decryptString($data->mobile_alt_no);
        }
        if($data->email!=NULL){
            $data->email = Crypt::decryptString($data->email);
        }

        return $data;
    }


    public function filterMethod($request){
        $request = $request->all();

        $query = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.chart_file1',
            'appointments.status',
            'appointments.created_by',
            'appointments.updated_by',
            'appointments.created_at',
            'appointments.updated_at',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no',
            'patients.email',
            'patients.dropout_status',
            'doctors.fname as doctor_name'
        )
        ->leftJoin('patients', 'appointments.patient_id', '=', 'patients.id')
        ->leftJoin('doctors', 'doctors.id', '=', 'patients.doctor_id')
        ->where('patients.for_approval', 'sent')
        ->where('patients.approval_status', 'yes')
        ->where('appointments.appointment_type', 'device_demo')
        ->orderBy('appointments.appointment_date', 'asc');

        if(!empty($request['filter_uid'])){
            $query->where('patients.uid','=', $request['filter_uid']);
        }
        if(!empty($request['filter_startDate'])){
            $query->where('appointments.appointment_date','>=', $request['filter_startDate'].' 00:00:00');
        }
        if(!empty($request['filter_endDate'])){
            $query->where('appointments.appointment_date','<=', $request['filter_endDate'].' 23:59:59');
        }
        if(!empty($request['filter_status'])){
            $query->where('appointments.status','=', $request['filter_status']);
        }

        $result = $query->get();

        $i = 0;
        foreach($result as $row){

            if($row->fname!=NULL){
                $result[$i]->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $result[$i]->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $result[$i]->lname = Crypt::decryptString($row->lname);
            }
            if($row->mobile_no!=NULL){
                $result[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }
            if($row->mobile_alt_no!=NULL){
                $result[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
            }
            if($row->email!=NULL){
                $result[$i]->email = Crypt::decryptString($row->email);
            }

            $i++;
        }
        $data =  collect($result);

        $filter_data = array();
        $i = 0;
        foreach($data as $row){

            if(!empty($request['filter_fname'])){
                if(str_contains(strtolower($row->fname), strtolower($request['filter_fname']))){
                    $filter_data[] = $row;
                }
            }else if(!empty($request['filter_mobile'])){
                if(str_contains($row->mobile_no, $request['filter_mobile'])){
                    $filter_data[] = $row;
                }
            }else{
                $filter_data[] = $row;
            }
            $i++;
        }

        $filter_data =  collect($filter_data);

        $html = '<tr>
            <th class="col-sm-1">Patient UID</th>
            <th class="col-sm-2">Name</th>
            <th class="col-sm-1">Doctor</th>
            <th class="col-sm-1 center">Appointment</th>
            <th class="col-sm-1 center">Dropout</th>
            <th class="col-sm-1 center">Status</th>
            <th class="col-sm-1">Modified By</th>
            <th class="col-sm-1 center">ACTION</th>
        </tr>';

        if($filter_data->count() > 0){

            foreach($filter_data as $row){
                $html .= '<tr>

                    <td>'.$row->patient_uid.'</td>
                    <td>
                        <strong>'.$row->fname.' '.$row->mname.' '.$row->lname.'</strong><br>
                        '.$row->mobile_no.' / '.$row->mobile_alt_no.'<br>
                        '.$row->email.'
                    </td>
                    <td>'.$row->doctor_name.'</td>
                    <td class="center">'.$row->appointment_type.' <br><br> '.$row->appointment_date.' <br> '.$row->appointment_time.'</td>
                    <td class="center">';

                        if($row->dropout_status=='yes'){
                            $html .= '<span class="inactive">Dropout</span>';
                        }else{
                            $html .= '<span></span>';
                        }

                    $html .='</td>
                    <td class="center">';
                    
                    if($row->status=='completed'){
                        $html .= '<span class="active">Completed</span>';
                    }else{
                        if($row->appointment_date > date('Y-m-d')){
                            $html .= '<span class="pending">Upcoming</span>';
                        }else{
                            $html .= '<span class="inactive">Pending</span>';
                        }
                    }

                    $html .='</td>
                    <td>
                    '.$row->created_by.' <br> '.$row->created_at.'<br><br>
                    '.$row->updated_by.' <br> '.$row->updated_at.'
                    </td>
                    <td class="center">
                        <a href="'.url('gdppa/digital/edit/'.$row->id).'" class="edit_details">Edit Details</a>
                    </td>                    
                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="10" class="no_records">No records found</td>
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
