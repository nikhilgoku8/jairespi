<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Admin\Admins;
use Illuminate\Support\Facades\Crypt;
use PragmaRX\Google2FA\Google2FA;

class Login extends Model
{
    use HasFactory;


    public function authenticateMethod($request){

        $admin = Admins::where('email', $request->email)->first();

        if($admin){

            if ($admin->status === 'inactive') {
                $response = array(
                    'error' => true,
                    'error_type' => 'login',
                    'message' => 'Account Inactive'
                );
                return $response;
            }

            if ($admin->is_locked) {
                $response = array(
                    'error' => true,
                    'error_type' => 'login',
                    'message' => 'Account Is Locked'
                );
                return $response;
            }

            $passwordExpiry = Carbon::parse($admin->last_password_changed)->addDays(60);
            if($passwordExpiry < now() && $admin->role !== 'superadmin'){
                $response = array(
                    'error' => true,
                    'error_type' => 'login',
                    'message' => 'Password Expired'
                );
                return $response;
            }

            if (Hash::check($request->password, $admin->password)) {

                if($admin->is_2fa_enabled){

                    $google2fa = new Google2FA();
                    $secretKey = Crypt::decryptString($admin->google2fa_secret);;
                    if (!$google2fa->verifyKey($secretKey, $request->otp, 2)) {
                        $admin->increment('login_attempts');

                        $response = array(
                            'error' => true,
                            'error_type' => 'login',
                            'message' => 'Invalid OTP ' . 5 - $admin->login_attempts . ' - Attempts Left'
                        );

                        if ($admin->login_attempts >= 5) {
                            $admin->is_locked = true;
                            $response['message'] = 'Account Is Locked Maximum Tries Reached';
                        }
                        $admin->save();

                        return $response;
                    }

                }

                $adminData = [
                    'last_login' => now(),
                    'login_attempts' => 0
                ];

                DB::table('admins')
                ->where('email', $request->email)
                ->update($adminData);

                $request->session()->put('username', $admin->fname);
                $request->session()->put('isAdmin', 'yes');
                $request->session()->put('userType', $admin->role);
                $request->session()->put('last_login', $admin->last_login);
                $response = array(
                    'success' => true,
                    'userType' => $admin->role,
                    'message' => 'Login successful'
                );

                return $response;

            }else{

                $admin->increment('login_attempts');

                $response = array(
                    'error' => true,
                    'error_type' => 'login',
                    'message' => 5 - $admin->login_attempts . ' - Attempts Left'
                );

                if ($admin->login_attempts >= 5) {
                    $admin->is_locked = true;
                    $response['message'] = 'Account Is Locked Maximum Tries Reached';
                }
                $admin->save();

                return $response;
            }      
        }else{
            $response = array(
                'error' => true,
                'error_type' => 'login',
                'message' => 'Login failed'
            );
            return $response;
        }

    }



    
}
