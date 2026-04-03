<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;

class Clientdashboard extends Model
{
    use HasFactory;

    

    public function getData_chart_method($year){

        $chart_data['patient_chart'] =  $this->getData_enrolledPatients_method($year);
        $chart_data['west_enrolment_chart'] =  $this->getData_zone_enrolment_chart_method($zone_id=1, $year);
        $chart_data['east_enrolment_chart'] =  $this->getData_zone_enrolment_chart_method($zone_id=2, $year);
        $chart_data['south1_enrolment_chart'] =  $this->getData_zone_enrolment_chart_method($zone_id=3, $year);
        $chart_data['south2_enrolment_chart'] =  $this->getData_zone_enrolment_chart_method($zone_id=4, $year);
        $chart_data['north_enrolment_chart'] =  $this->getData_zone_enrolment_chart_method($zone_id=5, $year);
        $chart_data['central_enrolment_chart'] =  $this->getData_zone_enrolment_chart_method($zone_id=6, $year);
        $chart_data['abmwise_enrolment_chart'] =  $this->getData_abmwise_enrolment_chart_method($year);

        return $chart_data;
    }

    public function getData_enrolledPatients_method($year){
        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');

        /***************total_enrolled_data******************/
        $result = DB::table('patients')
        ->select(DB::raw("(COUNT(*)) as count"),DB::raw("DATE_FORMAT(enrolment_date,'%b') as month"))    
        ->where('uid', '!=', NULL)
        ->whereYear('enrolment_date', $year)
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

        $chart_data = $total_patient_data;

        return $chart_data;
    }

    public function getData_zone_enrolment_chart_method($zone_id, $year){
        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');

        /***************total_enrolled_data******************/
        $result = DB::table('patients')
        ->select(DB::raw("(COUNT(*)) as count"), DB::raw("DATE_FORMAT(enrolment_date,'%b') as month"))
        ->LeftJoin('doctors', 'doctors.id','=','patients.doctor_id')
        ->LeftJoin('abm', 'abm.id','=','doctors.abm_id')
        ->where('patients.uid', '!=', NULL)
        ->where('abm.abm_manager_id','=', $zone_id)
        ->whereYear('patients.enrolment_date', $year)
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

        $chart_data = $total_patient_data;

        return $chart_data;
    }


    public function abmwise_enrolment_addMissingMonths($row_abm_array_value){

        $allMonths = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');

        $currentMonths = array_column($row_abm_array_value, 'month');
        $notIncludedMonth = array_diff($allMonths,$currentMonths);
        foreach ($notIncludedMonth as $month) {
            $missingMonths[] = [
                'abm_id' => $row_abm_array_value[0]['abm_id'],
                'abm_name' => $row_abm_array_value[0]['abm_name'],
                'patient_count' => 0,
                'month' => $month,
            ];
        }

        $abm_array_key_data = array_merge($row_abm_array_value, $missingMonths);

        usort($abm_array_key_data, function($a, $b) { 
          return strtotime($a['month']) - strtotime($b['month']); 
        });

        return $abm_array_key_data;

    }

    public function getData_abmwise_enrolment_chart_method($year){


        $allMonths = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');
        
        $result = DB::table('abm')
        ->LeftJoin('doctors', 'doctors.abm_id','=','abm.id')
        ->LeftJoin('patients', 'patients.doctor_id','=','doctors.id')
        ->select('abm.id', 'abm.fname', DB::raw("COUNT('patients.*') as patient_count"), DB::raw("DATE_FORMAT(patients.enrolment_date,'%b') as month"))
        ->where('patients.uid', '!=', NULL)
        ->whereYear('patients.enrolment_date', $year)
        ->groupBy('abm.id')
        ->groupBy('month')
        ->orderBy('abm.fname', 'asc')
        ->get();

        $data_array = array();
        foreach($result as $row){

            $last_id = $row->id;

            if($last_id == $row->id){
                $data_array[$last_id][] = array(
                    'abm_id'=>$row->id,
                    'abm_name'=>$row->fname,
                    'patient_count'=>$row->patient_count,
                    'month'=>$row->month,
                );
            }
        }


        $abm_data_array = array();
        foreach($data_array as $row_array_key => $row_array_value){

            $abm_data_array[$row_array_key] = $this->abmwise_enrolment_addMissingMonths($row_array_value);

        }

        return $abm_data_array;

    }


