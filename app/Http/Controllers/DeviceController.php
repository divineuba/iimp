<?php

namespace App\Http\Controllers;


use App\Models\Department;
use App\Models\Devices;
use App\Models\Unit;
use App\Http\Requests\DeviceRequest;
use Illuminate\Http\Request;
use DB;

class DeviceController extends Controller
{
    //

    public function index() {
        $devices = Devices::get();

        $data = [
            'devices' => $devices
        ];

        return view('device.index', compact('devices'));
    }

    public function view($id){
        $device = Devices::find($id);
        $unit = Unit::get();

        $data = [
            'units' => $unit,
            'device' => $device
        ];

        return view('device.view', $data);
    }


    public function create(){
        $unit = Unit::get();
        $department = Department::get();
        
        $data = [
            'department' => $department,
            'units' => $unit
        ];
        return view('device.create', $data);
    }

    public function store(DeviceRequest $request){

        // dd(1);

        try {

            // dd(1);
            $equipment = Devices::create($request->only("name", "code", "serial_number", "model", "unit_id", "department_id"));

            //work with select

            $data = $request->validated();

            // dd($data);

            

            $technical_file = $equipment->technicalFile()->create(
                $data
            );

            // dd($technical_file);


        } catch (\Exception  $e) {
            DB::rollBack();
            // dd($e);
            dd($e->getMessage());
        }

        DB::commit();
        return redirect()->route("device.index");
    }
}

