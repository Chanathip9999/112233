<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CheckpagesController extends Controller
{
    public function index(){
        return view("admin.check-in-out");
    }
}