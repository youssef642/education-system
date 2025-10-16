<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementController extends Controller
{
    // School management CRUD
    public function students()
    {
        $students = \App\Models\User::role('student')->get();
        return view('management.students', compact('students'));
    }
    public function teachers()
    {
        $teachers = \App\Models\User::role('teacher')->get();
        return view('management.teachers', compact('teachers'));
    }
    public function classes()
    {
        $classes = \App\Models\Classroom::all();
        return view('management.classes', compact('classes'));
    }
    public function addRemoveStudentInClass(\Illuminate\Http\Request $request)
    {
        $class = \App\Models\Classroom::findOrFail($request->classroom_id);
        if ($request->action === 'add') {
            $class->students()->attach($request->student_id);
        } else {
            $class->students()->detach($request->student_id);
        }
        return back();
    }
    public function assignTeacherToClassCourse(\Illuminate\Http\Request $request)
    {
        $course = \App\Models\Course::findOrFail($request->course_id);
        $course->teachers()->attach($request->teacher_id);
        return back();
    }
    // Admin management CRUD
    public function schools()
    {
        $schools = \App\Models\School::all();
        return view('management.schools', compact('schools'));
    }
    // Directorate management CRUD
    public function administrations()
    {
        $administrations = \App\Models\Administration::all();
        return view('management.administrations', compact('administrations'));
    }
    // Ministry management CRUD
    public function directorates()
    {
        $directorates = \App\Models\Directorate::all();
        return view('management.directorates', compact('directorates'));
    }
} 