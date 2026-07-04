<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppLog;

class AppLogController extends Controller
{
    public function index()
    {
        $logs = AppLog::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.logs.index', compact('logs'));
    }
}