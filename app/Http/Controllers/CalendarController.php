<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function calendar()
    {
        return view('pages.calendar', [
            'user' => auth()->user(),
        ]);
    }

    public function events(Request $request)
    {
        return response()->json([
            [
                'id' => 1,
                'title' => 'Example event',
                'start' => now()->toDateString(),
            ],
        ]);
    }
}
