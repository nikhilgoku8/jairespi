<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Front\HomeController;

use App\Http\Controllers\Admin\RuntestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\CountriesController;
use App\Http\Controllers\Admin\StatesController;
use App\Http\Controllers\Admin\CitiesController;
use App\Http\Controllers\Admin\VendorsController;
use App\Http\Controllers\Admin\AbmmanagersController;
use App\Http\Controllers\Admin\AbmController;
use App\Http\Controllers\Admin\DoctorsController;
use App\Http\Controllers\Admin\ProductcategoriesController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\ProductbatchesController;
use App\Http\Controllers\Admin\PatientsController;
use App\Http\Controllers\Admin\PopController;
use App\Http\Controllers\Admin\FollowupsController;
use App\Http\Controllers\Admin\OffersController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\AdminsController;
use App\Http\Controllers\Admin\TasksController;
use App\Http\Controllers\Admin\AdverseController;
use App\Http\Controllers\Admin\ClientdashboardController;
use App\Http\Controllers\Admin\AppointmentsController;
use App\Http\Controllers\Admin\DigitalController;
use App\Http\Controllers\Admin\YogaController;
use App\Http\Controllers\Admin\DieticianController;
use App\Http\Controllers\Admin\PhysioController;
use App\Http\Controllers\Admin\PsychologistController;
use App\Http\Controllers\Admin\SpirometryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index']);
Route::post('/getData_timeSlots', [HomeController::class, 'getData_timeSlots'] );
Route::post('/register_process', [HomeController::class, 'register_process'] );
Route::get('/thankyou', [HomeController::class, 'thankyou'] );
Route::get('/updatePendingTasksInDB', [TasksController::class, 'updatePendingTasksInDB'] );
Route::get('/updateRegisteredPatientPendingTasksInDB', [TasksController::class, 'updateRegisteredPatientPendingTasksInDB'] );
Route::get('/markCompletedInBulkPendingTasks', [TasksController::class, 'markCompletedInBulkPendingTasks'] );


/*****************TEMP*******************/
Route::get('gdppa/clientdashboard', [ClientdashboardController::class, 'index'] );
Route::get('gdppa/clientdashboard/patients', [ClientdashboardController::class, 'patients'] );
Route::get('gdppa/clientdashboard/doctorwise_enrol', [ClientdashboardController::class, 'doctorwise_enrol'] );
Route::get('gdppa/clientdashboard/mewise_enrol', [ClientdashboardController::class, 'mewise_enrol'] );
Route::get('gdppa/clientdashboard/jairespi_eduwise_enrol', [ClientdashboardController::class, 'jairespi_eduwise_enrol'] );
Route::get('gdppa/clientdashboard/enrol_vs_drop', [ClientdashboardController::class, 'enrol_vs_drop'] );
Route::get('gdppa/clientdashboard/ecodewise_top_reg', [ClientdashboardController::class, 'ecodewise_top_reg'] );
Route::get('gdppa/clientdashboard/ecodewise_top_state', [ClientdashboardController::class, 'ecodewise_top_state'] );
/*****************TEMP*******************/


