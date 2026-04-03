<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Collection;

class Tasks extends Model
{
    use HasFactory;

    protected $table = 'tasks';

    protected $fillable = [
        'remark',
        'status',
        'updated_at',
        'updated_by'
    ];


    // public function getData_method(){

    //     $data = DB::table('tasks')
    //     ->select(
    //         'tasks.*',
    //         'patients.uid as patient_uid',
    //         'patients.enrolment_date',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname'
    //     )
    //     ->join('patients', 'patients.id', '=', 'tasks.patient_id')
    //     ->where('patients.dropout_status', 'no')
    //     ->orderBy('tasks.task_date', 'desc')
    //     ->paginate(25);

    //     $i = 0;
    //     foreach($data as $row){

    //         if($row->fname!=NULL){
    //             $data[$i]->fname = Crypt::decryptString($row->fname);
    //         }
    //         if($row->mname!=NULL){
    //             $data[$i]->mname = Crypt::decryptString($row->mname);
    //         }
    //         if($row->lname!=NULL){
    //             $data[$i]->lname = Crypt::decryptString($row->lname);
    //         }

    //         $i++;
    //     }

    //     return $data;
    // }


    public function getData_method(){

        // select data from tasks and select unique lastest dated completed task
        // check if task date exists and if not then add 30 days to enrolment date
        // https://www.geeksengine.com/article/get-single-record-from-duplicates.html#:~:text=The%20common%20technique%20to%20do,single%20order%20for%20each%20customer).

        // This is to remove duplicate date and get unique patient data
        // $query = DB::table('tasks as t1')
        // ->select(
        //     't1.*',
        // )
        // ->where('t1.id', function($query2){            
        //     $query2->select(DB::raw("(SELECT t2.id FROM tasks as t2
        //             WHERE t2.patient_id = t1.patient_id
        //             ORDER BY t2.id DESC LIMIT 1)"));
        // });
        
        // $data = $query->get();

        $data = DB::table('patients')
        ->select(
            'patients.id as p_id',
            'patients.uid as patient_uid',
            'patients.enrolment_date',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'tasks.*',
        )
        ->leftJoin('tasks', 'patients.id', '=', 'tasks.patient_id')
        ->where('patients.dropout_status', 'no')
        ->where('patients.enrolment_date', '<>', NULL)
        // ->orderByDesc('tasks.task_date')
        ->groupBy('p_id')
        ->orderBy('p_id', 'asc')
        ->get();
        // ->paginate(25);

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

            if($data[$i]->task_date==NULL){
                // Creating enrollment date variable to be used for creating task date
                $enrolment_date = $data[$i]->enrolment_date;

                // taking only the date for comparison
                $enrol_d = date('d', strtotime($enrolment_date));
                $today_d = date('d');

                /////////////////////////////////////
                // Creating new DateTime object.
                $task_date = now();
                // Initialising year, month and day
                $Year = date('Y');
                $Month = date('m');
                // $Day = date('d',strtotime($enrolment_date));
                // Calling the setDate() function and taking the date of enrolment date and creating a new task date
                $task_date->setDate($Year, $Month, $enrol_d); 
                $task_date = $task_date->format('d-M-Y');
                /////////////////////////////////////
                // Comparing enrol date and today date to create a task date accordingly 
                if($enrol_d < $today_d){
                    $data[$i]->task_date = date('d-M-Y', strtotime('+30 day',strtotime($task_date)));
                }else{
                    $data[$i]->task_date = $task_date;
                }

            }else{
                // Creating new DateTime object and storing in varible for comparison and difference
                $task_date = $data[$i]->task_date;
                $task_date = date_create($task_date);
                $today_date = date('d-M-Y');
                $today_date = date_create($today_date);

                // Get the Date Difference
                $diff=date_diff($task_date,$today_date);

                // Compare the Difference so as to get date before 7 Days
                if($diff->format("%a") > 7){
                    $task_date = $task_date->format("d-M-Y");
                    $task_d = date('d', strtotime($task_date));
                    $today_d = date('d');
                    /////////////////////////////////////
                    $task_date_set = now();
                    // Initialising year, month and day
                    $Year = date('Y');
                    $Month = date('m');
                    $Day = date('d',strtotime($task_date));
                    // Calling the setDate() function and taking the date of existing task date and creating a new task date
                    $task_date_set->setDate($Year, $Month, $Day); 
                    $task_date_set = $task_date_set->format('Y-M-d');
                    /////////////////////////////////////
                    // Comparing task date and today date to create a task date accordingly
                    if($task_d < $today_d){
                        $data[$i]->task_date = date('d-M-Y', strtotime('+30 day',strtotime($task_date_set)));
                    }else{
                        $data[$i]->task_date = $task_date;
                    }
                }else{
                    $data[$i]->task_date = $task_date->format("d-M-Y");
                }
            }
            $i++;
        }
        // Create a Laravel collection from the associative array
        $dataCollection = collect($data);

        // Sort the collection by date in ascending order
        $data = $dataCollection->sort(function ($a, $b) {
            // Convert date strings to timestamps for comparison
            $timestampA = strtotime($a->task_date);
            $timestampB = strtotime($b->task_date);

            return $timestampA - $timestampB;
        })->all();

