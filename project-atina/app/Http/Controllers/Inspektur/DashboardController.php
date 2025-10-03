<?php

namespace App\Http\Controllers\Inspektur;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function inspektur()
    {
        return view('inspektur.dashboard');
    }

}
