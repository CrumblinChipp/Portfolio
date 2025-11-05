<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResumeController extends Controller
{
    public function show()
    {
        // Get data from database
        $user = DB::table('users')->where('id', 1)->first();
        $info = DB::table('user_infos')->where('user_id', 1)->first();

        // Convert comma-separated text fields into arrays (if they exist)
        // Clean PostgreSQL array syntax: {"A","B","C"} → A,B,C
        $skills = [];
        if (!empty($info->skills)) {
            $cleaned = trim($info->skills, '{}');
            $skills = array_map(function ($item) {
                return trim($item, '"');
            }, explode(',', $cleaned));
        }

        $education = [];
        if (!empty($info->education)) {
            $cleaned = trim($info->education, '{}');
            $education = array_map(function ($item) {
                return trim($item, '"');
            }, explode(',', $cleaned));
        }

        $interests = [];
        if (!empty($info->interests)) {
            $cleaned = trim($info->interests, '{}');
            $interests = array_map(function ($item) {
                return trim($item, '"');
            }, explode(',', $cleaned));
        }

        $profileImage = null;
        if (!empty($info->profile_image)) {
            $profileImage = asset('storage/' . $info->profile_image);
        }
        
        // Return them all to the Blade file
        return view('resume', compact('user', 'info', 'skills', 'education', 'interests', 'profileImage'));
    }
}
