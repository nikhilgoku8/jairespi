<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Admins;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;

use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class adminsController extends Controller
{
    public function show2FASetup($dataID)
    {
        $result = Admins::find($dataID);
        $google2fa = new Google2FA();

        $secretKey = $google2fa->generateSecretKey();

        $qrImage = $google2fa->getQRCodeUrl(
            'Jairespi',
            $result->email,
            $secretKey
        );

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrImage);

        // Save the secret temporarily in session or hidden field
        session(['2fa_secret_temp' => $secretKey]);

        return view('admin/admins/setup_2fa', compact('result','qrCodeSvg', 'secretKey'));
    }

    public function confirm2FA(Request $request)
    {
        $validated = $request->validate([
            'otp' => 'required|numeric|digits:6'
        ]);

        $google2fa = new Google2FA();
        $secret = session('2fa_secret_temp');

        $valid = $google2fa->verifyKey($secret, $request->input('otp'), 2);
        // dd($secret);
        if ($valid) {
            $admin = Admins::find($request->input('dataID'));
            // dd($admin);
            // $admin->google2fa_secret = $secret;
            $admin->google2fa_secret = Crypt::encryptString($secret);
            $admin->is_2fa_enabled = true;
            $admin->save();

            session()->flash('success','2FA enabled');

            return response()->json([
                'success' => true,
                'message' => '2FA enabled',
            ]);
        }

        return response()->json([
            'error' => true,
            'error_type' => 'form',
            'message' => 'Invalid code, try again.',
            'errors' => ['otp' => 'Invalid code, try again.'],
        ], 422);

    }

    public function index(){
        $adminsModel = new Admins();
        $this->data['result'] = $adminsModel->getData_method();
        return view('admin/admins/index', $this->data);
    }

    public function usertype($usertype){
        $adminsModel = new Admins();
        $this->data['result'] = $adminsModel->getData_usertype_method($usertype);
        return view('admin/admins/index', $this->data);
    }

    public function create(){
        $commonModel = new Common();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        return view('admin/admins/create', $this->data);
    }

    public function store(Request $request){

        $dataID = $request->dataID;

        // var_dump($dataID);

        $rules = array(
            'fname'=>'required',
            'email'=>'required|email',
            'password'=> $dataID ? 'nullable|min:8|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/' : 'required|min:8|regex:/^(?=.*?[A-Z])(?=.*?[a-z])(?=.*?[0-9])(?=.*?[#?!@$%^&*-]).{8,}$/',
            'role'=>'required'
        );

        if(!empty($dataID)){
            $rules['status'] = 'required';
            $rules['is_locked'] = 'required|boolean';
        }

        $validator = Validator::make($request->all(), $rules);
        
        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $adminsModel = new Admins();
            $response = $adminsModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $commonModel = new Common();
        $this->data['result'] = admins::where('id',$dataID)->get()->first();
        $this->data['states'] = $commonModel->getData_states_method($country_id=101);
        $this->data['cities'] = $commonModel->getData_cities_method($this->data['result']->clinic_state_id);
        return view('admin/admins/edit', $this->data);
    }

    public function delete(Request $request){
        $adminsModel = new admins();
        $response = $adminsModel->deleteMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response()->json($response);
    }

    public function getData_states(Request $request){
        $request = $request->all();
        $commonModel = new Common();
        $states = $commonModel->getData_states_method($request['country_id']);
        return $states;
    }

    public function getData_cities(Request $request){
        $request = $request->all();
        $commonModel = new Common();
        $cities = $commonModel->getData_cities_method($request['state_id']);
        return $cities;
    }


}
