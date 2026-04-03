<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Admins extends Model
{
    use HasFactory;

    protected $table = 'admins';

    protected $fillable = [
        'fname',
        'email',
        'password',
        'role',
        'last_login',
        'last_password_changed',
        'status',
        'login_attempts',
        'is_locked',
        'google2fa_secret',
        'is_2fa_enabled',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getData_method(){

        $data = DB::table('admins')
        ->select(
            'admins.*'
        )
        ->orderBy('admins.fname')
        ->paginate(25);

        return $data;
    }

    public function getData_usertype_method($usertype){

        $data = DB::table('admins')
        ->select(
            'admins.*'
        )
        ->where('admins.role', $usertype)
        ->orderBy('admins.fname')
        ->paginate(25);

        return $data;
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'fname' => $request['fname'],
            'email' => $request['email'],
            'role' => $request['role'],
            'updated_by' => Session::get('username'),
            'updated_at' => now()
        );

        if(!empty($request['password'])){
            $data['password'] = Hash::make($request['password']);
            $data['last_password_changed'] = now();
        }

        if(!empty($request['dataID'])){
            $data['status'] = $request['status'];
            $data['is_locked'] = $request['is_locked'];
            if($data['is_locked'] == 0){
                $data['login_attempts'] = 0;
            }

            DB::table('admins')
            ->where('id', $request['dataID'])
            ->update($data);

            $adminId = $request['dataID'];

            $response = array(
                'success' => true,
                'message' => 'Record created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Record updated');
        }else{
            $data['created_by'] = Session::get('username');
            $data['created_at'] = now();
            $adminId = DB::table('admins')->insertGetId($data);
            
            $response = array(
                'success' => true,
                'message' => 'Record created',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Record created');
        }

        // Updated admin password log
        if(!empty($request['password'])){
            $adminData = [
                'admin_id' => $adminId,
                'name' => $data['fname'],
                'email' => $data['email'],
                'changed_by' => Session::get('username'),
                'changed_at' => now(),
            ];
            DB::table('admin_password_logs')->insert($adminData);
        }

        /*********Send email notifications*********/
        // if(!empty($request['password'])){
            
        //     $mail_data = array(
        //         'to' => $request['email'],
        //         'toCC' => 'unset',
        //         'subject' => 'Password Reset',
        //         'template' => 'password_reset',
        //         'body' => array(
        //             'AdminName'=>$request['fname'],
        //             'AdminPassword'=>$request['password']
        //         )
        //     );

        //     $sendemailModel = new Sendemail();
        //     $mail_status = $sendemailModel->sendmail_method($mail_data);
        // }
        /*********End Send email notifications*********/
        

        return $response;
    }


    public function deleteMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('admins')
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
