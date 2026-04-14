<?php

namespace App\Http\Controllers;

class AliHallakController extends Controller
{
    public function index()
    {
        return response()->json([
            'name' => 'Ali Hallak',
            'track' => 'Backend Php & Laravel',
            'progress' => 'All courses are done successfully '
        ]);
    }
}