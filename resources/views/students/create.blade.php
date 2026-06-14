@extends('layouts.app')

@section('page-title', 'Create Student')

@section('content')

{{-- Page heading --}}
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
    <div>
        <h1 style="font-size:20px;font-weight:700;color:#0f172a;letter-spacing:-0.02em;margin:0 0 3px 0;">
            Create Student
        </h1>
        <p style="font-size:13px;color:#64748b;margin:0;">
            Fill in the details below to register a new student.
        </p>
    </div>
    <a href="{{ route('students.index') }}"
       style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;font-weight:500;color:#475569;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.18s;"
       onmouseover="this.style.background='#f8fafc';this.style.borderColor='#cbd5e1';"
       onmouseout="this.style.background='#fff';this.style.borderColor='#e2e8f0';">
        <i class="ti ti-arrow-left" style="font-size:15px;"></i> Back to Students
    </a>
</div>

<form method="POST" action="{{ route('student-user.store') }}" enctype="multipart/form-data">
@csrf

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">

    {{-- ── LEFT: User Info ── --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <div style="width:30px;height:30px;background:#eef2ff;border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="ti ti-user" style="font-size:15px;color:#4f46e5;"></i>
            </div>
            <div>
                <div style="font-size:13.5px;font-weight:600;color:#0f172a;">User Account</div>
                <div style="font-size:11.5px;color:#94a3b8;">Login credentials</div>
            </div>
        </div>
        <div style="padding:20px;display:flex;flex-direction:column;gap:14px;">

            {{-- Name --}}
            <div>
                <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                    Full Name <span style="color:#ef4444;">*</span>
                </label>
                <div style="position:relative;">
                    <i class="ti ti-user" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           placeholder="e.g. John Doe"
                           style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;transition:border-color 0.18s,box-shadow 0.18s;"
                           onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                </div>
                @error('name')
                    <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                    Email Address <span style="color:#ef4444;">*</span>
                </label>
                <div style="position:relative;">
                    <i class="ti ti-mail" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="e.g. john@example.com"
                           style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;transition:border-color 0.18s,box-shadow 0.18s;"
                           onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                </div>
                @error('email')
                    <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div>
                <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                    Password <span style="color:#ef4444;">*</span>
                </label>
                <div style="position:relative;">
                    <i class="ti ti-lock" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                    <input type="password"
                           name="password"
                           id="passwordField"
                           placeholder="Min. 8 characters"
                           style="width:100%;padding:9px 38px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;transition:border-color 0.18s,box-shadow 0.18s;"
                           onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                    <button type="button"
                            onclick="togglePassword()"
                            style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;font-size:16px;padding:0;line-height:1;">
                        <i class="ti ti-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    {{-- ── RIGHT: Student Info ── --}}
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 1px 3px rgba(0,0,0,0.06);overflow:hidden;">
        <div style="padding:16px 20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:8px;">
            <div style="width:30px;height:30px;background:#ecfdf5;border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="ti ti-school" style="font-size:15px;color:#10b981;"></i>
            </div>
            <div>
                <div style="font-size:13.5px;font-weight:600;color:#0f172a;">Student Details</div>
                <div style="font-size:11.5px;color:#94a3b8;">Academic information</div>
            </div>
        </div>
        <div style="padding:20px;display:flex;flex-direction:column;gap:14px;">

            {{-- Roll Number --}}
            <div>
                <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                    Roll Number <span style="color:#ef4444;">*</span>
                </label>
                <div style="position:relative;">
                    <i class="ti ti-id-badge" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                    <input type="text"
                           name="roll_number"
                           value="{{ old('roll_number') }}"
                           placeholder="e.g. STU-2024-001"
                           style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;transition:border-color 0.18s,box-shadow 0.18s;"
                           onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                </div>
                @error('roll_number')
                    <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Phone --}}
            <div>
                <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                    Phone Number
                </label>
                <div style="position:relative;">
                    <i class="ti ti-phone" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           placeholder="e.g. +92 300 1234567"
                           style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;transition:border-color 0.18s,box-shadow 0.18s;"
                           onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                           onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                </div>
                @error('phone')
                    <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

            {{-- Gender + Status side by side --}}
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">

                <div>
                    <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                        Gender <span style="color:#ef4444;">*</span>
                    </label>
                    <div style="position:relative;">
                        <i class="ti ti-gender-bigender" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                        <select name="gender"
                                style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;appearance:none;transition:border-color 0.18s,box-shadow 0.18s;cursor:pointer;"
                                onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                            <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ old('gender') == 'other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    @error('gender')
                        <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                        Status <span style="color:#ef4444;">*</span>
                    </label>
                    <div style="position:relative;">
                        <i class="ti ti-toggle-right" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:15px;color:#94a3b8;pointer-events:none;"></i>
                        <select name="status"
                                style="width:100%;padding:9px 12px 9px 34px;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-family:'Inter',sans-serif;color:#0f172a;outline:none;background:#fff;appearance:none;transition:border-color 0.18s,box-shadow 0.18s;cursor:pointer;"
                                onfocus="this.style.borderColor='#4f46e5';this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none';">
                            <option value="active"   {{ old('status') == 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    @error('status')
                        <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Profile Image --}}
            <div>
                <label style="display:block;font-size:12.5px;font-weight:600;color:#374151;margin-bottom:5px;">
                    Profile Photo
                </label>
                <div id="dropzone"
                     onclick="document.getElementById('profileImage').click()"
                     style="border:2px dashed #e2e8f0;border-radius:10px;padding:20px;text-align:center;cursor:pointer;transition:all 0.18s;background:#fafafa;"
                     onmouseover="this.style.borderColor='#4f46e5';this.style.background='#eef2ff';"
                     onmouseout="this.style.borderColor='#e2e8f0';this.style.background='#fafafa';">
                    <img id="imagePreview"
                         src=""
                         style="display:none;width:72px;height:72px;border-radius:50%;object-fit:cover;margin:0 auto 10px;border:3px solid #e2e8f0;">
                    <div id="dropzoneIcon">
                        <i class="ti ti-cloud-upload" style="font-size:28px;color:#94a3b8;display:block;margin-bottom:6px;"></i>
                        <p style="font-size:13px;color:#64748b;margin:0 0 2px 0;font-family:'Inter',sans-serif;">
                            Click to upload photo
                        </p>
                        <p style="font-size:11.5px;color:#94a3b8;margin:0;font-family:'Inter',sans-serif;">
                            PNG, JPG up to 2MB
                        </p>
                    </div>
                    <input type="file"
                           name="profile_image"
                           id="profileImage"
                           accept="image/*"
                           style="display:none;"
                           onchange="previewImage(this)">
                </div>
                @error('profile_image')
                    <p style="font-size:11.5px;color:#ef4444;margin:4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>

