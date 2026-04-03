<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Clientdashboard;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;

class ClientdashboardController extends Controller
{

    public function index(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/index', $this->data);
    }

    public function patients(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/patients', $this->data);
    }

    public function doctorwise_enrol(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/doctorwise_enrol', $this->data);
    }

    public function mewise_enrol(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/mewise_enrol', $this->data);
    }

    public function jairespi_eduwise_enrol(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/jairespi_eduwise_enrol', $this->data);
    }

    public function enrol_vs_drop(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/enrol_vs_drop', $this->data);
    }

    public function ecodewise_top_reg(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/ecodewise_top_reg', $this->data);
    }

    public function ecodewise_top_state(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');
        return view('admin/clientdashboard/ecodewise_top_state', $this->data);
    }
















    /***********************OLD********************************/

    /*public function index(Request $request){
        $request = $request->all();

        $commonModel = new Common();
        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'] ?? date('Y');

        $this->data['total_patients'] = $commonModel->getData_total_patients();
        $this->data['patients_active'] = $commonModel->getData_patients_active();
        $this->data['patients_completed'] = $commonModel->getData_patients_completed();
        $this->data['patients_enrolled'] = $commonModel->getData_patients_enrolled();
        $this->data['patients_registered'] = $commonModel->getData_patients_registered();
        $this->data['patients_dropout'] = $commonModel->getData_patients_dropout();
        $this->data['patients_waiting'] = $commonModel->getData_patients_waiting();
        $this->data['patients_rejected'] = $commonModel->getData_patients_rejected();
        $this->data['inventory'] = $commonModel->getData_low_inventory();
        $this->data['total_pop'] = $commonModel->getData_total_pop();
        $this->data['total_pop_one'] = $commonModel->getData_total_pop_one();
        $this->data['total_pop_two'] = $commonModel->getData_total_pop_two();
        $this->data['total_pop_pending'] = $commonModel->getData_total_pop_pending();
        $this->data['total_orders'] = $commonModel->getData_total_orders();
        $this->data['orders_completed'] = $commonModel->getData_orders_completed();
        $this->data['orders_delivered'] = $commonModel->getData_orders_delivered();
        $this->data['orders_pending'] = $commonModel->getData_orders_pending();
        $this->data['result_chart'] = $clientdashboardModel->getData_chart_method($this->data['request_year']);

        return view('admin/clientdashboard/index', $this->data);
    }

    public function abmwise_enrolment(Request $request){
        $request = $request->all();

        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'];
        $this->data['result'] = $clientdashboardModel->getData_abmwise_enrolment_chart_method($this->data['request_year']);
        return view('admin/clientdashboard/abmwise_enrolment', $this->data);
    }

    public function zonewise_enrolment(Request $request){
        $request = $request->all();

        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'];
        $this->data['result_chart'] = $clientdashboardModel->getData_chart_method($this->data['request_year']);
        return view('admin/clientdashboard/zonewise_enrolment', $this->data);
    }

    public function doctor_citywise_enrolment(Request $request){
        $request = $request->all();

        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'];
        $this->data['result'] = $clientdashboardModel->getData_doctor_citywise_enrolment_chart_method($this->data['request_year']);
        return view('admin/clientdashboard/doctor_citywise_enrolment', $this->data);
    }

    public function orders_dispatched(Request $request){
        $request = $request->all();

        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'];
        $this->data['result'] = $clientdashboardModel->getData_orders_dispatched_chart_method($this->data['request_year']);
        return view('admin/clientdashboard/orders_dispatched', $this->data);
    }

    public function dropout(Request $request){
        $request = $request->all();

        $clientdashboardModel = new clientdashboard();
        $this->data['request_year'] = $request['year'];
        $this->data['result_chart'] = $clientdashboardModel->getData_dropout_chart_method($this->data['request_year']);
        return view('admin/clientdashboard/dropout', $this->data);
    }*/



}
