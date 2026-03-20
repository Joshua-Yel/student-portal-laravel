@extends('layouts.app')

@section('title', 'Displaying Data')

@section('content')
    <h1>Displaying Data</h1>
    <p class="subtitle">Student information retrieved from the route and displayed using Blade.</p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tbody>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; width: 200px; background: #f7fafc;">Student Name</td>
                <td style="padding: 14px 16px;">{{ $student['name'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Student ID</td>
                <td style="padding: 14px 16px;">{{ $student['id'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Course</td>
                <td style="padding: 14px 16px;">{{ $student['course'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Year Level</td>
                <td style="padding: 14px 16px;">{{ $student['year'] }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Email</td>
                <td style="padding: 14px 16px;">{{ $student['email'] }}</td>
            </tr>
            <tr>
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Status</td>
                <td style="padding: 14px 16px;">
                    <span style="background: #c6f6d5; color: #276749; padding: 4px 12px; border-radius: 20px; font-size: 13px; font-weight: bold;">
                        {{ $student['status'] }}
                    </span>
                </td>
            </tr>
        </tbody>
    </table>
@endsection