<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index(){

        // จำนวนห้อง
        $available = Room::where('status', 'available')->count(); //ว่าง
        $occupied  = Room::where('status', 'occupied')->count(); //ไม่ว่าง
        $reserved  = 0; // ชั่วคราว - ยังไม่มี status reserved

        // รายได้เดือนปัจจุบัน (ไม่ใช้ Carbon)
        $monthlyIncome = Payment::whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('amount');

        // ห้องทั้งหมด
        $rooms = Room::all();

        return view('admin.dashboard', compact(
            'available',
            'occupied',
            'reserved',
            'monthlyIncome',
            'rooms'
        ));
        
    }
}