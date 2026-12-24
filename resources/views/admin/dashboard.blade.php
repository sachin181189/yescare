

    @include('admin.header')
    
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

    <!-- sidebar -->
    @include('admin.sidebar')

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
                        <span>Admin</span>
                        <i class="fas fa-chevron-right text-[9px] text-slate-400"></i>
                        <span class="text-brand-green font-bold">Dashboard</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Dashboard</h1>
                </div>
            </div>

            <!-- Right: Live Store Badge & Profile Summary -->
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Live Synced</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-brand-green/10 text-brand-green flex items-center justify-center font-bold text-xs ring-2 ring-brand-green/20">
                        YC
                    </div>
                    <div class="hidden md:block text-left">
                        <p class="text-xs font-bold text-slate-800 leading-none">Super Admin</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">YES Care Foundation</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
    
    <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6 max-w-7xl w-full mx-auto">
        <!-- 6 Executive KPI Metric Cards (Live Calculated from Store) -->
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3 sm:gap-4">
            <!-- Metric 1: Total Members -->
            <a href="{{ url('admin/member-list') }}" class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between hover:border-brand-green hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-brand-green transition-colors">Total Members</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center text-xs sm:text-sm group-hover:scale-110 transition-transform duration-200 shrink-0"><i class="fas fa-users"></i></div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <p id="kpiTotalMembers" class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $total_member }}</p>
                    <p id="kpiGoldMemberShare" class="text-[10px] sm:text-[11px] text-emerald-600 font-bold mt-1 flex items-center gap-1">
                        <i class="fas fa-check-circle text-[9px]"></i> Active Enrolments
                    </p>
                </div>
            </a>

            <!-- Metric 2: Health Workers -->
            <a href="{{ url('admin/health-worker-list') }}" class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between hover:border-brand-blue hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-brand-blue transition-colors">Health Workers</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center text-xs sm:text-sm group-hover:scale-110 transition-transform duration-200 shrink-0"><i class="fas fa-user-nurse"></i></div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <p id="kpiHealthWorkers" class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $total_health_worker }}</p>
                    <p id="kpiActiveHWSub" class="text-[10px] sm:text-[11px] text-slate-500 font-medium mt-1 truncate">Doorstep Healthcare Staff</p>
                </div>
            </a>

            <!-- Metric 3: Field Workers -->
            <a href="{{ url('admin/field-worker-list') }}" class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between hover:border-amber-500 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-amber-600 transition-colors">Field Workers</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs sm:text-sm group-hover:scale-110 transition-transform duration-200 shrink-0"><i class="fas fa-briefcase-medical"></i></div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <p id="kpiFieldWorkers" class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $total_field_worker }}</p>
                    <p id="kpiActiveFWSub" class="text-[10px] sm:text-[11px] text-slate-500 font-medium mt-1 truncate">Active Outreach Officers</p>
                </div>
            </a>

            <!-- Metric 4: Bookings -->
            <a href="{{ url('admin/booking-list') }}" class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between hover:border-purple-500 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-purple-600 transition-colors">Test Bookings</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs sm:text-sm group-hover:scale-110 transition-transform duration-200 shrink-0"><i class="fas fa-calendar-alt"></i></div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <p id="kpiBookings" class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $totol_booking }}</p>
                    <p id="kpiBookingsSub" class="text-[10px] sm:text-[11px] text-purple-600 font-bold mt-1 truncate">Scheduled Appointments</p>
                </div>
            </a>

            <!-- Metric 5: Plan Collections -->
            <a href="{{ url('admin/booking-list') }}?date=&healthworker=&member_id=&status=Completed" class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between hover:border-teal-500 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-teal-600 transition-colors">Completed Bookings</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-xs sm:text-sm group-hover:scale-110 transition-transform duration-200 shrink-0"><i class="fas fa-rupee-sign"></i></div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <p id="kpiPlanCollections" class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $totol_complete_booking }}</p>
                    <p class="text-[10px] sm:text-[11px] text-teal-600 font-bold mt-1 truncate">Completed Bookings</p>
                </div>
            </a>

            <!-- Metric 6: Donations -->
            <a href="{{ url('admin/donation-list') }}" class="bg-white rounded-2xl p-3.5 sm:p-5 border border-slate-200/80 shadow-2xs flex flex-col justify-between hover:border-rose-500 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 group">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider group-hover:text-rose-600 transition-colors">Donations (80G)</span>
                    <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs sm:text-sm group-hover:scale-110 transition-transform duration-200 shrink-0"><i class="fas fa-hand-holding-heart"></i></div>
                </div>
                <div class="mt-2.5 sm:mt-3">
                    <p id="kpiDonations" class="text-xl sm:text-2xl font-extrabold text-slate-900">₹{{ $total_amount }}</p>
                    <p class="text-[10px] sm:text-[11px] text-rose-600 font-bold mt-1 truncate">Charitable Receipts</p>
                </div>
            </a>
        </div>

        <!-- 2 Data Tables: Recent Members & Recent Bookings -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left: Recent Enrolled Members -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Recent Enrolled Members</h3>
                        <p class="text-xs text-slate-500">Latest patients synced across all portals</p>
                    </div>
                    <a href="{{ url('admin/member-list') }}" class="text-xs font-bold text-brand-green hover:underline">View All Members</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Patient</th>
                                <th class="p-3">Plan</th>
                                <th class="p-3">Payment</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="dashRecentMembersTable" class="divide-y divide-slate-100 text-slate-700">
                            @foreach($recent_member as $rm)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center font-bold text-xs">{{ collect(explode(' ', trim($rm->fname)))
                                            ->filter()
                                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                            ->join('') }}</div>
                                        <div>
                                            <p class="font-bold text-slate-900 text-xs">{{ $rm->fname }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-col items-start gap-1">
                                        {{ $rm->package_name }}/
                                        {{ $rm->payment_method }}
                                    </div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-brand-blue">₹{{ $rm->amount }}</span>
                                </td>
                                <td>
                                    <a href="{{ url('admin/member-detail') }}/{{ $rm->id }}" class="px-3.5 py-1.5 bg-brand-green text-white hover:bg-brand-green-hover rounded-lg text-[11px] font-bold transition-all shadow-xs inline-flex items-center gap-1">
                                                        <i class="fas fa-eye text-[10px]"></i> View Detail
                                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Right: Recent Test Bookings -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Recent Checkup Bookings</h3>
                        <p class="text-xs text-slate-500">Diagnostic visits & lab sample requests</p>
                    </div>
                    <a href="{{ url('admin/booking-list') }}" class="text-xs font-bold text-brand-green hover:underline">View All Bookings</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Booking ID</th>
                                <th class="p-3">Patient</th>
                                <th class="p-3">Assigned HW</th>
                                <th class="p-3">Status</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="dashRecentBookingsTable" class="divide-y divide-slate-100 text-slate-700">
                        @foreach($recent_booking as $value)
                            <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-mono font-bold text-slate-900">
                                <span class="px-2 py-0.5 bg-slate-100 rounded-md font-mono text-xs">{{ $value->booking_no }}</span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900 text-xs">{{ $value->member_name }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-semibold text-slate-800">{{ $value->health_worker_name }}</p>
                                <p class="text-[10px] text-slate-400">Health Worker</p>
                            </td>
                            <td>
                                @if ($value->booking_status == 'Pending')
                                <button class="btn btn-danger btn-sm">Pending</button>
                                @elseif($value->booking_status == 'Confirmed')
                                <button class="btn btn-success btn-sm">Confirmed</button>
                                @elseif($value->booking_status == 'Processing')
                                <button class="btn btn-info btn-sm">Processing</button>
                                @elseif($value->booking_status == 'Completed')
                                <button class="btn btn-success btn-sm">Completed</button>
                                @elseif($value->booking_status == 'Rescheduled')
                                <button class="btn btn-warning btn-sm">Rescheduled</button>
                                @elseif($value->booking_status == 'Cancelled')
                                <button class="btn btn-danger btn-sm">Cancelled</button>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ url('admin/booking-detail') }}/{{ $value->id }}" class="px-3 py-1.5 bg-brand-green text-white hover:bg-brand-green-hover rounded-lg text-[11px] font-bold transition-all shadow-xs inline-flex items-center gap-1">
                                    <i class="fas fa-eye text-[10px]"></i> View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Recent Verified Donations & Transactions -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs p-5 sm:p-6 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Recent Financial Ledger Entries</h3>
                    <p class="text-xs text-slate-500">Membership subscriptions, charitable donations (80G), and field collections</p>
                </div>
                <a href="{{ url('admin/donation-list') }}" class="text-xs font-bold text-brand-green hover:underline">View Full Ledger</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-1 gap-4" id="dashRecentDonationsContainer">
                                <table id="membersTable" class="dataTable w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="p-4">Id</th>
                            <th class="p-4">Donor Name</th>
                            <th class="p-4">Mobile</th>
                            <th class="p-4">Amount</th>
                            <th class="p-4">Created at</th>
                        </tr>
                    </thead>
                    <tbody id="membersTableBody" class="divide-y divide-slate-100 text-slate-700">
                        @php
                                        $i = 1;
                                        @endphp
                                        @foreach($donation as $value)
                                            <tr class="hover:bg-slate-50 transition-colors">
                                                <td class="p-4 font-mono font-bold text-slate-900"><span class="px-2 py-0.5 bg-slate-100 rounded-md font-mono text-xs">{{ $i }}</span></td>
                                                <td class="p-4">
                                                    <div class="flex items-center gap-3">
                                                        <div>
                                                            <p class="font-bold text-slate-900 text-xs">{{ $value->donor_name }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        {{ $value->donor_mobile }}
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        {{ $value->amount }}
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        {{ $value->created_at }}
                                                    </div>
                                                </td>
                                            </tr>
                                        @php
                                        $i++;
                                        @endphp
                                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    </div>
    @include('admin.footer')

