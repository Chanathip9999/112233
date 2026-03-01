<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $roomType = $request->get('type', 'all');
        $roomId = $request->get('room_id');
        
        $rooms = Room::when($roomType !== 'all', function ($query) use ($roomType) {
                return $query->where('type', $roomType);
            })
            ->when($roomId, function ($query) use ($roomId) {
                return $query->where('id', $roomId);
            })
            ->orderBy('name_room')
            ->get();
        
        $calendar = $this->generateCalendar($month, $year, $rooms);
        
        // เพิ่มข้อมูลสำหรับ navigation
        $currentDate = Carbon::create($year, $month, 1);
        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();
        
        $monthNames = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 
                       'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];
        
        return view('calendar.index', compact('calendar', 'month', 'year', 'roomType', 'rooms', 'roomId'))
            ->with('monthName', $monthNames[$month - 1])
            ->with('prevMonth', $prevDate->month)
            ->with('prevYear', $prevDate->year)
            ->with('nextMonth', $nextDate->month)
            ->with('nextYear', $nextDate->year);
    }
    
    public function checkAvailability(Request $request)
    {
        $roomId = $request->input('room_id');
        $month = $request->input('month', date('n'));
        $year = $request->input('year', date('Y'));
        
        // ถ้ามี room_id ให้ดึงเฉพาะห้องนั้น
        if ($roomId) {
            $room = Room::findOrFail($roomId);
            $rooms = collect([$room]);
        } else {
            // ถ้าไม่มี room_id ให้ดึงตามประเภท
            $type = $request->input('type', 'all');
            if ($type === 'all') {
                $rooms = Room::all();
            } else {
                $rooms = Room::byType($type)->get();
            }
        }
        
        $firstDay = Carbon::create($year, $month, 1);
        $startDayOfWeek = $firstDay->dayOfWeek == 0 ? 7 : $firstDay->dayOfWeek;
        $daysInMonth = $firstDay->daysInMonth;
        
        $calendar = [];
        
        // ดึงข้อมูลการจองทั้งหมดในเดือนนั้น
        $bookings = Booking::whereMonth('check_in_date', $month)
            ->whereYear('check_in_date', $year)
            ->orWhereMonth('check_out_date', $month)
            ->whereYear('check_out_date', $year)
            ->get();
        
        // สร้างข้อมูลปฏิทิน
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($year, $month, $day);
            $dayData = [
                'date' => $date,
                'day' => $day,
                'rooms' => []
            ];
            
            foreach ($rooms as $room) {
                $isAvailable = $room->isAvailableForDates($date, $date->copy()->addDay());
                $dayData['rooms'][$room->id] = [
                    'room' => $room,
                    'available' => $isAvailable,
                    'status' => $isAvailable ? 'available' : 'booked'
                ];
            }
            
            $calendar[$day] = $dayData;
        }
        
        return response()->json([
            'days' => $calendar,
            'firstDay' => $startDayOfWeek,
            'daysInMonth' => $daysInMonth,
            'monthName' => $firstDay->format('F'),
            'year' => $year
        ]);
    }
    
    public function generateCalendar($month, $year, $rooms)
    {
        $firstDay = Carbon::create($year, $month, 1);
        $startDayOfWeek = $firstDay->dayOfWeekIso;
        $daysInMonth = $firstDay->daysInMonth;
        
        $calendar = [];
        $weeks = [];
        
        // ดึงข้อมูลการจองทั้งหมดในเดือนนี้
        $bookings = Booking::whereIn('room_id', $rooms->pluck('id'))
            ->whereMonth('check_in_date', $month)
            ->whereYear('check_in_date', $year)
            ->orWhereMonth('check_out_date', $month)
            ->whereYear('check_out_date', $year)
            ->get();
        
        // สร้างข้อมูลปฏิทิน
        $dayCount = 1;
        $week = [];
        
        // เติมวันว่างก่อนวันที่ 1
        for ($i = 1; $i < $startDayOfWeek; $i++) {
            $week[] = ['empty' => true];
        }
        
        // สร้างวันที่ในเดือน
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($year, $month, $day);
            $today = Carbon::now();
            $isToday = $date->isSameDay($today);
            $isWeekend = $date->isWeekend();
            
            $dayData = [
                'empty' => false,
                'day' => $day,
                'date' => $date,
                'today' => $isToday,
                'weekend' => $isWeekend,
                'available' => true,
                'rooms' => []
            ];
            
            // ตรวจสอบว่าห้องว่างหรือไม่
            foreach ($rooms as $room) {
                $isAvailable = $room->isAvailableForDates($date, $date->copy()->addDay());
                $dayData['rooms'][$room->id] = [
                    'room' => $room,
                    'available' => $isAvailable,
                    'status' => $isAvailable ? 'available' : 'booked'
                ];
                
                // ถ้ามีห้องใดห้องหนึ่งไม่ว่าง ให้วันนั้นไม่ว่าง
                if (!$isAvailable) {
                    $dayData['available'] = false;
                }
            }
            
            $week[] = $dayData;
            
            // ถ้าครบ 7 วันให้เริ่มสัปดาห์ใหม่
            if (count($week) == 7) {
                $weeks[] = $week;
                $week = [];
            }
        }
        
        // เติมวันที่เหลือในสัปดาห์สุดท้าย
        if (count($week) > 0) {
            while (count($week) < 7) {
                $week[] = ['empty' => true];
            }
            $weeks[] = $week;
        }
        
        return [
            'weeks' => $weeks,
            'monthName' => $firstDay->format('F'),
            'year' => $year,
            'month' => $month,
            'daysInMonth' => $daysInMonth,
            'firstDay' => $startDayOfWeek
        ];
    }
}
