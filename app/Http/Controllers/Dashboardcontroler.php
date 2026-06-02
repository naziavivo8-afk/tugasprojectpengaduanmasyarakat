<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class dashboardcontroler extends Controller
{
    public function index(){
        return view('pages.admin.dashboard.index', [
            'title'  => 'APM | Dashborad',
            'header'      =>'Dashboard',
            'breadecrumb1'  =>'Dashboard',
            'breadcrumb2'   =>'index'
        ]);
    }
}
