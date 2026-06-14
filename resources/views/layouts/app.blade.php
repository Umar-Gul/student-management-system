<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SMS') — Student Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 99px; }
        .sidebar-slide { transition: transform 0.28s cubic-bezier(.4,0,.2,1); }
        .sb-link.active {
            background: rgba(79,70,229,0.22) !important;
            color: #a5b4fc !important;
            border-color: rgba(79,70,229,0.3) !important;
        }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900 flex min-h-screen">

{{-- Mobile backdrop --}}
<div id="sbBackdrop"
     onclick="toggleSidebar()"
     class="fixed inset-0 bg-black/40 z-[199] hidden"></div>

{{-- ══════════════════════════
     SIDEBAR
══════════════════════════ --}}
<aside id="sidebar"
       class="sidebar-slide fixed top-0 left-0 bottom-0 z-[200] w-60 bg-slate-900 flex flex-col -translate-x-full lg:translate-x-0">

    {{-- Brand --}}
    <a href="{{ url('/') }}"
       class="flex items-center gap-2.5 px-4 py-[17px] border-b border-white/[0.06] no-underline flex-shrink-0">
        <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center text-lg flex-shrink-0">
            📘
        </div>
        <div>
            <div class="text-sm font-bold text-white tracking-tight leading-tight">SMS LMS</div>
            <div class="text-[10px] text-white/30 font-normal tracking-wide mt-0.5">Student Management</div>
        </div>
    </a>

    {{-- Nav body --}}
    <div class="flex-1 overflow-y-auto px-2.5 py-4 space-y-5">

        {{-- MAIN section --}}
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/20 px-2 mb-2">Main</p>
            <ul class="list-none space-y-0.5 p-0 m-0">

                {{-- Dashboard — always shown, no Route::has guard needed --}}
                <li>
                    <a href="{{ route('dashboard') }}"
                       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
                              {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="ti ti-layout-dashboard text-base flex-shrink-0"></i>
                        Dashboard
                    </a>
                </li>

                {{-- Students --}}
                <li>
                    <a href="{{ Route::has('students.index') ? route('students.index') : '#' }}"
                       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
                              {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <i class="ti ti-users text-base flex-shrink-0"></i>
                        Students
                        @if(!Route::has('students.index'))
                            <span class="ml-auto text-[9px] font-semibold bg-white/10 text-white/30 px-1.5 py-0.5 rounded-full">soon</span>
                        @endif
                    </a>
                </li>

                {{-- Courses --}}
                <li>
                    <a href="{{ Route::has('courses.index') ? route('courses.index') : '#' }}"
                       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
                              {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                        <i class="ti ti-book text-base flex-shrink-0"></i>
                        Courses
                        @if(!Route::has('courses.index'))
                            <span class="ml-auto text-[9px] font-semibold bg-white/10 text-white/30 px-1.5 py-0.5 rounded-full">soon</span>
                        @endif
                    </a>
                </li>

                {{-- Enrollments --}}
                <li>
                    <a href="{{ Route::has('enrollments.index') ? route('enrollments.index') : '#' }}"
                       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
                              {{ request()->routeIs('enrollments.*') ? 'active' : '' }}">
                        <i class="ti ti-clipboard-list text-base flex-shrink-0"></i>
                        Enrollments
                        @if(!Route::has('enrollments.index'))
                            <span class="ml-auto text-[9px] font-semibold bg-white/10 text-white/30 px-1.5 py-0.5 rounded-full">soon</span>
                        @endif
                    </a>
                </li>

                {{-- Attendance --}}
                <li>
                    <a href="{{ Route::has('attendance.index') ? route('attendance.index') : '#' }}"
                       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
                              {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
                        <i class="ti ti-calendar-check text-base flex-shrink-0"></i>
                        Attendance
                        @if(!Route::has('attendance.index'))
                            <span class="ml-auto text-[9px] font-semibold bg-white/10 text-white/30 px-1.5 py-0.5 rounded-full">soon</span>
                        @endif
                    </a>
                </li>

                {{-- Results --}}
                <li>
                    <a href="{{ Route::has('results.index') ? route('results.index') : '#' }}"
                       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
                              {{ request()->routeIs('results.*') ? 'active' : '' }}">
                        <i class="ti ti-chart-bar text-base flex-shrink-0"></i>
                        Results
                        @if(!Route::has('results.index'))
                            <span class="ml-auto text-[9px] font-semibold bg-white/10 text-white/30 px-1.5 py-0.5 rounded-full">soon</span>
                        @endif
                    </a>
                </li>

                                {{-- Results Analytics --}}
<li>
    <a href="{{ route('results.analytics') }}"
       class="sb-link flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85
              {{ request()->routeIs('results.analytics') ? 'active' : '' }}">

        <i class="ti ti-chart-bar text-base flex-shrink-0"></i>
        Results Analytics
    </a>
</li>

            </ul>
        </div>

        {{-- SYSTEM section --}}
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest text-white/20 px-2 mb-2">System</p>
            <ul class="list-none space-y-0.5 p-0 m-0">
                <li>
                    <a href="#"
                       class="flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85">
                        <i class="ti ti-settings text-base flex-shrink-0"></i>
                        Settings
                    </a>
                </li>
                <li>
                    <a href="#"
                       class="flex items-center gap-2.5 px-2.5 py-[9px] rounded-lg text-[13px] font-medium text-white/50 no-underline border border-transparent transition-all duration-150 hover:bg-white/[0.07] hover:text-white/85">
                        <i class="ti ti-help-circle text-base flex-shrink-0"></i>
                        Help & Support
                    </a>
                </li>
            </ul>
        </div>

    </div>

    {{-- Footer / user --}}
    <div class="px-2.5 py-3 border-t border-white/[0.06] flex-shrink-0">
        <div class="flex items-center gap-2.5 px-2.5 py-2 rounded-lg cursor-pointer hover:bg-white/[0.07] transition-all">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-violet-500 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                AD
            </div>
            <div class="flex-1 min-w-0">
                <div class="text-[13px] font-semibold text-white/80 truncate">Administrator</div>
                <div class="text-[11px] text-white/30 truncate">Super Admin</div>
            </div>
            <i class="ti ti-chevron-right text-sm text-white/20 flex-shrink-0"></i>
        </div>
    </div>

</aside>

{{-- ══════════════════════════
     MAIN WRAP
══════════════════════════ --}}
<div class="flex-1 flex flex-col min-h-screen lg:ml-60">

    {{-- TOPBAR --}}
    <header class="h-[62px] bg-white border-b border-slate-200 flex items-center justify-between px-5 sticky top-0 z-[100] shadow-sm flex-shrink-0">

        <div class="flex items-center gap-2">
            <button onclick="toggleSidebar()"
                    class="lg:hidden w-9 h-9 rounded-lg border border-slate-200 bg-transparent flex items-center justify-center cursor-pointer text-slate-500 text-xl hover:bg-slate-50 transition-all">
                <i class="ti ti-menu-2"></i>
            </button>
            <nav class="flex items-center gap-1.5 text-[13px]">
                <span class="text-slate-400"><i class="ti ti-home text-sm"></i></span>
                <span class="text-slate-300 text-xs">/</span>
                <span class="text-slate-800 font-semibold">@yield('page-title', 'Dashboard')</span>
            </nav>
        </div>

        <div class="flex items-center gap-2">
            <a href="#" class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 text-[17px] no-underline hover:bg-slate-50 hover:text-slate-700 transition-all">
                <i class="ti ti-search"></i>
            </a>
            <a href="#" class="w-9 h-9 rounded-lg border border-slate-200 flex items-center justify-center text-slate-500 text-[17px] no-underline hover:bg-slate-50 hover:text-slate-700 transition-all relative">
                <i class="ti ti-bell"></i>
                <span class="absolute top-[7px] right-[7px] w-[7px] h-[7px] bg-red-500 rounded-full border-2 border-white"></span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
    @csrf

    <button type="submit"
        class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-red-600 hover:bg-red-50 transition">
        <i class="ti ti-logout"></i>
        Logout
    </button>
</form>
        </div>
    </header>

    {{-- PAGE CONTENT --}}
    <main class="flex-1 p-6 lg:p-7">

        @if(session('success'))
            <div class="flex items-center gap-2.5 px-4 py-3 rounded-lg text-sm font-medium mb-5 border bg-emerald-50 text-emerald-800 border-emerald-200">
                <i class="ti ti-circle-check text-lg flex-shrink-0"></i>
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="flex items-center gap-2.5 px-4 py-3 rounded-lg text-sm font-medium mb-5 border bg-red-50 text-red-800 border-red-200">
                <i class="ti ti-alert-circle text-lg flex-shrink-0"></i>
                {{ session('error') }}
            </div>
        @endif
        @if(session('warning'))
            <div class="flex items-center gap-2.5 px-4 py-3 rounded-lg text-sm font-medium mb-5 border bg-amber-50 text-amber-800 border-amber-200">
                <i class="ti ti-alert-triangle text-lg flex-shrink-0"></i>
                {{ session('warning') }}
            </div>
        @endif
        @if(session('info'))
            <div class="flex items-center gap-2.5 px-4 py-3 rounded-lg text-sm font-medium mb-5 border bg-indigo-50 text-indigo-800 border-indigo-200">
                <i class="ti ti-info-circle text-lg flex-shrink-0"></i>
                {{ session('info') }}
            </div>
        @endif
        @if($errors->any())
            <div class="flex items-start gap-2.5 px-4 py-3 rounded-lg text-sm font-medium mb-5 border bg-red-50 text-red-800 border-red-200">
                <i class="ti ti-alert-circle text-lg flex-shrink-0 mt-0.5"></i>
                <div class="space-y-0.5">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            </div>
        @endif

        @yield('content')

    </main>
</div>

<script>
    function toggleSidebar() {
        const sb = document.getElementById('sidebar');
        const bd = document.getElementById('sbBackdrop');
        const isOpen = !sb.classList.contains('-translate-x-full');
        sb.classList.toggle('-translate-x-full', isOpen);
        bd.classList.toggle('hidden', isOpen);
    }
</script>

@stack('scripts')
</body>
</html>