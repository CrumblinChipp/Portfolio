<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserInfoController extends Controller
{
    // Show edit form
    public function edit()
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }
        $userId = Auth::id();
        $info = DB::table('user_infos')->where('user_id', $userId)->first();

        if (!$info) {
            return redirect()->back()->with('error', 'User info not found.');
        }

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
        
        return view('edit_page', compact('info', 'skills', 'education', 'interests'));
    }

    public function update(Request $request)
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|max:255',
            'phone'     => 'nullable|string|max:50',
            'address'   => 'nullable|string',
            'experience'=> 'nullable|string',
            'education' => 'nullable|array',
            'skills'    => 'nullable|array',
            'interests' => 'nullable|array',
            'title'     => 'nullable|string|max:255',
            'github'    => 'nullable|string|max:255',
            'status'    => 'nullable|string|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            
        ]);

        $current = DB::table('user_infos')->where('user_id', $userId)->first();
        $imagePath = DB::table('user_infos')->where('user_id', $userId)->value('profile_image');

        // Handle image upload
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/profile_images'), $filename);
            $imagePath = 'uploads/profile_images/' . $filename;
        }

        DB::table('user_infos')
            ->where('user_id', $userId)
            ->update([
                'full_name'  => $validated['full_name'],
                'email'      => $validated['email'],
                'phone'      => $validated['phone'],
                'address'    => $validated['address'],
                'experience' => $validated['experience'],
                'education'  => isset($validated['education'])
                    ? '{' . implode(',', array_map(fn($e) => '"' . $e . '"', $validated['education'])) . '}'
                    : '{}',
                'skills'     => isset($validated['skills'])
                    ? '{' . implode(',', array_map(fn($s) => '"' . $s . '"', $validated['skills'])) . '}'
                    : '{}',
                'interests'     => isset($validated['interests'])
                    ? '{' . implode(',', array_map(fn($s) => '"' . $s . '"', $validated['interests'])) . '}'
                    : '{}',
                'title'      => $validated['title'],
                'github'     => $validated['github'],
                'status'     => $validated['status'],
                'profile_image'     => $imagePath,
            ]);

        return redirect()->route('resume.show')->with('success', 'Profile updated successfully!');
    }
}
