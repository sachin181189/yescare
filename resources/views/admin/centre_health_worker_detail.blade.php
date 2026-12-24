@include('admin.centre_header')
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        .admin-tab-btn.active {
            background-color: #2a8b3f;
            color: #ffffff;
            font-weight: 700;
        }

        /* ── Unified Strict Form & Dropdown Design System ────────────────── */
        .admin-filter-control {
            display: inline-block !important;
            width: 100% !important;
            height: 40px !important;
            min-height: 40px !important;
            padding: 0.5rem 0.875rem !important;
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
            font-size: 0.8125rem !important; /* 13px */
            font-weight: 500 !important;
            line-height: 1.25rem !important;
            color: #1e293b !important;
            background-color: #ffffff !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.75rem !important; /* 12px / rounded-xl */
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            outline: none !important;
            box-sizing: border-box !important;
        }
        .admin-filter-control:hover {
            border-color: #cbd5e1 !important;
            box-shadow: 0 2px 5px rgba(15, 23, 42, 0.05) !important;
        }
        .admin-filter-control:focus,
        .admin-filter-control:focus-within {
            background-color: #ffffff !important;
            border-color: #2a8b3f !important;
            box-shadow: 0 0 0 3px rgba(42, 139, 63, 0.15) !important;
        }
        .admin-filter-control::placeholder {
            color: #94a3b8 !important;
            font-weight: 400 !important;
        }

        /* Custom Dropdown Select Styling for Filter Selects */
        select.admin-filter-control {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.85rem center !important;
            background-size: 14px 14px !important;
            padding-right: 2.35rem !important;
            cursor: pointer !important;
        }
        select.admin-filter-control:focus {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%232a8b3f' stroke-width='2.4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
        }

        /* Table inline action dropdowns */
        select.admin-filter-control.h-8\!,
        select.admin-filter-control[class*="h-8"] {
            height: 32px !important;
            min-height: 32px !important;
            font-size: 0.6875rem !important; /* 11px */
            font-weight: 700 !important;
            line-height: 1rem !important;
            padding-left: 0.625rem !important;
            padding-right: 1.6rem !important;
            border-radius: 0.5rem !important;
            background-position: right 0.45rem center !important;
            background-size: 11px 11px !important;
        }

        /* Detail page header dropdowns */
        select.admin-filter-control.h-9\!,
        select.admin-filter-control[class*="h-9"] {
            height: 38px !important;
            min-height: 38px !important;
            font-size: 0.75rem !important; /* 12px */
            font-weight: 700 !important;
            padding-left: 0.75rem !important;
            padding-right: 2rem !important;
            border-radius: 0.75rem !important;
            background-position: right 0.65rem center !important;
            background-size: 12px 12px !important;
        }

        /* Modal Form Inputs, Textboxes, Dates, Numbers, and Textareas (.admin-modal-control) */
        .admin-modal-control,
        .admin-modal-input {
            display: block !important;
            width: 100% !important;
            height: 42px !important;
            min-height: 42px !important;
            padding: 0.55rem 0.875rem !important;
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
            font-size: 0.8125rem !important; /* 13px */
            font-weight: 500 !important;
            line-height: 1.25rem !important;
            color: #0f172a !important;
            background-color: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.75rem !important; /* 12px / rounded-xl */
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, 0.02) !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            outline: none !important;
            box-sizing: border-box !important;
        }
        .admin-modal-control:hover,
        .admin-modal-input:hover {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
        }
        .admin-modal-control:focus,
        .admin-modal-input:focus {
            background-color: #ffffff !important;
            border-color: #2a8b3f !important;
            box-shadow: 0 0 0 3px rgba(42, 139, 63, 0.15) !important;
        }
        .admin-modal-control::placeholder,
        .admin-modal-input::placeholder {
            color: #94a3b8 !important;
            font-weight: 400 !important;
        }

        /* Modal Select Dropdowns */
        select.admin-modal-control,
        select.admin-modal-select,
        .admin-modal-select {
            display: block !important;
            width: 100% !important;
            height: 42px !important;
            min-height: 42px !important;
            padding: 0.55rem 0.875rem !important;
            font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            line-height: 1.25rem !important;
            color: #0f172a !important;
            background-color: #f8fafc !important;
            border: 1px solid #e2e8f0 !important;
            border-radius: 0.75rem !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2.2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.85rem center !important;
            background-size: 14px 14px !important;
            padding-right: 2.35rem !important;
            cursor: pointer !important;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1) !important;
            outline: none !important;
            box-sizing: border-box !important;
        }
        select.admin-modal-control:hover,
        select.admin-modal-select:hover {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
        }
        select.admin-modal-control:focus,
        select.admin-modal-select:focus {
            background-color: #ffffff !important;
            border-color: #2a8b3f !important;
            box-shadow: 0 0 0 3px rgba(42, 139, 63, 0.15) !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%232a8b3f' stroke-width='2.4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
        }

        /* Textarea controls */
        textarea.admin-modal-control {
            height: auto !important;
            min-height: 85px !important;
            padding: 0.625rem 0.875rem !important;
            resize: vertical;
        }

        /* Date picker controls */
        input[type="date"].admin-modal-control::-webkit-calendar-picker-indicator {
            cursor: pointer;
            opacity: 0.55;
            transition: opacity 0.2s ease;
            padding: 2px;
        }
        input[type="date"].admin-modal-control::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }

        /* Generic Table Select fallback */
        .admin-table-select {
            height: 32px !important;
            font-size: 0.6875rem !important; /* 11px */
            font-weight: 700 !important;
            border-radius: 0.5rem !important;
            border: 1px solid #e2e8f0 !important;
            padding-left: 0.5rem !important;
            padding-right: 1.5rem !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23475569' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.45rem center !important;
            background-size: 11px 11px !important;
            cursor: pointer !important;
            outline: none !important;
            transition: all 0.2s ease !important;
        }
        .admin-table-select:focus {
            border-color: #2a8b3f !important;
            box-shadow: 0 0 0 2px rgba(42, 139, 63, 0.2) !important;
        }

        /* Disabled Controls */
        .admin-filter-control:disabled,
        .admin-modal-control:disabled,
        .admin-modal-input:disabled,
        .admin-modal-select:disabled {
            background-color: #f1f5f9 !important;
            color: #94a3b8 !important;
            border-color: #e2e8f0 !important;
            cursor: not-allowed !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="bg-slate-50/80 text-slate-800 font-sans antialiased overflow-x-hidden selection:bg-brand-green selection:text-white min-h-screen flex flex-col">
<div class="flex-1 lg:pl-64 flex flex-col">

    @include('admin.centre_sidebar')
    <!-- Mobile Sidebar Backdrop Overlay -->
    <div id="sidebarBackdrop" class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>
    
    <!-- Sticky Admin Header Bar -->
    <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-2xs">
        <div class="flex items-center justify-between h-20 px-4 sm:px-6 lg:px-8">
            <!-- Left: Sidebar Toggle & Breadcrumb -->
            <div class="flex items-center gap-3 sm:gap-4">
                <button id="openSidebarBtn" class="lg:hidden p-2.5 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 focus:outline-none" aria-label="Open sidebar">
                    <i class="fas fa-bars text-lg"></i>
                </button>
                <div>
                    <div class="flex items-center gap-2 text-xs text-slate-500 font-medium hidden sm:flex">
                        <span>Centre Portal</span>
                        <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                        <span class="text-brand-green font-bold">Health Worker Detail</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Health Worker Detail</h1>
                </div>
            </div>

            <!-- Right: Live Store Badge & Profile Summary -->
            <div class="flex items-center gap-3 sm:gap-4">
                <a href="{{ url('download-centre-certificate') }}"><div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Download Certificate</span>
                </div></a>

                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-brand-green/10 text-brand-green flex items-center justify-center font-bold text-xs ring-2 ring-brand-green/20">
                        YC
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-xs font-bold text-slate-800 leading-none">Centre Portal</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">YES Care Foundation</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
        <!-- Top Profile Banner & Status Bar -->
        <div class="bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/80 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div id="hwAvatar" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-brand-blue to-cyan-400 text-white font-extrabold flex items-center justify-center text-xl shadow-glow-blue shrink-0">
                    @php 
                    $initials = implode('', array_map(
                        fn($word) => strtoupper($word[0]),
                        preg_split('/\s+/', $health_worker_detail->fname)
                    ));
                    echo $initials;
                    @endphp
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 id="hwName" class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $health_worker_detail->fname }}</h2>
                        <span id="hwCodeBadge" class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-blue-50 text-brand-blue">HW-{{ $health_worker_detail->city }}-{{ $health_worker_detail->phone }}</span>
                        <span id="hwDutyBadge" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">On Duty</span>
                    </div>
                    <p id="hwSubText" class="text-xs text-slate-500 mt-1">Doorstep Health Care Staff • District: {{ $health_worker_detail->city }}</p>
                </div>
            </div>

            <!-- Header Quick Actions & Duty Status Dropdown -->
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold text-slate-500">Duty Status:</span>
                <select id="hwStatusDropdown" onchange="updateHWDutyDetailAction(this.value)" class="admin-filter-control w-auto! h-9! py-1! text-xs font-bold cursor-pointer">
                    <option value="on_duty">On Duty</option>
                    <option value="standby">On Standby</option>
                    <option value="on_leave">On Leave</option>
                </select>
            </div>
        </div>

        <!-- 4 Metric Performance Tiles -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="p-5 bg-white rounded-3xl border border-slate-200/80 shadow-2xs">
                <p class="text-xs font-bold text-slate-500">Assigned Patients</p>
                <p id="hwAssignedCount" class="text-2xl font-extrabold text-slate-900 mt-1">{{ $assigned_patient }}</p>
                <p class="text-[10px] text-brand-blue font-bold mt-0.5">Active Monitoring</p>
            </div>
            <div class="p-5 bg-white rounded-3xl border border-slate-200/80 shadow-2xs">
                <p class="text-xs font-bold text-slate-500">Completed Home Checkups</p>
                <p id="hwCompletedVisits" class="text-2xl font-extrabold text-emerald-700 mt-1">{{ $completed_health_checkup }}</p>
                <p class="text-[10px] text-emerald-600 font-bold mt-0.5">Vitals & Sugar Checks</p>
            </div>
            <div class="p-5 bg-white rounded-3xl border border-slate-200/80 shadow-2xs">
                <p class="text-xs font-bold text-slate-500">Reports Uploaded</p>
                <p id="hwReportsCount" class="text-2xl font-extrabold text-brand-blue mt-1">{{ $report_uploaded }}</p>
                <p class="text-[10px] text-slate-500 font-bold mt-0.5">Diagnostic PDFs</p>
            </div>
            <div class="p-5 bg-white rounded-3xl border border-slate-200/80 shadow-2xs">
                <p class="text-xs font-bold text-slate-500">Service Active Since</p>
                <p id="hwActiveSince" class="text-base font-extrabold text-slate-800 mt-2">{{ date('d M Y', strtotime($health_worker_detail->created_at)) }}</p>
                <p class="text-[10px] text-slate-500 font-bold mt-0.5">YES Care Certified</p>
            </div>
        </div>

        <!-- Staff Profile Details Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <h3 class="text-base font-extrabold text-slate-900 pb-2 border-b border-slate-100">Professional Profile & Residential Details</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-xs">
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Mobile Phone</span> <span id="hwPhone" class="font-mono font-bold text-slate-800">{{ $health_worker_detail->phone }}</span></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Email Address</span> <span id="hwEmail" class="text-slate-700">{{ $health_worker_detail->email }}</span></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">State Registration No</span> <span id="hwRegNo" class="font-mono font-bold text-slate-800">{{ $health_worker_detail->hw_reg_no }}</span></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Qualification</span> <span id="hwQualification" class="text-slate-800 font-medium">{{ $health_worker_detail->hw_qualification }}</span></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Operating District & Zone</span> <span id="hwDistrictZone" class="text-slate-800 font-medium">{{ $health_worker_detail->city }}</span></div>
                <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Staff Address</span> <span id="hwAddress" class="text-slate-700">{{ collect([$health_worker_detail->address,$health_worker_detail->flat,$health_worker_detail->area,$health_worker_detail->landmark,$health_worker_detail->city,$health_worker_detail->state,$health_worker_detail->zip])->filter(fn($item) => !empty($item))->implode(', ') }}</span></div>
            </div>
        </div>

        <!-- Assigned Checkup Appointments Table -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Assigned Patient Checkups & Home Visits</h3>
                    <p class="text-xs text-slate-500">Appointments scheduled with this health staff</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-3">Report File</th>
                            <th class="p-3">Booking No</th>
                            <th class="p-3">Booking Date/Time</th>
                            <th class="p-3">Docter Visit Type</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="hwBookingsTableBody" class="divide-y divide-slate-100 text-slate-700">
                        @foreach ($bookings as $um)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 sm:px-5 font-medium text-slate-500">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            <i class="fas fa-clock text-[10px] text-amber-500"></i>
                                            @if(empty($um->report_file)) Not uploaded yet @else <a href="{{ url('/') }}" download> Download </a> @endif
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 font-mono font-bold text-slate-900">
                                        {{ $um->booking_no }}
                                    </td>
                                    <td class="py-4 px-4 font-medium text-slate-700">
                                        {{ $um->booking_date }} {{ $um->booking_time }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-600">
                                        {{ $um->visit_type }}
                                    </td>
                                    <td class="py-4 px-4">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-brand-green border border-emerald-200">
                                            <i class="fas fa-check-circle text-[10px]"></i>
                                            <span>{{ $um->booking_status }}</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <a href="{{ url('/') }}" download class="px-3 py-1.5 rounded-full text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                                            Details
                                        </a>
                                    </td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    </div>
@include('admin.centre_footer')
    <script>
        let currentHWId = "104";

        function renderHWDetail() {
            if (!window.YesCareStore) return;
            const urlParams = new URLSearchParams(window.location.search);
            currentHWId = urlParams.get('id') || "104";

            const hw = window.YesCareStore.getHealthWorkerById(currentHWId) || window.YesCareStore.getHealthWorkers()[0];
            if (!hw) return;

            currentHWId = hw.id;

            const initials = hw.name.split(' ').map(n=>n[0]).join('').slice(0,2);
            document.getElementById('hwAvatar').textContent = initials;
            document.getElementById('hwName').textContent = hw.name;
            document.getElementById('hwCodeBadge').textContent = hw.code;
            document.getElementById('hwDutyBadge').textContent = hw.duty_status === 'on_duty' ? 'On Duty' : hw.duty_status === 'standby' ? 'On Standby' : 'On Leave';
            document.getElementById('hwStatusDropdown').value = hw.duty_status || 'on_duty';
            document.getElementById('hwSubText').textContent = `Doorstep Healthcare Staff • District: ${hw.district} (${hw.zone || 'Central'})`;

            document.getElementById('hwAssignedCount').textContent = hw.assigned_members_count || 42;
            document.getElementById('hwCompletedVisits').textContent = hw.completed_checkups || 168;
            document.getElementById('hwReportsCount').textContent = hw.reports_uploaded || 154;
            document.getElementById('hwActiveSince').textContent = hw.active_since || '15 Feb 2024';

            document.getElementById('hwPhone').textContent = hw.mobile;
            document.getElementById('hwEmail').textContent = hw.email;
            document.getElementById('hwRegNo').textContent = hw.reg_no || 'UP-HW-88912';
            document.getElementById('hwQualification').textContent = hw.qualification;
            document.getElementById('hwDistrictZone').textContent = `${hw.district} • ${hw.zone || 'Central Zone'}`;
            document.getElementById('hwAddress').textContent = hw.address;

            // Render Assigned Bookings
            const bookings = window.YesCareStore.getBookings();
            const hwBookings = bookings.filter(b => String(b.assigned_hw_id) === String(hw.id) || (b.assigned_hw_name && b.assigned_hw_name.toLowerCase().includes(hw.name.toLowerCase())));
            const tbody = document.getElementById('hwBookingsTableBody');
            if (tbody) {
                if (hwBookings.length > 0) {
                    tbody.innerHTML = hwBookings.map(b => `
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-3 font-mono font-bold text-slate-800 text-[11px]">${b.id}</td>
                            <td class="p-3 font-bold text-slate-900">${b.member_name}</td>
                            <td class="p-3 text-slate-500 max-w-xs truncate" title="${b.member_address}">${b.member_address}</td>
                            <td class="p-3 font-medium text-slate-700">${b.test_type}</td>
                            <td class="p-3 text-slate-600">${b.booking_date} • ${b.booking_time}</td>
                            <td class="p-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${b.status.toLowerCase().includes('completed') ? 'bg-blue-50 text-blue-700' : 'bg-emerald-50 text-emerald-700'}">
                                    ${b.status}
                                </span>
                            </td>
                            <td class="p-3 text-right">
                                <a href="admin-booking-detail.html?id=${b.id}" class="px-2.5 py-1 bg-brand-blue text-white rounded-lg text-[10px] font-bold">Details</a>
                            </td>
                        </tr>
                    `).join('');
                } else {
                    tbody.innerHTML = `<tr><td colspan="7" class="p-6 text-center text-slate-400">No scheduled visits assigned to this staff member currently.</td></tr>`;
                }
            }
        }

        function updateHWDutyDetailAction(duty) {
            if (window.YesCareStore) {
                window.YesCareStore.updateHealthWorker(currentHWId, { duty_status: duty });
                showAdminToast(`Duty status updated to ${duty.toUpperCase()}`);
                renderHWDetail();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderHWDetail();
            window.addEventListener('yes-store-updated', renderHWDetail);
        });
    </script>
    
    <!-- Global Admin Toast Container -->
    <div id="adminToast" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition-all duration-300 pointer-events-none">
        <div class="flex items-center gap-3 px-5 py-3.5 bg-slate-900 text-white rounded-2xl shadow-xl border border-slate-700 text-xs font-bold">
            <i id="adminToastIcon" class="fas fa-check-circle text-emerald-400 text-base"></i>
            <span id="adminToastMsg">Action completed successfully.</span>
        </div>
    </div>

    <!-- Global Admin Scripts -->
    <script>
        // Sidebar Toggle for Mobile & Tablet
        const openSidebarBtn = document.getElementById('openSidebarBtn');
        const closeSidebarBtn = document.getElementById('closeSidebarBtn');
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleSidebar(show) {
            if (!adminSidebar || !sidebarBackdrop) return;
            if (show) {
                adminSidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            } else {
                adminSidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        if (openSidebarBtn) openSidebarBtn.addEventListener('click', () => toggleSidebar(true));
        if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
        if (sidebarBackdrop) sidebarBackdrop.addEventListener('click', () => toggleSidebar(false));

        // Generic Modal Open / Close helper
        function openAdminModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeAdminModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = '';
            }
        }

        // Global Toast Notification Helper
        function showAdminToast(message, isSuccess = true) {
            const toast = document.getElementById('adminToast');
            const msgEl = document.getElementById('adminToastMsg');
            const iconEl = document.getElementById('adminToastIcon');
            if (!toast || !msgEl || !iconEl) return;

            msgEl.textContent = message;
            iconEl.className = isSuccess ? 'fas fa-check-circle text-emerald-400 text-base' : 'fas fa-exclamation-triangle text-amber-400 text-base';
            
            toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
            }, 3200);
        }

        // Generic CSV Export Helper for Admin Tables
        function exportTableToCSV(tableId, filename) {
            const table = document.getElementById(tableId);
            if (!table) return;
            let csv = [];
            const rows = table.querySelectorAll('tr');
            for (let i = 0; i < rows.length; i++) {
                let row = [], cols = rows[i].querySelectorAll('td, th');
                // Skip the last action column
                for (let j = 0; j < cols.length - 1; j++) {
                    let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, ' ').replace(/(\s\s+)/gm, ' ').trim();
                    data = data.replace(/"/g, '""');
                    row.push('"' + data + '"');
                }
                if (row.length > 0) csv.push(row.join(','));
            }
            const csvFile = new Blob([csv.join('\n')], { type: 'text/csv' });
            const downloadLink = document.createElement('a');
            downloadLink.download = filename;
            downloadLink.href = window.URL.createObjectURL(csvFile);
            downloadLink.style.display = 'none';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
            showAdminToast(`Exported ${filename} successfully!`);
        }
    </script>
    <!-- Service Worker Registration -->
    <script>
    if ("serviceWorker" in navigator) {
        window.addEventListener("load", () => {
            navigator.serviceWorker.register("/sw.js")
                .catch(error => console.error("Service Worker registration failed:", error));
        });
    }
    </script>
</body>
</html>
