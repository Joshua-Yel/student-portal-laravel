@extends('layouts.app')

@section('title', 'Loops')

@section('content')
    <h1>Student List</h1>
    <p class="subtitle">Demonstrates Blade loops by iterating through a list of students.</p>

    <p style="margin-bottom: 16px; color: #555; font-size: 14px;">
        Total Students: <strong>{{ count($students) }}</strong>
    </p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
        <thead>
            <tr style="background: #2d3748; color: #fff;">
                <th style="padding: 12px 16px; text-align: left; width: 60px;">#</th>
                <th style="padding: 12px 16px; text-align: left;">Student Name</th>
                <th style="padding: 12px 16px; text-align: left;">Course</th>
                <th style="padding: 12px 16px; text-align: left;">Year Level</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
                <tr style="border-bottom: 1px solid #e2e8f0; background: {{ $index % 2 === 0 ? '#fff' : '#f7fafc' }};">
                    <td style="padding: 13px 16px; color: #888; font-weight: bold;">{{ $index + 1 }}</td>
                    <td style="padding: 13px 16px; font-weight: bold; color: #2d3748;">{{ $student['name'] }}</td>
                    <td style="padding: 13px 16px; color: #555;">{{ $student['course'] }}</td>
                    <td style="padding: 13px 16px; color: #555;">{{ $student['year'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection