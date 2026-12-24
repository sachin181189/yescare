
    @include('includes.header')
    <style>
        /* ==============================
   REFER YOUR FRIEND
================================ */

.refer-friend-card {
    width: 100%;
    box-sizing: border-box;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 22px 24px;

    background: #ffffff;

    border: 1px solid #e8edf3;

    border-radius: 16px;

    box-shadow: 0 5px 20px rgba(30, 50, 80, 0.06);

    transition: all 0.25s ease;
}

.refer-friend-card:hover {
    transform: translateY(-2px);

    box-shadow: 0 8px 25px rgba(30, 50, 80, 0.09);
}


/* Left Content */

.refer-friend-content {
    display: flex;
    align-items: center;

    gap: 15px;
}


/* Icon */

.refer-friend-icon {
    width: 52px;
    height: 52px;

    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 14px;

    background: #eef8e8;

    color: #58a82c;

    font-size: 21px;
}


/* Text */

.refer-friend-text h3 {
    margin: 0 0 5px;

    color: #101b35;

    font-size: 17px;

    font-weight: 700;
}

.refer-friend-text p {
    margin: 0;

    color: #718099;

    font-size: 13px;

    line-height: 1.5;
}


/* Button */

.refer-friend-btn {
    display: inline-flex;

    align-items: center;
    justify-content: center;

    gap: 7px;

    height: 42px;

    padding: 0 18px;

    border: none;

    border-radius: 9px;

    background: #58a82c;

    color: #ffffff;

    font-size: 13px;

    font-weight: 600;

    cursor: pointer;

    box-shadow: 0 5px 15px rgba(88, 168, 44, 0.20);

    transition: all 0.2s ease;
}

.refer-friend-btn:hover {
    background: #4b9624;

    transform: translateY(-1px);

    box-shadow: 0 7px 18px rgba(88, 168, 44, 0.25);
}

.refer-friend-btn i {
    font-size: 12px;
}


/* ==============================
   MOBILE
================================ */

