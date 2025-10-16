<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('welcome');
});

// Student routes
Route::middleware(['auth', 'role:student'])->prefix('student')->group(function () {
    Route::get('profile', [StudentController::class, 'profile'])->name('student.profile');
    Route::get('school', [StudentController::class, 'schoolInfo'])->name('student.school');
    Route::get('grades/old', [StudentController::class, 'oldGrades'])->name('student.grades.old');
    Route::get('courses/current', [StudentController::class, 'currentCourses'])->name('student.courses.current');
    Route::get('chat/{courseId}', [StudentController::class, 'chat'])->name('student.chat');
});

// Teacher routes
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->group(function () {
    Route::get('profile', [TeacherController::class, 'profile'])->name('teacher.profile');
    Route::get('school', [TeacherController::class, 'schoolInfo'])->name('teacher.school');
    Route::get('classes', [TeacherController::class, 'classes'])->name('teacher.classes');
    Route::get('class/{classId}/students', [TeacherController::class, 'classStudents'])->name('teacher.class.students');
    Route::get('chat/{courseId}', [TeacherController::class, 'chat'])->name('teacher.chat');
});

// Management routes
Route::middleware(['auth', 'role:management'])->prefix('management')->group(function () {
    Route::get('students', [ManagementController::class, 'students'])->name('management.students');
    Route::get('teachers', [ManagementController::class, 'teachers'])->name('management.teachers');
    Route::get('classes', [ManagementController::class, 'classes'])->name('management.classes');
    Route::post('class/student', [ManagementController::class, 'addRemoveStudentInClass'])->name('management.class.student');
    Route::post('class/teacher', [ManagementController::class, 'assignTeacherToClassCourse'])->name('management.class.teacher');
    Route::get('schools', [ManagementController::class, 'schools'])->name('management.schools');
    Route::get('administrations', [ManagementController::class, 'administrations'])->name('management.administrations');
    Route::get('directorates', [ManagementController::class, 'directorates'])->name('management.directorates');
});

// Chat routes
Route::middleware(['auth'])->group(function () {
    Route::get('chat/{chatId}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('chat/{chatId}/send', [ChatController::class, 'send'])->name('chat.send');
});
