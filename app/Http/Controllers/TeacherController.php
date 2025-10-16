<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    // Show teacher profile
    public function profile()
    {
        return view('teacher.profile', ['teacher' => Auth::user()]);
    }

    // Show school info
    public function schoolInfo()
    {
        $school = Auth::user()->school ?? null; // assumes User has school() relationship
        return view('teacher.school', compact('school'));
    }

    // List all classes
    public function classes()
    {
        $classes = Auth::user()->classes ?? collect(); // assumes User has classes() relationship
        return view('teacher.classes', compact('classes'));
    }

    // Show students in class and set grades
    public function classStudents($classId)
    {
        $class = \App\Models\Classroom::findOrFail($classId);
        $students = $class->students;
        return view('teacher.class_students', compact('class', 'students'));
    }

    // Chat per course/class
    public function chat($courseId)
    {
        $chat = \App\Models\Chat::where('course_id', $courseId)->firstOrFail();
        $messages = $chat->messages()->with('user')->get();
        return view('teacher.chat', compact('chat', 'messages'));
    }
} 