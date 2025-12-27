<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CampaignController extends Controller
{
    public function index()
    {
        // pakai file resources/views/performance.blade.php
        return view('performance');
    }
}
