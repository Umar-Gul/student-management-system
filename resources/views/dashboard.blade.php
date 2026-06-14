@extends('layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<style>
/* Reset Bootstrap interference on our dashboard elements */
.dash-card { all: unset; display: flex; }
.dash-table td, .dash-table th { border: none !important; }
</style>

{{-- ── PAGE HEADING ── --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:16px;margin-bottom:28px;padding-top:8px;">
    <div>
        <h1 style="font-size:22px;font-weight:700;color:#0f172a;letter-spacing:-0.02em;margin:0 0 4px 0;line-height:1.2;">
            LMS Dashboard
        </h1>
        <p style="font-size:13.5px;color:#64748b;margin:0;font-family:'Inter',sans-serif;">
            Welcome back — here's what's happening in your institution today.
        </p>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">

        @if(Route::has('students.create'))
        <a href="{{ route('students.create') }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:#4f46e5;color:#fff;font-size:13.5px;font-weight:600;border-radius:8px;text-decoration:none;border:none;font-family:'Inter',sans-serif;transition:background 0.2s;box-shadow:0 1px 3px rgba(79,70,229,0.3);"
           onmouseover="this.style.background='#4338ca'" onmouseout="this.style.background='#4f46e5'">
            <i class="ti ti-user-plus"></i> Add Student
        </a>
        @endif

        @if(Route::has('courses.create'))
        <a href="{{ route('courses.create') }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:#fff;color:#475569;font-size:13.5px;font-weight:500;border-radius:8px;text-decoration:none;border:1px solid #e2e8f0;font-family:'Inter',sans-serif;"
           onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
            <i class="ti ti-book-plus"></i> New Course
        </a>
        @endif

        @if(Route::has('enrollments.create'))
        <a href="{{ route('enrollments.create') }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:#fff;color:#475569;font-size:13.5px;font-weight:500;border-radius:8px;text-decoration:none;border:1px solid #e2e8f0;font-family:'Inter',sans-serif;"
           onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='#fff'">
            <i class="ti ti-clipboard-plus"></i> Enroll
        </a>
        @endif

    </div>
</div>

{{-- ── STAT CARDS ── --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:16px;margin-bottom:24px;">

    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);padding:20px;display:flex;align-items:flex-start;gap:14px;">
        <div style="width:44px;height:44px;border-radius:10px;background:#eef2ff;color:#4f46e5;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
            <i class="ti ti-users"></i>
        </div>
        <div>
            <p style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin:0 0 6px 0;font-family:'Inter',sans-serif;">Total Students</p>
            <p style="font-size:28px;font-weight:700;color:#0f172a;line-height:1;margin:0;letter-spacing:-0.03em;font-family:'Inter',sans-serif;">{{ $totalStudents }}</p>
            <p style="font-size:11.5px;color:#94a3b8;margin:5px 0 0 0;font-family:'Inter',sans-serif;">Registered learners</p>
        </div>
    </div>

    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);padding:20px;display:flex;align-items:flex-start;gap:14px;">
        <div style="width:44px;height:44px;border-radius:10px;background:#ecfdf5;color:#10b981;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
            <i class="ti ti-book"></i>
        </div>
        <div>
            <p style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin:0 0 6px 0;font-family:'Inter',sans-serif;">Total Courses</p>
            <p style="font-size:28px;font-weight:700;color:#0f172a;line-height:1;margin:0;letter-spacing:-0.03em;font-family:'Inter',sans-serif;">{{ $totalCourses }}</p>
            <p style="font-size:11.5px;color:#94a3b8;margin:5px 0 0 0;font-family:'Inter',sans-serif;">Available subjects</p>
        </div>
    </div>

    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);padding:20px;display:flex;align-items:flex-start;gap:14px;">
        <div style="width:44px;height:44px;border-radius:10px;background:#fffbeb;color:#f59e0b;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
            <i class="ti ti-clipboard-list"></i>
        </div>
        <div>
            <p style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin:0 0 6px 0;font-family:'Inter',sans-serif;">Enrollments</p>
            <p style="font-size:28px;font-weight:700;color:#0f172a;line-height:1;margin:0;letter-spacing:-0.03em;font-family:'Inter',sans-serif;">{{ $totalEnrollments }}</p>
            <p style="font-size:11.5px;color:#94a3b8;margin:5px 0 0 0;font-family:'Inter',sans-serif;">Total registrations</p>
        </div>
    </div>

    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);padding:20px;display:flex;align-items:flex-start;gap:14px;">
        <div style="width:44px;height:44px;border-radius:10px;background:#f0fdf4;color:#16a34a;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">
            <i class="ti ti-circle-check"></i>
        </div>
        <div>
            <p style="font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.08em;margin:0 0 6px 0;font-family:'Inter',sans-serif;">Active Courses</p>
            <p style="font-size:28px;font-weight:700;color:#0f172a;line-height:1;margin:0;letter-spacing:-0.03em;font-family:'Inter',sans-serif;">{{ $activeCourses }}</p>
            <p style="font-size:11.5px;color:#94a3b8;margin:5px 0 0 0;font-family:'Inter',sans-serif;">Currently running</p>
        </div>
    </div>

</div>

{{-- ── TWO-COLUMN ROW ── --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">

    {{-- Latest Students --}}
    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f1f5f9;">
            <div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#1e293b;font-family:'Inter',sans-serif;">
                <i class="ti ti-users" style="color:#4f46e5;font-size:18px;"></i>
                Latest Students
            </div>
            @if(Route::has('students.index'))
            <a href="{{ route('students.index') }}"
               style="display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:500;color:#64748b;border:1px solid #e2e8f0;background:#f8fafc;padding:5px 12px;border-radius:7px;text-decoration:none;font-family:'Inter',sans-serif;"
               onmouseover="this.style.color='#4f46e5';this.style.borderColor='#a5b4fc';this.style.background='#eef2ff';"
               onmouseout="this.style.color='#64748b';this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';">
                View all <i class="ti ti-arrow-right" style="font-size:12px;"></i>
            </a>
            @endif
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-family:'Inter',sans-serif;">
                <thead>
                    <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                        <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Student</th>
                        <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Roll No</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($latestStudents as $student)
                    <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                        <td style="padding:13px 20px;vertical-align:middle;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                @if($student->user->profile_image)
                                    <img src="{{ asset('storage/' . $student->user->profile_image) }}"
                                         width="34" height="34"
                                         style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #e2e8f0;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($student->user->name) }}&size=68&background=eef2ff&color=4f46e5&bold=true"
                                         width="34" height="34"
                                         style="width:36px;height:36px;border-radius:50%;flex-shrink:0;border:2px solid #e2e8f0;">
                                @endif
                                <div>
                                    <p style="font-weight:600;font-size:13.5px;color:#1e293b;margin:0;line-height:1.3;">{{ $student->user->name }}</p>
                                    <p style="font-size:11.5px;color:#94a3b8;margin:2px 0 0 0;">Student</p>
                                </div>
                            </div>
                        </td>
                        <td style="padding:13px 20px;vertical-align:middle;">
                            <span style="font-family:monospace;font-size:12px;font-weight:600;background:#f1f5f9;color:#475569;padding:3px 10px;border-radius:6px;">
                                {{ $student->roll_number }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="padding:48px 20px;text-align:center;color:#94a3b8;">
                            <i class="ti ti-users-minus" style="font-size:40px;display:block;margin-bottom:10px;opacity:0.4;"></i>
                            <p style="margin:0;font-size:13.5px;font-family:'Inter',sans-serif;">No students found</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Recent Enrollments --}}
    <div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f1f5f9;">
            <div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#1e293b;font-family:'Inter',sans-serif;">
                <i class="ti ti-clipboard-list" style="color:#4f46e5;font-size:18px;"></i>
                Recent Enrollments
            </div>
            @if(Route::has('enrollments.index'))
            <a href="{{ route('enrollments.index') }}"
               style="display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:500;color:#64748b;border:1px solid #e2e8f0;background:#f8fafc;padding:5px 12px;border-radius:7px;text-decoration:none;font-family:'Inter',sans-serif;"
               onmouseover="this.style.color='#4f46e5';this.style.borderColor='#a5b4fc';this.style.background='#eef2ff';"
               onmouseout="this.style.color='#64748b';this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';">
                View all <i class="ti ti-arrow-right" style="font-size:12px;"></i>
            </a>
            @endif
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-family:'Inter',sans-serif;">
                <thead>
                    <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                        <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Student</th>
                        <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Course</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($latestEnrollments as $enrollment)
                    <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                        <td style="padding:13px 20px;vertical-align:middle;">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <i class="ti ti-user-circle" style="font-size:20px;color:#cbd5e1;"></i>
                                <span style="font-weight:500;font-size:13.5px;color:#334155;">{{ $enrollment->student->user->name }}</span>
                            </div>
                        </td>
                        <td style="padding:13px 20px;vertical-align:middle;">
                            <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:9999px;font-size:11.5px;font-weight:600;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;">
                                <span style="width:6px;height:6px;border-radius:50%;background:#4f46e5;display:inline-block;flex-shrink:0;"></span>
                                {{ $enrollment->course->name }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" style="padding:48px 20px;text-align:center;color:#94a3b8;">
                            <i class="ti ti-clipboard-off" style="font-size:40px;display:block;margin-bottom:10px;opacity:0.4;"></i>
                            <p style="margin:0;font-size:13.5px;font-family:'Inter',sans-serif;">No enrollments found</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ── COURSE STATISTICS ── --}}
<div style="background:#fff;border-radius:12px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;margin-bottom:24px;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f1f5f9;">
        <div style="display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#1e293b;font-family:'Inter',sans-serif;">
            <i class="ti ti-chart-bar" style="color:#4f46e5;font-size:18px;"></i>
            Course Statistics
        </div>
        @if(Route::has('courses.index'))
        <a href="{{ route('courses.index') }}"
           style="display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:500;color:#64748b;border:1px solid #e2e8f0;background:#f8fafc;padding:5px 12px;border-radius:7px;text-decoration:none;font-family:'Inter',sans-serif;"
           onmouseover="this.style.color='#4f46e5';this.style.borderColor='#a5b4fc';this.style.background='#eef2ff';"
           onmouseout="this.style.color='#64748b';this.style.borderColor='#e2e8f0';this.style.background='#f8fafc';">
            Manage courses <i class="ti ti-arrow-right" style="font-size:12px;"></i>
        </a>
        @endif
    </div>
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-family:'Inter',sans-serif;">
            <thead>
                <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Course</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Code</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;">Enrolled</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:10px 20px;min-width:160px;">Fill Rate</th>
                </tr>
            </thead>
            <tbody>
            @forelse($courseStats as $course)
                @php
                    $pct      = $totalStudents > 0 ? min(100, round(($course->students_count / $totalStudents) * 100)) : 0;
                    $barColor = $pct > 60 ? '#10b981' : ($pct > 30 ? '#f59e0b' : '#4f46e5');
                    $badgeBg  = $course->students_count > 0 ? '#ecfdf5' : '#fffbeb';
                    $badgeTxt = $course->students_count > 0 ? '#065f46' : '#78350f';
                    $badgeBdr = $course->students_count > 0 ? '#6ee7b7' : '#fcd34d';
                    $dotClr   = $course->students_count > 0 ? '#10b981' : '#f59e0b';
                @endphp
                <tr style="border-bottom:1px solid #f8fafc;" onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background='transparent'">
                    <td style="padding:14px 20px;vertical-align:middle;">
                        <p style="font-weight:600;font-size:13.5px;color:#1e293b;margin:0;">{{ $course->name }}</p>
                    </td>
                    <td style="padding:14px 20px;vertical-align:middle;">
                        <span style="font-family:monospace;font-size:12px;font-weight:600;background:#f1f5f9;color:#475569;padding:3px 10px;border-radius:6px;">
                            {{ $course->code }}
                        </span>
                    </td>
                    <td style="padding:14px 20px;vertical-align:middle;">
                        <span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:9999px;font-size:11.5px;font-weight:600;background:{{ $badgeBg }};color:{{ $badgeTxt }};border:1px solid {{ $badgeBdr }};">
                            <span style="width:6px;height:6px;border-radius:50%;background:{{ $dotClr }};display:inline-block;flex-shrink:0;"></span>
                            {{ $course->students_count }} student{{ $course->students_count != 1 ? 's' : '' }}
                        </span>
                    </td>
                    <td style="padding:14px 20px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="flex:1;height:6px;background:#f1f5f9;border-radius:9999px;overflow:hidden;">
                                <div style="height:100%;width:{{ $pct }}%;background:{{ $barColor }};border-radius:9999px;transition:width 0.5s ease;"></div>
                            </div>
                            <span style="font-size:12px;font-weight:600;color:#64748b;min-width:34px;text-align:right;font-family:'Inter',sans-serif;">{{ $pct }}%</span>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="padding:48px 20px;text-align:center;color:#94a3b8;">
                        <i class="ti ti-book-off" style="font-size:40px;display:block;margin-bottom:10px;opacity:0.4;"></i>
                        <p style="margin:0;font-size:13.5px;font-family:'Inter',sans-serif;">No courses found</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection