<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Step8Controller extends Controller
{
     public function create()
    {
        return view('inspektur.registration.steps.step8');
    }

}
