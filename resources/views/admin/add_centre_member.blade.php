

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
    <style>
        i.fa{
            font-size: 14px;
        }
        i.fa.fa-toggle-on {
    color: green;
}
i.fa.fa-toggle-off {
    color: red;
}
.error
{
    color:red;
}
.d-none
{
    display: none;
}
        #paymentLoader {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.65);
    z-index: 99999;
    display: flex;
    justify-content: center;
    align-items: center;
}

.loader-content {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    width: 320px;
}

.spinner {
    width: 45px;
    height: 45px;
    border: 5px solid #ddd;
    border-top-color: #007bff;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
    margin: 0 auto 15px;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>
</head>
<body class="bg-slate-50/80 text-slate-800 font-sans antialiased overflow-x-hidden selection:bg-brand-green selection:text-white min-h-screen flex flex-col">
        <div id="paymentLoader" style="display:none;">
    <div class="loader-content">
        <div class="spinner"></div>
        <h5>Processing Payment...</h5>
        <p>Please wait, do not refresh or close this page.</p>
    </div>
</div>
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
                        <span class="text-brand-green font-bold">Members</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Members</h1>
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
        <!-- Controls & Filters Bar -->
        <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200/80 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Enrol New Diabetic Patient</h2>
                    <p id="memberCountText" class="text-xs text-slate-500 mt-0.5">Add patient profile to YES Care Foundation...</p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
                    <a href="{{ url('centre/member-list') }}" class="px-4 py-2 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto">
                        <i class="fas fa-plus"></i> Go To Member List
                    </a>
                </div>
            </div>
        </div>

        <!-- Members Table (Fully Synced Columns & Dynamic Rendering) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto p-8 sm:p-12">
<form method="post" action="#" id="registerForm" class="space-y-8">
    @csrf

    <input type="hidden" name="registered_by" value="0">
    <input type="hidden" name="payment_method" value="Online">

    <!-- Section 1: Select Package -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">पैकेज चुनें (Select Package)*</span>
            <span data-lang="en" class="hide-lang opacity-0">Select Package*</span>
        </h3>

        <select class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green bg-white transition-all text-sm"
                name="package" id="package" onchange="show_hide_family_member_div();" required>
            <option value="">Select a package...</option>
            @foreach($member_package as $m)
                <option data-desc="{{ $m->description }}" value="{{ $m->id }}"
                        data-price="{{ $m->offer_price }}"
                        @if(@$_GET['type'] == $m->description) selected @endif>
                    {{ $m->name }} (₹{{ $m->offer_price }})
                </option>
            @endforeach
        </select>
        <p class="help-block text-danger error-package"></p>
    </div>

    <!-- Section 2: Personal Information -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">व्यक्तिगत जानकारी (Personal Information)</span>
            <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">मोबाइल नंबर*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Mobile Number*</label>
                <input type="tel" id="mobile" name="phone"
                       inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       oninput="validateMobile(this)" required>
                <p class="help-block text-danger error-phone"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पूरा नाम*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Full Name*</label>
                <input type="text" name="fname"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       required>
                <p class="help-block text-danger error-fname"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">ईमेल पता</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Email Address</label>
                <input type="email" name="email"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लिंग (Gender)*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Gender*</label>
                <select name="gender"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green bg-white text-sm"
                        required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
                <p class="help-block text-danger error-gender"></p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">उम्र</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Age</label>
                <input type="number" name="age"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>
        </div>
    </div>

    <!-- Section 3: Family Information -->
    <div class="space-y-4 familymemberdiv d-none">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>

            <span data-lang="hi">परिवार के सदस्यों की जानकारी</span>
            <span data-lang="en" class="hide-lang opacity-0">Family Information</span>

            <span id="familyMemberCount" class="px-2 py-1 rounded-full bg-brand-green/10 text-brand-green text-xs font-bold">
                0 Member
            </span>
        </h3>

        <p class="text-sm text-slate-600" data-lang="hi">
            अपने परिवार के अन्य सदस्यों का नाम, उम्र और लिंग जोड़ें। यह जानकारी देना वैकल्पिक है।
        </p>
        <p class="text-sm text-slate-600 hide-lang opacity-0" data-lang="en">
            Add the name, age and gender of your family members. This information is optional.
        </p>

        <div id="familyMembers" class="space-y-4"></div>

        <button type="button" id="addFamilyMember"
                class="inline-flex items-center gap-2 px-4 py-3 rounded-xl border border-brand-green text-brand-green font-bold text-sm hover:bg-brand-green/5 transition-all">
            <span>+</span>
            <span data-lang="hi">परिवार का सदस्य जोड़ें</span>
            <span data-lang="en" class="hide-lang opacity-0">Add Family Member</span>
        </button>
    </div>


        <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">पता संबंधी जानकारी (Address Information)</span>
            <span data-lang="en" class="hide-lang opacity-0">Address Information</span>
        </h3>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पता*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Address*</label>
                <textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required></textarea>
                <p class="help-block text-danger error-address"></p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-1 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फ्लैट/मकान नंबर</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Flat/House No</label>
                    <input type="text" name="flat" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                    <p class="help-block text-danger error-city"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">क्षेत्र</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Area</label>
                    <input type="text" name="area" value="" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                    <p class="help-block text-danger error-state"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">शहर / ज़िला*</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">City*</label>
                    <input type="text" name="city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                    <p class="help-block text-danger error-city"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">राज्य*</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">State*</label>
                    <input type="text" name="state" value="" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                    <p class="help-block text-danger error-state"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड*</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode*</label>
                    <input type="text" name="pincode" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                    <p class="help-block text-danger error-pincode"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लैंडमार्क</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Landmark</label>
                    <input type="text" name="landmark" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                </div>
            </div>
        </div>
    </div>

    <!-- Section 4: Medical Information -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">चिकित्सा संबंधी जानकारी (Medical Information)</span>
            <span data-lang="en" class="hide-lang opacity-0">Medical Information</span>
        </h3>

        <div class="space-y-4">
            <div class="duration_of_diabetes d-none">
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">आपको शुगर कब से है?</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Since when do you have diabetes?</label>
                <input type="text" name="duration_of_diabetes"
                       placeholder="e.g. 2 years / 6 months"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">कोई अन्य बीमारी?</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Any other illness?</label>
                <input type="text" name="other_medical_conditions"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">कोई एलर्जी?</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Any allergies?</label>
                <input type="text" name="have_any_allergies"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>
        </div>
    </div>

    <!-- Section 5: Security -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">सुरक्षा (Security)</span>
            <span data-lang="en" class="hide-lang opacity-0">Security</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Password*</label>
                <input type="password" name="password"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       required>
                <p class="help-block text-danger error-password"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड की पुष्टि करें*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Confirm Password*</label>
                <input type="password" name="confirm_password"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       required>
                <p class="help-block text-danger error-confirm_password"></p>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions -->
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="agree" value="1" id="privacy-mb" class="mt-1 accent-brand-orange rounded cursor-pointer" required>
                        <label for="privacy-mb" class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">गोपनीयता नीति (Privacy Policy)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">Privacy Policy</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-agree"></p>
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="terms" value="1" id="terms-mb" class="mt-1 accent-brand-orange rounded cursor-pointer" required>

                        <label class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a class="text-brand-orange font-bold hover:underline" onclick="gototerms();" style="cursor:pointer;">नियम और शर्तें (Terms & Conditions)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a class="text-brand-orange font-bold hover:underline" onclick="gototerms();" style="cursor:pointer;">Terms & Conditions</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-terms"></p>

    <!-- Submit Button -->
    <button type="submit" id="rzp-centre-member"
            class="w-full bg-brand-green text-white font-bold text-base py-4 rounded-full hover:bg-brand-green-hover shadow-glow-green hover:scale-[0.99] active:scale-95 transition-all">
        <span data-lang="hi">अभी पंजीकरण करें (Register Now)</span>
        <span data-lang="en" class="hide-lang opacity-0">Register Now</span>
    </button>
</form>
            </div>
        </div>
    </main>
    </div>
    @include('admin.centre_footer')


    <script>
$(document).ready(function () {
    let familyIndex = 0;

    $('#addFamilyMember').on('click', function () {
        const index = familyIndex++;

        const html = `
            <div class="family-member border border-slate-200 rounded-xl p-4 space-y-4 family_member_div">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <h4 class="font-bold text-slate-900 text-sm">
                        Family Member ${index + 1}
                    </h4>

                    <button type="button"
                            class="removeFamilyMember text-red-600 text-sm font-semibold">
                        Remove
                    </button>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Full Name*
                    </label>
                    <input type="text"
                           name="family_members[${index}][name]"
                           maxlength="255"
                           placeholder="Enter full name"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                           required>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Age*
                        </label>
                        <input type="number"
                               name="family_members[${index}][age]"
                               min="0" max="120"
                               placeholder="Enter age"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                               required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Gender*
                        </label>
                        <select name="family_members[${index}][gender]"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green bg-white text-sm"
                                required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            <input type="hidden" name="family_members[${index}][is_parent]" value="No">
        `;

        $('#familyMembers').append(html);
        $("#familyMemberCount").text(familyIndex+" Member");
    });

    $(document).on('click', '.removeFamilyMember', function () {
        $(this).closest('.family-member').remove();
        familyIndex = familyIndex-1;
        $("#familyMemberCount").text(familyIndex+" Member");
    });
});

function show_hide_family_member_div()
{
    var package_desc = $('#package').find(':selected').data('desc');
    if(package_desc == 'bachat-card')
    {
        $('#familyMembers').html('');
        $(".familymemberdiv").removeClass('d-none');
        $(".duration_of_diabetes").addClass('d-none');
    }
    else
    {
        $(".familymemberdiv").addClass('d-none');
        $(".duration_of_diabetes").removeClass('d-none');
        $('#familyMembers').html('');
    }
}

function gototerms()
{
    var package = $('#package option:selected').data('desc');
    var url = "https://yescarefoundation.org/diagnostic-centre/term-condition";

    if (package == 'diabetic-care') {
        url = "https://yescarefoundation.org/diabetic-care/term-condition";
    } else if (package == 'diabetic') {
        url = "https://yescarefoundation.org/diabetic/term-condition";
    } else if (package == 'pre-diabetic') {
        url = "https://yescarefoundation.org/pre-diabetic/term-condition";
    } else if (package == 'bachat-card') {
        url = "https://yescarefoundation.org/bachat-card/term-condition";
    } else if (package == 'anual-health-care') {
        url = "https://yescarefoundation.org/anual-health-care/term-condition";
    }else{
        url = "https://yescarefoundation.org/term-condition";
    }

    window.open(url, '_blank');
}
</script>