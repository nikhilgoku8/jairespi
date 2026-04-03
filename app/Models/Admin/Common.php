<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Carbon\Carbon;

class Common extends Model
{
    use HasFactory;

    public function getData_countries_method(){
        $data = DB::table('countries')
        ->select(
            'countries.id',
            'countries.name',
        )
        ->orderBy('countries.name')
        ->get();

        return $data;
    }

    public function getData_states_method($country_id){
        $data = DB::table('states')
        ->select(
            'states.id',
            'states.name',
        )
        ->where('states.country_id', $country_id)
        ->orderBy('states.name')
        ->get();

        return $data;
    }

    public function getData_cities_method($state_id){
        $data = DB::table('cities')
        ->select(
            'cities.id',
            'cities.name',
        )
        ->where('cities.state_id', $state_id)
        ->orderBy('cities.name')
        ->get();

        return $data;
    }

    public function getData_appointments_method($dataID){  

        $data = DB::table('appointments')
        ->select(
            'appointments.id',
            'appointments.appointment_type',
            'appointments.appointment_date',
            'appointments.appointment_time',
            'appointments.status',
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->leftJoin('patients', 'patients.id', '=', 'appointments.patient_id')
        ->where('appointments.patient_id', $dataID)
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

    public function getData_ApmtTimeSlots_method($apmt_type, $apmt_date){  

        $query = DB::table('time_slots')
        ->select(
            'time_slots.time_slot',
            'time_slots.title',
        )
        ->whereNotIn('time_slot', function($query2) use ($apmt_date){
            $query2->select('appointment_time')
            ->from('appointments')
            ->where('appointment_date', $apmt_date);
        });

        if($apmt_date == date('Y-m-d')){
            $current_hour = date('h');
            $buffer_hour = $current_hour + 3;
            if($buffer_hour <= 6){
                $query->where('time_slots.time_slot' ,'<=', $buffer_hour);
            }else{
                $query->where('time_slots.time_slot' ,'=', 0);
            }
        }


        $data = $query->get();

        return $data;
    }

    public function getData_productcategories_method(){
        $data = DB::table('product_categories')
        ->select(
            'product_categories.id',
            'product_categories.parent_id',
            'product_categories.category',
        )
        ->where('product_categories.status', 's_act')
        ->orderBy('product_categories.category')
        ->get();

        return $data;
    }

    public function getData_doctors_method(){
        $data = DB::table('doctors')
        ->select(
            'doctors.id',
            'doctors.fname',
            'doctors.clinic_name',
            'states.zone as zone',
            'cities.name as city'
        )
        ->join('states', 'states.id','=','doctors.clinic_state_id')
        ->join('cities', 'cities.id','=','doctors.clinic_city_id')
        ->orderBy('doctors.fname')
        ->get();

        return $data;
    }

    public function getData_devices_method(){
        $data = DB::table('devices')
        ->select(
            'devices.id',
            'devices.device',
        )
        ->orderBy('devices.device')
        ->get();

        return $data;
    }

    public function getData_vendors_method(){
        $data = DB::table('vendors')
        ->select(
            'vendors.id',
            'vendors.vendor_name',
        )
        ->orderBy('vendors.vendor_name')
        ->get();

        return $data;
    }

    public function getData_products_method(){
        $data = DB::table('products')
        ->select(
            'products.id',
            'products.product_name',
        )
        ->where('products.status','s_act')
        ->orderBy('products.product_name')
        ->get();

        return $data;
    }

    public function getData_orderStatus_method(){

        $data = DB::table('order_status')
        ->select(
            'order_status.*'
        )
        ->orderBy('order_status.id', 'asc')
        ->get();

        return $data;
    }

    public function getData_dropout_reasons_method(){

        $data = DB::table('dropout_reasons')
        ->select(
            'dropout_reasons.*'
        )
        ->orderBy('dropout_reasons.id', 'asc')
        ->get();

        return $data;
    }

    public function getData_task_count_method($patient_id){

        $count_task = DB::table('tasks')
        ->select(
            'tasks.id'
        )
        ->where('tasks.patient_id', $patient_id)
        ->get()->count();

        return $count_task;
    }

    public function getData_patient_basic($patientID){

        $data = DB::table('patients')
        ->select(
            'patients.id as patient_id',
            'patients.uid as patient_uid',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->where('patients.id', $patientID)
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

    public function getData_total_patients(){

        $data = DB::table('patients')
        ->count();

        return $data;
    } 

    public function getData_patients_active(){

        $data = DB::table('patients')
        ->where('patients.uid', '!=' , NULL)
        ->where('patients.for_approval', '=' , 'sent')
        ->where('patients.approval_status', '=' , 'yes')
        ->where('patients.dropout_status', '=' , 'no')
        ->count();

        return $data;
    } 

    public function getData_patients_completed(){

        $data = DB::table('patients')
        ->where('patients.uid', '!=' , NULL)
        ->where('patients.enrolment_date', '<=' , Carbon::now()->subDays(100)->toDateTimeString())
        ->where('patients.dropout_status', '=' , 'no')
        ->count();

        return $data;
    }

    public function getData_patients_enrolled(){

        $data = DB::table('patients')
        ->where('patients.uid', '!=' , NULL)
        ->count();

        return $data;
    }

    public function getData_patients_registered(){

        $data = DB::table('patients')
        ->where('patients.for_approval', '=' , NULL)
        ->where('patients.approval_status', '=' , 'no')
        ->count();

        return $data;
    }

    public function getData_patients_dropout(){

        $data = DB::table('patients')
        ->where('patients.dropout_status', '=' , 'yes')
        ->count();

        return $data;
    }

    public function getData_patients_waiting(){

        $data = DB::table('patients')
        ->where('patients.for_approval', '=' , 'sent')
        ->where('patients.approval_status', '=' , 'no')
        ->where('patients.reject_status', '=' , 'no')
        ->count();

        return $data;
    }

    public function getData_patients_rejected(){

        $data = DB::table('patients')
        ->where('patients.reject_status', '=' , 'yes')
        ->count();

        return $data;
    }

    public function getData_total_pop(){

        $data = DB::table('patients_pop')
        ->count();

        return $data;
    }

    public function getData_total_pop_one(){

        $data = DB::table('patients_pop')
        ->select(DB::raw("COUNT(patient_id) total_count"))
        ->groupBy("patient_id")
        ->havingRaw("COUNT(patient_id) = 1")
        ->get();

        return count($data);
    }

    public function getData_total_pop_two(){

        $data = DB::table('patients_pop')
        ->select(DB::raw("COUNT(patient_id) total_count"))
        ->groupBy("patient_id")
        ->havingRaw("COUNT(patient_id) = 2")
        ->get();

        return count($data);
    }

    public function getData_total_pop_pending(){

        $data = DB::table('patients_pop')
        ->where('approval_status', '=' , 'no')
        ->count();

        return $data;
    }

    public function getData_total_orders(){

        $data = DB::table('orders')
        ->where('status', '!=', 4)
        ->count();

        return $data;
    }

    public function getData_orders_completed(){

        $data = DB::table('orders')
        ->where('orders.status', 2)
        ->count();

        return $data;
    }

    public function getData_orders_delivered(){

        $data = DB::table('orders')
        ->where('orders.status', 3)
        ->count();

        return $data;
    }

    public function getData_orders_pending(){

        $data = DB::table('orders')
        ->where('orders.status', 1)
        ->count();

        return $data;
    }

    public function getData_total_doctors(){

        $data = DB::table('doctors')
        ->count();

        return $data;
    }

    public function getData_total_vendors(){

        $data = DB::table('vendors')
        ->count();

        return $data;
    }

    public function getData_low_inventory(){

        $data = DB::table('product_batches')
        ->select(
            'product_batches.product_id',
            'products.product_name',
            DB::raw('SUM(product_batches.qty) as total_qty')
        )
        ->join('products','products.id','=', 'product_batches.product_id')
        ->groupBy('product_batches.product_id')
        ->groupBy('products.product_name')
        ->havingRaw('total_qty < ?', [1500])
        ->get();

        return $data;
    }

    public function getData_total_patients_ordered(){

        $data = DB::table('patients')
        ->join('orders','orders.patient_id','=', 'patients.id')
        ->where('orders.status', '=' , 3)
        ->count();

        return $data;
    }

    public function getData_total_patients_ordered_one(){

        $data = DB::table('patients')
        ->select(DB::raw("COUNT(patient_id) total_count"))
        ->join('orders','orders.patient_id','=', 'patients.id')
        ->groupBy("orders.patient_id")
        ->havingRaw("COUNT(patient_id) = 1")
        ->get();

        return count($data);
    }

    public function getData_total_patients_ordered_two(){

        $data = DB::table('patients')
        ->select(DB::raw("COUNT(patient_id) total_count"))
        ->join('orders','orders.patient_id','=', 'patients.id')
        ->groupBy("orders.patient_id")
        ->havingRaw("COUNT(patient_id) = 2")
        ->get();

        return count($data);
    }

    public function getData_total_patients_unordered(){

        $data = DB::table('patients')
        ->select(
            'patients.id',
            'patients.fname',
            'orders.id as order_id'
        )
        ->LeftJoin('orders','orders.patient_id','=', 'patients.id')
        ->get();

        $count = 0;
        foreach($data as $row){
            if($row->order_id==NULL){
               $count += 1; 
            }
        }

        return $count;
    }

    public function getData_logActivities_method(){

        $data = DB::table('log_activities')
        ->select(
            'log_activities.*'
        )
        ->orderBy('log_activities.id','desc')
        ->paginate(50);

        return $data;
    }



    public function getData_chart_method(){

        $chart_data['patient_chart'] =  $this->getData_patient_chart_method();
        $chart_data['pop_chart'] =  $this->getData_pop_chart_method();

        return $chart_data;
    }

    public function getData_patient_chart_method(){
        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');

        /***************total_patient_data******************/
        $result = DB::table('patients')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(created_at,'%b') as month"))                
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get();

        $data = array();
        foreach($result as $row){
            $data[$row->month] = $row->count;
        }

        $total_patient_data = array();
        foreach($month_names as $month_name){
            if(!empty($data[$month_name])){
                $month = $month_name;
                $count = $data[$month_name];
            }else{
                $month = $month_name;
                $count = 0;
            }

            $total_patient_data[] = array(
                'group' => 'Total',
                'month' => $month,
                'count' => $count
            );
        }


        /***************waiting_patient_data******************/
        $result = DB::table('patients')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(created_at,'%b') as month"))        
        ->where('for_approval', 'sent')
        ->where('approval_status', 'no')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get();

        $data = array();
        foreach($result as $row){
            $data[$row->month] = $row->count;
        }

        $waiting_patient_data = array();
        foreach($month_names as $month_name){
            if(!empty($data[$month_name])){
                $month = $month_name;
                $count = $data[$month_name];
            }else{
                $month = $month_name;
                $count = 0;
            }

            $waiting_patient_data[] = array(
                'group' => 'Waiting',
                'month' => $month,
                'count' => $count
            );
        }


        /***************active_patient_data******************/
        $result = DB::table('patients')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(created_at,'%b') as month"))        
        ->where('for_approval', 'sent')
        ->where('approval_status', 'yes')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get();

        $data = array();
        foreach($result as $row){
            $data[$row->month] = $row->count;
        }

        $active_patient_data = array();
        foreach($month_names as $month_name){
            if(!empty($data[$month_name])){
                $month = $month_name;
                $count = $data[$month_name];
            }else{
                $month = $month_name;
                $count = 0;
            }

            $active_patient_data[] = array(
                'group' => 'Active',
                'month' => $month,
                'count' => $count
            );
        }

        $chart_data = array_merge($total_patient_data, $waiting_patient_data);
        $chart_data = array_merge($chart_data, $active_patient_data);

        // echo '<pre>';
        // print_r($chart_data);
        // echo '</pre>';

        return $chart_data;
    }



    public function getData_pop_chart_method(){
        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');

        /***************total_pop_data******************/
        $result = DB::table('patients_pop')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(created_at,'%b') as month"))
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get();

        $data = array();
        foreach($result as $row){
            $data[$row->month] = $row->count;
        }

        $total_pop_data = array();
        foreach($month_names as $month_name){
            if(!empty($data[$month_name])){
                $month = $month_name;
                $count = $data[$month_name];
            }else{
                $month = $month_name;
                $count = 0;
            }

            $total_pop_data[] = array(
                'group' => 'Total',
                'month' => $month,
                'count' => $count
            );
        }


        /***************waiting_pop_data******************/
        $result = DB::table('patients_pop')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(created_at,'%b') as month"))
        ->where('for_approval', 'sent')
        ->where('approval_status', 'no')                
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get();

        $data = array();
        foreach($result as $row){
            $data[$row->month] = $row->count;
        }

        $waiting_pop_data = array();
        foreach($month_names as $month_name){
            if(!empty($data[$month_name])){
                $month = $month_name;
                $count = $data[$month_name];
            }else{
                $month = $month_name;
                $count = 0;
            }

            $waiting_pop_data[] = array(
                'group' => 'Waiting',
                'month' => $month,
                'count' => $count
            );
        }


        /***************approved_pop_data******************/
        $result = DB::table('patients_pop')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(created_at,'%b') as month"))
        ->where('for_approval', 'sent')
        ->where('approval_status', 'yes')                
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->get();

        $data = array();
        foreach($result as $row){
            $data[$row->month] = $row->count;
        }

        $approved_pop_data = array();
        foreach($month_names as $month_name){
            if(!empty($data[$month_name])){
                $month = $month_name;
                $count = $data[$month_name];
            }else{
                $month = $month_name;
                $count = 0;
            }

            $approved_pop_data[] = array(
                'group' => 'Approved',
                'month' => $month,
                'count' => $count
            );
        }


        $chart_data = array_merge($total_pop_data, $waiting_pop_data);
        $chart_data = array_merge($chart_data, $approved_pop_data);

        return $chart_data;
    }

    
}
