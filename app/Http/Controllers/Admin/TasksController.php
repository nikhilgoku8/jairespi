<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Admin\Tasks;
use App\Models\Admin\Common;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExportTasks;
use App\Exports\ExportRegisteredPatientTasks;
use App\Exports\ExportAppointmentReminderTasks;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

class TasksController extends Controller
{

    public function index(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_method();
        return view('admin/tasks/index', $this->data);
    }

    public function pending(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_pending_method();
        return view('admin/tasks/pending', $this->data);
    }

    public function completed(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_completed_method();
        return view('admin/tasks/completed', $this->data);
    }

    public function upcoming(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_upcoming_method();
        return view('admin/tasks/upcoming', $this->data);
    }

    public function pendingRegisteredPatients(Request $request){

        $data = DB::table('tasks_registered_patients')
            ->select(
                'patients.id as p_id',
                'patients.uid as patient_uid',
                'patients.enrolment_date',
                'patients.fname',
                'patients.mname',
                'patients.lname',
                'patients.mobile_no',
                'patients.mobile_alt_no',
                'tasks_registered_patients.id',
                'tasks_registered_patients.task_date',
                'tasks_registered_patients.attempts_done',
                'tasks_registered_patients.status',
            )
            ->leftJoin('patients', 'patients.id', '=', 'tasks_registered_patients.patient_id')
            ->where('tasks_registered_patients.status', 'pending')
            // ->where('patients.uid', '<>', NULL)
            // ->where('patients.dropout_status', 'no')
            // ->where('patients.enrolment_date', '<>', NULL)
            // ->orderBy('p_id', 'asc')
            // ->orderByDesc('tasks.task_date')
            ->orderByDesc('tasks_registered_patients.task_date')
            // ->get();
            ->paginate(1000);

        // Decrypt within the collection inside paginator
        $data->setCollection(
            $data->getCollection()->transform(function ($row) {
                $row->fname = $row->fname ? Crypt::decryptString($row->fname) : null;
                $row->mname = $row->mname ? Crypt::decryptString($row->mname) : null;
                $row->lname = $row->lname ? Crypt::decryptString($row->lname) : null;
                $row->mobile_no = $row->mobile_no ? Crypt::decryptString($row->mobile_no) : null;
                $row->mobile_alt_no = $row->mobile_alt_no ? Crypt::decryptString($row->mobile_alt_no) : null;

                return $row;
            })
        );

        // return $data;

        // $tasksModel = new Tasks();
        // $this->data['result'] = $tasksModel->getData_pendingRegisteredPatientsTasks_method();
        $this->data['result'] = $data;

        return view('admin/tasks/registered-patients-pending', $this->data);
    }

    public function doneRegisteredPatients(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_doneRegisteredPatientsTasks_method();
        return view('admin/tasks/registered-patients', $this->data);
    }

    public function followUpRegisteredPatients(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_followUpRegisteredPatientsTasks_method();
        return view('admin/tasks/registered-patients', $this->data);
    }

    public function completedRegisteredPatients(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_completedRegisteredPatientsTasks_method();
        return view('admin/tasks/registered-patients', $this->data);
    }

    public function noCallRegisteredPatients(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_noCallRegisteredPatientsTasks_method();
        return view('admin/tasks/registered-patients', $this->data);
    }

    public function appointmentReminders(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_appointmentRemindersTasks_method();
        return view('admin/tasks/appointment-reminders', $this->data);
    }

    public function completedAppointmentReminders(){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_completedAppointmentRemindersTasks_method();
        return view('admin/tasks/appointment-reminders-completed', $this->data);
    }

