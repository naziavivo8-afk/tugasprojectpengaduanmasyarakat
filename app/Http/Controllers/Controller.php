<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index(){
        return view('page.admin.dashboard.index');
    }
}
