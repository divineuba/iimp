<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index() {

        $users = User::get();

        $data = [
            'users' => $users
        ];

        return view('user.index',$data);
        
    }


    public function create() {
        dd("Under Construction");
    }

    public function view($id){
        dd("Under Construction");
    }

    public function store(Request $request){
        dd("Under Construction");
    }

    public function delete($id){
        dd("Under Construction");
    }
}
