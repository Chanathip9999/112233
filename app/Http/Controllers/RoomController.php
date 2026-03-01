<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        return view('rooms.index');
    }

    public function byType(Request $request, $type)
    {
        $checkIn = $request->query('check_in');
        $checkOut = $request->query('check_out');
        
        $query = Room::available()->byType($type);
        
        if ($checkIn && $checkOut) {
            $rooms = $query->get()->filter(function ($room) use ($checkIn, $checkOut) {
                return $room->isAvailableForDates($checkIn, $checkOut);
            });
        } else {
            $rooms = $query->get();
        }
        
        return view('rooms.type', compact('rooms', 'type', 'checkIn', 'checkOut'));
    }

    public function show(Room $room)
    {
        return view('rooms.show', compact('room'));
    }
}
