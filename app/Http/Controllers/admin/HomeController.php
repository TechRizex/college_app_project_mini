<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    
    public function index(){
          $admin=Auth::guard('admin')->user();

        $data = getDashboardData();
   
        return view('admin.dashboard',$data);
             
        
        

    }
 
}
