<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;

class CheckInOutController extends Controller
{
    public function checkIn()
    {
        return view('admin.check-in');
    }
}