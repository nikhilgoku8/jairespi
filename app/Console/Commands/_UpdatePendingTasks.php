<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Carbon;

class UpdatePendingTasks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pending-tasks:insert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Insert pending tasks into the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        // We get last_task_date from patients
        // Add 30 days to it for new task date
        // If within past 7 days we make it pending
        // We only add current day tasks in db
        // If the date difference is more than 7 days we take the day of task date and check new task date accordingly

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
                'patients.last_task_date as task_date',
                // 'tasks.id',
                // 'tasks.task_date',
                'doctors.fname as doctor',
            )
            // ->leftJoin('tasks', 'patients.last_task_id', '=', 'tasks.id')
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
            ];
        }
            
        $logData = [
            'created_at' => now(),
            'created_by' => 'CRON JOB'
        ];

        if(count($insertData) > 0){
            $inserted = DB::table('pending_tasks')->insert($insertData);

            if ($inserted){
                $logData['message'] = 'Pending tasks inserted: ' . count($insertData);
            }else{
                $logData['message'] = 'Pending tasks insert failed.';
            }
            DB::table('log_activities')->insert($logData);

            return $inserted ? Command::SUCCESS : Command::FAILURE;
        }
        // dd($insertData);

        $logData['message'] = 'No pending tasks to insert.';
        DB::table('log_activities')->insert($logData);
        return Command::SUCCESS;
    }
}
