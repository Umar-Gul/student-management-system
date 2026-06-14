@extends('layouts.app')

@section('page-title', 'Students')

@section('content')

{{-- ── PAGE HEADING ── --}}
<div style="display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#0f172a;letter-spacing:-0.02em;margin:0 0 3px 0;">
            Students
        </h1>
        <p style="font-size:13px;color:#64748b;margin:0;">
            Manage all registered students in the system.
        </p>
    </div>
    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">

        <a href="{{ route('students.import.form') }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-weight:500;color:#475569;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.18s;"
           onmouseover="this.style.background='#f8fafc';this.style.borderColor='#cbd5e1';"
           onmouseout="this.style.background='#fff';this.style.borderColor='#e2e8f0';">
            <i class="ti ti-file-import" style="font-size:15px;color:#10b981;"></i> Import Excel
        </a>

        <a href="{{ route('students.export') }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-weight:500;color:#475569;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.18s;"
           onmouseover="this.style.background='#f8fafc';this.style.borderColor='#cbd5e1';"
           onmouseout="this.style.background='#fff';this.style.borderColor='#e2e8f0';">
            <i class="ti ti-file-export" style="font-size:15px;color:#f59e0b;"></i> Export Excel
        </a>

        <a href="{{ route('students.create') }}"
           style="display:inline-flex;align-items:center;gap:6px;padding:8px 18px;background:#4f46e5;border:1px solid #4f46e5;border-radius:8px;font-size:13px;font-weight:600;color:#fff;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.18s;box-shadow:0 1px 3px rgba(79,70,229,0.25);"
           onmouseover="this.style.background='#4338ca';this.style.borderColor='#4338ca';"
           onmouseout="this.style.background='#4f46e5';this.style.borderColor='#4f46e5';">
            <i class="ti ti-user-plus" style="font-size:15px;"></i> Add Student
        </a>

    </div>
</div>

{{-- ── FLASH MESSAGE ── --}}
@if(session('success'))
    <div style="display:flex;align-items:center;gap:10px;padding:12px 16px;background:#ecfdf5;border:1px solid #6ee7b7;border-radius:8px;font-size:13.5px;font-weight:500;color:#065f46;margin-bottom:20px;font-family:'Inter',sans-serif;">
        <i class="ti ti-circle-check" style="font-size:18px;flex-shrink:0;"></i>
        {{ session('success') }}
    </div>
@endif

{{-- ── MAIN PANEL ── --}}
<div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">

    {{-- Panel header --}}
    <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div style="display:flex;align-items:center;gap:8px;">
            <i class="ti ti-users" style="font-size:18px;color:#4f46e5;"></i>
            <span style="font-size:14px;font-weight:600;color:#0f172a;font-family:'Inter',sans-serif;">All Students</span>
            <span style="font-size:11.5px;font-weight:600;background:#eef2ff;color:#4f46e5;padding:2px 9px;border-radius:100px;">
                {{ count($students) }}
            </span>
        </div>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;font-family:'Inter',sans-serif;font-size:13.5px;">
            <thead>
                <tr style="background:#f8fafc;border-bottom:1px solid #e2e8f0;">
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Student</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">ID</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Email</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Roll No</th>
                    <th style="text-align:left;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 16px;white-space:nowrap;">Phone</th>
                    <th style="text-align:right;font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.07em;padding:11px 20px;white-space:nowrap;">Actions</th>
                </tr>
            </thead>
            <tbody>

            @forelse($students as $student)
                <tr style="border-bottom:1px solid #f8fafc;transition:background 0.15s;"
                    onmouseover="this.style.background='#f8fafc'"
                    onmouseout="this.style.background='transparent'">

                    {{-- Student avatar + name --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:10px;">
                            @if($student->user->profile_image)
                                <img src="{{ asset('storage/' . $student->user->profile_image) }}"
                                     width="38" height="38"
                                     style="width:38px;height:38px;border-radius:50%;object-fit:cover;flex-shrink:0;border:2px solid #e2e8f0;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->user->name) }}&size=76&background=eef2ff&color=4f46e5&bold=true"
                                     width="38" height="38"
                                     style="width:38px;height:38px;border-radius:50%;flex-shrink:0;border:2px solid #e2e8f0;">
                            @endif
                            <div>
                                <p style="font-weight:600;font-size:13.5px;color:#1e293b;margin:0;line-height:1.3;">{{ $student->user->name }}</p>
                                <p style="font-size:11.5px;color:#94a3b8;margin:1px 0 0 0;">Student</p>
                            </div>
                        </div>
                    </td>

                    {{-- ID --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <span style="font-family:monospace;font-size:12px;font-weight:600;background:#f1f5f9;color:#475569;padding:3px 8px;border-radius:5px;">
                            #{{ str_pad($student->id, 4, '0', STR_PAD_LEFT) }}
                        </span>
                    </td>

                    {{-- Email --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:5px;">
                            <i class="ti ti-mail" style="font-size:13px;color:#94a3b8;flex-shrink:0;"></i>
                            <span style="font-size:13px;color:#475569;">{{ $student->user->email }}</span>
                        </div>
                    </td>

                    {{-- Roll No --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <span style="font-family:monospace;font-size:12.5px;font-weight:600;background:#f1f5f9;color:#475569;padding:3px 9px;border-radius:5px;">
                            {{ $student->roll_number }}
                        </span>
                    </td>

                    {{-- Phone --}}
                    <td style="padding:13px 16px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;gap:5px;font-size:13px;color:#475569;">
                            <i class="ti ti-phone" style="font-size:13px;color:#94a3b8;flex-shrink:0;"></i>
                            {{ $student->phone ?? '—' }}
                        </div>
                    </td>

                    {{-- Actions --}}
                    <td style="padding:13px 20px;vertical-align:middle;">
                        <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;">

                            <a href="{{ route('students.show', $student->id) }}"
                               style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:#eef2ff;color:#4338ca;border:1px solid #c7d2fe;border-radius:6px;font-size:12px;font-weight:500;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.15s;white-space:nowrap;"
                               onmouseover="this.style.background='#e0e7ff';"
                               onmouseout="this.style.background='#eef2ff';">
                                <i class="ti ti-eye" style="font-size:13px;"></i> View
                            </a>

                            <a href="{{ route('students.edit', $student->id) }}"
                               style="display:inline-flex;align-items:center;gap:4px;padding:5px 11px;background:#fffbeb;color:#92400e;border:1px solid #fcd34d;border-radius:6px;font-size:12px;font-weight:500;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.15s;white-space:nowrap;"
                               onmouseover="this.style.background='#fef3c7';"
                               onmouseout="this.style.background='#fffbeb';">
                                <i class="ti ti-edit" style="font-size:13px;"></i> Edit
                            </a>

                            <form action="{{ route('students.destroy', $student->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Delete {{ addslashes($student->user->name) }}? This cannot be undone.');">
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
                        <i class="ti ti-users-minus" style="font-size:48px;display:block;margin-bottom:12px;opacity:0.4;"></i>
                        <p style="font-size:14px;font-weight:500;margin:0 0 4px 0;color:#64748b;">No students found</p>
                        <p style="font-size:13px;margin:0;">Add your first student to get started.</p>
                    </td>
                </tr>
            @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination — only renders if controller uses paginate() --}}
    @if(method_exists($students, 'links'))
        <div style="padding:14px 20px;border-top:1px solid #f1f5f9;background:#fafbfc;">
            {{ $students->links() }}
        </div>
    @endif

</div>

@endsection