<?php

namespace App\Http\Controllers\Inspektur\Registration;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class Step9Controller extends Controller
{
      public function create()
    {
        return view('inspektur.registration.steps.step9');
    }
 
}
