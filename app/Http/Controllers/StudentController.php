<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;


class StudentController extends Controller
{
    // Show student profile
    public function profile()
    {
        return view('student.profile', ['student' => Auth::user()]);
    }

    // Show school info
    public function schoolInfo()
    {
        $school = Auth::user()->school ?? null; // assumes User has school() relationship
        return view('student.school', compact('school'));
    }

    // Chat per course/class
    public function chat($courseId)
    {
        $chat = \App\Models\Chat::where('course_id', $courseId)->firstOrFail();
        $messages = $chat->messages()->with('user')->get();
        return view('student.chat', compact('chat', 'messages'));
    }
} 