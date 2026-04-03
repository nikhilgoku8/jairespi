<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Carbon;

class UpdateRegisteredPatientPendingTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'registered-patients-pending-tasks:insert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insert registered patients pending tasks into the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // join on a subquery that finds max(task_date) per patient.
        // $latestTask = DB::table('tasks_registered_patients')
        //     ->select('patient_id', DB::raw('MAX(task_date) as latest_task_date'))
        //     ->groupBy('patient_id');

        // $data = DB::table('patients')
        //     ->leftJoinSub($latestTask, 'last', function($join) {
        //         $join->on('patients.id', '=', 'last.patient_id');
        //     })
        //     ->leftJoin('tasks_registered_patients', function($join) {
        //         $join->on('patients.id', '=', 'tasks_registered_patients.patient_id')
        //              ->on('tasks_registered_patients.task_date', '=', 'last.latest_task_date');
        //     })
        //     ->select(
        //         'patients.id as p_id',
        //         'patients.uid as patient_uid',
        //         'patients.fname',
        //         'patients.mname',
        //         'patients.lname',
        //         'patients.mobile_no',
        //         'patients.mobile_alt_no',
        //         'patients.created_at',
        //         'tasks_registered_patients.id as task_id',
        //         'tasks_registered_patients.task_date',
        //         'tasks_registered_patients.attempts_done'
        //     )
        //     ->whereNull('patients.uid')
        //     ->where(function ($query) {
        //         $query->where('tasks_registered_patients.status', '=', 'follow_up')
        //             ->orWhereNull('tasks_registered_patients.id')
        //             ->orWhereNull('patients.last_task_id');
        //     })
        //     ->where('patients.created_at', '>', '2024-05-31 23:59:59')
        //     ->get();

        // // Convert the collection
        // $dataCollection = collect($data)->map(function ($item) {
        //     // Set task_date to created_at if null
        //     $item->task_date = $item->task_date ?? $item->created_at;

        //     $item->attempts_done = isset($item->attempts_done) ? intval($item->attempts_done) + 1 : 1;

        //     // Decrypt fields safely
        //     foreach (['fname', 'mname', 'lname', 'mobile_no', 'mobile_alt_no'] as $field) {
        //         $item->$field = $item->$field ? Crypt::decryptString($item->$field) : null;
        //     }

        //     // Calculate overdue logic
        //     $task_date = \Carbon\Carbon::parse($item->task_date)->addDay()->startOfDay(); // +1 day
        //     $now = \Carbon\Carbon::now();

        //     // If task_date is more than 24 hours overdue, mark it as pending
        //     // if ($task_date->isPast() && $task_date->diffInHours($now) >= 24) {
        //     if ($task_date->lt($now)) {
        //         $item->task_date = $task_date->format("d-M-Y H:i");
        //         $item->status = 'pending';
        //         return $item;
        //     }

        //     return null; // Skip non-overdue tasks
        // })->filter()->values(); // Remove null values

        // // Sort final collection by task_date
        // $filtered = $dataCollection->sortByDesc(fn ($item) => \Carbon\Carbon::parse($item->task_date))->values();

        // // return Command::SUCCESS;

        // $insertData = [];
        // $now = now();

        // foreach ($filtered as $item) {
        //     $insertData[] = [
        //         'patient_id' => $item->p_id,
        //         'task_date' => Carbon::parse($item->task_date)->format('Y-m-d'),
        //         'attempts_done' => $item->attempts_done,
        //         'status' => $item->status,
        //         'created_at' => $now,
        //         'updated_at' => $now,
        //     ];
        // }
            
        // $logData = [
        //     'created_at' => now(),
        //     'created_by' => 'CRON JOB'
        // ];

        // if(count($insertData) > 0){
        //     $inserted = DB::table('pending_tasks')->insert($insertData);

        //     if ($inserted){
        //         $logData['message'] = 'Registered Patients Pending tasks inserted: ' . count($insertData);
        //     }else{
        //         $logData['message'] = 'Registered Patients Pending tasks insert failed.';
        //     }
        //     DB::table('log_activities')->insert($logData);

        //     return $inserted ? Command::SUCCESS : Command::FAILURE;
        // }
        // // dd($insertData);

        // $logData['message'] = 'No registered patients pending tasks to insert.';
        // DB::table('log_activities')->insert($logData);
        // return Command::SUCCESS;
    }
}
