<?php

namespace App\Http\Controllers;

use App\Models\Devices;
use App\Models\Unit;
use App\Models\WorkOrder;
use App\Models\WorkRequest;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    //
    public function index(){
        $works = WorkRequest::get();
        $workorder = WorkOrder::get();

        $data = [
            'order' => $workorder ?? $works
        ];

        

        return view('workorder.index', $data);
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

        return view('workorder.create', $data);

    }
}
