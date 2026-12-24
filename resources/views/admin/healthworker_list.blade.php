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


                i.fa{
            font-size: 28px;
        }
        i.fa.fa-toggle-on {
    color: green;
}
i.fa.fa-toggle-off {
    color: red;
}
    </style>
</head>
<body class="bg-slate-50/80 text-slate-800 font-sans antialiased overflow-x-hidden selection:bg-brand-green selection:text-white min-h-screen flex flex-col">
<div class="flex-1 lg:pl-64 flex flex-col">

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
                        <span class="text-brand-green font-bold">Health Workers</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Health Workers</h1>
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
        <!-- Controls & Filters Bar -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <form method="get" action="">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2">
                    <div>
                        <select id="filterPlan" name="zip" class="admin-filter-control cursor-pointer">
                            <option value="">Pincode: All</option>
                            @foreach($pincode_list as $p)
                                <option value="{{ $p->zip }}">{{ $p->zip }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select id="cityPlan" name="city" class="admin-filter-control cursor-pointer">
                            <option value="">City: All</option>
                            @foreach($city_list as $p)
                                <option value="{{ $p->city }}">{{ $p->city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select id="filterStatus" name="status" class="admin-filter-control cursor-pointer">
                            <option value="">Status: All</option>
                            <option value="1">Active</option>
                            <option value="0">Inactive / Expired</option>
                        </select>
                    </div>
                <div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
                        <button class="px-4 py-2 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto">
                            Filter
                        </button>
                        <a href="{{ url('admin/health-worker-list') }}" class="px-4 py-2 rounded-xl bg-brand-red hover:bg-brand-red-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto" style="background: red !important;">
                            Reset
                        </a>
                    </div>
                </div>
            </div>
            </form>
        </div>

        <!-- Health Workers Table -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table id="dataTable" class="dataTable w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="p-4">Status</th>
                            <th class="p-4">Staff Code</th>
                            <th class="p-4">Healthcare Staff Demographics</th>
                            <th class="p-4">Contact & District Zone</th>
                            <th class="p-4">Operational Performance</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="hwTableBody" class="divide-y divide-slate-100 text-slate-700">
                        @foreach($healthworkerList as $value)
                                <tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    @if ($value->status == 1)
                                    <i title="Change Status" class="fa fa-toggle-on" onclick="confirmStatus('{{ $value->id }}',0);"></i>
                                    @else
                                    <i title="Change Status" class="fa fa-toggle-off" onclick="confirmStatus('{{ $value->id }}',1);"></i>
                                    @endif
                                </td>
                                <td class="p-4 font-mono font-bold text-slate-900">
                                    <span class="px-2 py-0.5 bg-blue-50 text-brand-blue rounded-md font-mono text-xs">HW-{{ $value->city }}-{{ $value->phone }}</span>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-blue-100 text-brand-blue flex items-center justify-center font-bold text-xs">
                                            {{ collect(explode(' ', trim($value->fname)))
                                                            ->filter()
                                                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                            ->join('') }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 text-xs">{{ $value->fname }}</p>
                                            <p class="text-[10px] text-slate-500">{{ $value->gender }} • {{ $value->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-4">
                                    <p class="font-mono font-bold text-slate-800">{{ $value->phone }}</p>
                                    <p class="text-[10px] text-slate-500 max-w-xs truncate" title="${addr}">{{ collect([$value->address,$value->flat,$value->area,$value->landmark,$value->city,$value->state,$value->zip])->filter(fn($item) => !empty($item))->implode(', ') }}</p>
                                </td>
                                <td class="p-4">
                                    <div class="flex items-center gap-3 text-xs">
                                        <span title="Assigned Patients" class="font-bold text-slate-800"><i class="fas fa-users text-slate-400 mr-1"></i>{{ $value->total_registered_users }}</span>
                                        <span title="Completed Visits" class="font-bold text-emerald-700"><i class="fas fa-check text-emerald-500 mr-1"></i>{{ $value->total_completed_bookings }}</span>
                                        <span title="Reports Uploaded" class="font-bold text-brand-blue"><i class="fas fa-file-medical text-blue-400 mr-1"></i>{{ $value->total_reports_uploaded }}</span>
                                    </div>
                                </td>
                                <td class="p-4 text-right">
                                    <a href="{{ url('admin/health-worker-detail') }}/{{ $value->id }}" class="px-3.5 py-1.5 bg-brand-green text-white hover:bg-brand-green-hover rounded-lg text-[11px] font-bold transition-all shadow-xs inline-flex items-center gap-1">
                                        <i class="fas fa-eye text-[10px]"></i> View Detail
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

    <!-- Modal: Add Health Worker -->
    <div id="addHWModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200 custom-scrollbar">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white/95 backdrop-blur-xs z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-blue-100 text-brand-blue flex items-center justify-center font-bold text-base"><i class="fas fa-user-nurse"></i></div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add Health Worker (HW)</h3>
                        <p class="text-xs text-slate-500">Register nursing officer for home checkups & testing</p>
                    </div>
                </div>
                <button onclick="closeAdminModal('addHWModal')" class="text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-100"><i class="fas fa-times"></i></button>
            </div>

            <form onsubmit="handleCreateHW(event)" class="p-6 space-y-4">
                <input type="hidden" name="_token" value="">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Mobile Number (10 Digits) *</label>
                        <input type="tel" name="mobile" required placeholder="10-digit mobile number" class="admin-modal-control font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Staff Full Name *</label>
                        <input type="text" name="name" required placeholder="e.g. Priya Sharma / Dr. Anjali" class="admin-modal-control">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="staff@yescare.org" class="admin-modal-control">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Gender *</label>
                        <select name="gender" class="admin-modal-control cursor-pointer">
                            <option value="Female">Female</option>
                            <option value="Male">Male</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Operating District *</label>
                        <select name="district" required class="admin-modal-control cursor-pointer">
                            <option value="Bahraich">Bahraich - 271801</option>
                            <option value="Lucknow">Lucknow - 226024</option>
                            <option value="Gonda">Gonda - 271001</option>
                            <option value="Shravasti">Shravasti - 271831</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Zone / Sector</label>
                        <input type="text" name="zone" placeholder="e.g. Bahraich Central & Raipur Raja" class="admin-modal-control">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Residential Address *</label>
                        <input type="text" name="address" required placeholder="Full street address, staff quarters, locality" class="admin-modal-control">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Qualification *</label>
                        <input type="text" name="qualification" required placeholder="e.g. B.Sc Nursing / Registered GNM" class="admin-modal-control">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Registration No</label>
                        <input type="text" name="reg_no" placeholder="e.g. UP-HW-88912" class="admin-modal-control font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Experience</label>
                        <input type="text" name="experience" placeholder="e.g. 4 Years" class="admin-modal-control">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Initial Duty Status</label>
                        <select name="duty_status" class="admin-modal-control cursor-pointer">
                            <option value="on_duty">On Duty</option>
                            <option value="standby">On Standby</option>
                            <option value="on_leave">On Leave</option>
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeAdminModal('addHWModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green cursor-pointer">Register Health Worker</button>
                </div>
            </form>
        </div>
    </div>
    @include('admin.footer')
    <script>
           function confirmStatus(id,status)
   {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Want to change status of this user?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, confirm!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                changeStatus(id,status);
            }else{
            Swal.fire({

                    title: 'Cancel!',

                    text: 'Action cancelled!',

                    icon: 'error',

                    confirmButtonText: 'OK'

                });
            }
        });
   }
   function changeStatus(id,status)
   {
      $.ajax({
             url: "{{ route('changestatus') }}",
             type: 'POST',
             data: {
                "_token": "{{ csrf_token() }}",
                 "userid":id,
                 "status":status
                },
             error: function() {
                swal("OOPS !", "Something is wrong !", "error");
             },
             success: function(data) {
                if(data == "Changed")
                {
                        Swal.fire({

                            title: 'Success!',

                            text: 'Status changed',

                            icon: 'success',

                            confirmButtonText: 'OK'

                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                }
                  else
                  {
                        Swal.fire({

                            title: 'Failed!',

                            text: 'Something went wrong',

                            icon: 'error',

                            confirmButtonText: 'OK'

                        });
                  }
             }
          });
   }
    </script>