<?php

namespace App\Http\Controllers;

use App\Models\Devices;
use App\Models\Unit;
use App\Models\WorkRequest;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    //

    public function index(){
        $works = WorkRequest::get();

        $data = [
            'works' => $works
        ];

        

        return view('maintenance.index', $data);
    }

    public function create(){

        $works = WorkRequest::get();
        $units = Unit::get();
        $devices = Devices::get();

        $random = random_int(100000, 999999);
        $mainid = "ITOM-$random";


        $data = [
            'works' => $works,
            'devices' => $devices,
            'units' => $units,
            'mainid' => $mainid
        ];

        return view('maintenance.create', $data);

    }
    
    public function view($id){
        $workrequest = WorkRequest::find($id);
        $workorder = WorkOrder::where('work_request_id',$id)->get();
        $units = Unit::get();
        $devices = Devices::get();

        $random = random_int(100000, 999999);
        $mainid = "ITOM-$random";


        $data = [
            'works' => $workrequest,
            'devices' => $devices,
            'orders' => $workorder,
            'units' => $units,
            'mainid' => $mainid
        ];

        return view('maintenance.view', $data);

    }

    public function cancel($id){

    }


}
