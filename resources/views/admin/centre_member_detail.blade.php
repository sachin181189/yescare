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
                        <span class="text-brand-green font-bold">Member Profile Detail</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Member Profile Detail</h1>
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
                <div id="memberAvatar" class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-brand-green to-emerald-400 text-white font-extrabold flex items-center justify-center text-xl shadow-glow-green shrink-0">
                    @php 
                    $initials = implode('', array_map(
                        fn($word) => strtoupper($word[0]),
                        preg_split('/\s+/', $member_detail->fname)
                    ));
                    echo $initials;
                    @endphp
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h2 id="memberName" class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">{{ $member_detail->fname }}</h2>
                        <span id="memberCodeBadge" class="px-2.5 py-0.5 rounded-full text-xs font-mono font-bold bg-slate-100 text-slate-700">ID: {{ $member_detail->phone }}</span>
                        <span id="memberPlanBadge" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">Gold Plan</span>
                    </div>
                    <p id="memberSubText" class="text-xs text-slate-500 mt-1 flex items-center gap-2">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500"></span>
                        <span style="text-transform:uppercase;"> {{ $member_detail->gender }} • Registered on {{ date('d M Y', strtotime($member_detail->created_at)) }}</span>
                    </p>
                </div>
            </div>

            <!-- Header Quick Actions & Status Dropdown -->
            <div class="flex items-center gap-3 flex-wrap">
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-500">Status:</span> @if($member_detail->status == 0) Inactive @else Active @endif
                </div>