@media (max-width: 576px) {

    .refer-friend-card {
        flex-direction: column;

        align-items: flex-start;

        gap: 18px;

        padding: 18px;
    }

    .refer-friend-btn {
        width: 100%;
    }
}
    </style>
    <main class="min-h-screen py-8 sm:py-10 px-3 sm:px-6 lg:px-8 max-w-7xl mx-auto">

        <!-- Refer Your Friend -->
        <div class="refer-friend-card" style="margin-bottom: 5px;">

            <div class="refer-friend-content">

                <div class="refer-friend-icon">
                    <i class="fas fa-user-friends"></i>
                </div>

                <div class="refer-friend-text">
                    <h3>Refer Your Friend</h3>
                    <p>
                        Invite your friends and family to join
                        YES Care Foundation.
                    </p>
                </div>

            </div>

            <button type="button" class="refer-friend-btn" onclick="copyReferralUrl()">
                <i class="fas fa-copy"></i>
                Copy Referral Link
            </button>

        </div>
        <!-- Top Welcome Greeting Card (Health Worker Branding) -->
        <div id="hwProfileCard" class="bg-white rounded-3xl p-4 sm:p-6 lg:p-7 shadow-card border border-slate-200/80 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-5 lg:gap-6">
            <div class="flex items-center gap-3.5 sm:gap-4 w-full md:w-auto min-w-0">
                <div id="hwAvatar" class="w-13 h-13 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-brand-blue to-teal-500 text-white font-black flex items-center justify-center text-lg sm:text-xl shadow-md shrink-0 ring-4 ring-blue-50/60">
                    @php 
                    $initials = implode('', array_map(
                        fn($word) => strtoupper($word[0]),
                        preg_split('/\s+/', trim(Session::get('user_name')))
                    ));
                    echo $initials;
                    @endphp
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between sm:justify-start gap-2 flex-wrap sm:flex-nowrap">
                        <h1 id="hwGreetingName" class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight truncate leading-tight">
                            {{ Session::get('user_name') }}
                        </h1>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span id="hwRoleBadge" class="h-5 sm:h-6 px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wide bg-blue-50 text-brand-blue border border-blue-200/80 inline-flex items-center justify-center">
                                Health Worker
                            </span>
                            <span id="hwDutyBadge" class="h-5 sm:h-6 px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center justify-center">
                                On Duty
                            </span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap leading-tight">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-subtle-pulse shrink-0"></span>
                        <span id="hwMetaSubText" class="truncate">Medical ID: HW-{{ $user_detail->city }}-{{ Session::get('user_phone') }}</span>
                    </p>
                </div>
            </div>

            <!-- Header Quick Stats Chips & Action CTA -->
            <div id="hwStatsWrapper" class="grid grid-cols-3 md:flex md:items-center gap-2 sm:gap-3 lg:gap-4 w-full md:w-auto">
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">ID Card</p>
                    <p id="chipMemberFasting" class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5"><a href="{{ url('download-idcard') }}"><i class="fa fa-download"></i></a></p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Checkups</p>
                    <p id="chipCompletedCheckups" class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5">{{ count($bookings) }}</p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Reports</p>
                    <p id="chipReportsUploaded" class="text-sm sm:text-base font-black text-brand-blue font-mono leading-none mt-1.5">{{ $total_report }}</p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-2.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Patients</p>
                    <p id="chipAssignedPatients" class="text-sm sm:text-base font-black text-brand-green font-mono leading-none mt-1.5">{{ count($user_member) }}</p>
                </div>
                <div class="col-span-3 md:col-auto w-full md:w-auto mt-0.5 md:mt-0">
                    <button id="hwBtnLogVitalsHeader" onclick="switchTab('tab-vitals-log')" class="w-full md:w-auto min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fas fa-heartbeat"></i>
                        <span>+ Log Vitals</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Dashboard Main Grid: Sidebar Tabs + Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            
            <!-- Sidebar Navigation Menu (7 Tabs for Health Worker) -->
            <aside class="lg:col-span-4 xl:col-span-3 bg-white rounded-3xl p-3 sm:p-4 shadow-card border border-slate-200/80 sticky top-28 z-10 isolate">
                <!-- Mobile Horizontal Tab Scroll -->
                <div class="lg:hidden flex overflow-x-auto gap-2 pb-2 mb-2 border-b border-slate-100 no-scrollbar">
                    <button onclick="switchTab('tab-bookings')" data-target="tab-bookings" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-bold bg-brand-green text-white shadow-glow-green flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i>
                        <span data-lang="hi">बुकिंग्स</span>
                        <span data-lang="en" class="hide-lang opacity-0">Bookings</span>
                    </button>
                    <button onclick="switchTab('tab-vitals-log')" data-target="tab-vitals-log" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-heartbeat"></i>
                        <span data-lang="hi">वाइटल्स लॉग</span>
                        <span data-lang="en" class="hide-lang opacity-0">Vitals Log</span>
                    </button>
                    <button onclick="switchTab('tab-member-registration')" data-target="tab-member-registration" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-user-plus"></i>
                        <span data-lang="hi">सदस्य पंजीकरण</span>
                        <span data-lang="en" class="hide-lang opacity-0">Registration</span>
                    </button>
                    <button onclick="switchTab('tab-registered-member')" data-target="tab-registered-member" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-star"></i>
                        <span data-lang="hi">पंजीकृत सदस्य</span>
                        <span data-lang="en" class="hide-lang opacity-0">Patients</span>
                    </button>
                    <button onclick="switchTab('tab-update-address')" data-target="tab-update-address" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <span data-lang="hi">पता</span>
                        <span data-lang="en" class="hide-lang opacity-0">Address</span>
                    </button>
                    <button onclick="switchTab('tab-hw-profile')" data-target="tab-hw-profile" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-user-md"></i>
                        <span data-lang="hi">प्रोफाइल</span>
                        <span data-lang="en" class="hide-lang opacity-0">Profile</span>
                    </button>
                    <button onclick="switchTab('tab-change-password')" data-target="tab-change-password" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-lock"></i>
                        <span data-lang="hi">पासवर्ड</span>
                        <span data-lang="en" class="hide-lang opacity-0">Password</span>
                    </button>
                </div>

                <!-- Desktop Sidebar Vertical List -->
                <nav class="hidden lg:flex flex-col space-y-1.5" aria-label="Health Worker Dashboard Tabs">
                    <!-- Tab 1: Bookings -->
                    <button onclick="switchTab('tab-bookings')" data-target="tab-bookings" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-bold bg-brand-green text-white shadow-glow-green transition-all duration-200 border border-brand-green group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-white/20 text-white flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">जांच बुकिंग्स एवं रिपोर्ट</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Bookings & Reports</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-white tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 2: Vitals & Sugar Log -->
                    <button onclick="switchTab('tab-vitals-log')" data-target="tab-vitals-log" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">वाइटल्स एवं ब्लड शुगर लॉग</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Vitals & Sugar Log</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 3: Member Registration -->
                    <button onclick="switchTab('tab-member-registration')" data-target="tab-member-registration" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">सदस्य पंजीकरण</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Member Registration</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 4: Registered Member -->
                    <button onclick="switchTab('tab-registered-member')" data-target="tab-registered-member" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">पंजीकृत सदस्य</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Registered Patients</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 5: Update Address -->
                    <button onclick="switchTab('tab-update-address')" data-target="tab-update-address" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">पता अपडेट करें</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Update Address</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 6: Profile -->
                    <button onclick="switchTab('tab-hw-profile')" data-target="tab-hw-profile" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">प्रोफाइल एवं योग्यता</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Profile & Credentials</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 7: Change Password -->
                    <button onclick="switchTab('tab-change-password')" data-target="tab-change-password" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">पासवर्ड बदलें</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Change Password</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>
                </nav>
            </aside>

            <!-- Main Dynamic Content Panel Container -->
            <main class="lg:col-span-8 xl:col-span-9 min-w-0 bg-white rounded-3xl p-6 sm:p-8 lg:p-10 shadow-card border border-slate-200/80 min-h-[560px]">

                @if (count($errors) > 0)
                <div class="msg alert text-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif
                @if (session('success'))
                    <div class="msg p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 flex items-start gap-3">
                        <i class="fas fa-check-circle text-brand-green text-lg mt-0.5"></i>
                        <div class="text-xs sm:text-sm text-slate-700">
                            <p class="font-bold text-emerald-900">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif
                @if (session('error'))
                    <div class="msg p-4 rounded-2xl bg-red-50/70 border border-emerald-200/70 flex items-start gap-3">
                        <i class="fas fa-times text-brand-green text-lg mt-0.5 text-danger"></i>
                        <div class="text-xs sm:text-sm text-slate-700">
                            <p class="font-bold text-emerald-900">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif
                <br>
                
                <!-- ── PANEL 1: Bookings (Default Active) ── -->
                <div id="tab-bookings" class="tab-panel transition-all duration-300 space-y-8">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">जांच बुकिंग्स एवं रिपोर्ट (Bookings & Reports)</h2>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Bookings & Reports</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">हेल्थ विजिट्स के लिए निर्धारित जांच बुकिंग्स और डायग्नोस्टिक रिपोर्ट अपडेट करें</p>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Manage scheduled patient diagnostic visits and upload test reports</p>
                        </div>
                    </div>
                    
                    <!-- Update Report Card -->
                    <div class="p-5 sm:p-6 rounded-2xl bg-slate-50/80 border border-slate-200/80 shadow-2xs">
                        <div class="pb-4 mb-4 border-b border-slate-200/70 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight" data-lang="hi">जांच रिपोर्ट अपलोड एवं स्थिति अपडेट</h3>
                                <h3 class="text-sm sm:text-base font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Upload Diagnostic Report & Status</h3>
                                <p class="text-xs text-slate-500 mt-0.5" data-lang="hi">रोगी की डायग्नोस्टिक रिपोर्ट अपलोड करें एवं जांच स्थिति अपडेट करें</p>
                                <p class="text-xs text-slate-500 mt-0.5 hide-lang opacity-0" data-lang="en">Upload patient lab diagnostics & update visit status</p>
                            </div>
                            <span class="w-9 h-9 rounded-xl bg-brand-blue-light text-brand-blue flex items-center justify-center text-sm shadow-2xs shrink-0">
                                <i class="fas fa-notes-medical"></i>
                            </span>
                        </div>

            

                        <form enctype="multipart/form-data" method="post" action="{{ url('upload-report') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                            @csrf
                            <div class="sm:col-span-2 lg:col-span-4 space-y-1.5">
                                <label class="block text-xs font-bold text-slate-700" data-lang="hi">बुकिंग चुनें (Select Booking) *</label>
                                <label class="block text-xs font-bold text-slate-700 hide-lang opacity-0" data-lang="en">Select Booking *</label>
                                <select id="hwUploadBookingSelect" name="booking" required class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green cursor-pointer shadow-2xs">
                                <option value="">Select booking</option>
                                @foreach ($bookings as $bk)
                                    <option value="{{ $bk->id }}">{{ $bk->booking_no."-".$bk->customer_name }}</option>
                                @endforeach
                                </select>
                            </div>

                            <div class="sm:col-span-1 lg:col-span-4 space-y-1.5">
                                <label class="block text-xs font-bold text-slate-700" data-lang="hi">स्थिति चुनें (Select Status) *</label>
                                <label class="block text-xs font-bold text-slate-700 hide-lang opacity-0" data-lang="en">Select Status *</label>
                                <select name="status" required class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green cursor-pointer shadow-2xs">
                                <option value="Confirmed">Confirmed</option>
                                <option value="Processing">Processing</option>
                                <option value="Completed">Completed</option>
                                <option value="Rescheduled">Rescheduled</option>
                                <option value="Cancelled">Cancelled</option>
                                </select>
                            </div>

                            <div class="sm:col-span-1 lg:col-span-4 space-y-1.5">
                                <label for="hwReportFileInput" class="block text-xs font-bold text-slate-700 cursor-pointer" data-lang="hi">रिपोर्ट फाइल (Report File)</label>
                                <label for="hwReportFileInput" class="block text-xs font-bold text-slate-700 hide-lang opacity-0 cursor-pointer" data-lang="en">Report File</label>
                                <label for="hwReportFileInput" class="relative w-full h-11 rounded-xl border border-slate-200 bg-white shadow-2xs flex items-center px-3 overflow-hidden cursor-pointer hover:border-slate-300">
                                    <input id="hwReportFileInput" type="file" name="report_file" class="w-full text-xs text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer" accept="*">
                                </label>
                            </div>

                            <div class="sm:col-span-1 lg:col-span-4 space-y-1.5">
                                <label for="hwDietchartInput" class="block text-xs font-bold text-slate-700 cursor-pointer" data-lang="hi">भोजन की सूची</label>
                                <label for="hwDietchartInput" class="block text-xs font-bold text-slate-700 hide-lang opacity-0 cursor-pointer" data-lang="en">Diet Chart</label>
                                <label for="hwDietchartInput" class="relative w-full h-11 rounded-xl border border-slate-200 bg-white shadow-2xs flex items-center px-3 overflow-hidden cursor-pointer hover:border-slate-300">
                                    <input id="hwDietchartInput" type="file" name="diet_chart" class="w-full text-xs text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer" accept="*">
                                </label>
                            </div>

                            <div class="sm:col-span-3 lg:col-span-3">
                                <button type="submit" class="w-full h-11 px-4 text-xs font-bold text-white bg-brand-blue hover:bg-brand-blue-hover rounded-xl shadow-xs active:scale-95 transition-all cursor-pointer flex items-center justify-center gap-2">
                                    <i class="fas fa-cloud-upload-alt text-sm"></i>
                                    <span data-lang="hi">अपलोड</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Upload</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Bookings Table Section -->
                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight" data-lang="hi">जांच बुकिंग्स सूची (Bookings Schedule)</h3>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Bookings Schedule</h3>
                                <p id="hwBookingsCountText" class="text-xs text-slate-500 mt-0.5">Showing appointments scheduled for your healthcare visits</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs">
                            <table class="datatable w-full text-left text-xs whitespace-nowrap">
                                <thead class="bg-slate-50 text-slate-700 uppercase text-[10px] font-bold tracking-wider border-b border-slate-200">
                                    <tr>
                                        <th class="py-3.5 px-4">Report file</th>

                                        <th class="py-3.5 px-4">Booking ID</th>

                                        <th class="py-3.5 px-4">Booking date</th>

                                        <th class="py-3.5 px-4">Booking time</th>

                                        <th class="py-3.5 px-4">Visit Type</th>

                                        <th class="py-3.5 px-4">Status</th>

                                        <th class="py-3.5 px-4">Patient Member</th>

                                        <th class="py-3.5 px-4">Patient mobile</th>

                                        <th class="py-3.5 px-4">Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                                    @foreach ($bookings as $um)

                                    <tr>

                                        <td>@if(empty($um->report_file)) Not uploaded yet @else <a href="{{ url('/') }}/yes/report_file/{{ $um->report_file }}" download> <span style="color: blue;">Download</span> </a> @endif</td>

                                        <td style="white-space: nowrap;">{{ $um->booking_no }}</td>

                                        <td>{{ $um->booking_date }}</td>

                                        <td>{{ $um->booking_time }}</td>

                                        <td>{{ $um->visit_type }}</td>

                                        <td>
                                            @if($um->booking_status == 'Pending')
                                                <span class="badge badge-danger">{{ $um->booking_status }}</span>
                                            @elseif($um->booking_status == 'Confirmed')
                                                <span class="badge badge-info">{{ $um->booking_status }}</span>
                                            @elseif($um->booking_status == 'Processing')
                                                <span class="badge badge-info">{{ $um->booking_status }}</span>
                                            @elseif($um->booking_status == 'Completed')
                                                <span class="badge badge-success">{{ $um->booking_status }}</span>
                                            @elseif($um->booking_status == 'Rescheduled')
                                                <span class="badge badge-warning">{{ $um->booking_status }}</span>
                                            @elseif($um->booking_status == 'Cancelled')
                                                <span class="badge badge-danger">{{ $um->booking_status }}</span>
                                            @endif

                                        </td>

                                        <td>{{ $um->customer_name }}</td>

                                        <td>{{ $um->mobile }}</td>

                                        <td style="white-space: nowrap;">{{ date("Y-m-d", strtotime($um->created_at)) }}</td>



                                    </tr>

                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ── PANEL 2: Record Patient Vitals & Blood Sugar Log (Fully Aligned Cohesive Form) ── -->
                <div id="tab-vitals-log" class="tab-panel hidden transition-all duration-300 space-y-8">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">मरीज वाइटल्स एवं ब्लड शुगर प्रविष्टि (Record Vitals)</h2>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Record Patient Vitals & Blood Sugar Log</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">घर-घर जाकर ली गई फास्टिंग, पीपी शुगर, एचबीए1सी, बीपी एवं वजन का सुरक्षित रिकॉर्ड दर्ज करें</p>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Log doorstep patient glucose metrics, HbA1c, BP, and weight directly into health records</p>
                        </div>
                        <div class="flex items-center gap-2 self-start sm:self-auto">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200/80 rounded-full text-xs font-bold shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <span>Live Synced</span>
                            </span>
                        </div>
                    </div>

                    <!-- Clinical Guidance & Quick Benchmark Strip -->
                    <div class="bg-emerald-50/80 border border-emerald-200/80 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-2xs">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-sm shadow-sm shrink-0 mt-0.5">
                                <i class="fas fa-notes-medical"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-xs sm:text-sm font-bold text-slate-900 tracking-tight flex items-center gap-2 flex-wrap">
                                    <span data-lang="hi">क्लिनिकल संदर्भ मार्गदर्शिका (Clinical Vitals Benchmark)</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Clinical Diabetes & Vitals Benchmark</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200">ICMR Protocol</span>
                                </h4>
                                <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5 leading-snug" data-lang="hi">घर पर जांच करते समय इन सामान्य एवं हाई रिस्क मानकों का ध्यान रखें</p>
                                <p class="text-[11px] sm:text-xs text-slate-600 mt-0.5 leading-snug hide-lang opacity-0" data-lang="en">Doorstep clinical benchmarks for patient sugar tracking & health monitoring</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 lg:flex lg:flex-wrap items-center gap-2 text-[11px] w-full lg:w-auto">
                            <span class="inline-flex items-center justify-center sm:justify-start gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-emerald-200 text-emerald-900 font-semibold shadow-2xs text-center">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span> Fasting: &lt;100 mg/dL
                            </span>
                            <span class="inline-flex items-center justify-center sm:justify-start gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-amber-200 text-amber-900 font-semibold shadow-2xs text-center">
                                <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span> PP: &lt;140 mg/dL
                            </span>
                            <span class="inline-flex items-center justify-center sm:justify-start gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-900 font-semibold shadow-2xs text-center">
                                <span class="w-2 h-2 rounded-full bg-rose-500 shrink-0"></span> Alert: F≥126 / PP≥200
                            </span>
                        </div>
                    </div>

                    <!-- Vitals Entry Form -->
                    <form id="hwVitalsLogForm" method="post" action="#" class="space-y-6">
                        
                        <!-- SECTION 1: Patient Selection & Visit Details -->
                        <div class="p-4 sm:p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-brand-green/10 text-brand-green text-xs font-extrabold flex items-center justify-center ring-1 ring-brand-green/20">1</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800" data-lang="hi">मरीज चयन एवं जांच की तारीख (Patient & Visit Schedule)</h4>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 hide-lang opacity-0" data-lang="en">Patient & Visit Schedule</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                                <!-- Patient Select -->
                                <div class="md:col-span-7 space-y-1.5">
                                    <label class="block text-xs font-bold text-slate-700" data-lang="hi">मरीज सदस्य चुनें (Select Patient Member) *</label>
                                    <label class="block text-xs font-bold text-slate-700 hide-lang opacity-0" data-lang="en">Select Patient Member *</label>
                                    <div class="relative flex items-center">
                                        <select id="vitalsMemberSelect" name="user_id" required onchange="handlePatientSelectChange(this.value)" class="w-full h-11 pl-10 pr-10 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green cursor-pointer transition-all appearance-none shadow-2xs">
                                            <option value="">-- Choose Patient Member --</option>
                                            @foreach ($user_member as $um)
                                            <option value="{{ $um->id }}">{{ $um->fname }}</option>
                                            @endforeach
                                        </select>
                                        <i class="fas fa-user-injured absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                        <i class="fas fa-chevron-down absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs pointer-events-none"></i>
                                    </div>
                                    
                                    <!-- Patient Context Preview Pill -->
                                    <div id="hwSelectedPatientInfo" class="hidden mt-2 p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-100 flex items-center justify-between text-xs transition-all">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div id="hwPatAvatar" class="w-7 h-7 rounded-lg bg-brand-green text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">P</div>
                                            <div class="truncate">
                                                <p id="hwPatName" class="font-bold text-slate-900 truncate leading-tight">Patient Name</p>
                                                <p id="hwPatDetails" class="text-[10px] text-slate-500 font-mono mt-0.5">YC-XXXX • 9876543210</p>
                                            </div>
                                        </div>
                                        <span id="hwPatLastReading" class="px-2.5 py-0.5 rounded-md bg-white border border-emerald-200 text-[10px] font-semibold text-emerald-800 shrink-0 shadow-2xs">No prior vitals</span>
                                    </div>
                                </div>

                                <!-- Checkup Date -->
                                <div class="md:col-span-5 space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <label class="block text-xs font-bold text-slate-700" data-lang="hi">जांच की तारीख (Checkup Date) *</label>
                                        <label class="block text-xs font-bold text-slate-700 hide-lang opacity-0" data-lang="en">Checkup Date *</label>
                                        <button type="button" onclick="setVitalsDateToday()" class="text-[11px] font-bold text-brand-green hover:underline cursor-pointer">Set Today</button>
                                    </div>
                                    <div class="relative flex items-center">
                                        <input type="date" id="vitalInputDate" name="checkup_date" value="2026-09-01" required class="w-full h-11 px-3.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-green/20 focus:border-brand-green transition-all shadow-2xs cursor-pointer">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 2: Glucose & Diabetes Biomarkers (3 Cards) -->
                        <div class="p-4 sm:p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-brand-green/10 text-brand-green text-xs font-extrabold flex items-center justify-center ring-1 ring-brand-green/20">2</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800" data-lang="hi">ब्लड शुगर एवं ग्लाइसेमिक जांच (Blood Glucose & HbA1c)</h4>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 hide-lang opacity-0" data-lang="en">Blood Glucose & HbA1c Metrics</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <!-- Fasting Sugar Card -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 hover:shadow-xs transition-all flex flex-col justify-between space-y-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="vitalInputFasting" class="flex items-center gap-2.5 cursor-pointer min-w-0">
                                            <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs shrink-0 shadow-2xs -translate-y-0.5"><i class="fas fa-tint"></i></span>
                                            <span class="text-xs font-bold text-slate-900" data-lang="hi">फास्टिंग शुगर *</span>
                                            <span class="text-xs font-bold text-slate-900 hide-lang opacity-0" data-lang="en">Fasting Sugar *</span>
                                        </label>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-600 border border-slate-200/80 shrink-0 -translate-x-0.5">Fasting</span>
                                    </div>
                                    <div class="flex items-center h-11 px-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus-within:bg-white focus-within:ring-2 focus-within:ring-brand-green/20 focus-within:border-brand-green transition-all shadow-2xs">
                                        <input type="number" step="1" id="vitalInputFasting" name="fasting_sugar" oninput="evaluateSugarInputs()" placeholder="e.g. 110" required class="flex-1 min-w-0 bg-transparent border-0 p-0 text-sm font-mono font-bold text-slate-900 focus:outline-none focus:ring-0 placeholder:text-slate-400 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                        <span class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold font-mono border border-slate-200/80 flex items-center justify-center shrink-0 pointer-events-none select-none ml-2">mg/dL</span>
                                    </div>
                                    <div id="fastingEvaluationBadge" class="h-5 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                                        <i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Normal: 70–99 mg/dL</span>
                                    </div>
                                </div>

                                <!-- PP Sugar Card -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 hover:shadow-xs transition-all flex flex-col justify-between space-y-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="vitalInputPP" class="flex items-center gap-2.5 cursor-pointer min-w-0">
                                            <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs shrink-0 shadow-2xs -translate-y-0.5"><i class="fas fa-utensils"></i></span>
                                            <span class="text-xs font-bold text-slate-900" data-lang="hi">पीपी शुगर *</span>
                                            <span class="text-xs font-bold text-slate-900 hide-lang opacity-0" data-lang="en">PP Sugar *</span>
                                        </label>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-600 border border-slate-200/80 shrink-0 -translate-x-0.5">Post-Meal</span>
                                    </div>
                                    <div class="flex items-center h-11 px-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus-within:bg-white focus-within:ring-2 focus-within:ring-brand-green/20 focus-within:border-brand-green transition-all shadow-2xs">
                                        <input type="number" step="1" id="vitalInputPP" name="pp_sugar" oninput="evaluateSugarInputs()" placeholder="e.g. 145" required class="flex-1 min-w-0 bg-transparent border-0 p-0 text-sm font-mono font-bold text-slate-900 focus:outline-none focus:ring-0 placeholder:text-slate-400 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none">
                                        <span class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold font-mono border border-slate-200/80 flex items-center justify-center shrink-0 pointer-events-none select-none ml-2">mg/dL</span>
                                    </div>
                                    <div id="ppEvaluationBadge" class="h-5 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                                        <i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Normal: &lt;140 mg/dL</span>
                                    </div>
                                </div>

                                <!-- HbA1c Card -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 hover:shadow-xs transition-all flex flex-col justify-between space-y-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="vitalInputHbA1c" class="flex items-center gap-2.5 cursor-pointer min-w-0">
                                            <span class="w-8 h-8 rounded-xl bg-blue-50 text-brand-blue flex items-center justify-center text-xs shrink-0 shadow-2xs -translate-y-0.5"><i class="fas fa-dna"></i></span>
                                            <span class="text-xs font-bold text-slate-900" data-lang="hi">HbA1c (3-माह औसत)</span>
                                            <span class="text-xs font-bold text-slate-900 hide-lang opacity-0" data-lang="en">HbA1c (3-Mo Avg)</span>
                                        </label>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-600 border border-slate-200/80 shrink-0 -translate-x-0.5">Quarterly</span>
                                    </div>
                                    <div class="flex items-center h-11 px-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus-within:bg-white focus-within:ring-2 focus-within:ring-brand-green/20 focus-within:border-brand-green transition-all shadow-2xs">
                                        <input type="text" id="vitalInputHbA1c" name="hba1c" placeholder="e.g. 6.4" class="flex-1 min-w-0 bg-transparent border-0 p-0 text-sm font-mono font-bold text-slate-900 focus:outline-none focus:ring-0 placeholder:text-slate-400">
                                        <span class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold font-mono border border-slate-200/80 flex items-center justify-center shrink-0 pointer-events-none select-none ml-2">%</span>
                                    </div>
                                    <div class="h-5 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                                        <i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Normal: &lt;5.7%</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3: Physical & Clinical Vitals (2 Cards) -->
                        <div class="p-4 sm:p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-4">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-brand-green/10 text-brand-green text-xs font-extrabold flex items-center justify-center ring-1 ring-brand-green/20">3</span>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800" data-lang="hi">शारीरिक वाइटल्स (Physical Vitals & Body Weight)</h4>
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-800 hide-lang opacity-0" data-lang="en">Physical Vitals & Body Weight</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Blood Pressure Card -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 hover:shadow-xs transition-all flex flex-col justify-between space-y-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="vitalInputBP" class="flex items-center gap-2.5 cursor-pointer min-w-0">
                                            <span class="w-8 h-8 rounded-xl bg-rose-50 text-rose-500 flex items-center justify-center text-xs shrink-0 shadow-2xs -translate-y-0.5"><i class="fas fa-heart"></i></span>
                                            <span class="text-xs font-bold text-slate-900" data-lang="hi">रक्तचाप (Blood Pressure - BP)</span>
                                            <span class="text-xs font-bold text-slate-900 hide-lang opacity-0" data-lang="en">Blood Pressure (BP)</span>
                                        </label>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-600 border border-slate-200/80 shrink-0 -translate-x-0.5">BP</span>
                                    </div>
                                    <div class="flex items-center h-11 px-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus-within:bg-white focus-within:ring-2 focus-within:ring-brand-green/20 focus-within:border-brand-green transition-all shadow-2xs">
                                        <input type="text" id="vitalInputBP" name="blood_pressure" placeholder="e.g. 120/80" class="flex-1 min-w-0 bg-transparent border-0 p-0 text-sm font-mono font-bold text-slate-900 focus:outline-none focus:ring-0 placeholder:text-slate-400">
                                        <span class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold font-mono border border-slate-200/80 flex items-center justify-center shrink-0 pointer-events-none select-none ml-2">mmHg</span>
                                    </div>
                                    <div class="h-5 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                                        <i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Standard benchmark: 120/80 mmHg</span>
                                    </div>
                                </div>

                                <!-- Body Weight Card -->
                                <div class="p-4 sm:p-5 rounded-2xl bg-white border border-slate-200/90 shadow-2xs hover:border-slate-300 hover:shadow-xs transition-all flex flex-col justify-between space-y-3.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <label for="vitalInputWeight" class="flex items-center gap-2.5 cursor-pointer min-w-0">
                                            <span class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-xs shrink-0 shadow-2xs -translate-y-0.5"><i class="fas fa-weight"></i></span>
                                            <span class="text-xs font-bold text-slate-900" data-lang="hi">मरीज का वजन (Body Weight)</span>
                                            <span class="text-xs font-bold text-slate-900 hide-lang opacity-0" data-lang="en">Body Weight</span>
                                        </label>
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-mono font-bold bg-slate-100 text-slate-600 border border-slate-200/80 shrink-0 -translate-x-0.5">KG</span>
                                    </div>
                                    <div class="flex items-center h-11 px-3.5 rounded-xl border border-slate-200 bg-slate-50/50 focus-within:bg-white focus-within:ring-2 focus-within:ring-brand-green/20 focus-within:border-brand-green transition-all shadow-2xs">
                                        <input type="text" id="vitalInputWeight" name="body_weight" placeholder="e.g. 68" class="flex-1 min-w-0 bg-transparent border-0 p-0 text-sm font-mono font-bold text-slate-900 focus:outline-none focus:ring-0 placeholder:text-slate-400">
                                        <span class="h-7 px-2.5 rounded-lg bg-slate-100 text-slate-600 text-[11px] font-bold font-mono border border-slate-200/80 flex items-center justify-center shrink-0 pointer-events-none select-none ml-2">kg</span>
                                    </div>
                                    <div class="h-5 text-[11px] font-semibold text-slate-500 flex items-center gap-1.5">
                                        <i class="fas fa-info-circle text-slate-400 translate-x-1"></i> <span>Helps track BMI & dietary adjustments</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Actions Bar -->
                        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                <i class="fas fa-shield-alt text-brand-green text-sm shrink-0"></i>
                                <span data-lang="hi">यह रिकॉर्ड मरीज के पोर्टल और डॉक्टर कंसोल पर लाइव सिंक हो जाएगा।</span>
                                <span data-lang="en" class="hide-lang opacity-0">This entry will automatically reflect on patient dashboard and doctor care notes.</span>
                            </div>

                            <div class="flex flex-col-reverse sm:flex-row items-center gap-3 w-full sm:w-auto">
                                <button type="button" onclick="resetVitalsForm()" class="w-full sm:w-auto px-6 py-3 rounded-xl border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-bold transition-all cursor-pointer text-center">
                                    <span data-lang="hi">रीसेट (Reset)</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Reset</span>
                                </button>
                                <button type="submit" id="btnSaveVitals" class="w-full sm:w-auto px-8 py-3.5 text-xs font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-xl shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all cursor-pointer flex items-center justify-center gap-2">
                                    <i class="fas fa-check-circle"></i>
                                    <span data-lang="hi">वाइटल्स रिकॉर्ड सुरक्षित करें (Save Vitals)</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Save Vitals Entry</span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Metrics Quick Ribbon -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 my-8">
                        <div class="bg-slate-50/90 p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
                            <p class="text-[11px] font-bold text-slate-500 uppercase tracking-wider">Total Readings</p>
                            <h4 id="hwVitalsMetricTotal" class="text-xl sm:text-2xl font-black text-slate-900 mt-1">{{ $total_vital_log }}</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5">Across all members</p>
                        </div>
                        <div class="bg-slate-50/90 p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
                            <p class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Normal Fasting</p>
                            <h4 id="hwVitalsMetricNormal" class="text-xl sm:text-2xl font-black text-emerald-700 mt-1">{{ $total_normal_fasting }}</h4>
                            <p class="text-[10px] text-emerald-600/80 mt-0.5">&lt;100 mg/dL</p>
                        </div>
                        <div class="bg-slate-50/90 p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
                            <p class="text-[11px] font-bold text-rose-600 uppercase tracking-wider">High Alert</p>
                            <h4 id="hwVitalsMetricAlert" class="text-xl sm:text-2xl font-black text-rose-700 mt-1">{{ $total_high_alert }}</h4>
                            <p class="text-[10px] text-rose-600/80 mt-0.5">Fasting ≥126 / PP ≥200</p>
                        </div>
                        <div class="bg-slate-50/90 p-4 rounded-2xl border border-slate-200/80 shadow-2xs">
                            <p class="text-[11px] font-bold text-brand-blue uppercase tracking-wider">Last Checkup</p>
                            <h4 id="hwVitalsMetricLatest" class="text-sm sm:text-base font-bold text-slate-800 mt-1.5 truncate">Recent</h4>
                            <p class="text-[10px] text-slate-400 mt-0.5">Latest visit recorded</p>
                        </div>
                    </div>

                    <!-- Vitals History Table Section -->
                    <div class="space-y-4">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight" data-lang="hi">मरीजों का वाइटल्स एवं ब्लड शुगर इतिहास (Vitals History Log)</h3>
                                <h3 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Patient Vitals & Blood Sugar Log</h3>
                                <p id="hwVitalsCountText" class="text-xs text-slate-500 mt-0.5">Displaying clinical vitals readings recorded across your patients</p>
                            </div>
                        </div>

                        <div class="overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs">
                            <table class="datatable w-full text-left text-xs whitespace-nowrap">
                                <thead class="bg-slate-50 text-slate-700 uppercase text-[10px] font-bold tracking-wider border-b border-slate-200">
                                    <tr>
                                        <th class="py-3.5 px-4 sm:px-5">Checkup Date</th>
                                        <th class="py-3.5 px-4">Patient Member</th>
                                        <th class="py-3.5 px-4">Fasting Sugar</th>
                                        <th class="py-3.5 px-4">PP Sugar</th>
                                        <th class="py-3.5 px-4">HbA1c</th>
                                        <th class="py-3.5 px-4">BP</th>
                                        <th class="py-3.5 px-4">Weight</th>
                                        <th class="py-3.5 px-4">Recorded By</th>
                                        <th class="py-3.5 px-4 text-center">Created at</th>
                                    </tr>
                                </thead>
                                <tbody id="hwVitalsTableBody" class="divide-y divide-slate-100 bg-white text-slate-700">
                                    @foreach ($vitals_log as $vl)
                                        <tr>

                                            <td style="white-space: nowrap;">{{ $vl->checkup_date }}</td>

                                            <td>{{ $vl->user_name }}</td>

                                            <td>{{ $vl->fasting_sugar }}</td>

                                            <td>{{ $vl->pp_sugar }}</td>
                                            <td>{{ $vl->hba1c }}</td>
                                            <td>{{ $vl->blood_pressure }}</td>
                                            <td>{{ $vl->body_weight }}</td>
                                            <td>{{ Session::get('user_name') }}</td>

                                            <td style="white-space: nowrap;">{{ date("Y-m-d", strtotime($vl->created_at)) }}</td>



                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ── PANEL 3: Member Registration ── -->
                <div id="tab-member-registration" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">सदस्य पंजीकरण (Member Registration)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Member Registration</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">हेल्थ वर्कर द्वारा घर-घर जाकर नया रोगी पंजीकरण</p>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Patient registration by health worker staff</p>
                    </div>

                    <form id="registerForm" class="space-y-8 max-w-3xl">
                        @csrf
                        <input type="hidden" name="registered_by" value="{{ Session::get('user_id') }}">                        
                        <!-- 1. Personal Information -->
                        <div>
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-user-circle"></i>
                                <span data-lang="hi">व्यक्तिगत विवरण (Personal Information)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">मोबाइल नंबर *</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Mobile Number *</label>
                                    <input type="tel" name="phone" placeholder="10-digit mobile number" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-mono" oninput="validateMobile(this)" required>
                                    <p class="help-block text-danger error-phone"></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">पूरा नाम (Full Name) *</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Full Name *</label>
                                    <input type="text" name="fname" placeholder="Patient full name" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" required>
                                    <p class="help-block text-danger error-fname"></p>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">ईमेल पता (Email)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Email Address</label>
                                    <input type="email" name="email" placeholder="patient@example.com" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">लिंग (Gender) *</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Gender *</label>
                                    <select name="gender" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium">
                                        <option value="male">Male (पुरुष)</option>
                                        <option value="female">Female (महिला)</option>
                                        <option value="other">Other (अन्य)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Medical Profile & Emergency Contact -->
                        <div class="pt-4 border-t border-slate-100">
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-stethoscope"></i>
                                <span data-lang="hi">मधुमेह एवं आपातकालीन संपर्क (Medical & Emergency)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Medical & Emergency Profile</span>
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">आपको शुगर कब से है?</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Since when do you have diabetes?</label>
                                <input type="text" name="duration_of_diabetes" placeholder="e.g. 2 years / 6 months" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">कोई अन्य बीमारी?</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Any other illness?</label>
                                <input type="text" name="other_medical_conditions" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">कोई एलर्जी?</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Any allergies?</label>
                                <input type="text" name="have_any_allergies" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
                            </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">मधुमेह का प्रकार *</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Diabetes Type</label>
                                    <select name="diabetes_type" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                        <option value="Type 2 Diabetes">Type 2 Diabetes (Adult Onset)</option>
                                        <option value="Type 1 Diabetes">Type 1 Diabetes (Insulin Dependent)</option>
                                        <option value="Pre-Diabetic">Pre-Diabetic / Borderline</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">ब्लड ग्रुप</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Blood Group</label>
                                    <select name="blood_group" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                        <option value="O+">O+</option>
                                        <option value="A+">A+</option>
                                        <option value="B+">B+</option>
                                        <option value="AB+">AB+</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">आपातकालीन संपर्क नाम</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Emergency Contact Name</label>
                                    <input type="text" name="emergency_person_name" placeholder="e.g. Ramesh Singh" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">आपातकालीन मोबाइल</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Emergency Contact Phone</label>
                                    <input type="tel" name="emergency_contact_no" placeholder="10-digit mobile" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-mono">
                                </div>
                            </div>
                        </div>

                        <!-- 4. Plan Selection -->
                        <div class="pt-4 border-t border-slate-100">
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-award"></i>
                                <span data-lang="hi">प्लान एवं भुगतान (Plan & Payment)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Plan & Payment</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">हेल्थ प्लान चुनें *</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Select Plan *</label>
                                    <select name="package" id="package" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                        @foreach($member_package as $m)
                                        <option data-price="{{ $m->offer_price }}" value="{{ $m->id }}">{{ $m->name }} (₹{{ $m->offer_price }}/yr)</option>
                                        @endforeach
                                    </select>
                                    <p class="help-block text-danger error-package"></p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">भुगतान माध्यम *</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Payment Mode *</label>
                                    <select name="payment_method" id="payment_method" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                        <option value="Online">Online (UPI / QR Code)</option>
                                        <option value="Cash">Cash Collected at Doorstep</option>
                                    </select>
                                    <p class="help-block text-danger error-payment_method"></p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <i class="fas fa-user-circle"></i>
                            <span data-lang="hi">सुरक्षा (Security)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Security</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Password*</label>
                                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-password"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड की पुष्टि करें*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Confirm Password*</label>
                                <input type="password" name="confirm_password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-confirm_password"></p>

                            </div>
                        </div>
                    </div>
                        <div class="pt-2">
                            <button type="submit" id="rzp-button2" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all">
                                <span data-lang="hi">पंजीकरण पूर्ण करें (Save & Enrol)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Save & Enrol Patient</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ── PANEL 4: Registered Members ── -->
                <div id="tab-registered-member" class="tab-panel hidden transition-all duration-300 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">पंजीकृत मरीज सूची (Registered Patients)</h2>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Registered Patients</h2>
                            <p id="hwMembersCountText" class="text-xs text-slate-500 mt-1">Showing patients assigned to your care and checkups</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-2xl border border-slate-200/80 shadow-2xs">
                        <table class="datatable w-full text-left text-xs whitespace-nowrap">
                            <thead class="bg-slate-50 text-slate-700 uppercase text-[10px] font-bold tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="py-3.5 px-4">Patient Name</th>
                                    <th class="py-3.5 px-4">Phone</th>
                                    <th class="py-3.5 px-4">Address</th>
                                    <th class="py-3.5 px-4">Plan Enrolled</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4">Payment status</th>
                                    <th class="py-3.5 px-4">Payment method</th>
                                    <th class="py-3.5 px-4 text-center">Created at</th>
                                </tr>
                            </thead>
                            <tbody id="hwMembersTableBody" class="divide-y divide-slate-100 bg-white text-slate-700">
                                    @foreach ($user_member as $um)

                                        <tr>

                                            <td style="white-space: nowrap;">{{ $um->fname }}</td>

                                            <td>{{ $um->phone }}</td>

                                            <td>{{ implode(',', array_filter([$um->address, $um->flat, $um->area, $um->landmark,$um->city,$um->state,$um->zip])) }}</td>

                                            <td>{{ $um->membership_name }}</td>

                                            <td>@if($um->status == 1) Active @else Inactive @endif</td>

                                            <td>{{ $um->payment_status }}</td>

                                            <td>{{ $um->payment_method }}</td>

                                            <td style="white-space: nowrap;">{{ date("Y-m-d", strtotime($um->created_at)) }}</td>



                                        </tr>

                                    @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ── PANEL 5: Update Address ── -->
                <div id="tab-update-address" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">पता अपडेट करें (Update Address)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Update Address</h2>
                    </div>

                    <form method="post" action="#" id="addressform" class="space-y-5 max-w-3xl">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">पूरा पता (Full Address)</label>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Full Address</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="Enter full address" data-placeholder-hi="मकान संख्या, गली, मोहल्ला आदि पूरा पता दर्ज करें" data-placeholder-en="Enter full street address">{{ $user_detail->address }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">फ्लैट / मकान नं. (Flat)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Flat / House No</label>
                                <input type="text" name="flat" value="{{ $user_detail->flat }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="Flat No.">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">क्षेत्र / इलाका (Area)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Area / Locality</label>
                                <input type="text" name="area" value="{{ $user_detail->area }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="Area">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">लैंडमार्क (Landmark)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Landmark</label>
                                <input type="text" name="landmark" value="{{ $user_detail->landmark }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="Landmark">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">शहर (City)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">City</label>
                                <input type="text" name="city" value="{{ $user_detail->city }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="City">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">राज्य (State)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">State</label>
                                <input type="text" name="state" value="{{ $user_detail->city }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="State">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">पिनकोड (Pincode)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Pincode</label>
                                <input type="text" name="pincode" value="{{ $user_detail->zip }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-mono" placeholder="226003">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">पता प्रकार (Address Type)</label>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Address Type</label>
                            <select name="address_type" class="w-full sm:w-1/2 px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium">
                                <option value="1" @if($address_detail->address_type == 1) selected @endif>Office (कार्यालय)</option>
                                <option value="2" @if($address_detail->address_type == 1) selected @endif>Home (घर / आवास)</option>
                                <option value="3" @if($address_detail->address_type == 1) selected @endif>Other (अन्य)</option>
                            </select>
                        </div>

                        <div class="pt-4">
                            <button type="submit" id="saveaddress" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all">
                                <span data-lang="hi">पता सुरक्षित करें (Update)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Update Address</span>
                            </button>
                        </div>
                    </form>
                </div>

                                <!-- ── PANEL 7: Change Password ── -->
                <div id="tab-change-password" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">सुरक्षा एवं पासवर्ड (Security)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Security</h2>
                    </div>

                    <form id="changepasswordform" method="post" action="#" class="space-y-5 max-w-xl">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Current Password</label>
                            <input type="password" name="current_password" required placeholder="Enter current password" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-sm">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">New Password</label>
                                <input type="password" name="password" required placeholder="Enter new password" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Confirm Password</label>
                                <input type="password" name="confirm_password" required placeholder="Confirm password" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-sm">
                            </div>
                        </div>
                        <button type="submit" id="updatepasswordbtn" class="px-8 py-3 text-xs font-bold text-white bg-brand-green rounded-full shadow-glow-green">Change Password</button>
                    </form>
                </div>

                <!-- ── PANEL 6: Profile & Credentials ── -->
                <div id="tab-hw-profile" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">प्रोफाइल एवं चिकित्सीय योग्यता (Profile & Qualifications)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Profile & Qualifications</h2>
                    </div>
                    <div class="flex gap-2 mb-6 flex-wrap">
                        <button onclick="switchProfileInnerTab('tab-hw-profile','hw-profile-sub-main')" data-profile-sub="hw-profile-sub-main" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-bold bg-brand-green text-white shadow-sm transition-colors">Profile</button>
                        <button onclick="switchProfileInnerTab('tab-hw-profile','hw-profile-sub-qual')" data-profile-sub="hw-profile-sub-qual" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Qualifications</button>
                    </div>

                    <form id="profileform" class="space-y-6 max-w-2xl" method="post" enctype="multipart/form-data">
                        <div id="hw-profile-sub-main" class="profile-sub-panel space-y-6">
                                                    <div>
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-id-card"></i>
                                <span data-lang="hi">व्यक्तिगत जानकारी (Personal Information)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                        <span data-lang="hi">मोबाइल नंबर</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Mobile Number</span>
                                        <span class="text-[10px] text-slate-400 font-normal ml-1">(Read-only)</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text" value="{{ $user_detail->phone }}" readonly class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-100/90 text-slate-500 cursor-not-allowed text-sm font-mono font-semibold">
                                        <i class="fas fa-lock absolute right-4 top-3.5 text-slate-400 text-xs"></i>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">पूरा नाम (Full Name)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Full Name</label>
                                    <input type="text" name="fname" value="{{ $user_detail->fname }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-semibold text-slate-800" required>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">ईमेल पता (Email Address)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Email Address</label>
                                    <input type="email" name="email" value="{{ $user_detail->email }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm text-slate-800" required>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">लिंग (Gender)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Gender</label>
                                    <select name="gender" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium">
                                        <option value="male" @if($user_detail->gender == 'male') selected @endif>Male (पुरुष)</option>
                                        <option value="female" @if($user_detail->gender == 'female') selected @endif>Female (महिला)</option>
                                        <option value="other" @if($user_detail->gender == 'other') selected @endif>Other (अन्य)</option>
                                    </select>
                                </div>
                                <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फोटो</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Photo*</label>
                                <input type="file" name="image" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-image"></p>

                            </div>
                            </div>
                        </div>
                        <button type="submit" id="updateprofilebtn" class="px-8 py-3 text-xs font-bold text-white bg-brand-green rounded-full shadow-glow-green">Update Profile</button>
                        </div>
                        <div id="hw-profile-sub-qual" class="profile-sub-panel hidden space-y-6">
                                                        <div class="pt-0">
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-heartbeat"></i>
                                <span data-lang="hi">चिकित्सा संबंधी जानकारी (Medical Information)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Medical Information</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Medical Qualification</label>
                                <input type="text" id="hwProfileQual" name="hw_qualification" value="{{ $user_detail->hw_qualification }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Registration No</label>
                                <input type="text" id="hwProfileReg" name="hw_reg_no" value="{{ $user_detail->hw_reg_no }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white text-sm font-mono">
                            </div>
                        </div>
                        </div>
                    </form>
                </div>

            </main>
        </div>
    </main>
    @include('includes.footer')
    
    <script>
        function copyReferralUrl() {

            const referralUrl = window.location.origin + '/health-worker?ref={{ Session::get('refer') }}';

            navigator.clipboard.writeText(referralUrl)
                .then(function () {
                    alert('Referral link copied!');
                })
                .catch(function (error) {
                    console.error('Copy failed:', error);
                });
        }
    </script>