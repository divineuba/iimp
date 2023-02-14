<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Devices;
use App\Models\User;
use App\Models\WorkOrder;
use App\Models\WorkRequest;
use Illuminate\Http\Request;
use DB;

class DashboardController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard(){
        $user = User::find(auth()->id());
        $applicants = Devices::get();
        $applications = Devices::first();
        $getalldept = Devices::get();
        $device = count(Devices::get());
        $deansubmittion  = Department::get();
        $hods= WorkOrder::get();
        $countquery = count($applicants);

        $task_status =  WorkRequest::groupBy('status')
            ->get([
                DB::raw(DB::raw("status As status_task")),
                DB::raw("count(*) As count"),
            ])
            ->pluck('count', 'status_task');
        
        return view('dashboard.dashboard', compact('user', 'applications', 'getalldept', 'deansubmittion', 'hods', 'applicants', 'countquery', 'task_status', 'device'));
    }

    
}