    public function getData_doctor_citywise_enrolment_chart_method($year){


        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');
        
        $result = DB::table('doctors')
        ->join('patients', 'patients.doctor_id','=','doctors.id')
        ->leftJoin('abm', 'abm.id', '=', 'doctors.abm_id')
        ->join('cities', 'cities.id', '=', 'doctors.clinic_city_id')
        ->join('states', 'states.id', '=', 'doctors.clinic_state_id')
        ->select('doctors.id', 'abm.fname as abm_name', 'cities.name as city', DB::raw("COUNT('patients.*') as patient_count"), DB::raw("DATE_FORMAT(patients.enrolment_date,'%b') as month"))
        ->where('patients.uid', '!=', NULL)
        ->whereYear('patients.enrolment_date', $year)
        ->groupBy('abm.id')
        ->groupBy('month')
        ->orderBy('city')
        ->get();

        $data_array = array();
        foreach($result as $row){

            $last_id = $row->id;

            if($last_id == $row->id){
                $data_array[$last_id][] = array(
                    'doctor_id'=>$row->id,
                    'abm_name'=>$row->abm_name,
                    'city'=>$row->city,
                    'patient_count'=>$row->patient_count,
                    'month'=>$row->month,
                );
            }
        }

        $city_data_array = array();
        foreach($data_array as $row_array_key => $row_array_value){

            $city_months = array();
            foreach($row_array_value as $row){
                $city_months[] = $row['month'];
            }

            foreach($month_names as $month_name){

                if(in_array($month_name, $city_months)){
                    $patient_count = $row['patient_count'];
                }else{
                    $patient_count = 0;
                }

                $city_data_array[$row_array_key][] = array(
                    'doctor_id' => $row['doctor_id'],
                    'abm_name' => $row['abm_name'],
                    'city' => $row['city'],
                    'patient_count' => $patient_count,
                    'month' => $month_name,
                );
            }
        }

        return $city_data_array;

    }


    public function getData_orders_dispatched_chart_method($year){


        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');
        
        $result = DB::table('orders')
        ->select(DB::raw("COUNT('orders.*') as orders_count"), DB::raw("DATE_FORMAT(orders.dispatch_date,'%b') as month"))
        ->where('orders.dispatch_date', '!=', NULL)
        ->whereYear('orders.dispatch_date', $year)
        ->groupBy('month')
        ->get();

        $data_array = array();
        foreach($result as $row){

            $data_array[$row->month] = array(
                'orders_count'=>$row->orders_count,
                'month'=>$row->month,
            );
        }

        foreach($data_array as $row_array_key => $row_array_value){
            $dispatched_months[] = $row_array_key;
        }

        foreach($month_names as $month_name){

            if(in_array($month_name, $dispatched_months)){
                $orders_count = $data_array[$month_name]['orders_count'];
            }else{
                $orders_count = 0;
            }

            $orders_data_array[] = array(
                'orders_count' => $orders_count,
                'month' => $month_name,
            );
        }

        return $orders_data_array;

    }


    public function getData_dropout_chart_method($year){
        $month_names = array('Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec');

        /***************total_enrolled_data******************/
        $result = DB::table('patients')
        ->select(DB::raw("(COUNT(*)) as count"), DB::raw("DATE_FORMAT(dropout_date,'%b') as month"))                
        ->where('patients.uid', '!=', NULL)
        ->where('patients.dropout_status', '=' , 'yes')
        ->whereYear('patients.dropout_date', $year)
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

        $chart_data = $total_patient_data;

        return $chart_data;
    }

    
}
