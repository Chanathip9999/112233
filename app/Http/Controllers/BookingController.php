<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Http\Controllers\CalendarController;

class BookingController extends Controller
{
    public function create(Request $request, Room $room)
    {
        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');
        
        // สร้างปฏิทินสำหรับห้องนี้ (แบบไม่ใช้ API)
        $month = Carbon::now()->month;
        $year = Carbon::now()->year;
        
        $calendarController = new CalendarController();
        $calendar = $calendarController->generateCalendar($month, $year, collect([$room]));
        
        // เพิ่มข้อมูลสำหรับ navigation
        $currentDate = Carbon::create($year, $month, 1);
        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();
        
        $monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                       'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
        
        return view('booking.create', compact('room', 'calendar', 'checkIn', 'checkOut'))
            ->with('month', $month)
            ->with('year', $year)
            ->with('monthName', $monthNames[$month - 1])
            ->with('prevMonth', $prevDate->month)
            ->with('prevYear', $prevDate->year)
            ->with('nextMonth', $nextDate->month)
            ->with('nextYear', $nextDate->year);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'required|email|max:255',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        $room = Room::findOrFail($request->room_id);
        $nights = \Carbon\Carbon::parse($request->check_in_date)
            ->diffInDays(\Carbon\Carbon::parse($request->check_out_date));
        $totalPrice = $room->price_per_night * $nights;

        $booking = Booking::create([
            'room_id' => $request->room_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'total_price' => $totalPrice,
            'status' => 'pending'
        ]);

        return redirect()->route('booking.payment', $booking);
    }

    public function payment(Booking $booking)
    {
        return view('booking.payment', compact('booking'));
    }

    public function uploadPayment(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_qr' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('payment_qr')) {
            $path = $request->file('payment_qr')->store('payments', 'public');
            $booking->update([
                'payment_qr' => $path,
                'payment_confirmed_at' => now(),
                'status' => 'confirmed'
            ]);
        }

        return redirect()->route('booking.receipt', $booking);
    }

    public function receipt(Booking $booking)
    {
        return view('booking.receipt', compact('booking'));
    }
}
