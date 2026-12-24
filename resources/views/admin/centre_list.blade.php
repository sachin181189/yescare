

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
    <style>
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
                        <span class="text-brand-green font-bold">Diagnostic Centres</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Diagnostic Centres</h1>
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
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Diagnostic Centre Records</h2>
                    <p id="CentreCountText" class="text-xs text-slate-500 mt-0.5">Loading enrolled Diagnostic Centres...</p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
                    <button onclick="openAdminModal('addCentreModal')" class="px-4 py-2 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto">
                        <i class="fas fa-plus"></i> Add New Diagnostic Centre
                    </button>
                </div>
            </div>

            <!-- Filters Grid with Exact Matched Input & Dropdown Styling -->
        </div>

        <!-- Members Table (Fully Synced Columns & Dynamic Rendering) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table id="membersTable" class="dataTable w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="p-4">Status</th>
                            <th class="p-4">ID</th>
                            <th class="p-4">Centre Name</th>
                            <th class="p-4">Contact & Structured Address</th>
                            <th class="p-4">Owner Name</th>
                            <th class="p-4">Type</th>
                            <th class="p-4">Assigned staff</th>
                            <th class="p-4">Registration Copy</th>
                            <th class="p-4">Action</th>
                        </tr>
                    </thead>
                    <tbody id="membersTableBody" class="divide-y divide-slate-100 text-slate-700">
                        @php
                                        $i = 1;
                                        @endphp
                                        @foreach($centre as $value)
                                            <tr class="hover:bg-slate-50 transition-colors">
                                                <td class="p-4">
                                                @if ($value->status == 'Active')
                                                <i title="Change Status" class="fa fa-toggle-on" onclick="confirmStatus('{{ $value->id }}','Inactive');"></i>
                                                @else
                                                <i title="Change Status" class="fa fa-toggle-off" onclick="confirmStatus('{{ $value->id }}','Active');"></i>
                                                @endif
                                                </td>
                                                <td class="p-4 font-mono font-bold text-slate-900"><span class="px-2 py-0.5 bg-slate-100 rounded-md font-mono text-xs">{{ $i }}</span></td>
                                                <td class="p-4">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-8 h-8 rounded-full bg-emerald-100 text-brand-green flex items-center justify-center font-bold text-xs">{{ collect(explode(' ', trim($value->centre_name)))
                                                            ->filter()
                                                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                                            ->join('') }}</div>
                                                        <div>
                                                            <p class="font-bold text-slate-900 text-xs">{{ $value->centre_name }}</p>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <p class="font-mono font-bold text-slate-800">{{ $value->phone }}</p>
                                                    <p class="text-[10px] text-slate-500 max-w-xs truncate" title="${addr}">{{ collect([$value->address,$value->city,$value->state,$value->zip,$value->landmark])->filter(fn($item) => !empty($item))->implode(', ') }}</p>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        {{ $value->centre_owner_name }}
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        {{ $value->type }}
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        @if($value->staff_list != null)
                                                            @foreach($value->staff_list as $sl)
                                                            <button class="px-2 py-1 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold flex items-center justify-center gap-1 shadow-xs transition-all cursor-pointer w-full sm:w-auto" onclick="confirmDelete({{ $sl['id'] }},{{ $value->id }});">{{ $sl['name'] }}
                                                                <i class="fas fa-times" style="color:red;"></i>
                                                            </button>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        @if(!empty($value->registration_copy))
                                                        <a href="{{ URL::asset('yes/registration_copy') }}/{{ $value->registration_copy }}" download><i class="fa fa-download"></i></a>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="p-4">
                                                    <div class="flex flex-col items-start gap-1">
                                                        <a href="#" onclick="openCentreModal({{ $value->id }},'assignStaff')"><i class="fa fa-user-plus" title="Assign Staff"></i></a>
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

    <!-- Modal: Add New Member (Fully Matched Inputs & Dropdowns) -->
    <div id="addCentreModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200 custom-scrollbar">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white/95 backdrop-blur-xs z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-emerald-100 text-brand-green flex items-center justify-center font-bold text-base"><i class="fas fa-user-plus"></i></div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Add diagnostic centre</h3>
                        <p class="text-xs text-slate-500">Add patient profile to YES Care Foundation</p>
                    </div>
                </div>
                <button onclick="closeAdminModal('addCentreModal')" class="text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-100"><i class="fas fa-times"></i></button>
            </div>

            <form id="centreform" method="post" class="p-6 space-y-5">
                @csrf
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">1. Centre Demographics</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Centre Name *</label>
                            <input type="text" name="centre_name" required placeholder="Centre Name" class="admin-modal-control">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Owner Name *</label>
                            <input type="text" name="centre_owner_name" required placeholder="Owner Name" class="admin-modal-control">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Phone*</label>
                            <input type="tel" name="phone" required placeholder="10-digit mobile number" minlength="10" maxlength="10" class="admin-modal-control font-mono">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Registration Copy</label>
                            <input type="file" name="registration_copy" class="admin-modal-control font-mono">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Type *</label>
                            <select name="type" id="type" required class="admin-modal-control cursor-pointer">
                                    <option value="Diagnostic centre">Diagnostic centre</option>
                                    <option value="Medical store">Medical store</option>
                                    <option value="Hospital">Hospital</option>
                                    <option value="Doctor clinic">Doctor clinic</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 pt-3 border-t border-slate-100">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400">2. Structured Residential Address</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Address *</label>
                            <input type="text" name="address" required placeholder="e.g. Flat 80 / House 12 / Village Raipur" class="admin-modal-control">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">City *</label>
                            <input type="text" name="city" required placeholder="e.g. Raipur Raja / Aliganj" class="admin-modal-control">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">State</label>
                            <input type="text" name="state" placeholder="Uttar pradesh" class="admin-modal-control">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pincode *</label>
                            <input type="text" name="zip" required placeholder="6-digit PIN" class="admin-modal-control font-mono">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeAdminModal('addCentreModal')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" id="saveCentrebtn" class="px-6 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green cursor-pointer">Save</button>
                </div>
            </form>
        </div>
    </div>
        <!-- Modal: Schedule New Checkup -->
    <div id="assignStaff" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-3xl max-w-lg w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-slate-200 custom-scrollbar">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between sticky top-0 bg-white/95 backdrop-blur-xs z-10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center font-bold text-base"><i class="fas fa-calendar-plus"></i></div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Assign staff</h3>
                    </div>
                </div>
                <button onclick="closeAdminModal('assignStaff')" class="text-slate-400 hover:text-slate-700 p-2 rounded-xl hover:bg-slate-100"><i class="fas fa-times"></i></button>
            </div>

            <form class="p-6 space-y-4" id="assign_staff_form">
                @csrf
                <input type="hidden" name="centre_id" id="centre_id" value="">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Assigned Staff *</label>
                    <select name="assigned_staff[]" id="healthworker" required class="admin-modal-control cursor-pointer" multiple>
                        @foreach($staff_list as $s)
                            <option value="{{ $s->id }}">{{ $s->fname }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeAdminModal('assignStaff')" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold cursor-pointer">Cancel</button>
                    <button type="submit" id="assign_staff" class="px-6 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green cursor-pointer">Assign Staff</button>
                </div>
            </form>
        </div>
    </div>
    @include('admin.footer')


<script>
    function confirmDelete(user_id,centre_id)
   {
        Swal.fire({
            title: 'Are you sure?',
            text: 'Want to remove staff from centre?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, confirm!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                removeAssignStaff(user_id,centre_id);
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
   function removeAssignStaff(user_id,centre_id)
   {
      $.ajax({
             url: "{{ route('remove-assign-staff') }}",
             type: 'POST',
             data: {
                "_token": "{{ csrf_token() }}",
                 "user_id":user_id,
                 "centre_id":centre_id
                },
             error: function() {
                swal("OOPS !", "Something is wrong !", "error");
             },
             success: function(data) {
                if(data == "Removed")
                {
                        Swal.fire({

                            title: 'Success!',

                            text: 'Staff removed',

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
             url: "{{ route('change-centre-status') }}",
             type: 'POST',
             data: {
                "_token": "{{ csrf_token() }}",
                 "id":id,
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
   function openCentreModal(id,modalId)
   {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            $("#centre_id").val(id);
        }
        else{
            $("#centre_id").val('');
        }
   }

    $(document).ready(function () {
        $('#healthworker').select2({
            placeholder: 'Select health workers',
            allowClear: true,
            width: '100%'
        });
    });

   $('body').on('click','#saveCentrebtn',function(e){

    e.preventDefault();

    var formData = new FormData($('#centreform')[0]);

            $.ajax({

                type:'POST',

                url:"save-centre-data",

                data: formData,

                processData:false,

                contentType:false,

                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },

                success:function(res){

                    document.getElementById("centreform").reset();
                    var res = JSON.parse(res);

                    if(res.status == true)

                    {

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

                            title: 'Failed!',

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

                        $('.text-danger').html('');

                        $('.is-invalid').removeClass('is-invalid');

                    }, 5000);


                }

            });
});


$('body').on('click','#assign_staff',function(e){

    e.preventDefault();

    var formData = new FormData($('#assign_staff_form')[0]);

            $.ajax({

                type:'POST',

                url:"assign-staff",

                data: formData,

                processData:false,

                contentType:false,

                headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content')
                },

                success:function(res){

                    document.getElementById("centreform").reset();
                    var res = JSON.parse(res);

                    if(res.status == true)

                    {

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

                            title: 'Failed!',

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

                        $('.text-danger').html('');

                        $('.is-invalid').removeClass('is-invalid');

                    }, 5000);


                }

            });
});
</script>