        return $data;
    }

    // public function getData_pending_method(){

    //     $data = DB::table('tasks')
    //     ->select(
    //         'tasks.*',
    //         'patients.uid as patient_uid',
    //         'patients.enrolment_date',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname'
    //     )
    //     ->join('patients', 'patients.id', '=', 'tasks.patient_id')
    //     ->where('tasks.task_date', '<=' , date('Y-m-d'))
    //     ->where('tasks.status', 'pending' )
    //     ->where('patients.dropout_status', 'no')
    //     ->orderBy('tasks.task_date', 'desc')
    //     ->paginate(25);

    //     $i = 0;
    //     foreach($data as $row){

    //         if($row->fname!=NULL){
    //             $data[$i]->fname = Crypt::decryptString($row->fname);
    //         }
    //         if($row->mname!=NULL){
    //             $data[$i]->mname = Crypt::decryptString($row->mname);
    //         }
    //         if($row->lname!=NULL){
    //             $data[$i]->lname = Crypt::decryptString($row->lname);
    //         }

    //         $i++;
    //     }

    //     return $data;
    // }

    // public function getData_pending_method(){

    //     $data = DB::table('patients')
    //     ->select(
    //         'patients.id as p_id',
    //         'patients.uid as patient_uid',
    //         'patients.enrolment_date',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname',
    //         'patients.mobile_no',
	// 		'patients.mobile_alt_no',
    //         'tasks.*',
    //         'doctors.fname as doctor',
    //     )
    //     ->leftJoin('tasks', 'patients.id', '=', 'tasks.patient_id')
    //     // ->leftJoin('tasks', function ($join) {
    //     //     $join->on('patients.id', '=', 'tasks.patient_id')
    //     //         ->where('tasks.task_date', '=', function ($subquery) {
    //     //             $subquery->select(DB::raw('MAX(COALESCE(task_date, "1970-01-01"))'))
    //     //                 ->from('tasks')
    //     //                 ->whereColumn('patient_id', 'patients.id')
    //     //                 ->orderByDesc('task_date')
    //     //                 ->limit(1);
    //     //         });
    //     // })
    //     ->leftJoin('doctors', 'patients.doctor_id', '=', 'doctors.id')
	// 	->where('patients.uid', '<>', NULL)
    //     ->where('patients.dropout_status', 'no')
    //     ->where('patients.enrolment_date', '<>', NULL)
    //     // ->orderByDesc('tasks.task_date')
    //     ->groupBy('p_id')
    //     ->orderBy('p_id', 'asc')
    //     ->get();
    //     // ->paginate(25);

    //     $i = 0;
    //     foreach($data as $row){

    //         if($row->fname!=NULL){
    //             $data[$i]->fname = Crypt::decryptString($row->fname);
    //         }
    //         if($row->mname!=NULL){
    //             $data[$i]->mname = Crypt::decryptString($row->mname);
    //         }
    //         if($row->lname!=NULL){
    //             $data[$i]->lname = Crypt::decryptString($row->lname);
    //         }
    //         if($row->mobile_no!=NULL){
    //             $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
    //         }
    //         if($row->mobile_alt_no!=NULL){
    //             $data[$i]->mobile_alt_no = Crypt::decryptString($row->mobile_alt_no);
    //         }

    //         if($data[$i]->task_date==NULL){
    //             // Creating enrollment date variable to be used for creating task date
    //             $start_date = $data[$i]->enrolment_date;
    //             $task_date = date('d-M-Y', strtotime('+30 day',strtotime($start_date)));
    //             $task_date = date_create($task_date);
    //         }else{                
    //             // Creating new DateTime object and storing in varible for comparison and difference
    //             $start_date = $data[$i]->task_date;
    //             $task_date = date('d-M-Y', strtotime('+30 day',strtotime($start_date)));
    //             $task_date = date_create($task_date);
    //         }

    //         $today_date = date('d-M-Y');
    //         $today_date = date_create($today_date);

    //         // Get the Date Difference
    //         $diff=date_diff($task_date,$today_date);

    //         // Get the Date between today and previous seven days
    //         if($diff->format("%R%a") >= 0 && $diff->format("%R%a") <= 7){
    //             $data[$i]->task_date = $task_date->format("d-M-Y");
    //             $data[$i]->status = 'pending';

    //         }else if($diff->format("%R%a") > 7){
    //             $task_d = date('d', strtotime($start_date));
    //             /////////////////////////////////////
    //             $task_date = now();
    //             // Initialising year, month and day
    //             $Year = date('Y');
    //             $Month = date('m');
    //             // $Day = date('d',strtotime($task_date));
    //             // Calling the setDate() function and taking the date of existing enrol date and creating a new task date
    //             $task_date->setDate($Year, $Month, $task_d); 
    //             /////////////////////////////////////
    //             $diff=date_diff($task_date,$today_date);

    //             if($diff->format("%R%a") >= 0 && $diff->format("%R%a") < 7){
    //                 $data[$i]->task_date = $task_date->format("d-M-Y");
    //                 $data[$i]->status = 'pending';
    //                 // if($task_date > $today_date){
    //                 //     unset($data[$i]);
    //                 // }
    //             }else{
    //                 unset($data[$i]);
    //             }
    //         }else{
    //             unset($data[$i]);
    //         }

    //         $i++;
    //     }

    //    // Create a Laravel collection from the associative array
    //     $dataCollection = collect($data);

    //     // Sort the collection by date in ascending order
    //     $data = $dataCollection->sort(function ($b, $a) {
    //         // Convert date strings to timestamps for comparison
    //         $timestampA = strtotime($a->task_date);
    //         $timestampB = strtotime($b->task_date);

    //         return $timestampA - $timestampB;
    //     })->all();

    //     return $data;
    //     // print_r($data);
    // }

    public function getData_pending_method()
    {
        $data = DB::table('patients')
            ->select(
                'patients.id as p_id',
                'patients.uid as patient_uid',
                'patients.enrolment_date',
                'patients.fname',
                'patients.mname',
                'patients.lname',
                'patients.mobile_no',
                'patients.mobile_alt_no',
                'tasks.id',
                'tasks.task_date',
                'doctors.fname as doctor',
            )
            ->leftJoin('tasks', 'patients.last_task_id', '=', 'tasks.id')
            ->leftJoin('doctors', 'patients.doctor_id', '=', 'doctors.id')
            ->where('patients.uid', '<>', NULL)
            ->where('patients.dropout_status', 'no')
            ->where('patients.enrolment_date', '<>', NULL)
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

        // Group the collection by patient ID
        // $dataCollection = $dataCollection->groupBy('p_id')->map(function ($group) {
        //     // Sort each group by task_date in descending order
        //     $sortedGroup = $group->sortByDesc('task_date');
        //     // Get the first (latest) task_date from the sorted group
        //     return $sortedGroup->first();
        // });

        $dataCollection = $dataCollection->sortByDesc('task_date')->values();

        // Extract unique values
        // $uniqueGroupedData = $groupedData->unique();

        // print_r($dataCollection);

        // // Assign the grouped data back to $dataCollection
        // $dataCollection = $dataCollection->map(function ($item) use ($groupedData) {
        //     // Check if the key exists in $groupedData
        //     if (isset($groupedData[$item->p_id])) {
        //         $item->latest_task_date = $groupedData[$item->p_id];
        //     } else {
        //         // Handle the case where the key is not found (optional)
        //         $item->latest_task_date = null;
        //     }
        //     return $item;
        // });

        // Continue with your transformation logic
        $dataCollection->transform(function ($row) {
            // Decrypt fields if they are not null
            $row->fname = $row->fname ? Crypt::decryptString($row->fname) : null;
            $row->mname = $row->mname ? Crypt::decryptString($row->mname) : null;
            $row->lname = $row->lname ? Crypt::decryptString($row->lname) : null;
            $row->mobile_no = $row->mobile_no ? Crypt::decryptString($row->mobile_no) : null;
            $row->mobile_alt_no = $row->mobile_alt_no ? Crypt::decryptString($row->mobile_alt_no) : null;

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

        // Remove unnecessary columns from the collection
        // $dataCollection = $dataCollection->map(function ($item) {
        //     unset($item->task_date);
        //     return $item;
        // });

        // Remove null values (rows that were skipped)
        $thisCollection = $dataCollection->filter()->values();

        // Sort the collection by task_date
        $sortedCollection = $thisCollection->sortBy(function ($item) {
            return \Carbon\Carbon::parse($item->task_date);
        })->values();

        // Print the result
        // print_r($thisCollection);
        return $sortedCollection;
    }

    public function getData_completed_method(){

        $data = DB::table('tasks')
        ->select(
            'tasks.*',
            'patients.uid as patient_uid',
            'patients.enrolment_date',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        // ->leftJoin('patients', 'patients.id', '=', 'tasks.patient_id')
        ->leftJoin('patients', 'patients.last_task_id', '=', 'tasks.id')
        ->where('tasks.status', 'completed' )
        ->where('patients.dropout_status', 'no')
        ->orderBy('tasks.task_date', 'desc')
        // ->get();
        ->paginate(100);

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

    public function getData_doneRegisteredPatientsTasks_method(){

        $data = DB::table('tasks_registered_patients')
        ->select(
            'tasks_registered_patients.*',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no'
        )
        ->leftJoin('patients', 'patients.id', '=', 'tasks_registered_patients.patient_id')
        ->orderByDesc('tasks_registered_patients.task_date')
        ->paginate(100);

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
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }

            $i++;
        }

        return $data;
    }

    public function getData_followUpRegisteredPatientsTasks_method(){

        $data = DB::table('tasks_registered_patients')
        ->select(
            'tasks_registered_patients.*',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->leftJoin('patients', 'patients.last_task_id', '=', 'tasks_registered_patients.id')
        ->where('tasks_registered_patients.status', 'follow_up' )
        ->orderBy('tasks_registered_patients.task_date', 'desc')
        ->paginate(100);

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

    public function getData_completedRegisteredPatientsTasks_method(){

        $data = DB::table('tasks_registered_patients')
        ->select(
            'tasks_registered_patients.*',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->leftJoin('patients', 'patients.last_task_id', '=', 'tasks_registered_patients.id')
        ->where('tasks_registered_patients.status', 'completed' )
        ->orderBy('tasks_registered_patients.task_date', 'desc')
        ->paginate(100);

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

    public function getData_completedAppointmentRemindersTasks_method(){

        $data = DB::table('tasks_appointment_reminders')
        ->select(
            'tasks_appointment_reminders.id',
            'tasks_appointment_reminders.patient_id',
            'tasks_appointment_reminders.appointment_id',
            'tasks_appointment_reminders.appointment_type',
            'tasks_appointment_reminders.task_date',
            'tasks_appointment_reminders.remark',
            'tasks_appointment_reminders.status',
            'tasks_appointment_reminders.created_by',
            'tasks_appointment_reminders.updated_by',
            'tasks_appointment_reminders.created_at',
            'tasks_appointment_reminders.updated_at',
            'patients.fname',
            'patients.mname',
            'patients.lname',
            'patients.mobile_no',
            'patients.mobile_alt_no'
        )
        ->leftJoin('patients', 'patients.last_task_id', '=', 'tasks_appointment_reminders.id')
        ->where('tasks_appointment_reminders.status', 'completed' )
        ->orderBy('tasks_appointment_reminders.task_date', 'desc')
        ->paginate(100);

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
            if($row->mobile_no!=NULL){
                $data[$i]->mobile_no = Crypt::decryptString($row->mobile_no);
            }

            $i++;
        }

        return $data;
    }

    public function getData_noCallRegisteredPatientsTasks_method(){

        $data = DB::table('tasks_registered_patients')
        ->select(
            'tasks_registered_patients.*',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->leftJoin('patients', 'patients.last_task_id', '=', 'tasks_registered_patients.id')
        ->where('tasks_registered_patients.status', 'no_call' )
        ->orderBy('tasks_registered_patients.task_date', 'desc')
        ->paginate(100);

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

    // public function getData_upcoming_method(){

    //     $data = DB::table('tasks')
    //     ->select(
    //         'tasks.*',
    //         'patients.uid as patient_uid',
    //         'patients.enrolment_date',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname'
    //     )
    //     ->join('patients', 'patients.id', '=', 'tasks.patient_id')
    //     ->where('tasks.task_date', '>' , date('Y-m-d'))
    //     ->where('patients.dropout_status', 'no')
    //     ->orderBy('tasks.task_date', 'desc')
    //     ->paginate(25);

    //     $i = 0;
    //     foreach($data as $row){

    //         if($row->fname!=NULL){
    //             $data[$i]->fname = Crypt::decryptString($row->fname);
    //         }
    //         if($row->mname!=NULL){
    //             $data[$i]->mname = Crypt::decryptString($row->mname);
    //         }
    //         if($row->lname!=NULL){
    //             $data[$i]->lname = Crypt::decryptString($row->lname);
    //         }

    //         $i++;
    //     }

    //     return $data;
    // }

    // public function getData_upcoming_method(){

    //     $data = DB::table('patients')
    //     // ->select(
    //     //     'patients.id as p_id',
    //     //     'patients.uid as patient_uid',
    //     //     'patients.enrolment_date',
    //     //     'patients.fname',
    //     //     'patients.mname',
    //     //     'patients.lname',
    //     //     'tasks.*',
    //     // )
    //     // ->leftJoin('tasks', 'patients.id', '=', 'tasks.patient_id')
    //     // ->where('patients.dropout_status', 'no')
    //     // ->where('patients.enrolment_date', '<>', NULL)
    //     // // ->orderByDesc('tasks.task_date')
    //     // ->groupBy('p_id')
    //     // ->orderBy('p_id', 'asc')
    //     // ->get();
    //     // // ->paginate(25);

    //     ->select(
    //         'patients.id as p_id',
    //         'patients.uid as patient_uid',
    //         'patients.enrolment_date',
    //         'patients.fname',
    //         'patients.mname',
    //         'patients.lname',
    //         'tasks.*',
    //     )
    //     ->leftJoin('tasks', 'patients.id', '=', 'tasks.patient_id')
    //     ->where('patients.uid', '<>', NULL)
    //     ->where('patients.dropout_status', 'no')
    //     ->where('patients.enrolment_date', '<>', NULL)
    //     ->orderBy('p_id', 'asc')
    //     ->orderByDesc('tasks.task_date')
    //     ->get();

    //     $i = 0;
    //     foreach($data as $row){

    //         if($row->fname!=NULL){
    //             $data[$i]->fname = Crypt::decryptString($row->fname);
    //         }
    //         if($row->mname!=NULL){
    //             $data[$i]->mname = Crypt::decryptString($row->mname);
    //         }
    //         if($row->lname!=NULL){
    //             $data[$i]->lname = Crypt::decryptString($row->lname);
    //         }

    //         if($data[$i]->task_date==NULL){
    //             // Creating enrollment date variable to be used for creating task date
    //             $start_date = $data[$i]->enrolment_date;
    //             $task_date = date('d-M-Y', strtotime('+30 day',strtotime($start_date)));
    //             $task_date = date_create($task_date);
    //         }else{                
    //             // Creating new DateTime object and storing in varible for comparison and difference
    //             $start_date = $data[$i]->task_date;
    //             $task_date = date('d-M-Y', strtotime('+30 day',strtotime($start_date)));
    //             $task_date = date_create($task_date);
    //         }

    //         $today_date = date('d-M-Y');
    //         $today_date = date_create($today_date);

    //         // Get the Date Difference
    //         $diff=date_diff($task_date,$today_date);

    //         // Get the Date between today and upcoming seven days
    //         if($diff->format("%R%a") < 0){
    //             $data[$i]->task_date = $task_date->format("d-M-Y");
    //         }else{
    //             $task_d = date('d', strtotime($start_date));
    //             /////////////////////////////////////
    //             $task_date = now();
    //             // Initialising year, month and day
    //             $Year = date('Y');
    //             $Month = date('m');
    //             // $Day = date('d',strtotime($task_date));
    //             // Calling the setDate() function and taking the date of existing enrol date and creating a new task date
    //             $task_date->setDate($Year, $Month, $task_d); 
    //             /////////////////////////////////////
    //             $diff=date_diff($task_date,$today_date);

    //             if($diff->format("%R%a") < 0){
    //                 $data[$i]->task_date = $task_date->format("d-M-Y");
    //             }else{
    //                 $task_date = $task_date->format("d-M-Y");
    //                 $data[$i]->task_date = date('d-M-Y', strtotime('+30 day',strtotime($task_date)));
    //             }
    //         }


    //         // 2 days from today
    //         $dayThree = strtotime('+2 day',strtotime(date('d-M-Y')));
    //         $task_date_strtotime = strtotime($data[$i]->task_date);
    //         if($task_date_strtotime > $dayThree){
    //             unset($data[$i]);
    //         }else if( date('d-M-Y', strtotime($data[$i]->task_date)) == $today_date->format("d-M-Y")){
    //             unset($data[$i]);
    //         }

    //         $i++;
    //     }
    //     // Create a Laravel collection from the associative array
    //     $dataCollection = collect($data);

    //     // Sort the collection by date in ascending order
    //     $data = $dataCollection->sort(function ($a, $b) {
    //         // Convert date strings to timestamps for comparison
    //         $timestampA = strtotime($a->task_date);
    //         $timestampB = strtotime($b->task_date);

    //         return $timestampA - $timestampB;
    //     })->all();
    //     return $data;
    //     // print_r($data);
    // }

    public function getData_upcoming_method(){

        $data = DB::table('patients')
            ->select(
                'patients.id as p_id',
                'patients.uid as patient_uid',
                'patients.enrolment_date',
                'patients.fname',
                'patients.mname',
                'patients.lname',
                'patients.mobile_no',
                'patients.mobile_alt_no',
                'tasks.id',
                'tasks.task_date',
            )
            ->leftJoin('tasks', 'patients.last_task_id', '=', 'tasks.id')
            ->where('patients.uid', '<>', NULL)
            ->where('patients.dropout_status', 'no')
            ->where('patients.enrolment_date', '<>', NULL)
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

        // Group the collection by patient ID
        // $dataCollection = $dataCollection->groupBy('p_id')->map(function ($group) {
        //     // Sort each group by task_date in descending order
        //     $sortedGroup = $group->sortByDesc('task_date');
        //     // Get the first (latest) task_date from the sorted group
        //     return $sortedGroup->first();
        // });

        $dataCollection = $dataCollection->sortByDesc('task_date')->values();

        // Continue with your transformation logic
        $dataCollection->transform(function ($row) {
            // Decrypt fields if they are not null
            $row->fname = $row->fname ? Crypt::decryptString($row->fname) : null;
            $row->mname = $row->mname ? Crypt::decryptString($row->mname) : null;
            $row->lname = $row->lname ? Crypt::decryptString($row->lname) : null;
            $row->mobile_no = $row->mobile_no ? Crypt::decryptString($row->mobile_no) : null;
            $row->mobile_alt_no = $row->mobile_alt_no ? Crypt::decryptString($row->mobile_alt_no) : null;

            // Use Carbon for date manipulation (assuming you have it installed)
            $start_date = $row->task_date ?? $row->enrolment_date;
            $start_date = \Carbon\Carbon::parse($start_date);

            $task_date = $start_date->copy()->addDays(30);
            $today_date = \Carbon\Carbon::now();

            // Check if $task_date is in the future
            if ($task_date->isPast()) {
                $diff = 8;
            } else {
                $diff = $task_date->diffInDays($today_date);
            }

            // print_r('days'.$diff.'<br>');

            if ($diff > 0 && $diff < 3) {
                $row->task_date = $task_date->format("d-M-Y");
                $row->status = 'upcoming';
            } elseif ($diff >= 3) {
                $task_d = $start_date->day;
                $task_date = \Carbon\Carbon::now()->setDate($today_date->year, $today_date->month, $task_d);

                // Check if $task_date is in the future
                if ($task_date->isPast()) {
                    $diff = 8;
                } else {
                    $diff = $task_date->diffInDays($today_date);
                }                

                if ($diff > 0 && $diff < 3) {
                    $row->task_date = $task_date->format("d-M-Y");
                    $row->status = 'upcoming';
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
        $thisCollection = $dataCollection->filter()->sortBy('task_date')->values();

        return $thisCollection;
    }

    // public function getData_registeredPatients_method()
    // {
    //     $data = DB::table('patients')
    //         ->select(
    //             'patients.id as p_id',
    //             'patients.uid as patient_uid',
    //             'patients.enrolment_date',
    //             'patients.fname',
    //             'patients.mname',
    //             'patients.lname',
    //             'patients.mobile_no',
    //             'patients.mobile_alt_no',
    //             'patients.created_at',
    //             'tasks_registered_patients.id',
    //             'tasks_registered_patients.task_date',
    //             'tasks_registered_patients.attempts_done',
    //         )
    //         ->leftJoin('tasks_registered_patients', 'patients.last_task_id', '=', 'tasks_registered_patients.id')
    //         ->whereNull('patients.uid')
    //         ->where('tasks_registered_patients.status', '=', 'follow_up')
    //         ->get();

    //     // Create a Laravel collection from the associative array
    //     $dataCollection = collect($data);

    //     // Transform the collection, setting 'task_date' to 'enrolment_date' if 'task_date' is null
    //     $dataCollection->transform(function ($item) {
    //         $item->task_date = $item->task_date ?? $item->created_at;
    //         return $item;
    //     });

    //     $dataCollection = $dataCollection->sortByDesc('task_date')->values();

    //     // Continue with your transformation logic
    //     $dataCollection->transform(function ($row) {
    //         // Decrypt fields if they are not null
    //         $row->fname = $row->fname ? Crypt::decryptString($row->fname) : null;
    //         $row->mname = $row->mname ? Crypt::decryptString($row->mname) : null;
    //         $row->lname = $row->lname ? Crypt::decryptString($row->lname) : null;
    //         $row->mobile_no = $row->mobile_no ? Crypt::decryptString($row->mobile_no) : null;
    //         $row->mobile_alt_no = $row->mobile_alt_no ? Crypt::decryptString($row->mobile_alt_no) : null;

    //         // Parse the start date without modifying it (preserves time if it exists)
    //         $start_date = \Carbon\Carbon::parse($row->task_date);

    //         // Add 1 day (24 hours) to the start date
    //         $task_date = $start_date->copy()->addDay();

    //         // Get the current time
    //         $now = \Carbon\Carbon::now();

    //         // Calculate the difference in hours
    //         $diff_in_hours = $task_date->diffInHours($now);


    //         // Check if the task date is more than 24 hours in the past
    //         if ($task_date->isPast() && $diff_in_hours >= 24) {
    //             // Format the task date based on whether it includes time
    //             $row->task_date = $task_date->format("d-M-Y H:i"); // Includes time if it exists
    //             $row->status = 'pending';
    //         } else {
    //             // Skip this row by returning null
    //             return null;
    //         }

    //         return $row;
    //     });

    //     // Remove null values (rows that were skipped)
    //     $thisCollection = $dataCollection->filter()->values();

    //     // Sort the collection by task_date
    //     $sortedCollection = $thisCollection->sortBy(function ($item) {
    //         return \Carbon\Carbon::parse($item->task_date);
    //     })->values();

    //     return $sortedCollection;
    // }

    public function getData_pendingRegisteredPatientsTasks_method()
    {
        $data = DB::table('patients')
            ->select(
                'patients.id as p_id',
                'patients.uid as patient_uid',
                'patients.fname',
                'patients.mname',
                'patients.lname',
                'patients.mobile_no',
                'patients.mobile_alt_no',
                'patients.created_at',
                'tasks_registered_patients.id as task_id',
                'tasks_registered_patients.task_date',
                'tasks_registered_patients.attempts_done'
            )
            ->leftJoin('tasks_registered_patients', 'patients.last_task_id', '=', 'tasks_registered_patients.id')
            ->whereNull('patients.uid')
            ->where(function ($query) {
                $query->where('tasks_registered_patients.status', '=', 'follow_up')
                    ->orWhereNull('tasks_registered_patients.id') // Ensure patients with missing task rows are included
                    ->orWhereNull('patients.last_task_id'); // Include patients without tasks
            })
            ->where('patients.created_at', '>', '2024-05-31 23:59:59') // Fetch records created after May 2024
            // ->whereNotIn('tasks_registered_patients.status', ['completed', 'no_call']) // Exclude these
            ->get();

        // Convert the collection
        $dataCollection = collect($data)->map(function ($item) {
            // Set task_date to created_at if null
            $item->task_date = $item->task_date ?? $item->created_at;

            $item->attempts_done = isset($item->attempts_done) ? intval($item->attempts_done) + 1 : 1;

            // Decrypt fields safely
            foreach (['fname', 'mname', 'lname', 'mobile_no', 'mobile_alt_no'] as $field) {
                $item->$field = $item->$field ? Crypt::decryptString($item->$field) : null;
            }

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
        return $dataCollection->sortByDesc(fn ($item) => \Carbon\Carbon::parse($item->task_date))->values();


        // $pendingTasks = $dataCollection->sortByDesc(fn ($item) => \Carbon\Carbon::parse($item->task_date))->values();


        // try{
        //     foreach($pendingTasks as $task){
        //         if(\Carbon\Carbon::parse($task->task_date)->toDateString() <= '2025-04-30'){

        //             $db_data = array(
        //                 'patient_id' => $task->p_id,
        //                 'task_date' => now()->format('Y-m-d'),
        //                 'attempts_done' => 3,
        //                 'remark' => 'Bulk Update',
        //                 'status' => 'completed',
        //                 'updated_at' => now(),
        //                 'created_at' => now(),
        //                 'created_by' => session('username'),
        //                 'updated_by' => session('username')
        //             );

        //             $lastTaskId = DB::table('tasks_registered_patients')->insertGetId($db_data);

        //             // To update the last_task_id in patients_table
        //             DB::table('patients')
        //             ->where('id', $task->p_id)
        //             ->update(['last_task_id' => $lastTaskId]);
        //         }
        //     }

        //     echo 'DONE';

        // }catch (\Exception $e){
        //     // Better than dd() in production
        //     Log::error('Error in pendingTasks bulk update: ' . $e->getMessage());
        //     echo 'Something went wrong. Check logs.';
        // }
    }



    public function storeMethod($request){
        $request = $request->all();

        $data = array(
            'remark' => $request['remark'],
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );

        if(!empty($request['dataID'])){

            DB::table('tasks')
            ->where('id', $request['dataID'])
            ->update($data);


            $response = array(
                'success' => true,
                'message' => 'Task Details Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Task Details Updated');

        }

        return $response;
    }

    public function storeRegisteredPatientsMethod($request){
        $request = $request->all();

        $data = array(
            'remark' => $request['remark'],
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );


        if(!empty($request['dataID'])){

            DB::table('tasks_registered_patients')
            ->where('id', $request['dataID'])
            ->update($data);


            $response = array(
                'success' => true,
                'message' => 'Task Details Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Task Details Updated');

        }

        return $response;
    }

    public function storeAppointmentRemindersMethod($request){
        $request = $request->all();

        $data = array(
            'remark' => $request['remark'],
            'status' => $request['status'],
            'updated_by' => Session::get('username'),
            'updated_at' => date('Y-m-d H:i:s')
        );


        if(!empty($request['dataID'])){

            DB::table('tasks_appointment_reminders')
            ->where('id', $request['dataID'])
            ->update($data);


            $response = array(
                'success' => true,
                'message' => 'Task Details Updated',
                'class' => 'alert alert-success'
            );
            Session::flash('success','Task Details Updated');

        }

        return $response;
    }


    public function getData_tasksByID_method($dataID){

        $data = DB::table('tasks')
        ->select(
            'tasks.*',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients', 'patients.id', '=', 'tasks.patient_id')
        ->where('tasks.id', $dataID)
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


    public function getData_tasksRegisteredPatientsByID_method($dataID){

        $data = DB::table('tasks_registered_patients')
        ->select(
            'tasks_registered_patients.*',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients', 'patients.id', '=', 'tasks_registered_patients.patient_id')
        ->where('tasks_registered_patients.id', $dataID)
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


    public function getData_tasksAppointmentRemindersByID_method($dataID){

        $data = DB::table('tasks_appointment_reminders')
        ->select(
            'tasks_appointment_reminders.*',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients', 'patients.id', '=', 'tasks_appointment_reminders.patient_id')
        ->where('tasks_appointment_reminders.id', $dataID)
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


    public function initiateCall_method($request){

        $request = $request->all();
        $patient_uid = $request['patient_uid'];


        $data = DB::table('patients')
        ->select(
            'patients.mobile_no',
        )
        ->where('patients.uid', $patient_uid)
        ->get()->first();


        $call_response = Http::get('http://103.19.133.18:6758/EnjayAsteriskAPI/synapseactions.php?actiondetails={"action":"Originate","extension":"SIP/230","number":"9664658839","context":"DLPN_all1744"}');


        $response = array(
            'success' => true,
            'message' => 'Call Inititated',
            'class' => 'alert alert-success'
        );
        Session::flash('success','Call Inititated');

        return $response;
    }

    public function getData_appointmentRemindersTasks_method()
    {
        $data = DB::table('appointments')
            ->select(
                'appointments.id as appointment_id',
                'appointments.appointment_type',
                'appointments.appointment_date',
                'appointments.appointment_time',
                'appointments.status',
                'patients.id as p_id',
                'patients.uid as patient_uid',
                'patients.fname',
                'patients.mname',
                'patients.lname',
                'patients.mobile_no',
                'patients.mobile_alt_no',
                'patients.created_at'
            )
            ->leftJoin('patients', 'patients.id', '=', 'appointments.patient_id')
            // ->leftJoin('tasks_appointment_reminders', 'appointments.id', '=', 'tasks_appointment_reminders.appointment_id')
            ->whereNotIn('appointments.id', function ($query) {
                $query->select('appointment_id')
                    ->from('tasks_appointment_reminders');
            })
            ->where('appointments.status','pending')
            ->where('appointments.appointment_date', date('Y-m-d'))
            ->get();

        // Convert the collection
        $dataCollection = collect($data)->map(function ($item) {

            // Decrypt fields safely
            foreach (['fname', 'mname', 'lname', 'mobile_no', 'mobile_alt_no'] as $field) {
                $item->$field = $item->$field ? Crypt::decryptString($item->$field) : null;
            }

            return $item;

        })->filter()->values(); // Remove null values

        // Sort by start time of appointment_time
        return $dataCollection->sortBy(function ($item) {
            $timePart = explode('-', $item->appointment_time)[0]; // Extract start time

            // Extract hour for manual AM/PM assignment
            $hour = (int) explode(':', $timePart)[0];

            // Assign AM/PM based on your appointment rules
            if ($hour >= 10 && $hour <= 11) {
                $formattedTime = $timePart . ' AM';
            } else {
                $formattedTime = $timePart . ' PM';
            }

            return \Carbon\Carbon::createFromFormat('g:i A', $formattedTime);
        })->values();
    }


    public function markCompleted_method($request){

        if(!empty($request['task_date'])){
            $task_date = date('Y-m-d', strtotime($request['task_date']));
        }else{
            $task_date = date('Y-m-d');
        }

        $duplicate_check = DB::table('tasks')
        ->select('task_date','patient_id')
        ->where('task_date',$task_date)
        ->where('patient_id',$request['patient_id'])
        ->get();

        if($duplicate_check->count() > 0){

            Session::flash('error','Already Marked Completed');

        }else{

            $db_data = array(
                'patient_id' => $request['patient_id'],
                'task_date' => $task_date,
                // 'call_type' => $filename1,
                // 'remark' => $request['remark'],
                'status' => 'completed',
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $data = DB::table('tasks')
            ->insert($db_data);

            $lastTaskId = DB::getPdo()->lastInsertId();

            // To update the last_task_id in patients_table
            DB::table('patients')
            ->where('id', $request['patient_id'])
            ->update(['last_task_id' => $lastTaskId]);

            $response = array(
                'success'=>array(
                'notification'=>'Record created',
                'lastTaskId'=>$lastTaskId,
                'class'=>'alert-success'
                )
            );

            Session::flash('success','Record created');
        }

        return $response;
    }

    public function markCompletedRegisteredPatientsTasks_method($request){

        // Changed task date to today so when a new task is created it will be calculated accordingly
        $task_date = date('Y-m-d');

        $duplicate_check = DB::table('tasks_registered_patients')
        ->select('task_date','patient_id')
        ->where('task_date',$task_date)
        ->where('patient_id',$request['patient_id'])
        ->get();

        if($duplicate_check->count() > 0){

            Session::flash('error','Already Marked Completed');

        }else{

            $db_data = array(
                'patient_id' => $request['patient_id'],
                'task_date' => $task_date,
                'attempts_done' => $request['attempts_done'],
                // 'call_type' => $filename1,
                // 'remark' => $request['remark'],
                // 'status' => 'completed',
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $data = DB::table('tasks_registered_patients')
            ->insert($db_data);

            $lastTaskId = DB::getPdo()->lastInsertId();

            // To update the last_task_id in patients_table
            DB::table('patients')
            ->where('id', $request['patient_id'])
            ->update(['last_task_id' => $lastTaskId]);

            $response = array(
                'success'=>array(
                'notification'=>'Record created',
                'lastTaskId'=>$lastTaskId,
                'class'=>'alert-success'
                )
            );

            Session::flash('success','Record created');
        }

        return $response;
    }

    public function markCompletedAppointmentRemindersTasks_method($request){

        $task_date = date('Y-m-d');

        $duplicate_check = DB::table('tasks_appointment_reminders')
        ->where('appointment_id',$request['appointment_id'])
        ->get();

        if($duplicate_check->count() > 0){

            Session::flash('error','Already Marked Completed');

        }else{

            $db_data = array(
                'patient_id' => $request['patient_id'],
                'appointment_id' => $request['appointment_id'],
                'appointment_type' => $request['appointment_type'],
                'task_date' => $task_date,
                'updated_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s')
            );

            $data = DB::table('tasks_appointment_reminders')
            ->insert($db_data);

            $lastTaskId = DB::getPdo()->lastInsertId();

            $response = array(
                'success'=>array(
                'notification'=>'Record created',
                'lastTaskId'=>$lastTaskId,
                'class'=>'alert-success'
                )
            );

            Session::flash('success','Record created');
        }

        return $response;
    }


    public function filterMethod($request){
        $request = $request->all();

        $filter_start_date = date('Y-m-d', strtotime('-1 day', strtotime($request['filter_startDate'])));

        $query = DB::table('tasks')
        ->select(
            'tasks.*',
            'patients.uid as patient_uid',
            'patients.enrolment_date',
            'patients.fname',
            'patients.mname',
            'patients.lname'
        )
        ->join('patients', 'patients.id', '=', 'tasks.patient_id')
        ->orderBy('tasks.task_date', 'asc')
        ->where('patients.dropout_status', 'no');

        if(!empty($request['filter_startDate'])){
            $query->where('tasks.task_date','>=', $filter_start_date.' 00:00:00');
        }
        if(!empty($request['filter_endDate'])){
            $query->where('tasks.task_date','<=', $request['filter_endDate'].' 23:59:59');
        }
        if(!empty($request['filter_patientUID'])){
            $query->where('patients.uid','like', '%'.$request['filter_patientUID'].'%');
        }
        if(!empty($request['filter_calltype'])){
            if($request['filter_calltype']=='Task'){
                $query->where('tasks.call_type', '=' , 'Task');
            }
            if($request['filter_calltype']=='Feedback'){
                $query->where('tasks.call_type', '=' , 'Feedback');
            }
        }
        if(!empty($request['filter_status'])){
            if($request['filter_status']=='pending'){
                $query->where('tasks.status', '=' , 'pending');
            }
            if($request['filter_status']=='completed'){
                $query->where('tasks.status', '=' , 'completed');
            }
        }

        $result = $query->get();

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
            <th class="col-sm-1">TASK DATE</th>
            <th class="col-sm-1">ENROLMENT DATE</th>
            <th class="col-sm-1">PATIENT UID</th>
            <th class="col-sm-2">PATIENT</th>
            <th class="col-sm-2">REMARK</th>
            <th class="col-sm-1 center">STATUS</th>
            <th class="col-sm-1">Created By</th>
            <th class="col-sm-1">Updated By</th>
            <th class="col-sm-1 center">ACTION</th>
        </tr>';

        if($result->count() > 0){

            foreach($result as $row){
                $html .= '<tr class="ajaxRow">
                    <td>'.date('d-M-Y', strtotime($row->task_date)).'</td>
                    <td>'.date('d-M-Y', strtotime($row->enrolment_date)).'</td>
                    <td>'.$row->patient_uid.'</td>
                    <td>
                        <a href="'.url('gdppa/patients/view/'.$row->patient_id).'" target="_blank">'.$row->fname.' '.$row->mname.' '.$row->lname.'</a><br>
                        <span class="pending">'.$row->call_type.'</span>
                    </td>
                    <td>'.$row->remark.'</td>
                    <td class="center">';

                if($row->status=='completed'){
                    $html .= '<span class="active">Completed</span>';
                }else{
                    if($row->task_date > date('Y-m-d')){
                        $html .= '<span class="pending">Upcoming</span>';
                    }else{
                        $html .= '<span class="inactive">Pending</span>';
                    }
                }

                $html .= '</td>
                    <td>'.$row->created_by.'<br>'.date('d-M-Y', strtotime($row->created_at)).'</td>
                    <td>'.$row->updated_by.'<br>'.date('d-M-Y', strtotime($row->updated_at)).'</td>
                    <td class="center">
                        <a class="followup_details">Call</a>
                        <a href="'.url('gdppa/tasks/edit/'.$row->id).'" class="edit_details">Edit Details</a><br>';
                $html .= '</td>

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

    
}
