@extends('layouts.app')

@section('page-title', 'Courses')

@section('content')

{{-- ── PAGE HEADING ── --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#0f172a;letter-spacing:-0.02em;margin:0 0 3px 0;">Courses</h1>
        <p style="font-size:13px;color:#64748b;margin:0;">Manage all available courses in the system.</p>
    </div>
    <a href="{{ route('courses.create') }}"
       style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;background:#4f46e5;border:1px solid #4f46e5;border-radius:8px;font-size:13px;font-weight:600;color:#fff;text-decoration:none;font-family:'Inter',sans-serif;box-shadow:0 1px 3px rgba(79,70,229,0.25);transition:all 0.18s;"
       onmouseover="this.style.background='#4338ca';this.style.borderColor='#4338ca';"
       onmouseout="this.style.background='#4f46e5';this.style.borderColor='#4f46e5';">
        <i class="ti ti-book-plus" style="font-size:15px;"></i> Add Course
    </a>
</div>

{{-- ── FLASH ── --}}
@if(session('success'))
    <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:#ecfdf5;border:1px solid #6ee7b7;border-radius:8px;font-size:13.5px;font-weight:500;color:#065f46;margin-bottom:20px;font-family:'Inter',sans-serif;">
        <i class="ti ti-circle-check" style="font-size:18px;flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
@endif

{{-- ── PANEL ── --}}
<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">

    {{-- Panel header --}}
    <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
        <i class="ti ti-book" style="font-size:18px;color:#4f46e5;"></i>
        <span style="font-size:14px;font-weight:600;color:#0f172a;font-family:'Inter',sans-serif;">All Courses</span>
        <span style="font-size:11.5px;font-weight:600;background:#eef2ff;color:#4f46e5;padding:2px 9px;border-radius:100px;">
            {{ count($courses) }}
        </span>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-family:'Inter',sans-serif;font-size:13.5px;">
            <thead>
                <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">ID</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Course Name</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Code</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Credit Hours</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Status</th>
                    <th style="text-align:right;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 20px;white-space:nowrap;">Actions</th>
                </tr>
            </thead>
            <tbody>

            @forelse($courses as $course)
                <tr style="border-bottom:1px solid #f8fafc;transition:background 0.15s;"
                    onmouseover="this.style.background='#f8fafc'"
                    onmouseout="this.style.background='transparent'">

                    {{-- ID --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <span style="font-family:monospace;font-size:12px;font-weight:600;background:#f1f5f9;color:#475569;padding:3px 8px;border-radius:5px;">
                            #{{ str_pad($course->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>

                    {{-- Name --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:9px;">
                            <div style="width:34px;height:34px;border-radius:8px;background:#eef2ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="ti ti-book" style="font-size:15px;color:#4f46e5;"></i>
                            </div>
                            <div>
                                <p style="font-weight:600;font-size:13.5px;color:#1e293b;margin:0;line-height:1.3;">{{ $course->name }}</p>
                                <p style="font-size:11.5px;color:#94a3b8;margin:1px 0 0 0;">Course</p>
                            </div>
                        </div>
                    </td>

                    {{-- Code --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <span style="font-family:monospace;font-size:12.5px;font-weight:600;background:#f1f5f9;color:#475569;padding:3px 9px;border-radius:5px;">
                            {{ $course->code }}
                        </span>
                    </td>

                    {{-- Credit Hours --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <span style="font-size:13px;color:#475569;">
                            {{ $course->credit_hours ?? '—' }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        @if($course->status == 'active')
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#ecfdf5;color:#065f46;border:1px solid #6ee7b7;border-radius:100px;font-size:11.5px;font-weight:600;font-family:'Inter',sans-serif;">
                                <span style="width:6px;height:6px;border-radius:50%;background:#10b981;flex-shrink:0;display:inline-block;"></span>
                                Active
                            </span>
                        @else
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;border-radius:100px;font-size:11.5px;font-weight:600;font-family:'Inter',sans-serif;">
                                <span style="width:6px;height:6px;border-radius:50%;background:#ef4444;flex-shrink:0;display:inline-block;"></span>
                                Inactive
                            </span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td style="padding:13px 20px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">

                            <a href="{{ route('courses.show', $course->id) }}"
                               style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;border-radius:6px;font-size:12px;font-weight:500;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.15s;white-space:nowrap;"
                               onmouseover="this.style.background='#e0e7ff';"
                               onmouseout="this.style.background='#eef2ff';">
                                <i class="ti ti-eye" style="font-size:13px;"></i> View
                            </a>

                            <a href="{{ route('courses.edit', $course->id) }}"
                               style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:#fffbeb;color:#92400e;border:1px solid #fcd34d;border-radius:6px;font-size:12px;font-weight:500;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.15s;white-space:nowrap;"
                               onmouseover="this.style.background='#fef3c7';"
                               onmouseout="this.style.background='#fffbeb';">
                                <i class="ti ti-edit" style="font-size:13px;"></i> Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete {{ addslashes($course->name) }}? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:#fef2f2;color:#991b1b;border:1px solid #fca5a5;border-radius:6px;font-size:12px;font-weight:500;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.15s;white-space:nowrap;"
                                        onmouseover="this.style.background='#fee2e2';"
                                        onmouseout="this.style.background='#fef2f2';">
                                    <i class="ti ti-trash" style="font-size:13px;"></i> Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" style="padding:60px 20px;text-align:center;color:#94a3b8;font-family:'Inter',sans-serif;">
                        <i class="ti ti-book-off" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.4;"></i>
                        <p style="font-size:14px;font-weight:500;margin:0 0 4px 0;color:#64748b;">No courses found</p>
                        <p style="font-size:13px;margin:0;">Add your first course to get started.</p>
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if(method_exists($courses, 'links'))
        <div style="padding:14px 20px;border-top:1px solid #f1f5f9;background:#fafbfc;">
            {{ $courses->links() }}
        </div>
    @endif

</div>

@endsection