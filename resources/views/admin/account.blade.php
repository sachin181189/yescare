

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
                        <span class="text-brand-green font-bold">Account</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Account</h1>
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
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Save account details</h2>
                    <p id="memberCountText" class="text-xs text-slate-500 mt-0.5">Update/Save account detail to YES Care Foundation...</p>
                </div>
            </div>
        </div>

        <!-- Members Table (Fully Synced Columns & Dynamic Rendering) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto p-8 sm:p-12">
                <form method="post" action="#" id="accountDetailsForm" class="space-y-8">
                    @csrf
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center">
                                <i class="fa fa-arrow-right"></i>
                            </span>
                            <span data-lang="hi">बैंक खाता विवरण (Bank Account Details)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Bank Account Details</span>
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <!-- Account Holder Name -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">खाताधारक का नाम*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Account Holder Name*</label>
                                <input type="text" name="account_holder_name" value="{{ $bank_details->account_holder_name??'' }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                                    required @if($bank_details) disabled @endif>
                                <p class="help-block text-danger error-account_holder_name"></p>
                            </div>

                            <!-- Account Number -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">बैंक खाता संख्या*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Account Number*</label>
                                <input type="text" name="account_number" id="account_number" value="{{ $bank_details->account_number??'' }}"
                                    inputmode="numeric"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                                    required @if($bank_details) disabled @endif>
                                <p class="help-block text-danger error-account_number"></p>
                            </div>

                            <!-- Confirm Account Number -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">खाता संख्या दोबारा दर्ज करें*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Confirm Account Number*</label>
                                <input type="text" name="account_number_confirmation" value="{{ $bank_details->account_number??'' }}"
                                    inputmode="numeric"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                                    required @if($bank_details) disabled @endif>
                                <p class="help-block text-danger error-account_number_confirmation"></p>
                            </div>

                            <!-- IFSC Code -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">IFSC कोड*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">IFSC Code*</label>
                                <input type="text" name="ifsc_code" value="{{ $bank_details->ifsc_code??'' }}"
                                    maxlength="11"
                                    style="text-transform: uppercase;"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                                    required @if($bank_details) disabled @endif>
                                <p class="help-block text-danger error-ifsc_code"></p>
                            </div>

                            <!-- Bank Name -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">बैंक का नाम*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Bank Name*</label>
                                <input type="text" name="bank_name" value="{{ $bank_details->bank_name??'' }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                                    required @if($bank_details) disabled @endif>
                                <p class="help-block text-danger error-bank_name"></p>
                            </div>

                            <!-- Branch Name -->
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">बैंक शाखा (Branch Name)</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Branch Name</label>
                                <input type="text" name="branch_name" value="{{ $bank_details->branch_name??'' }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm" @if($bank_details) disabled @endif>
                            </div>

                            <!-- UPI ID -->
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">UPI ID (वैकल्पिक)</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">UPI ID (Optional)</label>
                                <input type="text" name="upi_id" value="{{ $bank_details->upi_id??'' }}"
                                    placeholder="example@upi"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm" @if($bank_details) disabled @endif>
                                <p class="help-block text-danger error-upi_id"></p>
                            </div>

                        </div>
                    </div>
                    @if(!$bank_details)
                    <button type="submit" id="save-account-details"
                        class="disabled w-full bg-brand-green text-white font-bold text-base py-4 rounded-full hover:bg-brand-green-hover shadow-glow-green hover:scale-[0.99] active:scale-95 transition-all">
                        <span data-lang="hi">बैंक विवरण सुरक्षित करें (Save Account Details)</span>
                        <span data-lang="en" class="hide-lang opacity-0">Save Account Details</span>
                    </button>
                    @endif

                </form>
            </div>
        </div>
    </main>
    </div>
    @include('admin.centre_footer')