{{-- ── FORM ACTIONS ── --}}
<div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;margin-top:20px;">
    <a href="{{ route('students.index') }}"
       style="display:inline-flex;align-items:center;gap:6px;padding:9px 20px;background:#fff;border:1px solid #e2e8f0;border-radius:8px;font-size:13.5px;font-weight:500;color:#475569;text-decoration:none;font-family:'Inter',sans-serif;transition:all 0.18s;"
       onmouseover="this.style.background='#f8fafc';"
       onmouseout="this.style.background='#fff';">
        <i class="ti ti-x" style="font-size:15px;"></i> Cancel
    </a>
    <button type="submit"
            style="display:inline-flex;align-items:center;gap:6px;padding:9px 24px;background:#4f46e5;border:none;border-radius:8px;font-size:13.5px;font-weight:600;color:#fff;cursor:pointer;font-family:'Inter',sans-serif;transition:all 0.2s;box-shadow:0 1px 3px rgba(79,70,229,0.3);"
            onmouseover="this.style.background='#4338ca';this.style.boxShadow='0 4px 12px rgba(79,70,229,0.35)';"
            onmouseout="this.style.background='#4f46e5';this.style.boxShadow='0 1px 3px rgba(79,70,229,0.3)';">
        <i class="ti ti-user-plus" style="font-size:16px;"></i> Create Student
    </button>
</div>

</form>

@push('scripts')
<script>
    function togglePassword() {
        const field = document.getElementById('passwordField');
        const icon  = document.getElementById('eyeIcon');
        if (field.type === 'password') {
            field.type = 'text';
            icon.className = 'ti ti-eye-off';
        } else {
            field.type = 'password';
            icon.className = 'ti ti-eye';
        }
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                const icon    = document.getElementById('dropzoneIcon');
                preview.src          = e.target.result;
                preview.style.display = 'block';
                icon.style.display    = 'none';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush

@endsection