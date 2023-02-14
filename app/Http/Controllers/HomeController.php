<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
    }

    public function update(Request $request){
    //   dd($request->phone);
      
        $validator = Validator::make($request->all(), [        
            'city'    => 'required | string',
            'address'    => 'required | string',
            'state'    => 'required | string',
            'country'    => 'required | string',
            'gender'    => 'required | string',
            'phone'    => 'required | string',
            'dob'     => 'required'
        ]);
        

        if(isset($request->password)){
            $validator = Validator::make($request->all(), [
                'password' => 'required | confirmed'
            ]);
        }

        if ($validator->fails()) {
            // return redirect()->back()->withInput()->with('error', $validator->messages()->first()); 
            dd($validator->messages()->first());
        }

        $user = User::find(auth()->id());
        $user->phone = $request->phone;
        $user->city = $request->city;
        $user->address = $request->address;
        $user->state = $request->state;
        $user->country = $request->country;
        $user->gender = $request->gender;
        $user->phone = $request->phone;
        $user->dob = $request->dob;
        $user->update();
        
        return redirect()->route('staff_dashboard');
        
    }
}
