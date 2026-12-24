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


                i.fa{
            font-size: 28px;
        }
        i.fa.fa-toggle-on {
    color: green;
}
i.fa.fa-toggle-off {
    color: red;
}
.select2-container--default .select2-selection--multiple {
    background-color: #f8fafc !important;
    border: 1px solid #aaaaaa59 !important;
    border-radius: 8px !important;
    padding-bottom: 15px !important;
    line-height: 25px !important;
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
                        <span class="text-brand-green font-bold">Health Workers</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Health Workers</h1>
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
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Health Worker Records</h2>
                    <p id="memberCountText" class="text-xs text-slate-500 mt-0.5">Loading enrolled health worker...</p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
                    <button onclick="openAdminModal('addUserModal')" class="px-4 py-2 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto">
                        <i class="fas fa-plus"></i> Add New Health Worker
                    </button>
                </div>
            </div>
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
                        <a href="{{ url('centre/health-worker-list') }}" class="px-4 py-2 rounded-xl bg-brand-red hover:bg-brand-red-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto" style="background: red !important;">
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
                                    <a href="{{ url('centre/health-worker-detail') }}/{{ $value->id }}" class="px-3.5 py-1.5 bg-brand-green text-white hover:bg-brand-green-hover rounded-lg text-[11px] font-bold transition-all shadow-xs inline-flex items-center gap-1">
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
    <div id="addUserModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200 custom-scrollbar">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white/95 backdrop-blur-xs z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-brand-green flex items-center justify-center font-bold text-base"><i class="fas fa-user-plus"></i></div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add Health Worker (HW)</h3>
                        <p class="text-xs text-slate-500">Register nursing officer for home checkups & testing</p>
                    </div>
                </div>
                <button onclick="closeAdminModal('addUserModal')" class="text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-100"><i class="fas fa-times"></i></button>
            </div>

            <form id="userform" method="post" class="p-6 space-y-5">
                @csrf
                <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-xs flex items-center justify-center">1</span>
                            <span data-lang="hi">व्यक्तिगत जानकारी (Personal Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
                        </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Name *</label>
                            <input type="text" name="name" required placeholder="Name" class="admin-modal-control">
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-name"></label>

                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                            <input type="text" name="email" required placeholder="Email" class="admin-modal-control">
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-email"></label>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Phone *</label>
                            <input type="tel" name="phone" required placeholder="10-digit mobile number" minlength="10" maxlength="10" class="admin-modal-control font-mono">
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-phone"></label>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Password *</label>
                            <input type="text" name="password" required class="admin-modal-control font-mono" placeholder="Enter password">
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-password"></label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-1 gap-4">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Assign Pincodes *</label>
                            <select class="admin-modal-control font-mono" name="pincodes[]" id="pincodes" multiple="multiple">
                            </select>
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-pincodes"></label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Gender *</label>
                            <select class="admin-modal-control font-mono" name="gender">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-gender"></label>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Status *</label>
                            <select class="admin-modal-control font-mono" name="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <label class="block text-xs font-bold text-slate-700 mb-1 error error-status"></label>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-xs flex items-center justify-center">2</span>
                            <span data-lang="hi">पता संबंधी जानकारी (Address Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Address Information</span>
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पूरा पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Full Address*</label>
                                <textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required></textarea>
                                <p class="help-block text-danger error-address"></p>

                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फ्लैट / मकान नं.</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Flat / House No.</label>
                                    <input type="text" name="flat" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">क्षेत्र / इलाका</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Area</label>
                                    <input type="text" name="area" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लैंडमार्क</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Landmark</label>
                                    <input type="text" name="landmark" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">शहर / ज़िला*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">City*</label>
                                    <input type="text" name="city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-city"></p>

                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">राज्य*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">State*</label>
                                    <input type="text" name="state" value="Uttar Pradesh" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-state"></p>

                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode*</label>
                                    <input type="text" name="pincode" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-pincode"></p>

                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पते का प्रकार</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Address Type</label>
                                    <select name="address_type" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue bg-white text-sm">
                                        <option value="1">Home</option>
                                        <option value="2">Office</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeAdminModal('addUserModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" id="saveCentreUser" class="px-6 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green cursor-pointer">Save</button>
                </div>
            </form>
        </div>
    </div>
    @include('admin.centre_footer')
    <script>
    $(document).ready(function () {
        $('#pincodes').select2({
            tags: true,
            tokenSeparators: [',', ' '],
            placeholder: 'Enter pincode and select',
            width: '100%',
            createTag: function (params) {

                let term = $.trim(params.term);

                if (term === '') {
                    return null;
                }

                // Only 6 digit pincode allowed
                if (!/^[0-9]{6}$/.test(term)) {
                    return null;
                }

                return {
                    id: term,
                    text: term,
                    newTag: true
                };
            }
        });
    });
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
    $('body').on('click','#saveCentreUser',function(e){

        e.preventDefault();

        var formData = new FormData($('#userform')[0]);

                $.ajax({

                    type:'POST',

                    url:"save-centre-hw",

                    data: formData,

                    processData:false,

                    contentType:false,

                    headers: {
                    'X-CSRF-TOKEN': document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute('content')
                    },

                    success:function(res){

                        var res = JSON.parse(res);

                        if(res.status == true)

                        {
                        document.getElementById("userform").reset();

                            Swal.fire({

                                title: 'Success!',

                                text: res.msg,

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

                                title: 'Error!',

                                text: res.msg,

                                icon: 'error',

                                confirmButtonText: 'OK'

                            });

                        }

                    },

                    error:function(xhr){

                        $('.text-danger').html('');

                        if(xhr.status == 422){

                            $.each(xhr.responseJSON.errors, function(field, messages){

                                $('.error-' + field).html(messages[0]);

                            });

                        }

                        setTimeout(function () {

                            $('.error').html('');

                        }, 5000);


                    }

                });
    });
    </script>