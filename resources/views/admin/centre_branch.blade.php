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
        input[type="file"] {
    border: 1px solid lightgray;
    padding: 10px;
    width: 100%;
    margin-top: 8px;
}
i.fa.fa-toggle-on
{
    font-size: 20px;
    color: green;
}
i.fa.fa-toggle-off
{
    font-size: 20px;
    color: red;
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
                        <span class="text-brand-green font-bold">Manage Centre Branch</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight leading-tight">Manage Centre Branch</h1>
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
    
    <main class="flex-1 p-4 sm:p-12 lg:p-12 space-y-6 max-w-7xl w-full mx-auto">
        <!-- success msg showing here -->
        @if (session('error'))
        <div id="loginErrorAlert" class="p-3 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-semibold">{{ session('error') }}</div>
        @endif
        @if (session('success'))
        <div id="loginErrorAlert" class="p-3 rounded-xl bg-brand-green text-white border border-green-200 text-xs font-semibold">{{ session('success') }}</div>
        @endif
        <!-- success msg showing here -->

        <div class="bg-white rounded-3xl p-5 sm:p-12 border border-slate-200/80 shadow-2xs space-y-4">
        <h2 class="text-big font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span>Add new branch</span>
        </h2>
            @if(request()->id)
            <form method="post" action="{{ url('centre/update-centre-branch') }}">
                <input type="hidden" name="hidden_id" value="{{ $branch_detail->id }}">
            @else
            <form method="post" action="{{ url('centre/save-centre-branch') }}">
            @endif
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-1 gap-3 pt-2">
            <div class="space-y-4">
            <div class="grid grid-cols-2 sm:grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Branch Name*</label>
                    <input type="text" name="branch_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" value="@if(request()->id) {{ $branch_detail->branch_name }} @endif" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Phone*</label>
                    <input type="tel" name="phone" minlength="10" maxlength="10" value="@if(request()->id) {{ $branch_detail->phone }} @endif" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Address*</label>
                <textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>@if(request()->id) {{ $branch_detail->address }} @endif</textarea>
                <p class="help-block text-danger error-address"></p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-2 gap-2">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">City*</label>
                    <input type="text" name="city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" value="@if(request()->id) {{ $branch_detail->city }} @endif" required>
                    <p class="help-block text-danger error-city"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">State*</label>
                    <input type="text" name="state" value="@if(request()->id) {{ $branch_detail->state }} @endif" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                    <p class="help-block text-danger error-state"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pincode/Zip*</label>
                    <input type="text" name="zip" value="@if(request()->id) {{ $branch_detail->zip }} @endif" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                    <p class="help-block text-danger error-pincode"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Landmark</label>
                    <input type="text" name="landmark" value="@if(request()->id) {{ $branch_detail->landmark }} @endif" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                </div>
            </div>
        </div>

                <div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3 w-full sm:w-auto">
                        <button class="px-4 py-2 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold flex items-center justify-center gap-2 shadow-xs transition-all cursor-pointer w-full sm:w-auto">
                            @if(request()->id)
                            Update
                            @else
                            Save
                            @endif
                        </button>
                    </div>
                </div>
            </div>
            </form>
        </div>

        <!-- Bookings Table -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table id="dataTable" class="dataTable w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/80">
                        <tr>
                            <th class="p-4"></th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Phone</th>
                            <th class="p-4">Address</th>
                            <th class="p-4">City</th>
                            <th class="p-4">State</th>
                            <th class="p-4">Pincode</th>
                            <th class="p-4">Landmark</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bookingsTableBody" class="divide-y divide-slate-100 text-slate-700">
                        @foreach($branch_list as $value)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4">
                                @if ($value->status == 'Active')
                                <i title="Change Status" class="fa fa-toggle-on" onclick="confirmStatus('{{ $value->id }}','Inactive');"></i>
                                @else
                                <i title="Change Status" class="fa fa-toggle-off" onclick="confirmStatus('{{ $value->id }}','Active');"></i>
                                @endif
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900 text-xs">{{ $value->branch_name }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900 text-xs">{{ $value->phone }}</p>
                            </td>
                            <td class="p-4 font-mono font-bold text-slate-900">
                                <span class="px-2 py-0.5 bg-slate-100 rounded-md font-mono text-xs">{{ $value->address }}</span>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-900 text-xs">{{ $value->city }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-semibold text-slate-800 max-w-xs truncate">{{ $value->state }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-800">{{ $value->zip }}</p>
                            </td>
                            <td class="p-4">
                                <p class="font-bold text-slate-800">{{ $value->landmark }}</p>
                            </td>
                            <td>
                                @if ($value->status == 'Inactive')
                                <button class="btn btn-danger btn-sm">Inactive</button>
                                @else($value->status == 'Active')
                                <button class="btn btn-success btn-sm">Active</button>
                                @endif
                            </td>
                            <td class="p-4 text-centre">
                                <a href="{{ url('centre/edit-centre-branch') }}/{{ $value->id }}" class="px-3 py-1.5 bg-brand-green text-white hover:bg-brand-green-hover rounded-lg text-[11px] font-bold transition-all shadow-xs inline-flex items-center gap-1">
                                    <i class="fas fa-edit text-[10px]"></i> Edit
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
    setTimeout(function() {
        $("#loginErrorAlert").remove();
    }, 10000);
function confirmStatus(id,status)
{
        Swal.fire({
            title: 'Are you sure?',
            text: 'Want to change status of this branch?',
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
             url: "{{ route('change-branch-status') }}",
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
</script>