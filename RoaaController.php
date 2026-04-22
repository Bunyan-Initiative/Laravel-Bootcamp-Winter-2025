<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoaaController extends Controller
{
    public function getMyInfo()
    {
        return response()->json([
            'name' => 'Roaa Hedeery',
            'path' => 'Backend Laravel',
            'stage' => 'Laravel Course'
        ]);
    }
}