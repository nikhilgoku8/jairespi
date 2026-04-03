<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Common;
use App\Models\Admin\Patients;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Sendemail;
use Illuminate\Support\Facades\Crypt;

class DashboardController extends Controller
{

    public function index(Request $request){
        $commonModel = new Common();
        $patientsModel = new Patients();

        $this->data['total_patients'] = $commonModel->getData_total_patients();
        $this->data['patients_active'] = $commonModel->getData_patients_active();
        $this->data['patients_completed'] = $commonModel->getData_patients_completed();
        $this->data['patients_enrolled'] = $commonModel->getData_patients_enrolled();
        $this->data['patients_registered'] = $commonModel->getData_patients_registered();
        $this->data['patients_dropout'] = $commonModel->getData_patients_dropout();
        $this->data['patients_waiting'] = $commonModel->getData_patients_waiting();
        $this->data['patients_rejected'] = $commonModel->getData_patients_rejected();
        $this->data['total_pop'] = $commonModel->getData_total_pop();
        $this->data['total_pop_one'] = $commonModel->getData_total_pop_one();
        $this->data['total_pop_two'] = $commonModel->getData_total_pop_two();
        $this->data['total_pop_pending'] = $commonModel->getData_total_pop_pending();
        $this->data['total_orders'] = $commonModel->getData_total_orders();
        $this->data['orders_completed'] = $commonModel->getData_orders_completed();
        $this->data['orders_delivered'] = $commonModel->getData_orders_delivered();
        $this->data['orders_pending'] = $commonModel->getData_orders_pending();
        $this->data['total_doctors'] = $commonModel->getData_total_doctors();
        $this->data['total_vendors'] = $commonModel->getData_total_vendors();
        $this->data['low_inventory'] = $commonModel->getData_low_inventory();
        $this->data['total_patients_ordered'] = $commonModel->getData_total_patients_ordered();
        // $this->data['total_patients_ordered_one'] = $commonModel->getData_total_patients_ordered_one();
        // $this->data['total_patients_ordered_two'] = $commonModel->getData_total_patients_ordered_two();
        $this->data['total_patients_unordered'] = $commonModel->getData_total_patients_unordered();

        $this->data['result_chart'] = $commonModel->getData_chart_method();

        $this->data['result_patients'] = $patientsModel->getData_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result_patients']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result_patients']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result_patients']);

        return view('admin/dashboard', $this->data);
    }

    public function export(Request $request){
        $commonModel = new Common();
        $patientsModel = new Patients();

        $this->data['total_patients'] = $commonModel->getData_total_patients();
        $this->data['patients_active'] = $commonModel->getData_patients_active();
        $this->data['patients_enrolled'] = $commonModel->getData_patients_enrolled();
        $this->data['patients_registered'] = $commonModel->getData_patients_registered();
        $this->data['patients_dropout'] = $commonModel->getData_patients_dropout();
        $this->data['patients_waiting'] = $commonModel->getData_patients_waiting();
        $this->data['patients_rejected'] = $commonModel->getData_patients_rejected();
        $this->data['total_pop'] = $commonModel->getData_total_pop();
        $this->data['total_pop_one'] = $commonModel->getData_total_pop_one();
        $this->data['total_pop_two'] = $commonModel->getData_total_pop_two();
        $this->data['total_pop_pending'] = $commonModel->getData_total_pop_pending();
        $this->data['total_orders'] = $commonModel->getData_total_orders();
        $this->data['orders_completed'] = $commonModel->getData_orders_completed();
        $this->data['orders_delivered'] = $commonModel->getData_orders_delivered();
        $this->data['orders_pending'] = $commonModel->getData_orders_pending();
        $this->data['total_doctors'] = $commonModel->getData_total_doctors();
        $this->data['total_vendors'] = $commonModel->getData_total_vendors();
        $this->data['low_inventory'] = $commonModel->getData_low_inventory();
        $this->data['total_patients_ordered'] = $commonModel->getData_total_patients_ordered();
        $this->data['total_patients_unordered'] = $commonModel->getData_total_patients_unordered();

        $this->data['result_chart'] = $commonModel->getData_chart_method();

        $this->data['result_patients'] = $patientsModel->getData_method();
        $this->data['patients_rx'] = $patientsModel->getData_rxByID_method($this->data['result_patients']);
        $this->data['patients_pop'] = $patientsModel->getData_popByID_method($this->data['result_patients']);
        $this->data['orders'] = $patientsModel->getData_ordersByID_method($this->data['result_patients']);

        return view('admin/export/dashboard_export', $this->data);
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
    
    public function log_activities(request $request){
        $request = $request->all();
        
        $commonModel = new Common();
        $this->data['result'] = $commonModel->getData_logActivities_method();
        return view('admin/log_activities', $this->data);
    }




}
