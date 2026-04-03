<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;

class Orders extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'status',
        'dispatch_via',
        'awb_no',
        'dispatch_date',
        'delivery_date',
        'delivery_confirmation_through',
        'created_at',
        'updated_at',
        'created_by',
        'updated_by'
    ];

    public function getTotalPurchasedQty($request){
        // Get total_purchased_qty
        $data = DB::table('patients_pop_products')
        ->select(
            DB::raw('SUM(patients_pop_products.product_qty) as total_purchased_qty'),
        )
        ->where('patient_id', $request['patient_id'])
        ->where('product_id', $request['product_id'])
        ->groupBy('patient_id')
        ->get();

        if($data->count() == 0){
            $total_purchased_qty = 0;
        }else{
            $total_purchased_qty = $data[0]->total_purchased_qty;
        }

        return $total_purchased_qty;
    }

    public function getAvailedOfferQty($request){
        $data = DB::table('orders')
        ->select(
            DB::raw('SUM(orders.order_qty * product_offers.buy_product_qty) as already_availed_qty'),
        )
        ->join('product_offers', 'orders.scheme_id', '=', 'product_offers.id')
        ->where('orders.patient_id', $request['patient_id'])
        ->where('product_offers.buy_product_id', $request['product_id'])
        ->where('orders.status', '!=', '5')
        ->groupBy('orders.scheme_id', 'product_offers.buy_product_id')
        ->get();

        if($data->count() == 0){
            $already_availed_qty = 0;
        }else{
            $already_availed_qty = $data[0]->already_availed_qty;
        }

        return $already_availed_qty;
        // print_r($data);
    }

    public function getRequestedOfferQty($request){
        $data = DB::table('product_offers')
        ->select(
            'product_offers.buy_product_qty',
        )
        ->where('buy_product_id', $request['product_id'])
        ->get()->first();

        if(empty($data)){
            $requested_offer_qty = 0;
        }else{
            $requested_offer_qty = $data->buy_product_qty * $request['order_qty'];
        }

        return $requested_offer_qty;
    }

    public function placeOrderMethod($request){
        $request = $request->all();

        $total_purchased_qty = $this->getTotalPurchasedQty($request);
        $already_availed_qty = $this->getAvailedOfferQty($request);
        $requested_offer_qty = $this->getRequestedOfferQty($request);

        // print_r($already_availed_qty);

        if(($total_purchased_qty - $already_availed_qty) < $requested_offer_qty){
            $response = array(
                'error' => true,
                'error_type' => 'form',
                'message' => 'Not Enough Products Purchased',
                'class' => 'alert alert-danger',
                'errors'=> ['offer' => 'Not Enough Products Purchased']
            );
        }else{
            DB::beginTransaction();

            try {

                $order_ref_id = date('Ymdhis');

                $patient_data = DB::table('patients')
                ->select('patients.id',
                'patients.uid',
                'patients.fname',
                'patients.mname',
                'patients.lname',
                'patients.mobile_no',
                'patients.mobile_alt_no',
                'patients.delivery_address',
                'patients.delivery_state_id',
                'patients.delivery_city_id',
                'patients.delivery_pincode',
                'patients.doctor_id',
                )
                ->where('patients.uid','!=', NULL )
                ->where('patients.id', $request['patient_id'])
                ->get();

                if($patient_data->count() > 0){

                    $patient_row = $patient_data->first();

                    $patient_name = '';
                    if($patient_row->fname!=NULL){
                        $patient_name = Crypt::decryptString($patient_row->fname);
                    }
                    if($patient_row->mname != NULL){
                        $patient_name .= ' '.Crypt::decryptString($patient_row->mname);
                    }
                    if($patient_row->lname != NULL){
                        $patient_name .= ' '.Crypt::decryptString($patient_row->lname);
                    }
					
					$patient_name = Crypt::encryptString($patient_name);
					
                    if($patient_row->mobile_no != NULL){
                        $mobile_no = $patient_row->mobile_no;
                    }
                    if($patient_row->mobile_alt_no != NULL){
                        $mobile_alt_no = $patient_row->mobile_alt_no;
                    }

                    $order_data = array(
                        'order_ref_id' => $order_ref_id,
                        'patient_id' => $patient_row->id,
                        'patient_uid' => $patient_row->uid,
                        'patient_fname' => $patient_name,
                        'patient_mobile_no' => $mobile_no,
                        'patient_alt_mobile_no' => $mobile_alt_no,
                        'patient_delivery_address' => $patient_row->delivery_address,
                        'patient_delivery_state_id' => $patient_row->delivery_state_id,
                        'patient_delivery_city_id' => $patient_row->delivery_city_id,
                        'patient_delivery_pincode' => $patient_row->delivery_pincode,
                        // 'patient_rx_id' => $request['rx_id'],
                        // 'patient_pop_id' => $request['pop_id'],
                        'doctor_id' => $patient_row->doctor_id,
                        // 'doctor_fname' => $patient_row->doctor_name,
                        // 'doctor_address' => $patient_row->clinic_address,
                        'scheme' => $request['offer'],
                        'scheme_id' => $request['offer_id'],
                        'order_qty' => $request['order_qty'],
                        'status' => '1',
                        'created_by' => Session::get('username'),
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_by' => Session::get('username'),
                        'updated_at' => date('Y-m-d H:i:s')
                    );

                    $order_query = DB::table('orders')->insert($order_data);

                    if($order_query){

                        $offers_data = DB::table('product_offers')
                        ->select('buy_product_id',
                        'buy_product_qty',
                        'get_product_1_id',
                        'get_product_1_qty',
                        'get_product_2_id',
                        'get_product_2_qty',
                        'get_product_3_id',
                        'get_product_3_qty'
                        )
                        ->where('id', $request['offer_id'])
                        ->get();

                        if($offers_data->count() > 0){

                            $offer_row = $offers_data->first();

                            $order_products = array(
                                $offer_row->get_product_1_id => $offer_row->get_product_1_qty,
                                $offer_row->get_product_2_id => $offer_row->get_product_2_qty,
                                $offer_row->get_product_3_id => $offer_row->get_product_3_qty,
                            );

                            foreach($order_products as $key => $value){
                                if($key!=0){
                                    $order_qty = ($value*$request['order_qty']);
                                    $orderProducts_data = array(
                                        'order_ref_id' => $order_ref_id,
                                        'product_id' => $key,
                                        'qty' => $order_qty
                                    );
                                    $insert_query = DB::table('orders_products')->insert($orderProducts_data);
                                    $lastInsertId = DB::getPdo()->lastInsertId();

                                    if($insert_query){

                                        // $inventory_data = DB::table('product_batches')
                                        // ->select('id','qty')
                                        // ->where('product_id', $key)
                                        // ->where('best_before_date', '>' , date('Y-m-d'))
                                        // ->where('qty', '>=' , $order_qty)
                                        // ->orderBy('best_before_date', 'asc')
                                        // ->get();

                                        // // var_dump($order_qty);

                                        // if($inventory_data->count() > 0){
                                        //     $inventory_row = $inventory_data->first();
                                        //     $new_stock = ( $inventory_row->qty - $order_qty );

                                        //     DB::table('product_batches')
                                        //     ->where('product_id', $key)
                                        //     ->where('id', $inventory_row->id)
                                        //     ->update(array('qty' => $new_stock));
                                        // }else{
                                        //     throw new \Exception('Not Enough Inventory for Product ID: ' . $key);
                                        // }

                                        // Get the total QTY for product across all batches
                                        $total_qty = DB::table('product_batches')
                                        ->where('product_id', $key)
                                        ->where('best_before_date', '>', date('Y-m-d'))
                                        ->sum('qty');

                                        // Next time add qty!=0 so not to loop through all rows

                                        // var_dump($total_qty);

                                        if ($total_qty >= $order_qty) {
                                            $inventory_data = DB::table('product_batches')
                                                                ->select('id', 'qty', 'batch_id')
                                                                ->where('product_id', $key)
                                                                ->where('best_before_date', '>', date('Y-m-d'))
                                                                ->orderBy('best_before_date', 'asc')
                                                                ->get();

                                            $batch_ids = []; // To collect batch IDs
                                            foreach ($inventory_data as $inventory_row) {
                                                if ($order_qty <= 0) {
                                                    break;
                                                }

                                                $deduct_qty = min($order_qty, $inventory_row->qty);
                                                $new_stock = $inventory_row->qty - $deduct_qty;
                                                $order_qty -= $deduct_qty;

                                                // Update the stock for the current batch
                                                DB::table('product_batches')
                                                    ->where('product_id', $key)
                                                    ->where('id', $inventory_row->id)
                                                    ->update(['qty' => $new_stock]);

                                                if($deduct_qty != 0){
                                                    // Collect batch ID
                                                    $batch_ids[] = $inventory_row->batch_id;
                                                }
                                            }

                                            // Store batch_ids as a comma-separated string in orders_products
                                            DB::table('orders_products')
                                                ->where('id', $lastInsertId)
                                                ->update(['batch_ids' => implode(',', $batch_ids)]);

                                        } else {
                                            throw new \Exception('Not Enough Inventory for Product ID: ' . $key);
                                        }

                                    }
                                }
                            }

                            // DB::commit();
                        }

                    }

                    // Commit transaction
                    DB::commit();

                    /*********log entry*********/
                    $log_data = array(
                        'message'=>'Order placed by '.Session::get('username'),
                    );
                    $this->logEntry_method($log_data);
                    /*********log entry*********/

                }

                $response = array(
                    'success' => true,
                    'message' => 'Patient approved',
                    'class' => 'alert alert-success'
                );
                Session::flash('success','Order has been placed');
                
            } catch (\Exception $e) {
                DB::rollBack();
                return [
                    'error' => true,
                    'error_type' => 'form',
                    'message' => $e->getMessage(),
                    'class' => 'alert alert-danger',
                    'errors'=> ['offer' => 'Not Enough Inventory for this Product']
                ];
            }
        }

        return $response;
    }


    public function getData_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            'patients_rx.rx_file1',
            // 'patients.uid as patient_uid',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->groupBy('orders.id')
        ->orderBy('orders.id', 'desc')
        ->paginate(25);

        $i = 0;
        foreach($data as $row){

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        return $data;
    }


    public function getData_placed_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            // 'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->where('orders.status', 1)
        ->groupBy('orders.id')
        ->orderBy('orders.id', 'desc')
        ->paginate(25);

        $i = 0;
        foreach($data as $row){

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        return $data;
    }


    public function getData_pending_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            // 'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->where('orders.status', 2)
        ->groupBy('orders.id')
        ->orderBy('orders.id', 'desc')
        ->paginate(25);

        $i = 0;
        foreach($data as $row){

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        return $data;
    }


    public function getData_dispatched_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            // 'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->where('orders.status', 3)
        ->groupBy('orders.id')
        ->orderBy('orders.id', 'desc')
        ->paginate(25);

        $i = 0;
        foreach($data as $row){

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        return $data;
    }


    public function getData_delivered_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            // 'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->where('orders.status', 4)
        ->groupBy('orders.id')
        ->orderBy('orders.id', 'desc')
        ->paginate(25);

        $i = 0;
        foreach($data as $row){

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        return $data;
    }


    public function getData_cancelled_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            // 'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->where('orders.status', 5)
        ->groupBy('orders.id')
        ->orderBy('orders.id', 'desc')
        ->paginate(25);

        $i = 0;
        foreach($data as $row){

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $data[$i]->patient_fname = $patient_fname;
            }
            if($row->patient_mobile_no!=NULL){
                $data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        return $data;
    }

    public function getData_ordered_one_method(){

        $data = DB::table('orders')
        ->select(DB::raw('orders.*, patients.uid as patient_uid, order_status.order_status'))
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->groupBy('orders.patient_id')
        ->orderBy('orders.id', 'desc')
        ->havingRaw('COUNT(orders.patient_id) = 1')
        ->paginate(50);

        return $data;
    }

    public function getData_ordered_two_method(){

        $data = DB::table('orders')
        ->select(DB::raw('orders.*, patients.uid as patient_uid, order_status.order_status'))
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->groupBy('orders.patient_id')
        ->orderBy('orders.id', 'desc')
        ->havingRaw('COUNT(orders.patient_id) = 2')
        ->paginate(50);

        return $data;
    }


    public function getData_orderDetails_method($dataID){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme_offer',
            'order_status.order_status',
        )
        ->leftJoin('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->leftJoin('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->join('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'patients_rx.patient_id', '=', 'orders.patient_id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->where('orders.id', $dataID)
        ->get()->first();

        if($data->patient_fname!=NULL){
            $fname_array = explode(' ', $data->patient_fname);
            $patient_fname = '';
            foreach($fname_array as $value){
                $patient_fname .=  Crypt::decryptString($value).' ';
            }

            $data->patient_fname = $patient_fname;
        }
        if($data->patient_mobile_no!=NULL){
            $data->patient_mobile_no = Crypt::decryptString($data->patient_mobile_no);
        }
        if($data->patient_alt_mobile_no!=NULL){
            $data->patient_alt_mobile_no = Crypt::decryptString($data->patient_alt_mobile_no);
        }

        return $data;
    }


    public function getData_doctorDetails_method($doctorID){

        $data = DB::table('doctors')
        ->select(
            'doctors.fname as doctor_fname',
            'doctors.clinic_address as doctor_address',
            'cities.name as doctor_city',
            'states.name as doctor_state',
        )
        ->leftJoin('cities', 'cities.id', '=', 'doctors.clinic_city_id')
        ->leftJoin('states', 'states.id', '=', 'doctors.clinic_state_id')
        ->where('doctors.id', $doctorID)
        ->first();

        return $data;
    }


    public function getData_orderProducts_method($orderRefID){

        $data = DB::table('orders_products')
        ->select(
            'orders_products.*',
            'products.product_name',
        )
        ->join('orders', 'orders.order_ref_id', '=', 'orders_products.order_ref_id')
        ->join('products', 'products.id', '=', 'orders_products.product_id')
        ->where('orders_products.order_ref_id', $orderRefID)
        ->get();

        return $data;
    }

    public function getData_registeredorders_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state'
        )
        ->join('cities', 'cities.id', '=', 'orders.comm_city_id')
        ->join('states', 'states.id', '=', 'orders.comm_state_id')
        ->where('orders.uid', null)
        ->orderBy('orders.id', 'desc')
        ->paginate(10);

        return $data;
    }

    public function getData_waitingApprovalsorders_method(){

        $data = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state'
        )
        ->join('cities', 'cities.id', '=', 'orders.comm_city_id')
        ->join('states', 'states.id', '=', 'orders.comm_state_id')
        ->where('orders.for_approval', 'sent')
        ->where('orders.approval_status', 'no')
        ->orderBy('orders.id', 'desc')
        ->paginate(10);

        return $data;
    }


    public function logEntry_method($log_data){
        $log_data['created_at'] = date('Y-m-d H:i:s');
        $log_data['created_by'] = Session::get('username');
        DB::table('log_activities')->insert($log_data);
    }

    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'dispatch_via' => $request['dispatch_via'],
            'awb_no' => $request['awb_no'],
            'dispatch_date' => $request['dispatch_date'],
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){

            DB::table('orders')
            ->where('id', $request['dataID'])
            ->update($data);
            

            /*********log entry*********/
            $log_data = array(
                'message'=>'Dispatch Details Updated'
            );
            $this->logEntry_method($log_data);
            /*********log entry*********/


            $response = array(
                'success' => true,
                'message' => 'Dispatch Details Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Dispatch Details Updated');

        }

        return $response;
    }


    public function getData_ordersByID_method($result){

        $patientIDs = array();
        foreach($result as $row){
            $patientIDs[] = $row->id;
        }

        $data = DB::table('orders')
        ->select(
            'orders.order_ref_id',
            'orders.created_by',
        )
        ->whereIn('patient_id', $patientIDs)
        ->orderBy('orders.id', 'desc')
        ->paginate(2);

        return $data;
    }

    public function cancelOrderMethod($request){
        $request = $request->all();

        $data = array(
            'status' => 5,
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('orders')
        ->where('order_ref_id', $request['order_ref_id'])
        ->update($data);


        /***Stock qty increment**/
        // $op_data = DB::table('orders_products')
        // ->select(
        //     'orders_products.product_id',
        //     'orders_products.qty',
        // )
        // ->where('order_ref_id', $request['order_ref_id'])
        // ->orderBy('orders_products.id', 'asc')
        // ->get();

        // foreach($op_data as $op_row){

        //     $pb_data = DB::table('product_batches')
        //     ->select(
        //         'product_batches.id',
        //     )
        //     ->where('product_batches.product_id', $op_row->product_id)
        //     ->where('product_batches.best_before_date', '>' , date('Y-m-d'))
        //     ->where('qty', '>' , 0)
        //     ->orderBy('best_before_date', 'asc')
        //     ->get();

        //     if($pb_data->count() > 0){

        //         $pb_data_row = $pb_data->first();

        //         DB::table('product_batches')
        //         ->where('product_batches.id', $pb_data_row->id)
        //         ->update(array('qty' => DB::raw('qty + '.$op_row->qty)));

        //     }
            
        // }

        $op_data = DB::table('orders_products')
        ->select('product_id', 'qty', 'batch_ids')
        ->where('order_ref_id', $request['order_ref_id'])
        ->orderBy('id')
        ->get();

        foreach($op_data as $op_row){

            // $batch_ids = explode(',', $op_row->batch_ids);
            $batch_ids = array_filter(explode(',', $op_row->batch_ids));

            if(!empty($batch_ids)){
                $batches_data = DB::table('product_batches')
                    ->select('id')
                    ->whereIn('batch_id', $batch_ids)
                    ->orderByDesc('best_before_date')
                    ->get();

                if($batches_data->count() > 0){

                    $pb_data_row = $batches_data->first();

                    DB::table('product_batches')
                    ->where('id', $pb_data_row->id)
                    ->update(['qty' => DB::raw('qty + '.(int)$op_row->qty)]);

                }
            }
            
        }
        /***Stock qty increment**/


        /*********log entry*********/
        $log_data = array(
            'message'=>'Order has been cancelled. Ref #'.$request['order_ref_id']
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/

        $response = array(
            'success' => true,
            'message' => 'Order has been cancelled. Ref #'.$request['order_ref_id'],
            'class' => 'alert alert-success'
        );
        Session::flash('success','Cancelled the order ref #'.$request['order_ref_id']);

        return $response;
    }

    public function approveOrderMethod($request){
        $request = $request->all();

        $data = array(
            'status' => 2,
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('orders')
        ->where('order_ref_id', $request['order_ref_id'])
        ->update($data);




        /*********log entry*********/
        $log_data = array(
            'message'=>'Order has been approved. Ref #'.$request['order_ref_id']
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/

        $response = array(
            'success' => true,
            'message' => 'Order has been approved. Ref #'.$request['order_ref_id'],
            'class' => 'alert alert-success'
        );
        Session::flash('success','Order Approved Ref #'.$request['order_ref_id']);

        return $response;
    }
    
    public function updateDeliveryMethod($request){
        $request = $request->all();

        $data = array(
            'delivery_date' => $request['delivery_date'],
            'delivery_confirmation_through' => $request['delivery_confirmation_through'],
            'delivery_comment' => $request['delivery_comment'],
            'delivery_updated_at' => date('Y-m-d H:i:s'),
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        DB::table('orders')
        ->where('order_ref_id', $request['order_ref_id'])
        ->update($data);

        /*********log entry*********/
        $log_data = array(
            'message'=>'Order has been delivered. Ref #'.$request['order_ref_id']
        );
        $this->logEntry_method($log_data);
        /*********log entry*********/

        $response = array(
            'success' => true,
            'message' => 'Order has been delivered. Ref #'.$request['order_ref_id'],
            'class' => 'alert alert-success'
        );
        Session::flash('delivery_success','Order delivered. ref #'.$request['order_ref_id']);

        return $response;
    }


    public function filterMethod($request){
        $request = $request->all();

        $filter_start_date = date('Y-m-d', strtotime('-1 day', strtotime($request['filter_startDate'])));

        $query = DB::table('orders')
        ->select(
            'orders.*',
            'cities.name as city',
            'states.name as state',
            'patients.uid as patient_uid',
            'patients_rx.rx_file1',
            'product_offers.title as scheme',
            'order_status.order_status',
        )
        ->join('cities', 'cities.id', '=', 'orders.patient_delivery_city_id')
        ->join('states', 'states.id', '=', 'orders.patient_delivery_state_id')
        ->leftJoin('patients', 'orders.patient_id', '=', 'patients.id')
        ->leftJoin('patients_rx', 'orders.patient_rx_id', '=', 'patients_rx.id')
        ->leftJoin('patients_pop', 'patients_pop.id', '=', 'orders.patient_pop_id')
        ->join('product_offers', 'product_offers.id', '=', 'orders.scheme_id')
        ->join('order_status', 'order_status.id', '=', 'orders.status')
        ->orderBy('orders.id', 'desc');

        if(!empty($request['filter_startDate'])){
            $query->where('orders.created_at','>=', $filter_start_date.' 00:00:00');
        }
        if(!empty($request['filter_endDate'])){
            $query->where('orders.created_at','<=', $request['filter_endDate'].' 23:59:59');
        }
        if(!empty($request['filter_orderRefID'])){
            $query->where('orders.order_ref_id','like', '%'.$request['filter_orderRefID'].'%');
        }
        if(!empty($request['filter_orderStatus'])){
            if($request['filter_orderStatus']=='Placed'){
                $query->where('orders.status', '=' , 1);
            }
            if($request['filter_orderStatus']=='Pending'){
                $query->where('orders.status', '=' , 2);
            }
            if($request['filter_orderStatus']=='Dispatched'){
                $query->where('orders.status', '=' , 3);
            }
            if($request['filter_orderStatus']=='Delivered'){
                $query->where('orders.status', '=' , 4);
            }
            if($request['filter_orderStatus']=='Cancelled'){
                $query->where('orders.status', '=' , 5);
            }
        }
        if(!empty($request['filter_patientUID'])){
            $query->where('patients.uid','like', '%'.$request['filter_patientUID'].'%');
        }

        $result = $query->get();

        $i = 0;
        $filter_data = array();
        foreach($result as $row){

            $filter_data[] = $row;

            if($row->patient_fname!=NULL){
                $fname_array = explode(' ', $row->patient_fname);
                $patient_fname = '';
                foreach($fname_array as $value){
                    $patient_fname .=  Crypt::decryptString($value).' ';
                }

                $filter_data[$i]->patient_fname = $patient_fname;
            }            
            if($row->patient_mobile_no!=NULL){
                $filter_data[$i]->patient_mobile_no = Crypt::decryptString($row->patient_mobile_no);
            }
            if($row->patient_alt_mobile_no!=NULL){
                $filter_data[$i]->patient_alt_mobile_no = Crypt::decryptString($row->patient_alt_mobile_no);
            }

            $i++;
            
        }

        $html = '<tr>
            <th>DATE</th>
            <th class="col-sm-2">ORDER DETAILS</th>
            <th class="col-sm-2">USER DETAILS</th>
            <th>POP</th>
            <th class="col-sm-3">SCHEME</th>
            <th class="center">STATUS</th>
            <th class="center">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr class="ajaxRow">
                    <td>'.date('d-M-Y', strtotime($row->created_at)).'</td>
                    <td>
                        <strong>ID</strong><br>
                        #'.$row->order_ref_id.'<br>
                    </td>
                    <td>
                        <a href="'.url('gdppa/patients/view/'.$row->patient_id).'" target="_blank">'.$row->patient_fname.' - '.$row->patient_uid.'</a><br>
                        <strong>Mobile</strong><br>
                        '.$row->patient_mobile_no.' / '.$row->patient_alt_mobile_no.'<br>
                        <strong>Address</strong><br>
                        '.$row->patient_delivery_address.'<br>
                        <strong>City</strong>: '.$row->city.'<br>
                        <strong>State</strong>: '.$row->state.'<br>
                        <strong>Pincode</strong>: '.$row->patient_delivery_pincode.'<br>
                    </td>
                    <td><a href="'.url('gdppa/pop/view/'.$row->patient_pop_id).'" target="_blank">View</a></td>
                    <td>'.$row->scheme.'</td>
                    <td class="center">';

                if($row->order_status=='processing'){
                    $html .= '<span class="order_pending">'.$row->order_status.'</span>';
                }else if($row->order_status=='placed'){
                    $html .= '<span class="order_dispatched">'.$row->order_status.'</span>';
                }else if($row->order_status=='dispatched'){
                    $html .= '<span class="order_dispatched">'.$row->order_status.'</span>';
                }else if($row->order_status=='delivered'){
                    $html .= '<span class="order_delivered">'.$row->order_status.'</span>';
                }else if($row->order_status=='cancelled'){
                    $html .= '<span class="order_cancelled">'.$row->order_status.'</span>';
                }

                $html .= '</td>
                    <td class="center">
                        <!-- <span class="checkbox">
                            <input name="dataID" class="styled" type="checkbox" value="'.$row->id.'">
                            <label for="checkbox1"></label>
                        </span><br> -->
                        <a href="'.url('gdppa/orders/view/'.$row->id).'" class="view_details">View Details</a><br>';

                $userType = Session::get('userType');
                if(in_array($userType, array('superadmin','manager','executive'))){
                    $html .= '<a href="'.url('gdppa/orders/editDelivery/'.$row->id).'" class="edit_details">Edit Details</a>';
                }else if(in_array($userType, array('superadmin','manager','warehouse_manager'))){
                    $html .= '<a href="'.url('gdppa/orders/edit/'.$row->id).'" class="edit_details">Edit Details</a>';
                }

                $html .= '</td>

                </tr>';
            }

        }else{

            $html .= '<tr>
                <td colspan="6" class="no_records">No records found</td>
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
