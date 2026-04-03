<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use App\Models\Admin\Sendemail;

class Adverse extends Model
{
    use HasFactory;

    protected $table = 'adverse_events';

    protected $fillable = [
        'patient_id',
        'event_awareness_date',
        'event_reporting_date',
        'event_narrative',
        'pdf_file1',
        'for_approval',
        'for_approval_date',
        'approval_status',
        'approval_status_date',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function logEntry_method($log_data){
        $log_data['created_at'] = date('Y-m-d H:i:s');
        $log_data['created_by'] = Session::get('username');
        DB::table('log_activities')->insert($log_data);
    }

    public function getData_method(){

        $data = DB::table('adverse_events')
        ->select(
            'adverse_events.*',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients','patients.id','=', 'adverse_events.patient_id')
        ->orderBy('adverse_events.created_at','desc')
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

            $i++;
            
        }

        return $data;
    }


    public function getData_patient_method($patientID){

        $data = DB::table('patients')
        ->select(
            'patients.id as patient_id',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->where('patients.id', $patientID)
        ->orderBy('patients.fname','asc')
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

        return $data;
    }

    public function getData_byID_method($dataID){

        $data = DB::table('adverse_events')
        ->select(
            'adverse_events.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients','patients.id','=', 'adverse_events.patient_id')
        ->where('adverse_events.id', $dataID)
        ->orderBy('adverse_events.created_at','desc')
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

        return $data;
    }


    public function storeMethod($request){
        $request = $request->all();

        if(!empty($request['pdf_file1_exist'])){
            $filename1 = $request['pdf_file1_exist'];
        }else{
            $filename1 = time().'_'.$request['pdf_file1']->getClientOriginalName();
            $request['pdf_file1']->move('uploads/adverse', $filename1);
        }
        
        $data = array(
            'patient_id' => $request['patient_id'],
            'summary' => $request['summary'],
            'event_awareness_date' => $request['event_awareness_date'],
            'event_reporting_date' => $request['event_reporting_date'],
            'interaction_step' => $request['interaction_step'],
            'event_narrative' => $request['event_narrative'],
            'pdf_file1' => $filename1,
            'for_approval' => 'sent',
            'for_approval_date' => date('Y-m-d H:i:s'),
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){

            $data['approval_status'] = 'no';
            $data['approval_status_date'] = null;
            $data['reject_status'] = 'no';

            DB::table('adverse_events')
            ->where('id', $request['dataID'])
            ->update($data);

            /*********log entry*********/
            $log_data = array(
                'message'=>'adverse event updated'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/


            $response = array(
                'success' => true,
                'message' => 'adverse updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Adverse event updated and sent for an approval');
        }else{
            $data['created_by'] = Session::get('username');
            $data['created_at'] = date('Y-m-d H:i:s');
            DB::table('adverse_events')->insert($data);

            /*********log entry*********/
            $log_data = array(
                'message'=>'adverse event created'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/
            
            $response = array(
                'success' => true,
                'message' => 'adverse created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Adverse event created and sent for an approval');
        }

        return $response;
        
    }


    public function storeAcknowledgementMethod($request){
        $request = $request->all();

        if(!empty($request['acknowledgement_file_exist'])){
            $filename1 = $request['acknowledgement_file_exist'];
            if(!empty($request['acknowledgement_file'])){
                // Delete existing file to replace
                $existing_file = DB::table('adverse_events')
                ->select('acknowledgement_file')
                ->where('id', $request['dataID'])
                ->first();
                $existingfilename = $existing_file->acknowledgement_file;
                File::delete('uploads/adverse/acknowledgement/'.$existingfilename);

                $filename1 = time().'_'.$request['acknowledgement_file']->getClientOriginalName();
                $request['acknowledgement_file']->move('uploads/adverse/acknowledgement', $filename1);
            }
        }else{
            $filename1 = time().'_'.$request['acknowledgement_file']->getClientOriginalName();
            $request['acknowledgement_file']->move('uploads/adverse/acknowledgement', $filename1);
        }

        
        
        $data = array(
            'acknowledgement_id' => $request['acknowledgement_id'],
            'acknowledgement_date' => $request['acknowledgement_date'],
            'acknowledgement_file' => $filename1,
            'executive_name' => Session::get('username'),
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('adverse_events')
        ->where('id', $request['dataID'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'adverse event updated'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        $response = array(
            'success' => true,
            'message' => 'adverse updated',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Adverse event updated');

        return $response;
        
    }

    public function deleteMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('adverse_events')
            ->where('id', $DataId)
            ->delete();
        }

        $response = array(
            'success' => true,
            'message' => 'Record created'
        );

        return $response;
    }

    public function deleteFileMethod($request){
        $request = $request->all();

        $data_id = $request['data_id'];
        $data_file = $request['data_file'];
        $data_field = $request['data_field'];


        $data = DB::table('adverse_events')
        ->select($data_field)
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $row = $data->first();
            $filename = $row->$data_field;
            File::delete('uploads/adverse/'.$filename);

            DB::table('adverse_events')
            ->where('id', $data_id)
            ->update(array($data_field=>null));

            $response = array(
                'success' => true,
                'message' => 'File removed',
                'class' => 'alert alert-success'
            );
            Session::flash('success','File removed');
        }else{
            $response = array(
                'error' => true,
                'message' => 'Invalid request',
                'class' => 'alert alert-success'
            );
            Session::flash('error','Invalid request');
        }
        
        return $response;
        
    }


    public function fetchPatientMethod($request){
        $request = $request->all();

        $patient_uid = $request['patient_uid'];

        $data = DB::table('patients')
        ->select('id','fname','mname','lname')
        ->where('uid', $patient_uid)
        ->get();

        if($data->count() > 0){

            $row = $data->first();

            if($row->fname!=NULL){
                $row->fname = Crypt::decryptString($row->fname);
            }
            if($row->mname!=NULL){
                $row->mname = Crypt::decryptString($row->mname);
            }
            if($row->lname!=NULL){
                $row->lname = Crypt::decryptString($row->lname);
            }

            $response = array(
                'success' => true,
                'patient_id' => $row->id,
                'patient_name' => $row->fname.' '.$row->mname.' '.$row->lname
            );

        }else{
            $response = array(
                'error' => true,
                'message' => 'Patient not found',
                'class' => 'alert alert-success'
            );
        }
        
        return $response;
        
    }


    public function approveMethod($request){
        $request = $request->all();

        $data = array(
            'for_approval' => null,
            'for_approval_date' => null,
            'approval_status' => 'yes',
            'approval_status_date' => date('Y-m-d H:i:s'),
            'reject_status' => 'no',
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $query = DB::table('adverse_events')
        ->where('id', $request['adverse_id'])
        ->where('patient_id', $request['patient_id'])
        ->update($data);

        if($query){

            /*********log entry*********/
            $log_data = array(
                'message'=>'adverse approved by manager'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/

            /*********Send email notifications*********/

            $to_ids = array('LUPIN-IND@iqvia.com');
            $toCC_ids = array('niloy.deb@kartavyahealtheon.com','sdea@lupinpharma.com','support@jairespi.com','drugsafety@lupin.com');

            // $to_ids = array('niloy.deb@kartavyahealtheon.com');
            // $toCC_ids = array('pravin2227@gmail.com','pkdevteam1@gmail.com');

            $mail_data = array(
                'to' => $to_ids,
                'toCC' => $toCC_ids,
                'subject' => 'Pharmacovigilance Report Id: '.$request['adverse_id'].' for Patient '.$request['patient_uid'],
                'template' => 'adverse_approved',
                'attachment' => $request['pdf_file1'],
                'body' => array(
                    'adverseID'=>$request['adverse_id'],
                    'patientID'=>$request['patient_id'],
                    'patientUID'=>$request['patient_uid']
                )
            );

            $sendemailModel = new Sendemail();
            $mail_status = $sendemailModel->sendmail_method($mail_data);
            /*********End Send email notifications*********/


            $response = array(
                'success' => true,
                'message' => 'Adverse event approved',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Adverse event has been approved');

        }else{

            $response = array(
                'error' => true,
                'message' => 'Invalid request',
                'class' => 'alert alert-success'
            );
            Session::flash('error','Invalid request');

        }

        return $response;
    }


    public function rejectMethod($request){
        $request = $request->all();

        $data = array(
            'for_approval' => null,
            'approval_status' => 'no',
            'reject_status' => 'yes',
            'reject_reason' => $request['reject_reason'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('adverse_events')
        ->where('id', $request['adverse_id'])
        ->where('patient_id', $request['patient_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Adverse Event rejected by manager'
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/


        /*********Send email notifications*********/
        $email_query = DB::table('admins')
        ->select('email')
        ->where('role', '=', 'executive')        
        ->get();

        // $toCC_ids = array();
        // foreach($email_query as $email_row){
        //     $toCC_ids = $email_row->email;
        // }

        $to_ids = array('niloy.deb@kartavyahealtheon.com');
        $toCC_ids = array('support@jairespi.com');

        $mail_data = array(
            'to' => $to_ids,
            'toCC' => $toCC_ids,                
            'subject' => 'Rejected - Pharmacovigilance Report Id: '.$request['adverse_id'].' for Patient '.$request['patient_uid'],
            'template' => 'adverse_rejected',
            'body' => array(
                'adverseID'=>$request['adverse_id'],
                'patientID'=>$request['patient_id'],
                'patientUID'=>$request['patient_uid']
            )
        );

        $sendemailModel = new Sendemail();
        //$mail_status = $sendemailModel->sendmail_method($mail_data);
        /*********End Send email notifications*********/


        $response = array(
            'success' => true,
            'message' => 'Adverse event has been rejected',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Adverse event has been rejected');

        return $response;
    }

    
}
