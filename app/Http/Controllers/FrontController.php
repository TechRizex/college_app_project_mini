<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;
class FrontController extends Controller
{


      public function index(){
        return view('front.home');
      }


 
}
