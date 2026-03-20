@extends('layouts.app')

@section('title', 'Conditionals')

@section('content')
    <h1>Conditionals Example</h1>
    <p class="subtitle">Demonstrates Blade conditional statements based on a student score.</p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 30px;">
        <tbody>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; width: 200px; background: #f7fafc;">Student Name</td>
                <td style="padding: 14px 16px;">{{ $student }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Subject</td>
                <td style="padding: 14px 16px;">{{ $subject }}</td>
            </tr>
            <tr style="border-bottom: 1px solid #e2e8f0;">
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Score</td>
                <td style="padding: 14px 16px; font-size: 22px; font-weight: bold; color: #2d3748;">{{ $score }} / 100</td>
            </tr>
            <tr>
                <td style="padding: 14px 16px; font-weight: bold; color: #555; background: #f7fafc;">Result</td>
                <td style="padding: 14px 16px;">
                    @if($score >= 90)
                        <span style="background: #bee3f8; color: #2b6cb0; padding: 6px 18px; border-radius: 20px; font-size: 15px; font-weight: bold;">
                            Excellent
                        </span>
                    @elseif($score >= 75)
                        <span style="background: #c6f6d5; color: #276749; padding: 6px 18px; border-radius: 20px; font-size: 15px; font-weight: bold;">
                            Passed
                        </span>
                    @else
                        <span style="background: #fed7d7; color: #9b2335; padding: 6px 18px; border-radius: 20px; font-size: 15px; font-weight: bold;">
                            Failed
                        </span>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <div style="background: #f7fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px;">
        <p style="font-weight: bold; color: #555; margin-bottom: 10px;">Grading Scale</p>
        <p style="margin-bottom: 6px; font-size: 14px;">90 - 100 &nbsp; <span style="color: #2b6cb0; font-weight: bold;">Excellent</span></p>
        <p style="margin-bottom: 6px; font-size: 14px;">75 - 89 &nbsp;&nbsp; <span style="color: #276749; font-weight: bold;">Passed</span></p>
        <p style="font-size: 14px;">Below 75 &nbsp; <span style="color: #9b2335; font-weight: bold;">Failed</span></p>
    </div>
@endsection