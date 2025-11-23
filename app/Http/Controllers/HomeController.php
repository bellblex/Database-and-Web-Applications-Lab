<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth; 

class HomeController extends Controller
{
    public function __invoke()
    {
        $user=Auth::user();
        $isAdmin=$user ? $user->isAdmin() :false;
      

        return view('pages.home',['isAdmin'=>$isAdmin]);
    }
}