Route::prefix('gdppa')->namespace ('Admin')->group(function () {


    // Clear application cache:
    Route::get('/clear-cache', function() {
        Artisan::call('cache:clear');
        return 'Application cache has been cleared';
    });
    // Clear application route:
    Route::get('/clear-route', function() {
        Artisan::call('route:clear');
        return 'Application route has been cleared';
    });
    // Clear application view:
    Route::get('/clear-view', function() {
        Artisan::call('view:clear');
        return 'Application view has been cleared';
    });
    // Clear application config:
    Route::get('/clear-config', function() {
        Artisan::call('config:clear');
        return 'Application config has been cleared';
    });
    
    Route::get('/register', [LoginController::class, 'register']);
    Route::get('/login', [LoginController::class, 'login']);
    Route::post('/authenticate', [LoginController::class, 'authenticate'] );

    Route::group(['middleware' => 'isadmin'], function () {

        /*******RunTest*********/
        Route::get('/runtest', [RuntestController::class, 'testmail'] );
        Route::get('/runtest/patients_encrpt', [RuntestController::class, 'patients_encrpt'] );
        Route::get('/runtest/orders_encrpt', [RuntestController::class, 'orders_encrpt'] );
        Route::get('/runtest/update_patient_locations', [RuntestController::class, 'update_patient_locations'] );
        Route::get('/runtest/update_doctors_locations', [RuntestController::class, 'update_doctors_locations'] );
        Route::get('/runtest/update_patient_doctors', [RuntestController::class, 'update_patient_doctors'] );
        Route::get('/runtest/update_appointment_patients', [RuntestController::class, 'update_appointment_patients'] );
        Route::get('/runtest/update_dropout_patients', [RuntestController::class, 'update_dropout_patients'] );
        /*******End RunTest*********/        

        Route::group(['middleware' => 'iswarehousemanager'], function () {
            Route::get('/dashboard', [DashboardController::class, 'index'] );
            Route::get('/dashboard/export', [DashboardController::class, 'export'] );
            Route::post('/dashboard/getData_states', [PatientsController::class, 'getData_states'] );
            Route::post('/dashboard/getData_cities', [PatientsController::class, 'getData_cities'] );        
            Route::get('/dashboard/log_activities', [DashboardController::class, 'log_activities'] );
        });


        Route::get('/logout', [LoginController::class, 'logout'] );

        Route::get('/followups', [FollowupsController::class, 'index'] );

        Route::get('/offers', [OffersController::class, 'index'] );
        
        Route::get('/pop', [PopController::class, 'index'] );
        Route::get('/pop/patientDetails/{id}', [PopController::class, 'patientDetails'] );
        Route::get('/pop/view/{id}', [PopController::class, 'view'] );
        Route::get('/pop/all', [PopController::class, 'all'] );
        Route::get('/pop/pending', [PopController::class, 'pending'] );
        Route::get('/pop/approved', [PopController::class, 'approved'] );
        Route::get('/pop/pop_one', [PopController::class, 'pop_one'] );
        Route::get('/pop/pop_two', [PopController::class, 'pop_two'] );
        Route::post('/pop/fetchPatient', [PopController::class, 'fetchPatient'] );
        Route::post('/pop/filter', [PopController::class, 'filter'] );
        Route::post('/pop/export', [PopController::class, 'export'] );

        Route::get('/orders', [OrdersController::class, 'index'] );
        Route::get('/orders/placed', [OrdersController::class, 'placed'] );
        Route::get('/orders/pending', [OrdersController::class, 'pending'] );
        Route::get('/orders/dispatched', [OrdersController::class, 'dispatched'] );
        Route::get('/orders/delivered', [OrdersController::class, 'delivered'] );
        Route::get('/orders/cancelled', [OrdersController::class, 'cancelled'] );
        Route::get('/orders/view/{id}', [OrdersController::class, 'view'] );
        Route::post('/orders/filter', [OrdersController::class, 'filter'] );
        Route::post('/orders/export', [OrdersController::class, 'export'] );
        Route::get('/orders/ordered_one', [OrdersController::class, 'ordered_one'] );
        Route::get('/orders/ordered_two', [OrdersController::class, 'ordered_two'] );

        Route::group(['middleware' => 'issuperadmin'], function () {
            Route::get('/admins', [AdminsController::class, 'index'] );
            Route::get('/admins/create', [AdminsController::class, 'create'] );
            Route::get('/admins/edit/{id}', [AdminsController::class, 'edit'] );
            Route::get('/admins/edit/{id}/google2fa_setup', [AdminsController::class, 'show2FASetup'] );
            Route::post('/admins/confirm2FA', [AdminsController::class, 'confirm2FA'] );
            Route::post('/admins/store', [AdminsController::class, 'store'] );
            Route::post('/admins/delete', [AdminsController::class, 'delete'] );
            Route::get('/admins/usertype/{id}', [AdminsController::class, 'usertype'] );

            Route::get('/offers/create', [OffersController::class, 'create'] );
            Route::get('/offers/edit/{id}', [OffersController::class, 'edit'] );
            Route::post('/offers/store', [OffersController::class, 'store'] );
            Route::post('/offers/delete', [OffersController::class, 'delete'] );
        });   

        Route::group(['middleware' => 'isexecutive'], function () {

            Route::get('/countries', [CountriesController::class, 'index'] );
            Route::get('/countries/create', [CountriesController::class, 'create'] );
            Route::get('/countries/edit/{id}', [CountriesController::class, 'edit'] );
            Route::post('/countries/store', [CountriesController::class, 'store'] );
            Route::post('/countries/delete', [CountriesController::class, 'delete'] );

            Route::get('/states', [StatesController::class, 'index'] );
            Route::get('/states/create', [StatesController::class, 'create'] );
            Route::get('/states/edit/{id}', [StatesController::class, 'edit'] );
            Route::post('/states/store', [StatesController::class, 'store'] );
            Route::post('/states/delete', [StatesController::class, 'delete'] );
            Route::post('/states/filter', [StatesController::class, 'filter'] );

            Route::get('/cities', [CitiesController::class, 'index'] );
            Route::get('/cities/create', [CitiesController::class, 'create'] );
            Route::get('/cities/edit/{id}', [CitiesController::class, 'edit'] );
            Route::post('/cities/store', [CitiesController::class, 'store'] );
            Route::post('/cities/delete', [CitiesController::class, 'delete'] );
            Route::post('/cities/getData_states', [CitiesController::class, 'getData_states'] );
            Route::post('/cities/filter', [CitiesController::class, 'filter'] );

            Route::get('/vendors', [VendorsController::class, 'index'] );
            Route::get('/vendors/create', [VendorsController::class, 'create'] );
            Route::get('/vendors/edit/{id}', [VendorsController::class, 'edit'] );
            Route::post('/vendors/store', [VendorsController::class, 'store'] );
            Route::post('/vendors/delete', [VendorsController::class, 'delete'] );
            Route::post('/vendors/filter', [VendorsController::class, 'filter'] );

            Route::get('/abmmanagers', [AbmmanagersController::class, 'index'] );
            Route::get('/abmmanagers/create', [AbmmanagersController::class, 'create'] );
            Route::get('/abmmanagers/edit/{id}', [AbmmanagersController::class, 'edit'] );
            Route::post('/abmmanagers/store', [AbmmanagersController::class, 'store'] );
            Route::post('/abmmanagers/delete', [AbmmanagersController::class, 'delete'] );
            Route::post('/abmmanagers/getData_states', [AbmmanagersController::class, 'getData_states'] );
            Route::post('/abmmanagers/getData_cities', [AbmmanagersController::class, 'getData_cities'] );
            Route::post('/abmmanagers/filter', [AbmmanagersController::class, 'filter'] );
            Route::get('/abmmanagers/export', [AbmmanagersController::class, 'export'] );

            Route::get('/abm', [AbmController::class, 'index'] );
            Route::get('/abm/create', [AbmController::class, 'create'] );
            Route::get('/abm/edit/{id}', [AbmController::class, 'edit'] );
            Route::post('/abm/store', [AbmController::class, 'store'] );
            Route::post('/abm/delete', [AbmController::class, 'delete'] );
            Route::post('/abm/getData_states', [AbmController::class, 'getData_states'] );
            Route::post('/abm/getData_cities', [AbmController::class, 'getData_cities'] );
            Route::post('/abm/filter', [AbmController::class, 'filter'] );
            Route::get('/abm/export', [AbmController::class, 'export'] );

            Route::get('/doctors', [DoctorsController::class, 'index'] );
            Route::get('/doctors/create', [DoctorsController::class, 'create'] );
            Route::get('/doctors/edit/{id}', [DoctorsController::class, 'edit'] );
            Route::post('/doctors/store', [DoctorsController::class, 'store'] );
            Route::post('/doctors/delete', [DoctorsController::class, 'delete'] );
            Route::post('/doctors/getData_states', [DoctorsController::class, 'getData_states'] );
            Route::post('/doctors/getData_cities', [DoctorsController::class, 'getData_cities'] );
            Route::post('/doctors/filter', [DoctorsController::class, 'filter'] );
            Route::get('/doctors/export', [DoctorsController::class, 'export'] );

            Route::get('/productcategories', [ProductcategoriesController::class, 'index'] );
            Route::get('/productcategories/create', [ProductcategoriesController::class, 'create'] );
            Route::get('/productcategories/edit/{id}', [ProductcategoriesController::class, 'edit'] );
            Route::post('/productcategories/store', [ProductcategoriesController::class, 'store'] );
            Route::post('/productcategories/delete', [ProductcategoriesController::class, 'delete'] );

            Route::get('/products', [ProductsController::class, 'index'] );
            Route::get('/products/create', [ProductsController::class, 'create'] );
            Route::get('/products/edit/{id}', [ProductsController::class, 'edit'] );
            Route::post('/products/store', [ProductsController::class, 'store'] );
            Route::post('/products/delete', [ProductsController::class, 'delete'] );
            Route::post('/products/filter', [ProductsController::class, 'filter'] );

            Route::get('/productbatches', [ProductbatchesController::class, 'index'] );
            Route::get('/productbatches/create', [ProductbatchesController::class, 'create'] );
            Route::get('/productbatches/edit/{id}', [ProductbatchesController::class, 'edit'] );
            Route::post('/productbatches/store', [ProductbatchesController::class, 'store'] );
            Route::post('/productbatches/delete', [ProductbatchesController::class, 'delete'] );
            Route::post('/productbatches/filter', [ProductbatchesController::class, 'filter'] );

            Route::get('/hashEncryptedValues', [PatientsController::class, 'hashEncryptedValues'] );
            Route::get('/patients', [PatientsController::class, 'index'] );
            Route::get('/patients/create', [PatientsController::class, 'create'] );
            Route::get('/patients/edit/{id}', [PatientsController::class, 'edit'] );
            Route::post('/patients/store', [PatientsController::class, 'store'] );
            Route::post('/patients/delete', [PatientsController::class, 'delete'] );
            Route::post('/patients/getData_timeSlots', [PatientsController::class, 'getData_timeSlots'] );
            Route::post('/patients/filter', [PatientsController::class, 'filter'] );
            Route::post('/patients/rejectPatient', [PatientsController::class, 'rejectPatient'] );
            Route::post('/patients/export', [PatientsController::class, 'export'] );
            Route::get('/patients/offers/{id}', [PatientsController::class, 'offers'] );
            Route::post('/patients/updateNonEnrolment', [PatientsController::class, 'updateNonEnrolment'] );
            Route::post('/patients/updateNoDemo', [PatientsController::class, 'updateNoDemo'] );

            Route::post('/patients/store_rx', [PatientsController::class, 'storeRx'] );
            Route::post('/patients/deleteRx', [PatientsController::class, 'deleteRx'] );
            Route::post('/patients/deleteRxFile', [PatientsController::class, 'deleteRxFile'] );

            Route::post('/patients/storeRecording', [PatientsController::class, 'storeRecording'] );
            Route::post('/patients/deleteRecording', [PatientsController::class, 'deleteRecording'] );
            Route::post('/patients/deleteRecordingFile', [PatientsController::class, 'deleteRecordingFile'] );

            // Route::post('/patients/store_pop', [PatientsController::class, 'storePOP'] );
            // Route::post('/patients/deletePOP', [PatientsController::class, 'deletePOP'] );
            // Route::post('/patients/deletePOPFile', [PatientsController::class, 'deletePOPFile'] );

            Route::post('/patients/patientSbmtForAppr', [PatientsController::class, 'patientSbmtForAppr'] );
            Route::get('/patients/view/{id}', [PatientsController::class, 'view'] );
            Route::post('/patients/patientAppr', [PatientsController::class, 'patientAppr'] );

            Route::post('/patients/dropoutRequest', [PatientsController::class, 'dropoutRequest'] );
            Route::get('/patients/dropoutRequests', [PatientsController::class, 'dropoutRequests'] );
            Route::get('/patients/editDropoutRequest/{id}', [PatientsController::class, 'editDropoutRequest'] );
            Route::post('/patients/dropout', [PatientsController::class, 'dropout'] );
            
            Route::get('/patients/activePatients', [PatientsController::class, 'activePatients'] );
            Route::get('/patients/viaLinkPatients', [PatientsController::class, 'viaLinkPatients'] );
            Route::get('/patients/enrolledPatients', [PatientsController::class, 'enrolledPatients'] );
            Route::get('/patients/registeredPatients', [PatientsController::class, 'registeredPatients'] );
            Route::get('/patients/dropoutPatients', [PatientsController::class, 'dropoutPatients'] );
            Route::get('/patients/waitingApprovalsPatients', [PatientsController::class, 'waitingApprovalsPatients'] );

            Route::get('/followups/create/{id}', [FollowupsController::class, 'create'] );
            Route::get('/followups/view/{id}', [FollowupsController::class, 'view'] );
            //Route::get('/followups/edit/{id}', [FollowupsController::class, 'edit'] );
            Route::post('/followups/store', [FollowupsController::class, 'store'] );
            //Route::post('/followups/delete', [FollowupsController::class, 'delete'] );

            Route::get('/appointments', [AppointmentsController::class, 'index'] );
            Route::get('/appointments/book/{id}', [AppointmentsController::class, 'book'] );
            Route::post('/appointments/getData_timeSlots', [AppointmentsController::class, 'getData_timeSlots'] );
            Route::post('/appointments/store', [AppointmentsController::class, 'store'] );
            Route::get('/appointments/edit/{id}', [AppointmentsController::class, 'edit'] );
            Route::post('/appointments/export', [AppointmentsController::class, 'export'] );

            Route::get('/pop/create', [PopController::class, 'create'] );
            Route::get('/pop/create/{id}', [PopController::class, 'create'] );
            Route::get('/pop/edit/{id}', [PopController::class, 'edit'] );
            Route::post('/pop/store', [PopController::class, 'store'] );
            Route::post('/pop/send_approval', [PopController::class, 'sendApproval'] );
            Route::post('/pop/storePopFile', [PopController::class, 'storePopFile'] );
            Route::post('/pop/delete', [PopController::class, 'delete'] );
            Route::post('/pop/deleteFile', [PopController::class, 'deleteFile'] );
            Route::post('/pop/deleteCanisterFile', [PopController::class, 'deleteCanisterFile'] );
            Route::post('/pop/getData_productsByRx', [PopController::class, 'getData_productsByRx'] );
            
            Route::get('/orders/editDelivery/{id}', [OrdersController::class, 'editDelivery'] );
            Route::post('/orders/updateDelivery', [OrdersController::class, 'updateDelivery'] );

            Route::get('/tasks', [TasksController::class, 'index'] );
            Route::get('/tasks/pending', [TasksController::class, 'pending'] );
            Route::get('/tasks/completed', [TasksController::class, 'completed'] );
            Route::get('/tasks/upcoming', [TasksController::class, 'upcoming'] );
            Route::get('/tasks/edit/{id}', [TasksController::class, 'edit'] );
            Route::post('/tasks/store', [TasksController::class, 'store'] );
            Route::post('/tasks/filter', [TasksController::class, 'filter'] );
            Route::post('/tasks/export', [TasksController::class, 'export'] );
            Route::post('/tasks/initiateCall', [TasksController::class, 'initiateCall'] );
            Route::post('/tasks/markCompleted', [TasksController::class, 'markCompleted'] );
            // Registered Patients
            Route::get('/tasks/registered-patients-pending', [TasksController::class, 'pendingRegisteredPatients'] );
            Route::get('/tasks/registered-patients-done', [TasksController::class, 'doneRegisteredPatients'] );
            Route::get('/tasks/registered-patients-follow-up', [TasksController::class, 'followUpRegisteredPatients'] );
            Route::get('/tasks/registered-patients-completed', [TasksController::class, 'completedRegisteredPatients'] );
            Route::get('/tasks/registered-patients-no-call', [TasksController::class, 'noCallRegisteredPatients'] );
            Route::get('/tasks/edit-registered-patients/{id}', [TasksController::class, 'editRegisteredPatients'] );
            Route::post('/tasks/storeRegisteredPatients', [TasksController::class, 'storeRegisteredPatients'] );
            Route::post('/tasks/markCompletedRegisteredPatientsTasks', [TasksController::class, 'markCompletedRegisteredPatientsTasks'] );
            Route::post('/tasks/exportRegisteredPatientTasks', [TasksController::class, 'exportRegisteredPatientTasks'] );
            // Appointment Tasks
            Route::get('/tasks/appointment-reminders', [TasksController::class, 'appointmentReminders'] );
            Route::post('/tasks/markCompletedAppointmentRemindersTasks', [TasksController::class, 'markCompletedAppointmentRemindersTasks'] );
            Route::get('/tasks/edit-appointment-reminder/{id}', [TasksController::class, 'editAppointmentReminders'] );
            Route::post('/tasks/storeAppointmentReminders', [TasksController::class, 'storeAppointmentReminders'] );
            Route::get('/tasks/appointment-reminders-completed', [TasksController::class, 'completedAppointmentReminders'] );
            Route::post('/tasks/exportAppointmentReminderTasks', [TasksController::class, 'exportAppointmentReminderTasks'] );

            Route::get('/adverse', [AdverseController::class, 'index'] );
            Route::get('/adverse/create', [AdverseController::class, 'create'] );
            Route::get('/adverse/edit/{id}', [AdverseController::class, 'edit'] );
            Route::get('/adverse/view/{id}', [AdverseController::class, 'view'] );
            Route::post('/adverse/store', [AdverseController::class, 'store'] );
            Route::post('/adverse/delete', [AdverseController::class, 'delete'] );
            Route::post('/adverse/deleteFile', [AdverseController::class, 'deleteFile'] );
            Route::post('/adverse/fetchPatient', [AdverseController::class, 'fetchPatient'] );
            Route::post('/adverse/approve', [AdverseController::class, 'approve'] );
            Route::post('/adverse/reject', [AdverseController::class, 'reject'] );
            Route::post('/adverse/export', [AdverseController::class, 'export'] );
            Route::post('/adverse/storeAcknowledgement', [AdverseController::class, 'storeAcknowledgement'] );

            Route::post('/orders/placeOrder', [OrdersController::class, 'placeOrder'] );

        });

        Route::group(['middleware' => 'ismanager'], function () {
            Route::post('/pop/approve', [PopController::class, 'approve'] );
            Route::post('/orders/approveOrder', [OrdersController::class, 'approveOrder'] );
        });

        Route::group(['middleware' => 'iswarehousemanager'], function () {

            Route::get('/orders/edit/{id}', [OrdersController::class, 'edit'] );
            Route::post('/orders/store', [OrdersController::class, 'store'] );
            Route::post('/orders/delete', [OrdersController::class, 'delete'] );
            Route::post('/orders/cancelOrder', [OrdersController::class, 'cancelOrder'] );
            
        });


        // Route::group(['middleware' => 'isclient'], function () {
        //     Route::get('/clientdashboard', [ClientdashboardController::class, 'index'] );
        //     Route::get('/clientdashboard/abmwise_enrolment', [ClientdashboardController::class, 'abmwise_enrolment'] );
        //     Route::get('/clientdashboard/zonewise_enrolment', [ClientdashboardController::class, 'zonewise_enrolment'] );
        //     Route::get('/clientdashboard/doctor_citywise_enrolment', [ClientdashboardController::class, 'doctor_citywise_enrolment'] );
        //     Route::get('/clientdashboard/orders_dispatched', [ClientdashboardController::class, 'orders_dispatched'] );
        //     Route::get('/clientdashboard/dropout', [ClientdashboardController::class, 'dropout'] );
        // });


        Route::group(['middleware' => 'isdigital'], function () {
            Route::get('/digital', [DigitalController::class, 'index'] );
            Route::get('/digital/others', [DigitalController::class, 'others'] );
            Route::get('/digital/completed', [DigitalController::class, 'completed'] );
            Route::get('/digital/edit/{id}', [DigitalController::class, 'edit'] );
            Route::get('/digital/feedback/{id}', [DigitalController::class, 'feedback'] );
            Route::post('/digital/store', [DigitalController::class, 'store'] );
            Route::post('/digital/storeFeedback', [DigitalController::class, 'storeFeedback'] );
            Route::post('/digital/deleteChartFile', [DigitalController::class, 'deleteChartFile'] );
            Route::post('/digital/filter', [DigitalController::class, 'filter'] );
            Route::post('/digital/getData_ApmtTimeSlots', [DigitalController::class, 'getData_ApmtTimeSlots'] );
            Route::post('/digital/export', [DigitalController::class, 'export'] );
        });

        Route::group(['middleware' => 'isyoga'], function () {
            Route::get('/yoga', [YogaController::class, 'index'] );
            Route::get('/yoga/edit/{id}', [YogaController::class, 'edit'] );
            Route::post('/yoga/store', [YogaController::class, 'store'] );
            Route::post('/yoga/deleteChartFile', [YogaController::class, 'deleteChartFile'] );
            Route::post('/yoga/filter', [YogaController::class, 'filter'] );
            Route::post('/yoga/getData_ApmtTimeSlots', [YogaController::class, 'getData_ApmtTimeSlots'] );
            Route::post('/yoga/export', [YogaController::class, 'export'] );
        });

        Route::group(['middleware' => 'isdietician'], function () {
            Route::get('/dietician', [DieticianController::class, 'index'] );
            Route::get('/dietician/edit/{id}', [DieticianController::class, 'edit'] );
            Route::post('/dietician/store', [DieticianController::class, 'store'] );
            Route::post('/dietician/deleteChartFile', [DieticianController::class, 'deleteChartFile'] );
            Route::post('/dietician/filter', [DieticianController::class, 'filter'] );
            Route::post('/dietician/getData_ApmtTimeSlots', [DieticianController::class, 'getData_ApmtTimeSlots'] );
            Route::post('/dietician/export', [DieticianController::class, 'export'] );
        });

        Route::group(['middleware' => 'isphysiotherapist'], function () {
            Route::get('/physio', [PhysioController::class, 'index'] );
            Route::get('/physio/edit/{id}', [PhysioController::class, 'edit'] );
            Route::post('/physio/store', [PhysioController::class, 'store'] );
            Route::post('/physio/deleteChartFile', [PhysioController::class, 'deleteChartFile'] );
            Route::post('/physio/filter', [PhysioController::class, 'filter'] );
            Route::post('/physio/getData_ApmtTimeSlots', [PhysioController::class, 'getData_ApmtTimeSlots'] );
            Route::post('/physio/export', [PhysioController::class, 'export'] );
        });

        Route::group(['middleware' => 'isspirometry'], function () {
            Route::get('/spirometry', [SpirometryController::class, 'index'] );
            Route::get('/spirometry/edit/{id}', [SpirometryController::class, 'edit'] );
            Route::post('/spirometry/store', [SpirometryController::class, 'store'] );
            Route::post('/spirometry/getData_ApmtTimeSlots', [SpirometryController::class, 'getData_ApmtTimeSlots'] );
            Route::post('/spirometry/export', [SpirometryController::class, 'export'] );
        });

        Route::group(['middleware' => 'ispsychologist'], function () {
            Route::get('/psychologist', [PsychologistController::class, 'index'] );
            Route::get('/psychologist/edit/{id}', [PsychologistController::class, 'edit'] );
            Route::post('/psychologist/store', [PsychologistController::class, 'store'] );
            Route::post('/psychologist/deleteChartFile', [PsychologistController::class, 'deleteChartFile'] );
            Route::post('/psychologist/filter', [PsychologistController::class, 'filter'] );
            Route::post('/psychologist/getData_ApmtTimeSlots', [PsychologistController::class, 'getData_ApmtTimeSlots'] );
            Route::post('/psychologist/export', [PsychologistController::class, 'export'] );
        });

        
        
    });

    

});
