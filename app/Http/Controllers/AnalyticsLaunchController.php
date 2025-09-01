<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AnalyticsLaunchController extends Controller
{
    public function showForm()
    {
        return view('analytics/analyticslaunch');
    }

    public function processForm(Request $request)
    {
        $validatedData = $request->validate([
            'username' => 'required|string',
            'reporttype' => 'required|string',
        ]);

        $username = $validatedData['username'];
        $reporttype = $validatedData['reporttype'];

        $data = [
            'username' => $username,
            'reporttype' => $reporttype,
        ];

        if ($reporttype == 'completion') {
            return view('analytics/form', $data);
        } else {
            return view('site_statistics/form', $data);
        }
    }
}