    public function store(Request $request){

        $rules = array(
            'remark'=>'required',
            'status'=>'required'
        );

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $tasksModel = new Tasks();
            $response = $tasksModel->storeMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function storeRegisteredPatients(Request $request){

        $rules = array(
            'remark'=>'required',
            'status'=>'required'
        );

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $tasksModel = new Tasks();
            $response = $tasksModel->storeRegisteredPatientsMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function storeAppointmentReminders(Request $request){

        $rules = array(
            'remark'=>'required',
            'status'=>'required'
        );

        $validator = Validator::make($request->all(), $rules);

        if(!$validator->passes()){
            return response()->json([
                'error' => true,
                'error_type' => 'form',
                'message' => 'Invalid request',
                'errors' => $validator->errors()->toArray(),
            ], 422);

        }else{;
            $tasksModel = new Tasks();
            $response = $tasksModel->storeAppointmentRemindersMethod($request);

            if(array_key_exists('error', $response)){                
                return response()->json($response, 422);
            }

            return response()->json($response);

        }
    }

    public function edit($dataID){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_tasksByID_method($dataID);
        return view('admin/tasks/edit', $this->data);
    }

    public function editRegisteredPatients($dataID){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_tasksRegisteredPatientsByID_method($dataID);
        return view('admin/tasks/edit-registered-patients', $this->data);
    }

    public function editAppointmentReminders($dataID){
        $tasksModel = new Tasks();
        $this->data['result'] = $tasksModel->getData_tasksAppointmentRemindersByID_method($dataID);
        return view('admin/tasks/edit-appointment-reminder', $this->data);
    }

    public function filter(Request $request){

        $tasksModel = new Tasks();
        $response = $tasksModel->filterMethod($request);

        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function export(Request $request){
        return Excel::download(new ExportTasks($request), 'tasks.xlsx');
    }

    public function exportRegisteredPatientTasks(Request $request){
        return Excel::download(new ExportRegisteredPatientTasks($request), 'registered-patient-tasks.xlsx');
    }

    public function exportAppointmentReminderTasks(Request $request){
        return Excel::download(new ExportAppointmentReminderTasks($request), 'appointment-reminder-tasks-completed.xlsx');
    }

    public function initiateCall(Request $request){
        
        $tasksModel = new Tasks();
        $response = $tasksModel->initiateCall_method($request);
        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function markCompleted(Request $request){
        
        $tasksModel = new Tasks();
        $response = $tasksModel->markCompleted_method($request);
        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function markCompletedRegisteredPatientsTasks(Request $request){
        
        $tasksModel = new Tasks();
        $response = $tasksModel->markCompletedRegisteredPatientsTasks_method($request);
        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    public function markCompletedAppointmentRemindersTasks(Request $request){
        
        $tasksModel = new Tasks();
        $response = $tasksModel->markCompletedAppointmentRemindersTasks_method($request);
        if(array_key_exists('error', $response)){                
            return response()->json($response, 422);
        }

        return response($response);
    }

    // public function updatePendingTasksInDB(){

    //     $today_Ymd = Carbon::now()->format('Y-m-d');
    //     $cron_name = 'pending_tasks';

    //     $insertedToday = DB::table('cron_jobs')->where('cron_name', $cron_name)->where('created_at',$today_Ymd)->exists();

    //     if($insertedToday){
    //         // echo "Already Inserted Today";
    //         exit("Already Inserted Today!");
    //     }else{

    //         $data = DB::table('patients')
    //             ->select(
    //                 'patients.id as p_id',
    //                 'patients.uid as patient_uid',
    //                 'patients.enrolment_date',
    //                 'patients.fname',
    //                 'patients.mname',
    //                 'patients.lname',
    //                 'patients.mobile_no',
    //                 'patients.mobile_alt_no',
    //                 'patients.last_task_date as task_date',
    //                 // 'tasks.id',
    //                 // 'tasks.task_date',
    //                 'doctors.fname as doctor',
    //             )
    //             // ->leftJoin('tasks', 'patients.last_task_id', '=', 'tasks.id')
    //             ->leftJoin('doctors', 'patients.doctor_id', '=', 'doctors.id')
    //             ->where('patients.uid', '<>', NULL)
    //             ->where('patients.dropout_status', 'no')
    //             ->where('patients.enrolment_date', '<>', NULL)
    //             // ->orderBy('p_id', 'asc')
    //             // ->orderByDesc('tasks.task_date')
    //             ->get();

    //         // Create a Laravel collection from the associative array
    //         $dataCollection = collect($data);

    //         // Transform the collection, setting 'task_date' to 'enrolment_date' if 'task_date' is null
    //         $dataCollection->transform(function ($item) {
    //             $item->task_date = $item->task_date ?? $item->enrolment_date;
    //             return $item;
    //         });

    //         $dataCollection = $dataCollection->sortByDesc('task_date')->values();

    //         // Continue with your transformation logic
    //         $dataCollection->transform(function ($row) {
    //             // Decrypt fields if they are not null
    //             $row->fname = $row->fname ? Crypt::decryptString($row->fname) : null;
    //             $row->mname = $row->mname ? Crypt::decryptString($row->mname) : null;
    //             $row->lname = $row->lname ? Crypt::decryptString($row->lname) : null;
    //             $row->mobile_no = $row->mobile_no ? Crypt::decryptString($row->mobile_no) : null;
    //             $row->mobile_alt_no = $row->mobile_alt_no ? Crypt::decryptString($row->mobile_alt_no) : null;

    //             // Use Carbon for date manipulation (assuming you have it installed)
    //             $start_date = $row->task_date ?? $row->enrolment_date;
    //             $start_date = \Carbon\Carbon::parse($start_date)->startOfDay();

    //             $task_date = $start_date->copy()->addDays(30);
    //             $today_date = \Carbon\Carbon::now()->startOfDay();


    //             // Check if $task_date is in the future
    //             if ($task_date->isFuture()) {
    //                 $diff = -1;
    //             } else {
    //                 $diff = $task_date->diffInDays($today_date);
    //             }

    //             // print_r('days'.$diff.'<br>');

    //             if ($diff >= 0 && $diff <= 7) {
    //                 $row->task_date = $task_date->format("d-M-Y");
    //                 $row->status = 'pending';
    //             } elseif ($diff > 7) {
    //                 $task_d = $start_date->day;
    //                 $task_date = \Carbon\Carbon::now()->setDate($today_date->year, $today_date->month, $task_d);

    //                 // Check if $task_date is in the future
    //                 if ($task_date->isFuture()) {
    //                     $diff = -1;
    //                 } else {
    //                     $diff = $task_date->diffInDays($today_date);
    //                 }

    //                 if ($diff >= 0 && $diff < 7) {
    //                     $row->task_date = $task_date->format("d-M-Y");
    //                     $row->status = 'pending';
    //                 } else {
    //                     // Skip this row by returning null
    //                     return null;
    //                 }
    //             } else {
    //                 // Skip this row by returning null
    //                 return null;
    //             }

    //             return $row;
    //         });

    //         // Remove null values (rows that were skipped)
    //         $thisCollection = $dataCollection->filter()->values();

    //         // Sort the collection by task_date
    //         $sortedCollection = $thisCollection->sortBy(function ($item) {
    //             return \Carbon\Carbon::parse($item->task_date);
    //         })->values();

    //         $filtered = $sortedCollection->where('task_date', \Carbon\Carbon::now()->format('d-M-Y'));
     
    //         $filtered->all();

    //         // DB:table('')


    //         $insertData = [];
    //         $now = now();

    //         foreach ($filtered as $item) {
    //             $insertData[] = [
    //                 'patient_id' => $item->p_id,
    //                 'task_date' => Carbon::parse($item->task_date)->format('Y-m-d'),
    //                 'status' => $item->status,
    //                 'created_at' => $now,
    //                 'updated_at' => $now,
    //             ];
    //         }
                
    //         $logData = [
    //             'cron_name' => 'pending_tasks',
    //             'created_at' => $today_Ymd
    //         ];

    //         if(count($insertData) > 0){
    //             $inserted = DB::table('pending_tasks')->insert($insertData);

    //             if ($inserted){
    //                 $logData['status'] = true;
    //                 $logData['message'] = 'Pending tasks inserted: ' . count($insertData);
    //             }else{
    //                 $logData['status'] = false;
    //                 $logData['message'] = 'Pending tasks insert failed.';
    //             }
    //             DB::table('cron_jobs')->insert($logData);

    //             echo $inserted ? exit('Success') : exit('Failed');
    //         }
    //         // dd($insertData);

    //         $logData['status'] = true;
    //         $logData['message'] = 'No pending tasks to insert.';
    //         DB::table('cron_jobs')->insert($logData);

    //         // echo 'Success';
    //         exit('Success');
    //     }
    // }

    public function updatePendingTasksInDB(){

        $today_Ymd = Carbon::now()->format('Y-m-d');
        $cron_name = 'pending_tasks';

        $insertedToday = DB::table('cron_jobs')->where('cron_name', $cron_name)->where('created_at',$today_Ymd)->exists();

        if($insertedToday){
            // echo "Already Inserted Today";
            exit("Already Inserted Today!");
        }else{

            $data = DB::table('patients')
                ->select(
                    'patients.id as p_id',
                    'patients.enrolment_date',
                    'patients.last_task_date as task_date',
                )
                // ->leftJoin('tasks', 'patients.last_task_id', '=', 'tasks.id')
                ->whereNotNull('patients.uid')
                ->where('patients.dropout_status', 'no')
                ->whereNotNull('patients.enrolment_date')
                // ->orderBy('p_id', 'asc')
                // ->orderByDesc('tasks.task_date')
                ->get();

            // Create a Laravel collection from the associative array
            $dataCollection = collect($data);

            // Transform the collection, setting 'task_date' to 'enrolment_date' if 'task_date' is null
            $dataCollection->transform(function ($item) {
                $item->task_date = $item->task_date ?? $item->enrolment_date;
                return $item;
            });

            $dataCollection = $dataCollection->sortByDesc('task_date')->values();

            // Continue with your transformation logic
            $dataCollection->transform(function ($row) {

                // Use Carbon for date manipulation (assuming you have it installed)
                $start_date = $row->task_date ?? $row->enrolment_date;
                $start_date = \Carbon\Carbon::parse($start_date)->startOfDay();

                $task_date = $start_date->copy()->addDays(30);
                $today_date = \Carbon\Carbon::now()->startOfDay();


                // Check if $task_date is in the future
                if ($task_date->isFuture()) {
                    $diff = -1;
                } else {
                    $diff = $task_date->diffInDays($today_date);
                }

                // print_r('days'.$diff.'<br>');

                if ($diff >= 0 && $diff <= 7) {
                    $row->task_date = $task_date->format("d-M-Y");
                    $row->status = 'pending';
                } elseif ($diff > 7) {
                    $task_d = $start_date->day;
                    $task_date = \Carbon\Carbon::now()->setDate($today_date->year, $today_date->month, $task_d);

                    // Check if $task_date is in the future
                    if ($task_date->isFuture()) {
                        $diff = -1;
                    } else {
                        $diff = $task_date->diffInDays($today_date);
                    }

                    if ($diff >= 0 && $diff < 7) {
                        $row->task_date = $task_date->format("d-M-Y");
                        $row->status = 'pending';
                    } else {
                        // Skip this row by returning null
                        return null;
                    }
                } else {
                    // Skip this row by returning null
                    return null;
                }

                return $row;
            });

            // Remove null values (rows that were skipped)
            $thisCollection = $dataCollection->filter()->values();

            // Sort the collection by task_date
            $sortedCollection = $thisCollection->sortBy(function ($item) {
                return \Carbon\Carbon::parse($item->task_date);
            })->values();

            $filtered = $sortedCollection->where('task_date', \Carbon\Carbon::now()->format('d-M-Y'));
     
            $filtered->all();

            // DB:table('')


            $insertData = [];
            $now = now();

            foreach ($filtered as $item) {
                $insertData[] = [
                    'patient_id' => $item->p_id,
                    'task_date' => Carbon::parse($item->task_date)->format('Y-m-d'),
                    'status' => $item->status,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'created_by' => 'Automatic',
                ];
            }
                
            $logData = [
                'cron_name' => 'pending_tasks',
                'created_at' => $today_Ymd
            ];

            if(count($insertData) > 0){
                $inserted = DB::table('tasks')->insert($insertData);

                if ($inserted){
                    $logData['status'] = true;
                    $logData['message'] = 'Pending tasks inserted: ' . count($insertData);
                }else{
                    $logData['status'] = false;
                    $logData['message'] = 'Pending tasks insert failed.';
                }
                DB::table('cron_jobs')->insert($logData);

                echo $inserted ? exit('Success') : exit('Failed');
            }
            // dd($insertData);

            $logData['status'] = true;
            $logData['message'] = 'No pending tasks to insert.';
            DB::table('cron_jobs')->insert($logData);

            // echo 'Success';
            exit('Success');
        }
    }

    public function updateRegisteredPatientPendingTasksInDB(){

        $today_Ymd = Carbon::now()->format('Y-m-d');
        $cron_name = 'registered_patient_pending_tasks';

        $insertedToday = DB::table('cron_jobs')->where('cron_name', $cron_name)->where('created_at',$today_Ymd)->exists();

        if($insertedToday){
            // echo "Already Inserted Today";
            exit("Already Inserted Today!");
        }else{

            // join on a subquery that finds max(task_date) per patient.
            $latestTask = DB::table('tasks_registered_patients')
                ->select('patient_id', DB::raw('MAX(task_date) as latest_task_date'))
                ->groupBy('patient_id');

            $data = DB::table('patients')
                ->leftJoinSub($latestTask, 'last', function($join) {
                    $join->on('patients.id', '=', 'last.patient_id');
                })
                ->leftJoin('tasks_registered_patients', function($join) {
                    $join->on('patients.id', '=', 'tasks_registered_patients.patient_id')
                         ->on('tasks_registered_patients.task_date', '=', 'last.latest_task_date');
                })
                ->select(
                    'patients.id as p_id',
                    'patients.created_at',
                    'tasks_registered_patients.id as task_id',
                    'tasks_registered_patients.task_date',
                    'tasks_registered_patients.attempts_done'
                )
                ->whereNull('patients.uid')
                ->where(function ($query) {
                    $query->where('tasks_registered_patients.status', '=', 'follow_up')
                        ->orWhereNull('tasks_registered_patients.id');
                        // ->orWhereNull('patients.last_task_id');
                })
                ->where('patients.created_at', '>', '2024-05-31 23:59:59')
                ->get();

            // Convert the collection
            $dataCollection = collect($data)->map(function ($item) {
                // Set task_date to created_at if null
                $item->task_date = $item->task_date ?? $item->created_at;

                $item->attempts_done = isset($item->attempts_done) ? intval($item->attempts_done) + 1 : 1;

                // Calculate overdue logic
                $task_date = \Carbon\Carbon::parse($item->task_date)->addDay()->startOfDay(); // +1 day
                $now = \Carbon\Carbon::now();

                // If task_date is more than 24 hours overdue, mark it as pending
                // if ($task_date->isPast() && $task_date->diffInHours($now) >= 24) {
                if ($task_date->lt($now)) {
                    $item->task_date = $task_date->format("d-M-Y H:i");
                    $item->status = 'pending';
                    return $item;
                }

                return null; // Skip non-overdue tasks
            })->filter()->values(); // Remove null values

            // Sort final collection by task_date
            $filtered = $dataCollection->sortByDesc(fn ($item) => \Carbon\Carbon::parse($item->task_date))->values();

            $insertData = [];
            $now = now();

            foreach ($filtered as $item) {

                $pendingDate = Carbon::parse($item->task_date)->format('Y-m-d');

                $insertData[] = [
                    'patient_id' => $item->p_id,
                    'task_date' => $pendingDate,
                    'attempts_done' => $item->attempts_done,
                    'status' => $item->status,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
                
            $logData = [
                'cron_name' => 'registered_patient_pending_tasks',
                'created_at' => $now
            ];

            // 

            if(count($insertData) > 0){

                try {

                    collect($insertData)->chunk(500)->each(function($chunk) {
                        DB::table('tasks_registered_patients')->insertOrIgnore($chunk->toArray());
                    });

                    $logData['status'] = true;
                    $logData['message'] = 'Registered Patients Pending tasks inserted: ' . count($insertData);

                } catch (\Throwable $e) {

                    $logData['status'] = false;
                    $logData['message'] = 'Insert failed: ' . $e->getMessage();
                }

                DB::table('cron_jobs')->insert($logData);

                echo $logData['status'] ? exit('Success') : exit('Failed');
            }
            
            $logData['status'] = true;
            $logData['message'] = 'No registered patients pending tasks to insert.';
            DB::table('cron_jobs')->insert($logData);

            // echo 'Success';
            exit('Success');
        }
    }

    public function markCompletedInBulkPendingTasks(){

        $tasks = DB::table('tasks')
            ->select('tasks.id', 'tasks.patient_id') // only needed columns
            ->leftJoin('patients', 'patients.id', '=', 'tasks.patient_id')
            ->where('tasks.status', 'pending')
            ->whereNotNull('patients.uid')
            ->where('patients.dropout_status', 'no')
            ->whereNotNull('patients.enrolment_date')
            ->where('patients.enrolment_date', '<', '2024-01-01')
            ->get();

        $taskIDs = $tasks->pluck('id')->toArray();
        $patientIDs = $tasks->pluck('patient_id')->toArray();

        if (empty($taskIDs)) {
            echo "No tasks found.";
            return;
        }
    
        $today = date('Y-m-d');
        $now = now();
        $username = session('username');

        DB::table('tasks')
            ->whereIn('id', $taskIDs)
            ->update(['status'=>'completed','updated_by'=>$username,'updated_at'=>$now]);
        
        DB::table('patients')
            ->whereIn('id', $patientIDs)
            ->update(['last_task_date' => $today]);

        echo "Done";
    }

}
