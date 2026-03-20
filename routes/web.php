<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $student = [
        'name' => 'Joshua Yel',
        'id' => '2024-00123',
        'course' => 'Bachelor of Science in Information Technology',
        'year' => '4th Year',
        'email' => 'joshua.yel@school.edu.ph',
        'status' => 'Enrolled',
    ];
    return view('display', compact('student'));
});

Route::get('/conditionals', function () {
    $score = 85;
    $subject = 'Web Development';
    $student = 'Joshua Yel';
    return view('conditionals', compact('score', 'subject', 'student'));
});

Route::get('/loops', function () {
    $students = [
        ['name' => 'Alice Reyes', 'course' => 'BSIT', 'year' => '1st Year'],
        ['name' => 'Ben Santos', 'course' => 'BSCS', 'year' => '2nd Year'],
        ['name' => 'Clara Mendoza', 'course' => 'BSIT', 'year' => '3rd Year'],
        ['name' => 'Diego Cruz', 'course' => 'BSIS', 'year' => '1st Year'],
        ['name' => 'Eva Lim', 'course' => 'BSCS', 'year' => '4th Year'],
        ['name' => 'Franco Dela Cruz', 'course' => 'BSIT', 'year' => '2nd Year'],
        ['name' => 'Grace Tan', 'course' => 'BSIS', 'year' => '3rd Year'],
    ];
    return view('loops', compact('students'));
});