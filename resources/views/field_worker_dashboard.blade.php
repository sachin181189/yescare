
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
        <!-- Top Welcome Greeting Card (Field Worker Branding) -->
        <div id="fwProfileCard" class="bg-white rounded-3xl p-4 sm:p-6 lg:p-7 shadow-card border border-slate-200/80 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-5 lg:gap-6">
            <div class="flex items-center gap-3.5 sm:gap-4 w-full md:w-auto min-w-0">
                <div id="fwAvatar" class="w-13 h-13 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-brand-orange to-amber-400 text-white font-black flex items-center justify-center text-lg sm:text-xl shadow-md shrink-0 ring-4 ring-orange-50/60">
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
                        <h1 id="fwGreetingName" class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight truncate leading-tight">
                            <span data-lang="hi">{{ Session::get('user_name') }} (फील्ड वर्कर)</span>
                            <span data-lang="en" class="hide-lang opacity-0">{{ Session::get('user_name') }} (Field Worker)</span>
                        </h1>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span id="fwRoleBadge" class="h-5 sm:h-6 px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wide bg-amber-50 text-brand-orange border border-amber-200/80 inline-flex items-center justify-center">
                                Field Worker
                            </span>
                            <span id="fwDutyBadge" class="h-5 sm:h-6 px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wide bg-emerald-50 text-emerald-700 border border-emerald-200 inline-flex items-center justify-center">
                                Active Duty
                            </span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap leading-tight">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-subtle-pulse shrink-0"></span>
                        <span id="fwMetaSubText" class="truncate">ID: FW-{{ $user_detail->city }}-{{ Session::get('user_phone') }}</span>
                    </p>
                </div>
            </div>

            <!-- Header Quick Stats Chips & Action CTA -->
            <div id="fwStatsWrapper" class="grid grid-cols-3 md:flex md:items-center gap-2 sm:gap-3 lg:gap-4 w-full md:w-auto">
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">ID Card</p>
                    <p id="chipMemberFasting" class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5"><a href="{{ url('download-idcard') }}"><i class="fa fa-download"></i></a></p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Registered</p>
                    <p id="chipFWRegistrations" class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5">{{ count($user_member) }}</p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Bookings</p>
                    <p id="chipFWBookings" class="text-sm sm:text-base font-black text-brand-blue font-mono leading-none mt-1.5">{{ count($bookings) }}</p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Assigned</p>
                    <p id="chipFWAssigned" class="text-sm sm:text-base font-black text-brand-green font-mono leading-none mt-1.5">{{ count($bookings) }}</p>
                </div>
                <div class="col-span-3 md:col-auto w-full md:w-auto mt-0.5 md:mt-0">
                    <button id="fwBtnNewMemberHeader" onclick="switchTab('tab-member-registration')" class="w-full md:w-auto min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fas fa-user-plus"></i>
                        <span data-lang="hi">+ नया सदस्य</span>
                        <span data-lang="en" class="hide-lang opacity-0">+ Register Member</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Dashboard Main Grid: Sidebar Tabs + Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            
            <!-- Sidebar Navigation Menu (6 Tabs for Field Worker from Screenshot) -->
            <aside class="lg:col-span-4 xl:col-span-3 bg-white rounded-3xl p-3 sm:p-4 shadow-card border border-slate-200/80 sticky top-28 z-10 isolate">
                <!-- Mobile Horizontal Tab Scroll -->
                <div class="lg:hidden flex overflow-x-auto gap-2 pb-2 mb-2 border-b border-slate-100 no-scrollbar">
                    <button onclick="switchTab('tab-member-registration')" data-target="tab-member-registration" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-bold bg-brand-green text-white shadow-glow-green flex items-center gap-2">
                        <i class="fas fa-user-plus"></i>
                        <span data-lang="hi">सदस्य पंजीकरण</span>
                        <span data-lang="en" class="hide-lang opacity-0">Member Registration</span>
                    </button>
                    <button onclick="switchTab('tab-bookings')" data-target="tab-bookings" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-calendar-check"></i>
                        <span data-lang="hi">बुकिंग्स</span>
                        <span data-lang="en" class="hide-lang opacity-0">Bookings</span>
                    </button>
                    <button onclick="switchTab('tab-registered-member')" data-target="tab-registered-member" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-star"></i>
                        <span data-lang="hi">पंजीकृत सदस्य</span>
                        <span data-lang="en" class="hide-lang opacity-0">Registered Member</span>
                    </button>
                    <button onclick="switchTab('tab-update-address')" data-target="tab-update-address" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <span data-lang="hi">पता</span>
                        <span data-lang="en" class="hide-lang opacity-0">Address</span>
                    </button>
                    <button onclick="switchTab('tab-fw-profile')" data-target="tab-fw-profile" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-user"></i>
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
                <nav class="hidden lg:flex flex-col space-y-1.5" aria-label="Field Worker Dashboard Tabs">
                    <!-- Tab 1: Member Registration (Default Active in FW screenshot 113) -->
                    <button onclick="switchTab('tab-member-registration')" data-target="tab-member-registration" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-bold bg-brand-green text-white shadow-glow-green transition-all duration-200 border border-brand-green group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-white/20 text-white flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">सदस्य पंजीकरण</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Member Registration</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-white tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 2: Bookings -->
                    <button onclick="switchTab('tab-bookings')" data-target="tab-bookings" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">जांच बुकिंग्स</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Bookings</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 3: Registered Member -->
                    <button onclick="switchTab('tab-registered-member')" data-target="tab-registered-member" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-star"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">पंजीकृत सदस्य</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Registered Member</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 4: Update Address -->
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

                    <!-- Tab 5: Profile -->
                    <button onclick="switchTab('tab-fw-profile')" data-target="tab-fw-profile" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">प्रोफाइल</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Profile</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 6: Change Password -->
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
                
                <!-- ── PANEL 1: Member Registration (From Screenshot 113) ── -->
                <div id="tab-member-registration" class="tab-panel transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">सदस्य पंजीकरण (Member Registration)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Member Registration</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">नए मधुमेह रोगी को यस केयर फाउंडेशन स्वास्थ्य सदस्यता में नामांकित करें</p>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Enroll a new diabetic patient into the YES Care health membership</p>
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

                <!-- ── PANEL 2: Bookings (From Screenshot 114) ── -->
                <div id="tab-bookings" class="tab-panel hidden transition-all duration-300 space-y-8">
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
                                <label for="hwReportFileInput" class="block text-xs font-bold text-slate-700 cursor-pointer" data-lang="hi">रिपोर्ट फाइल (Report PDF)</label>
                                <label for="hwReportFileInput" class="block text-xs font-bold text-slate-700 hide-lang opacity-0 cursor-pointer" data-lang="en">Report File</label>
                                <label for="hwReportFileInput" class="relative w-full h-11 rounded-xl border border-slate-200 bg-white shadow-2xs flex items-center px-3 overflow-hidden cursor-pointer hover:border-slate-300">
                                    <input id="hwReportFileInput" type="file" name="report_file" class="w-full text-xs text-slate-500 file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border file:border-slate-300 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer" accept="application/pdf">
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

                <!-- ── PANEL 3: Registered Member (From Screenshot 115) ── -->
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

                <!-- ── PANEL 4: Update Address (From Screenshot 116) ── -->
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

                <!-- ── PANEL 5: Profile (From Screenshot 117) ── -->
                <div id="tab-fw-profile" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">प्रोफाइल जानकारी (Profile Information)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Profile Information</h2>
                    </div>
                    <div class="flex gap-2 mb-6 flex-wrap">
                        <button onclick="switchProfileInnerTab('tab-fw-profile','fw-profile-sub-personal')" data-profile-sub="fw-profile-sub-personal" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-bold bg-brand-green text-white shadow-sm transition-colors">Personal</button>
                        <button onclick="switchProfileInnerTab('tab-fw-profile','fw-profile-sub-work')" data-profile-sub="fw-profile-sub-work" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Work & Qualifications</button>
                    </div>

                    <form id="profileform" class="space-y-6 max-w-2xl" method="post" enctype="multipartform-data">
                        <input type="hidden" name="_token" value="">
                        <div id="fw-profile-sub-personal" class="profile-sub-panel space-y-6">
                        <!-- 1. Personal Information Section -->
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

                        </div>
                        <div id="fw-profile-sub-work" class="profile-sub-panel hidden space-y-6">
                        <!-- 2. Professional & Field Work Information (Synced with Registration & Admin) -->
                        <div class="pt-0">
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-briefcase-medical"></i>
                                <span data-lang="hi">व्यावसायिक एवं फील्ड कार्य विवरण (Field Qualifications & Experience)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Field Qualifications & Experience</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">आधार नंबर (Aadhar No)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Aadhar No</label>
                                    <input type="text" name="aadhar_no" value="{{ $user_detail->aadhar_no }}" maxlength="12" minlength="12" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-mono" placeholder="12-digit Aadhar Number">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">शैक्षणिक योग्यता (Qualification)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Qualification</label>
                                    <input type="text" name="higher_qualification" value="{{ $user_detail->higher_qualification }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium" placeholder="e.g. Graduate / Intermediate">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">फील्ड वर्क अनुभव (Field Experience)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Field Work Experience</label>
                                    <input type="text" name="field_work_experience" value="{{ $user_detail->field_work_experience }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="e.g. 3 Years">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">चिकित्सीय स्थिति (Medical Condition)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Medical Condition (If Any)</label>
                                    <input type="text" name="medical_condition" value="{{ $user_detail->medical_condition }}" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" placeholder="e.g. None">
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="pt-4 border-t border-slate-100">
                            <button type="submit" id="updateprofilebtn" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all">
                                <span data-lang="hi">अपडेट करें (Update)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Update</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ── PANEL 6: Change Password (From Screenshot 118) ── -->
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