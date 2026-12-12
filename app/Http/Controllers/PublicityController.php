<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicityController extends Controller
{
    public function publicity()
    {
        return view('admin.publicity');
    }
}