<!--                 <button onclick="openAdminModal('editMemberModal')" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl text-xs font-bold transition-all cursor-pointer inline-flex items-center gap-1.5">
                    <i class="fas fa-user-edit text-slate-500"></i> Edit Profile
                </button>
                <button onclick="openAdminModal('addVitalsModal')" class="px-4 py-2 bg-brand-green hover:bg-brand-green-hover text-white rounded-xl text-xs font-bold shadow-xs transition-all cursor-pointer inline-flex items-center gap-1.5">
                    <i class="fas fa-heartbeat"></i> + Log Vitals
                </button> -->
            </div>
        </div>

        <!-- 4 Grid Cards: Demographics, Emergency Contact, Diabetes Profile, Plan & Staff -->
        <div class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5">
            <!-- 1. Demographics & Contact -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100 text-brand-green font-bold text-xs">
                    <i class="fas fa-address-card"></i> <span>Demographics & Contact</span>
                </div>
                <div class="space-y-2 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Mobile Phone</span> <span id="detailPhone" class="font-mono font-bold text-slate-800">{{ $member_detail->phone }}</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Email Address</span> <span id="detailEmail" class="text-slate-700">{{ $member_detail->email }}</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Blood Group</span> <span id="detailBlood" class="font-bold text-slate-800">{{ $member_detail->blood_group }}</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Address</span> <span id="detailAddress" class="text-slate-700 block leading-relaxed">{{ collect([$member_detail->address,$member_detail->flat,$member_detail->area,$member_detail->landmark,$member_detail->city,$member_detail->state,$member_detail->zip])->filter(fn($item) => !empty($item))->implode(', ') }}</span></div>
                </div>
            </div>

            <!-- 2. Emergency Contact (Prominent Dedicated Section) -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-rose-100/90 bg-gradient-to-b from-white to-rose-50/20 shadow-2xs space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-rose-100 text-rose-600 font-bold text-xs">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-phone-square-alt text-rose-500"></i> <span>Emergency Contact</span>
                    </div>
                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-rose-100 text-rose-800 uppercase tracking-wider">Priority</span>
                </div>
                <div class="space-y-2.5 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Contact Person</span>
                        <span id="detailEmergencyName" class="font-bold text-slate-900 text-sm">{{ $member_detail->emergency_person_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Relationship</span>
                        <span id="detailEmergencyRelation" class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200/80">{{ $member_detail->emergency_relationship }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[10px] uppercase font-bold">Emergency Phone</span>
                        <div class="flex items-center justify-between gap-2 mt-0.5">
                            <span id="detailEmergencyPhone" class="font-mono font-extrabold text-slate-900 text-xs">{{ $member_detail->emergency_contact_no }}</span>
                            <a id="detailEmergencyCallBtn" href="tel:" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px] shadow-2xs transition-all">
                                <i class="fas fa-phone-alt text-[9px]"></i> Call
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Medical & Diabetes Info -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100 text-amber-600 font-bold text-xs">
                    <i class="fas fa-notes-medical"></i> <span>Diabetes & Health Profile</span>
                </div>
                <div class="space-y-2 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Diabetes Type</span> <span id="detailDiabetesType" class="font-bold text-amber-700">{{ $member_detail->diabetes_type }}</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Diagnosis Duration</span> <span id="detailDuration" class="text-slate-700">{{ $member_detail->duration_of_diabetes }}</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Known Allergies</span> <span id="detailAllergies" class="text-slate-700">{{ $member_detail->have_any_allergies }}</span></div>
                </div>
            </div>

            <!-- 4. Health Plan & Staff Assigned -->
            <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/80 shadow-2xs space-y-3">
                <div class="flex items-center gap-2.5 pb-2 border-b border-slate-100 text-brand-blue font-bold text-xs">
                    <i class="fas fa-user-shield"></i> <span>Plan Assignment</span>
                </div>
                <div class="space-y-2 text-xs">
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Enrolled Plan</span> <span id="detailPlan" class="font-bold text-slate-900">{{ $user_pacakge_plan->membership_name }}</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Validity Window</span> <span id="detailValidity" class="text-slate-700">{{ $user_pacakge_plan->end_date }}</span></div>
<!--                     <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Assigned Health Worker</span> <span id="detailAssignedHW" class="text-slate-800 font-medium">--</span></div>
                    <div><span class="text-slate-400 block text-[10px] uppercase font-bold">Assigned Field Worker</span> <span id="detailAssignedFW" class="text-slate-800 font-medium">--</span></div> -->
                </div>
            </div>
        </div>

        <!-- Vitals History Table -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Patient Vitals & Blood Sugar Log</h3>
                    <p class="text-xs text-slate-500">History of home visits and diagnostic checks</p>
                </div>
<!--                 <button onclick="openAdminModal('addVitalsModal')" class="px-3.5 py-1.5 bg-emerald-50 text-brand-green hover:bg-emerald-100 rounded-xl text-xs font-bold cursor-pointer">
                    + Log New Reading
                </button> -->
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-3">Checkup Date</th>
                            <th class="p-3">Fasting Sugar (mg/dL)</th>
                            <th class="p-3">PP Sugar (mg/dL)</th>
                            <th class="p-3">Weight</th>
                            <th class="p-3">HbA1c Level</th>
                            <th class="p-3">Blood Pressure (BP)</th>
                            <th class="p-3">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody id="memberVitalsTableBody" class="divide-y divide-slate-100 text-slate-700">
                        @foreach($vitals_log as $vl)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-800">{{ $vl->checkup_date }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-slate-900">{{ $vl->fasting_sugar }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-slate-900">{{ $vl->pp_sugar }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-brand-blue font-mono">{{ $vl->body_weight }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-brand-blue font-mono">{{ $vl->hba1c }}</td>
                                    <td class="py-3 px-3 text-xs text-slate-700">{{ $vl->blood_pressure }}</td>
                                    <td class="py-3 px-3 text-[11px] text-slate-600 font-medium">{{ $vl->user_name }}</td>
                                </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Appointment & Test Bookings Table -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Checkup Appointments & Lab Test History</h3>
                    <p class="text-xs text-slate-500">Scheduled and completed diagnostics</p>
                </div>
                <!-- <a href="admin-bookings.html" class="text-xs font-bold text-brand-green hover:underline">Schedule New Test</a> -->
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
                            <th class="p-3">Assigned HW</th>
                            <th class="p-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody id="memberBookingsTableBody" class="divide-y divide-slate-100 text-slate-700">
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
                                    <td class="py-4 px-4 font-medium text-slate-800">
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full bg-blue-100 text-brand-blue font-bold text-[10px] flex items-center justify-center">HW</div>
                                            <span>{{ $um->health_worker_name }}</span>
                                        </div>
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

        <!-- Financial Ledger History -->
<!--         <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Invoices & Payment Transactions</h3>
                    <p class="text-xs text-slate-500">Subscription receipts and ledger records</p>
                </div>
                <a href="admin-finance.html" class="text-xs font-bold text-brand-green hover:underline">View Finance Ledger</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-3">Txn ID</th>
                            <th class="p-3">Date</th>
                            <th class="p-3">Description</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Mode</th>
                            <th class="p-3">Receipt No</th>
                            <th class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody id="memberFinanceTableBody" class="divide-y divide-slate-100 text-slate-700">
                    </tbody>
                </table>
            </div>
        </div> -->
    </main>
    </div>

    <!-- Modal: Edit Member Profile -->
    <div id="editMemberModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-4 custom-scrollbar max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Edit Member Profile</h3>
                <button onclick="closeAdminModal('editMemberModal')" class="text-slate-400 hover:text-slate-700"><i class="fas fa-times"></i></button>
            </div>
            <form onsubmit="handleSaveMemberEdit(event)" class="space-y-4">
                <input type="hidden" name="_token" value="">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
                    <input type="text" id="editFullName" class="admin-modal-control" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number</label>
                    <input type="tel" id="editMobile" class="admin-modal-control font-mono" required>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address</label>
                    <input type="email" id="editEmail" class="admin-modal-control">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Diabetes Type</label>
                    <select id="editDiabetesType" class="admin-modal-control cursor-pointer">
                        <option value="Type 2 Diabetes">Type 2 Diabetes</option>
                        <option value="Type 1 Diabetes">Type 1 Diabetes</option>
                        <option value="Pre-Diabetic">Pre-Diabetic</option>
                        <option value="Gestational">Gestational</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Known Allergies</label>
                    <input type="text" id="editAllergies" class="admin-modal-control">
                </div>

                <div class="pt-3 border-t border-slate-100 space-y-3">
                    <div class="flex items-center gap-2 text-rose-600 font-bold text-xs">
                        <i class="fas fa-phone-square-alt"></i> <span>Emergency Contact Person</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-1">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Contact Name</label>
                            <input type="text" id="editEmergencyName" placeholder="e.g. Ramesh Singh" class="admin-modal-control text-xs">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Relationship</label>
                            <input type="text" id="editEmergencyRelation" placeholder="e.g. Spouse / Brother" class="admin-modal-control text-xs">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1">Emergency Phone</label>
                            <input type="tel" id="editEmergencyPhone" placeholder="10-digit mobile" class="admin-modal-control text-xs font-mono">
                        </div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="closeAdminModal('editMemberModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-brand-green text-white text-xs font-bold shadow-xs">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Add Vitals -->
    <div id="addVitalsModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-base font-extrabold text-slate-900">Record Vitals Entry</h3>
                <button onclick="closeAdminModal('addVitalsModal')" class="text-slate-400 hover:text-slate-700"><i class="fas fa-times"></i></button>
            </div>
            <form onsubmit="handleSaveVitals(event)" class="space-y-3">
                <input type="hidden" name="_token" value="">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Checkup Date</label>
                    <input type="date" id="vitalDate" class="admin-modal-control" required>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Fasting Sugar (mg/dL)</label>
                        <input type="text" id="vitalFasting" placeholder="e.g. 118" class="admin-modal-control" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">PP Sugar (mg/dL)</label>
                        <input type="text" id="vitalPP" placeholder="e.g. 142" class="admin-modal-control" required>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">HbA1c (%)</label>
                        <input type="text" id="vitalHbA1c" placeholder="e.g. 6.8%" class="admin-modal-control">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Blood Pressure (BP)</label>
                        <input type="text" id="vitalBP" placeholder="e.g. 120/80" class="admin-modal-control">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Body Weight</label>
                    <input type="text" id="vitalWeight" placeholder="e.g. 68 kg" class="admin-modal-control">
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-end gap-2">
                    <button type="button" onclick="closeAdminModal('addVitalsModal')" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-bold">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-brand-green text-white text-xs font-bold shadow-xs">Save Vitals</button>
                </div>
            </form>
        </div>
    </div>

@include('admin.centre_footer')

    <script>
        let currentMemberId = "8012";

        function renderMemberDetail() {
            if (!window.YesCareStore) return;
            const urlParams = new URLSearchParams(window.location.search);
            currentMemberId = urlParams.get('id') || "8012";

            const member = window.YesCareStore.getMemberById(currentMemberId) || window.YesCareStore.getMembers()[0];
            if (!member) return;

            currentMemberId = member.id;

            // Avatar & Name
            const initials = member.full_name.split(' ').map(n=>n[0]).join('').slice(0,2);
            document.getElementById('memberAvatar').textContent = initials;
            document.getElementById('memberName').textContent = member.full_name;
            document.getElementById('memberCodeBadge').textContent = member.code;
            document.getElementById('memberPlanBadge').textContent = member.plan;
            document.getElementById('memberStatusDropdown').value = member.status || 'active';

            document.getElementById('memberSubText').innerHTML = `
                <span class="inline-block w-2 h-2 rounded-full ${member.status === 'active' ? 'bg-emerald-500' : 'bg-slate-400'}"></span>
                <span>${member.gender} • ${member.age || 35} Yrs • Enrolled: ${member.validity_start || '12 Jan 2026'}</span>
            `;

            // Demographics
            document.getElementById('detailPhone').textContent = member.mobile;
            document.getElementById('detailEmail').textContent = member.email || 'Not provided';
            document.getElementById('detailBlood').textContent = member.blood_group || 'O+';
            const addr = typeof member.address === 'object' ? (member.address.full || `${member.address.flat || ''}, ${member.address.area || ''}, ${member.address.district || ''}`) : member.address;
            document.getElementById('detailAddress').textContent = addr;

            // Emergency Contact (Prominent Section)
            if (member.emergency_contact && typeof member.emergency_contact === 'object' && (member.emergency_contact.name || member.emergency_contact.phone)) {
                const eName = member.emergency_contact.name || 'Family Contact';
                const eRel = member.emergency_contact.relation || 'Emergency Contact';
                const ePhone = member.emergency_contact.phone || '';
                
                if (document.getElementById('detailEmergencyName')) document.getElementById('detailEmergencyName').textContent = eName;
                if (document.getElementById('detailEmergencyRelation')) document.getElementById('detailEmergencyRelation').textContent = eRel;
                if (document.getElementById('detailEmergencyPhone')) document.getElementById('detailEmergencyPhone').textContent = ePhone || '--';
                if (document.getElementById('detailEmergencyCallBtn')) {
                    document.getElementById('detailEmergencyCallBtn').href = ePhone ? `tel:${ePhone}` : '#';
                    document.getElementById('detailEmergencyCallBtn').style.display = ePhone ? 'inline-flex' : 'none';
                }
            } else {
                if (document.getElementById('detailEmergencyName')) document.getElementById('detailEmergencyName').textContent = 'Not provided';
                if (document.getElementById('detailEmergencyRelation')) document.getElementById('detailEmergencyRelation').textContent = 'None';
                if (document.getElementById('detailEmergencyPhone')) document.getElementById('detailEmergencyPhone').textContent = '--';
                if (document.getElementById('detailEmergencyCallBtn')) document.getElementById('detailEmergencyCallBtn').style.display = 'none';
            }

            // Diabetes Profile
            document.getElementById('detailDiabetesType').textContent = member.diabetes_type || 'Type 2 Diabetes';
            document.getElementById('detailDuration').textContent = member.diagnosis_duration || 'Newly Diagnosed';
            document.getElementById('detailAllergies').textContent = member.allergies || 'None';

            // Plan & Staff
            document.getElementById('detailPlan').textContent = `${member.plan} (₹${member.amount} • ${member.payment_mode})`;
            document.getElementById('detailValidity').textContent = `${member.validity_start || '2026-01-12'} to ${member.validity_end || '2027-01-11'}`;
            document.getElementById('detailAssignedHW').textContent = member.assigned_hw_name || 'Priya Sharma (YES-HW-104)';
            document.getElementById('detailAssignedFW').textContent = member.assigned_fw_name || 'Amit Verma (YES-FW-208)';

            // Populate Edit Modal Inputs
            if (document.getElementById('editFullName')) document.getElementById('editFullName').value = member.full_name || '';
            if (document.getElementById('editMobile')) document.getElementById('editMobile').value = member.mobile || '';
            if (document.getElementById('editEmail')) document.getElementById('editEmail').value = member.email || '';
            if (document.getElementById('editDiabetesType')) document.getElementById('editDiabetesType').value = member.diabetes_type || 'Type 2 Diabetes';
            if (document.getElementById('editAllergies')) document.getElementById('editAllergies').value = member.allergies || '';
            if (document.getElementById('editEmergencyName')) document.getElementById('editEmergencyName').value = (member.emergency_contact && member.emergency_contact.name) || '';
            if (document.getElementById('editEmergencyRelation')) document.getElementById('editEmergencyRelation').value = (member.emergency_contact && member.emergency_contact.relation) || '';
            if (document.getElementById('editEmergencyPhone')) document.getElementById('editEmergencyPhone').value = (member.emergency_contact && member.emergency_contact.phone) || '';

            // Vitals Table
            const vitalsTbody = document.getElementById('memberVitalsTableBody');
            if (vitalsTbody) {
                if (member.vitals_history && member.vitals_history.length > 0) {
                    vitalsTbody.innerHTML = member.vitals_history.map(v => `
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-3 font-bold text-slate-800">${v.date}</td>
                            <td class="p-3 font-mono font-bold text-amber-700">${v.fasting_sugar}</td>
                            <td class="p-3 font-mono font-bold text-rose-600">${v.pp_sugar}</td>
                            <td class="p-3 font-bold text-emerald-700">${v.hba1c || '--'}</td>
                            <td class="p-3 font-mono text-slate-700">${v.bp || '--'}</td>
                            <td class="p-3 text-slate-700">${v.weight || '--'}</td>
                            <td class="p-3 text-[11px] text-slate-500">${v.recorded_by || 'HW Staff'}</td>
                        </tr>
                    `).join('');
                } else {
                    vitalsTbody.innerHTML = `<tr><td colspan="7" class="p-6 text-center text-slate-400">No vitals history recorded yet. Click "+ Log New Reading" to add.</td></tr>`;
                }
            }

            // Bookings Table
            const allBookings = window.YesCareStore.getBookings();
            const memberBookings = allBookings.filter(b => String(b.member_id) === String(member.id) || b.member_name.toLowerCase() === member.full_name.toLowerCase());
            const bookingsTbody = document.getElementById('memberBookingsTableBody');
            if (bookingsTbody) {
                if (memberBookings.length > 0) {
                    bookingsTbody.innerHTML = memberBookings.map(b => `
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-3 font-mono font-bold text-slate-800 text-[11px]">${b.id}</td>
                            <td class="p-3 font-medium text-slate-800">${b.test_type}</td>
                            <td class="p-3 text-slate-600">${b.booking_date} • ${b.booking_time}</td>
                            <td class="p-3 text-slate-600">${b.assigned_hw_name}</td>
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
                    bookingsTbody.innerHTML = `<tr><td colspan="6" class="p-6 text-center text-slate-400">No appointments scheduled yet for this patient.</td></tr>`;
                }
            }

            // Finance Ledger Table
            const allTx = window.YesCareStore.getFinanceTransactions();
            const memberTx = allTx.filter(t => String(t.member_id) === String(member.id) || (t.payer_name && t.payer_name.toLowerCase().includes(member.full_name.toLowerCase())));
            const financeTbody = document.getElementById('memberFinanceTableBody');
            if (financeTbody) {
                if (memberTx.length > 0) {
                    financeTbody.innerHTML = memberTx.map(t => `
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-3 font-mono font-bold text-slate-800 text-[11px]">${t.id}</td>
                            <td class="p-3 text-slate-600">${t.date}</td>
                            <td class="p-3 font-medium text-slate-800">${t.description}</td>
                            <td class="p-3 font-bold text-emerald-700 font-mono">+ ₹${Number(t.amount).toLocaleString('en-IN')}</td>
                            <td class="p-3 text-slate-600">${t.payment_mode}</td>
                            <td class="p-3 font-mono text-[11px] text-slate-500">${t.receipt_no}</td>
                            <td class="p-3"><span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700">Settled</span></td>
                        </tr>
                    `).join('');
                } else {
                    financeTbody.innerHTML = `<tr><td colspan="7" class="p-6 text-center text-slate-400">No invoices recorded for this member.</td></tr>`;
                }
            }
        }

        function updateMemberStatusAction(status) {
            if (window.YesCareStore) {
                window.YesCareStore.updateMember(currentMemberId, { status: status });
                showAdminToast(`Member status changed to ${status.toUpperCase()}`);
                renderMemberDetail();
            }
        }

        async function handleSaveMemberEdit(e) {
            e.preventDefault();
            if (!window.YesCareStore) return;
            const updates = {
                full_name: document.getElementById('editFullName').value,
                mobile: document.getElementById('editMobile').value,
                email: document.getElementById('editEmail').value,
                diabetes_type: document.getElementById('editDiabetesType').value,
                allergies: document.getElementById('editAllergies').value,
                emergency_contact: {
                    name: document.getElementById('editEmergencyName').value,
                    relation: document.getElementById('editEmergencyRelation').value,
                    phone: document.getElementById('editEmergencyPhone').value
                }
            };
            try {
                await window.YesCareStore.saveMemberUpdate(currentMemberId, updates);
                closeAdminModal('editMemberModal');
                showAdminToast("Member profile updated successfully!");
                renderMemberDetail();
            } catch (err) {
                showAdminToast(err.message || "Failed to update profile.", false);
            }
        }

        async function handleSaveVitals(e) {
            e.preventDefault();
            if (!window.YesCareStore) return;
            const vitals = {
                date: document.getElementById('vitalDate').value,
                fasting_sugar: document.getElementById('vitalFasting').value,
                pp_sugar: document.getElementById('vitalPP').value,
                hba1c: document.getElementById('vitalHbA1c').value || '--',
                bp: document.getElementById('vitalBP').value || '--',
                weight: document.getElementById('vitalWeight').value || '--',
                recorded_by: 'Priya Sharma (HW Staff)'
            };
            try {
                await window.YesCareStore.saveMemberVitals(currentMemberId, vitals);
                closeAdminModal('addVitalsModal');
                e.target.reset();
                showAdminToast("Vitals entry recorded successfully!");
                renderMemberDetail();
            } catch (err) {
                showAdminToast(err.message || "Failed to save vitals.", false);
            }
        }



        document.addEventListener('DOMContentLoaded', () => {
            renderMemberDetail();
            window.addEventListener('yes-store-updated', renderMemberDetail);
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
