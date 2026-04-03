<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
// use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;

class Pop extends Model
{
    use HasFactory;

    protected $table = 'patients_pop';

    protected $fillable = [
        'patient_id',
        'qty',
        'pop_date',
        'pop_file1',
        'offer_id',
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

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'product_offers.id as offer_id',
            'product_offers.title as offer',
        )
        ->leftJoin('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->orderBy('patients_pop.created_at','desc')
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

    public function getData_rxByIDs_method($patient_id){

        $data = DB::table('patients_rx')
        ->select(
            'patients_rx.id',
            'patients_rx.patient_id',
            'patients_rx.rx_date',
            'patients_rx.rx_file1',
            'patients_rx.rx_product_id_1',
            'patients_rx.rx_validity_1',
            'patients_rx.rx_dosage_1',
            'patients_rx.rx_product_id_2',
            'patients_rx.rx_validity_2',
            'patients_rx.rx_dosage_2',
            'patients_rx.rx_product_id_3',
            'patients_rx.rx_validity_3',
            'patients_rx.rx_dosage_3',
            'patients_rx.rx_product_id_4',
            'patients_rx.rx_validity_4',
            'patients_rx.rx_dosage_4',
            'patients_rx.rx_product_id_5',
            'patients_rx.rx_validity_5',
            'patients_rx.rx_dosage_5',
            'patients_rx.updated_at',
        )
        ->where('patient_id', $patient_id)
        ->orderBy('patients_rx.updated_at', 'desc')
        ->get();

        return $data;
    }

    public function getData_popFiles_method($pop_id,  $patient_id){

        $data = DB::table('patients_pop_files')
        ->select(
            'patients_pop_files.id',
            'patients_pop_files.pop_file1'
        )
        ->where('patients_pop_files.pop_id', $pop_id)
        ->where('patients_pop_files.patient_id', $patient_id)
        ->orderBy('patients_pop_files.id','desc')
        ->get();

        return $data;
    }


    public function getData_all_method(){

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'product_offers.id as offer_id',
            'product_offers.title as offer',
        )
        ->leftJoin('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->orderBy('patients_pop.created_at','desc')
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

    public function getData_pending_method(){

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'product_offers.id as offer_id',
            'product_offers.title as offer',
        )
        ->leftJoin('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->where('patients_pop.approval_status','no')
        ->orderBy('patients_pop.created_at','desc')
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

    public function getData_approved_method(){

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'product_offers.id as offer_id',
            'product_offers.title as offer',
        )
        ->leftJoin('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->where('patients_pop.approval_status','yes')
        ->orderBy('patients_pop.created_at','desc')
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

    public function getData_pop_one_method(){

        $data = DB::table('patients_pop')
        ->select(DB::raw("patients_pop.*, patients.uid as patient_uid, patients.fname, patients.mname, patients.lname, product_offers.title as offer"))
        ->join('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->groupBy("patients_pop.patient_id")
        ->orderBy('patients_pop.created_at','desc')
        ->havingRaw('COUNT(patients_pop.patient_id) = 1')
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

    public function getData_pop_two_method(){

        $data = DB::table('patients_pop')
        ->select(DB::raw("patients_pop.*, patients.uid as patient_uid, patients.fname, patients.mname, patients.lname, product_offers.title as offer"))
        ->join('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->groupBy("patients_pop.patient_id")
        ->orderBy('patients_pop.created_at','desc')
        ->havingRaw('COUNT(patients_pop.patient_id) = 2')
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
            'patients.uid as patient_uid',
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

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            // 'product_offers.id as offer_id',
            // 'product_offers.title as offer',
        )
        ->join('patients','patients.id','=', 'patients_pop.patient_id')
        // ->join('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->where('patients_pop.id', $dataID)
        ->orderBy('patients_pop.created_at','desc')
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

    public function getData_pop_method($patientID){

        $data = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.dropout_status',
            // 'product_offers.id as offer_id',
            // 'product_offers.title as offer',
        )
        ->join('patients','patients.id','=', 'patients_pop.patient_id')
        // ->join('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->where('patients_pop.patient_id', $patientID)
        ->orderBy('patients_pop.created_at','desc')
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

    public function getData_patientById_method($patientID){

        $data = DB::table('patients')
        ->select(
            'patients.*',
        )
        ->where('patients.id', $patientID)
        ->get();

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


    public function check_order_eligible_method($request){        

        $patient_id = $request['patient_id'];
        $offer_id = $request['offer_id'];
        $pop_qty = $request['pop_qty'];
        $order_qty = $request['order_qty'];


        $status_data = DB::table('patients')
        ->select(
            'patients.dropout_status',
        )
        ->where('patients.id', $patient_id)
        ->get()->first();

        if($status_data->dropout_status!='yes'){
            $data = DB::table('orders')
            ->select(
                'orders.order_ref_id',
                'orders_products.product_id',
                'orders_products.qty as product_qty',
                'product_offers.get_product_1_id',
                'product_offers.get_product_1_qty',
                'product_offers.max_product_1_qty',
                'product_offers.get_product_2_id',
                'product_offers.get_product_2_qty',
                'product_offers.max_product_2_qty',
                'product_offers.get_product_3_id',
                'product_offers.get_product_3_qty',
                'product_offers.max_product_3_qty'
            )
            ->join('orders_products','orders_products.order_ref_id','=', 'orders.order_ref_id')
            ->join('product_offers','product_offers.id','=', 'orders.scheme_id')
            ->where('orders.patient_id', $patient_id)
            ->where('orders.scheme_id', $offer_id)
            ->orderBy('orders_products.id','desc')
            ->get();

            $response['order_eligible'] = 'yes';
            foreach($data as $row){

                if($row->product_id ==  $row->get_product_1_id){
                    if($row->product_qty >=  $row->max_product_1_qty){
                        $response['order_eligible'] = 'no';
                        $response['message'] = 'Order limit exceeded';
                        break;
                    }
                }else if($row->product_id ==  $row->get_product_2_id){
                    if($row->product_qty >=  $row->max_product_2_qty){
                        $response['order_eligible'] = 'no';
                        $response['message'] = 'Order limit exceeded';
                        break;
                    }
                }else if($row->product_id ==  $row->get_product_3_id){
                    if($row->product_qty >=  $row->max_product_3_qty){
                        $response['order_eligible'] = 'no';
                        $response['message'] = 'Order limit exceeded';
                        break;
                    }
                }
            }

        }else{
            $response['order_eligible'] = 'no';
            $response['message'] = 'Patient Status - Dropout';
        }

        return $response;
                
    }


    public function storeMethod($request){
        $request = $request->all();

            if(!empty($request['canister_file1_exist'])){
                $canister_file1 = $request['canister_file1_exist'];
            }else{
                if(!empty($request['canister_file1'])){
                    $canister_file1 = time().'_'.$request['canister_file1']->getClientOriginalName();
                    $request['canister_file1']->move('uploads/canister', $canister_file1);
                }else{
                    $canister_file1 = NULL;
                }
            }

            
            $data = array(
                'patient_id' => $request['patient_id'],
                'rx_id' => $request['rx_id'],
                'pop_date' => $request['pop_date'],
                'canister_file1' => $canister_file1,
                'for_approval_date' => date('Y-m-d H:i:s'),
                'updated_by' => Session::get('username'),
                'updated_at' => date('Y-m-d H:i:s')
            );

            if(!empty($request['dataID'])){

                $data['for_approval'] = null;
                $data['approval_status'] = 'no';
                $data['approval_status_date'] = null;

                DB::table('patients_pop')
                ->where('id', $request['dataID'])
                ->update($data);

                // This is to update the POP products in DB
                for ($i=1; $i <= 5; $i++) {
                    $productId = "rx_product_id_".$i;
                    $productQty = "rx_qty_".$i;
                    // echo $request[$productQty];
                    if(!empty($request[$productId])){
                        $data_pop_product = array(
                            'product_qty' => $request[$productQty],
                            'updated_by' => Session::get('username'),
                            'updated_at' => date('Y-m-d H:i:s')
                        );
                        // echo $request['patient_id'];
                        // echo $request['dataID'];
                        // echo $request[$productId];
                        DB::table('patients_pop_products')
                        ->where('patient_id', $request['patient_id'])
                        ->where('pop_id', $request['dataID'])
                        ->where('id', $request[$productId])
                        ->update($data_pop_product);
                    }
                }

                /*********log entry*********/
                $log_data = array(
                    'message'=>'POP updated'
                );
                $this->logEntry_method($log_data);
                /*********log entry*********/


                $response = array(
                    'success' => true,
                    'message' => 'POP updated',
                    'class' => 'alert alert-success'
                );
                Session::flash('success','POP updated and sent for an approval');
            }else{
                $data['created_by'] = Session::get('username');
                $data['created_at'] = date('Y-m-d H:i:s');
                $pop_id = DB::table('patients_pop')->insertGetId($data);

                $pop_file1 = time().'_'.$request['pop_file1']->getClientOriginalName();
                $request['pop_file1']->move('uploads/pop', $pop_file1);

                $data_pop_file = array(
                    'pop_id' => $pop_id,
                    'patient_id' => $request['patient_id'],
                    'pop_file1' => $pop_file1,
                    'created_by' => Session::get('username'),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_by' => Session::get('username'),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                DB::table('patients_pop_files')->insert($data_pop_file);

                // This is to insert the POP products in DB
                for ($i=1; $i <= 5; $i++) {
                    $productId = "rx_product_id_".$i;
                    $productQty = "rx_qty_".$i;
                    if(!empty($request[$productId])){
                        $data_pop_product = array(
                            'patient_id' => $request['patient_id'],
                            'pop_id' => $pop_id,
                            'product_id' => $request[$productId],
                            'product_qty' => $request[$productQty],
                            'created_by' => Session::get('username'),
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_by' => Session::get('username'),
                            'updated_at' => date('Y-m-d H:i:s')
                        );

                        DB::table('patients_pop_products')->insert($data_pop_product);
                    }
                }


                /*********log entry*********/
                $log_data = array(
                    'message'=>'POP created'
                );
                $this->logEntry_method($log_data);
                /*********log entry*********/
                
                $response = array(
                    'success' => true,
                    'message' => 'POP created',
                    'class' => 'alert alert-success'
                );
                Session::flash('success','POP created and sent for an approval');
            }


        return $response;
        
    }


    public function storePopFileMethod($request){
        $request = $request->all();

        $filename1 = time().'_'.$request['pop_file1']->getClientOriginalName();
        $request['pop_file1']->move('uploads/pop', $filename1);

        $db_pop_file = DB::table('patients_pop_files')
        ->where('patient_id', $request['patient_id'])
        ->where('pop_id', $request['pop_id'])
        ->get();

        if($db_pop_file->count() > 0){
            $data = array(
                'pop_file1' => $filename1,
                'updated_by' => Session::get('username'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            DB::table('patients_pop_files')
            ->where('patient_id', $request['patient_id'])
            ->where('pop_id', $request['pop_id'])
            ->update($data);
        }else{
            $data = array(
                'pop_id' => $request['pop_id'],
                'patient_id' => $request['patient_id'],
                'pop_file1' => $filename1,
                'created_by' => Session::get('username'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_by' => Session::get('username'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            DB::table('patients_pop_files')->insert($data);
        }

        $response = array(
            'success' => true,
            'message' => 'POP File Uploaded',
            'class' => 'alert alert-success'
        );
        Session::flash('success','POP File Uploaded');

        return $response;
        
    }



    public function sendApprovalMethod($request){
        $request = $request->all();

        $data_id = $request['data_id'];

        $data = DB::table('patients_pop')
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $pop_data = array(
                'for_approval' => 'sent',
                'for_approval_date' => date('Y-m-d H:i:s'),
            );

            DB::table('patients_pop')
            ->where('id', $data_id)
            ->update($pop_data);

            $response = array(
                'success' => true,
                'message' => 'Sent for approval',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Sent for approval');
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



    public function deleteMethod($request){
        $request = $request->all();
        $dataIDs = $request['dataID'];

        $countDataIds = count($dataIDs);
        for($i=0;$i<$countDataIds;$i++){
            $DataId=$dataIDs[$i];

            DB::table('patients_pop')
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


        $data = DB::table('patients_pop_files')
        // ->select($data_field)
        ->select('*')
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $row = $data->first();
            $filename = $row->$data_field;
            // File::delete('uploads/pop/'.$filename);
            // Storage::delete('uploads/pop/' . $filename);

            File::delete('uploads/pop/'.$filename);
            // if (Storage::exists('public/uploads/pop/' . $filename)) {
            //     Storage::delete('public/uploads/pop/' . $filename);
            //     echo "File deleted successfully";
            // } else {
            //     echo "File not found";
            // }

            DB::table('patients_pop_files')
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

    // public function deleteFileMethod($request){
    //     $request = $request->all();

    //     $data_id = $request['data_id'];
    //     $data_file = $request['data_file'];
    //     $data_field = $request['data_field'];


    //     $data = DB::table('patients_pop')
    //     ->select($data_field)
    //     ->where('id', $data_id)
    //     ->get();

    //     if($data->count() > 0){

    //         $row = $data->first();
    //         $filename = $row->$data_field;
    //         File::delete('uploads/pop/'.$filename);

    //         DB::table('patients_pop')
    //         ->where('id', $data_id)
    //         ->update(array($data_field=>null));

    //         $response = array(
    //             'success' => true,
    //             'message' => 'File removed',
    //             'class' => 'alert alert-success'
    //         );
    //         Session::flash('success','File removed');
    //     }else{
    //         $response = array(
    //             'error' => true,
    //             'message' => 'Invalid request',
    //             'class' => 'alert alert-success'
    //         );
    //         Session::flash('error','Invalid request');
    //     }
        
    //     return $response;
        
    // }

    public function deleteCanisterFileMethod($request){
        $request = $request->all();

        $data_id = $request['data_id'];
        $data_file = $request['data_file'];
        $data_field = $request['data_field'];


        $data = DB::table('patients_pop')
        ->select($data_field)
        ->where('id', $data_id)
        ->get();

        if($data->count() > 0){

            $row = $data->first();
            $filename = $row->$data_field;
            File::delete('uploads/pop/'.$filename);

            DB::table('patients_pop')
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


    public function getData_productQty_method($offer_id){

        $total_product_qty = array();

        $product_batch_data = DB::table('product_offers')
        ->select('get_product_1_id','get_product_2_id','get_product_3_id')
        ->where('id', $offer_id)
        ->get();

        if($product_batch_data->count() > 0){
            $product_batch_row = $product_batch_data->first();

            if($product_batch_row->get_product_1_id!=0){
                $total_product_qty['total_product_1_qty'] = DB::table('product_batches')
                ->where('product_id', $product_batch_row->get_product_1_id)
                ->sum('qty');
            }

            if($product_batch_row->get_product_2_id!=0){
                $total_product_qty['total_product_2_qty'] = DB::table('product_batches')
                ->where('product_id', $product_batch_row->get_product_2_id)
                ->sum('qty');
            }
            
            if($product_batch_row->get_product_3_id!=0){
                $total_product_qty['total_product_3_qty'] = DB::table('product_batches')
                ->where('product_id', $product_batch_row->get_product_3_id)
                ->sum('qty');
            }

        }

        //echo $count_products = count($total_product_qty);

        foreach($total_product_qty as $product_qty){
            if($product_qty == 0){
                return 'unavailable';
            }
        }

        return 'available';

    }


    public function getData_schemes_method(){

        $data = DB::table('product_offers')
        ->select(
            'product_offers.*',
            'pb1.product_name as buy_product',
            'pg1.product_name as get_product_1',
            'pg2.product_name as get_product_2',
            'pg3.product_name as get_product_3'
        )
        ->join('products as pb1', 'pb1.id', '=', 'product_offers.buy_product_id')
        ->join('products as pg1', 'pg1.id', '=', 'product_offers.get_product_1_id')
        ->leftJoin('products as pg2', 'pg2.id', '=', 'product_offers.get_product_2_id')
        ->leftJoin('products as pg3', 'pg3.id', '=', 'product_offers.get_product_3_id')
        ->orderBy('product_offers.id','desc')
        ->get();

        return $data;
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
            'approval_status' => 'yes',
            'approval_status_date' => date('Y-m-d H:i:s'),
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        $query = DB::table('patients_pop')
        ->where('id', $request['pop_id'])
        ->update($data);

        if($query){

            /*********log entry*********/
            $log_data = array(
                'message'=>'POP approved by manager'
            );
            $this->logEntry_method($log_data);

            $response = array(
                'success' => true,
                'message' => 'Patient approved',
                'class' => 'alert alert-success'
            );
            Session::flash('success','POP approved');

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


    // public function approveMethod($request){
    //     $request = $request->all();

    //     DB::beginTransaction();

    //     $data = array(
    //         'approval_status' => 'yes',
    //         'approval_status_date' => date('Y-m-d H:i:s'),
    //         'updated_by' => Session::get('username'),
    //         'updated_at' => date('Y-m-d H:i:s')
    //     );

    //     $query = DB::table('patients_pop')
    //     ->where('id', $request['pop_id'])
    //     ->update($data);

    //     if($query){

    //         /*********log entry*********/
    //         $log_data = array(
    //             'message'=>'POP approved by manager'
    //         );
    //         $this->logEntry_method($log_data);
    //         /*********log entry*********/

    //         $order_ref_id = date('Ymdhis');

    //         $patient_data = DB::table('patients')
    //         ->select('patients.id',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname',
    //         'patients.mobile_no',
    //         'patients.mobile_alt_no',
    //         'patients.delivery_address',
    //         'patients.delivery_state_id',
    //         'patients.delivery_city_id',
    //         'patients.delivery_pincode',
    //         'patients.doctor_id',
    //         'doctors.fname as doctor_name',
    //         'doctors.clinic_address'
    //         )
    //         ->join('doctors','doctors.id','=', 'patients.doctor_id')
    //         ->where('patients.uid','!=', NULL )
    //         ->where('patients.id', $request['patient_id'])
    //         ->get();

    //         if($patient_data->count() > 0){

    //             $patient_row = $patient_data->first();

    //             $patient_name = $patient_row->fname;
    //             if($patient_row->mname != NULL){
    //                 $patient_name .= ' '.$patient_row->mname;
    //             }
    //             if($patient_row->lname != NULL){
    //                 $patient_name .= ' '.$patient_row->lname;
    //             }

    //             $order_data = array(
    //                 'order_ref_id' => $order_ref_id,
    //                 'patient_id' => $patient_row->id,
    //                 'patient_fname' => $patient_name,
    //                 'patient_mobile_no' => $patient_row->mobile_no,
    //                 'patient_alt_mobile_no' => $patient_row->mobile_alt_no,
    //                 'patient_delivery_address' => $patient_row->delivery_address,
    //                 'patient_delivery_state_id' => $patient_row->delivery_state_id,
    //                 'patient_delivery_city_id' => $patient_row->delivery_city_id,
    //                 'patient_delivery_pincode' => $patient_row->delivery_pincode,
    //                 'patient_rx_id' => $request['rx_id'],
    //                 'patient_pop_id' => $request['pop_id'],
    //                 'doctor_id' => $patient_row->doctor_id,
    //                 'doctor_fname' => $patient_row->doctor_name,
    //                 'doctor_address' => $patient_row->clinic_address,
    //                 'scheme' => $request['offer'],
    //                 'scheme_id' => $request['offer_id'],
    //                 'status' => '1',
    //                 'created_by' => Session::get('username'),
    //                 'created_at' => date('Y-m-d H:i:s'),
    //                 'updated_by' => Session::get('username'),
    //                 'updated_at' => date('Y-m-d H:i:s')
    //             );

    //             $order_query = DB::table('orders')->insert($order_data);

    //             if($order_query){

    //                 $offers_data = DB::table('product_offers')
    //                 ->select('buy_product_id',
    //                 'buy_product_qty',
    //                 'get_product_1_id',
    //                 'get_product_1_qty',
    //                 'get_product_2_id',
    //                 'get_product_2_qty',
    //                 'get_product_3_id',
    //                 'get_product_3_qty'
    //                 )
    //                 ->where('id', $request['offer_id'])
    //                 ->get();

    //                 if($offers_data->count() > 0){

    //                     $offer_row = $offers_data->first();

    //                     $order_products = array(
    //                         $offer_row->get_product_1_id => $offer_row->get_product_1_qty,
    //                         $offer_row->get_product_2_id => $offer_row->get_product_2_qty,
    //                         $offer_row->get_product_3_id => $offer_row->get_product_3_qty,
    //                     );

    //                     foreach($order_products as $key => $value){
    //                         if($key!=0){
    //                             $order_qty = ($value*$request['order_qty']);
    //                             $orderProducts_data = array(
    //                                 'order_ref_id' => $order_ref_id,
    //                                 'product_id' => $key,
    //                                 'qty' => $order_qty
    //                             );
    //                             $insert_query = DB::table('orders_products')->insert($orderProducts_data);

    //                             if($insert_query){

    //                                 $inventory_data = DB::table('product_batches')
    //                                 ->select(
    //                                     'id',
    //                                     'qty'
    //                                 )
    //                                 ->where('product_id', $key)
    //                                 ->where('best_before_date', '>' , date('Y-m-d'))
    //                                 ->where('qty', '>' , $order_qty)
    //                                 ->orderBy('best_before_date', 'asc')
    //                                 ->get();

    //                                 if($inventory_data->count() > 0){
    //                                     $inventory_row = $inventory_data->first();
    //                                     $new_stock = ( $inventory_row->qty - $order_qty );

    //                                     DB::table('product_batches')
    //                                     ->where('product_id', $key)
    //                                     ->where('id', $inventory_row->id)
    //                                     ->update(array('qty' => $new_stock));
    //                                 }

    //                             }
    //                         }
    //                     }

    //                     DB::commit();

    //                 }

    //             }


    //             /*********log entry*********/
    //             $log_data = array(
    //                 'message'=>'Order placed by manager'
    //             );
    //             $this->logEntry_method($log_data);
    //             /*********log entry*********/

    //         }


    //         $response = array(
    //             'success' => true,
    //             'message' => 'Patient approved',
    //             'class' => 'alert alert-success'
    //         );
    //         Session::flash('success','POP approved & Order has been placed');

    //     }else{

    //         $response = array(
    //             'error' => true,
    //             'message' => 'Invalid request',
    //             'class' => 'alert alert-success'
    //         );
    //         Session::flash('error','Invalid request');

    //     }

    //     return $response;
    // }


    public function filterMethod($request){
        $request = $request->all();

        $query = DB::table('patients_pop')
        ->select(
            'patients_pop.*',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'product_offers.id as offer_id',
            'product_offers.title as offer',
        )
        ->leftJoin('patients','patients.id','=', 'patients_pop.patient_id')
        ->leftJoin('product_offers','product_offers.id','=', 'patients_pop.offer_id')
        ->orderBy('patients_pop.created_at','desc');

        if(!empty($request['filter_uid'])){
            $query->where('patients.uid','=', $request['filter_uid']);
        }
        if(!empty($request['filter_startDate'])){
            $query->where('patients_pop.created_at','>=', $request['filter_startDate'].' 00:00:00');
        }
        if(!empty($request['filter_endDate'])){
            $query->where('patients_pop.created_at','<=', $request['filter_endDate'].' 23:59:59');
        }

        $result = $query->paginate(25);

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

            $i++;
        }

        $html = '<tr>
            <th>Date</th>
            <th>Patient</th>
            <th>POP</th>
            <th>POP Qty</th>
            <th>Order Qty</th>
            <th>Offer</th>
            <th class="center">Approval</th>
            <th class="center">Updated By</th>
            <th class="action">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr class="ajaxRow">

                    <td>'.date('d-M-Y', strtotime($row->pop_date)).'</td>
                    <td><a href="'.url('gdppa/patients/view/').'/'.$row->patient_id.'" target="_blank">'.$row->fname.' '.$row->mname.' '.$row->lname.' - '.$row->patient_uid.'</a></td>
                    <td><a href="uploads/pop/'.$row->pop_file1.'" target="_blank">'.$row->pop_file1.'</a></td>
                    <td>'.$row->pop_qty.'</td>
                    <td>'.$row->order_qty.'</td>
                    <td>'.$row->offer.'</td>
                    
                    <td class="center">';
                    if($row->approval_status=='no'){
                        $html .= '<span class="inactive">Pending</span>';
                    }else if($row->approval_status=='yes'){
                        $html .= '<span class="active">Approved</span><br>';
                        $html .= date('d-M-Y H:i', strtotime($row->approval_status_date));
                    }
                    $html .='</td>

                    <td>'.$row->updated_by.' <br> '.$row->updated_at.'</td>
                    <td class="action">
                        <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span><br>
                        <a href="'.url('gdppa/pop/view/'.$row->id).'" class="view_details">View Details</a><br>
                        <a href="'.url('gdppa/pop/edit/'.$row->id).'" class="edit_details">Edit Details</a>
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

    public function getData_productsByRx_method($rx_id){

        $data = DB::table('patients_rx')
        ->select(
            'patients_rx.*',
            'p1.product_name as rx_product_1',
            'p2.product_name as rx_product_2',
            'p3.product_name as rx_product_3',
            'p4.product_name as rx_product_4',
            'p5.product_name as rx_product_5',
        )
        ->leftJoin('products as p1', 'p1.id', '=', 'patients_rx.rx_product_id_1')
        ->leftJoin('products as p2', 'p2.id', '=', 'patients_rx.rx_product_id_2')
        ->leftJoin('products as p3', 'p3.id', '=', 'patients_rx.rx_product_id_3')
        ->leftJoin('products as p4', 'p4.id', '=', 'patients_rx.rx_product_id_4')
        ->leftJoin('products as p5', 'p5.id', '=', 'patients_rx.rx_product_id_5')
        ->where('patients_rx.id', $rx_id)
        // ->orderBy('patients_rx.id', 'desc')
        ->get();

        return $data;
    }

    public function getData_popProducts_method($dataID){

        $data = DB::table('patients_pop_products')
        ->select(
            'patients_pop_products.*',
            'products.product_name'
        )
        ->join('products','patients_pop_products.product_id','=', 'products.id')
        ->where('patients_pop_products.pop_id', $dataID)
        // ->orderBy('patients_rx.id', 'desc')
        ->get();

        return $data;
    }

    
}
