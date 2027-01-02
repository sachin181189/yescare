
   @include('includes.header')
   <style>
       .p-4.rounded-2xl.bg-red-50\/70.border.border-emerald-200\/70.flex.items-start.gap-3{
        background: #ff000038;
       }
       .d-none{
        display: none !important;
       }


       <style>
        .d-none{
            display: none !important;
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
       <div id="paymentLoader" style="display:none;">
    <div class="loader-content">
        <div class="spinner"></div>
        <h5>Processing Booking...</h5>
        <p>Please wait, do not refresh or close this page.</p>
    </div>
</div>
    <main class="min-h-screen py-8 sm:py-10 px-3 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <!-- Top Welcome Greeting Card (Member Branding) -->
        <div id="memberProfileCard" class="bg-white rounded-3xl p-4 sm:p-6 lg:p-7 shadow-card border border-slate-200/80 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-5 lg:gap-6">
            <div class="flex items-center gap-3.5 sm:gap-4 w-full md:w-auto min-w-0">
                <div id="memberAvatar" class="w-13 h-13 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-tr from-brand-green to-emerald-500 text-white font-black flex items-center justify-center text-lg sm:text-xl shadow-md shrink-0 ring-4 ring-emerald-50/60">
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
                        <h1 id="memberGreetingName" class="text-lg sm:text-2xl font-black text-slate-900 tracking-tight truncate leading-tight">
                            <span data-lang="hi">{{ Session::get('user_name') }}</span>
                            <span data-lang="en" class="hide-lang opacity-0">{{ Session::get('user_name') }}</span>
                        </h1>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span id="memberRoleBadge" class="h-5 sm:h-6 px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wide bg-emerald-50 text-emerald-800 border border-emerald-200/80 inline-flex items-center justify-center">
                                <span data-lang="hi">सदस्य (Member)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Member</span>
                            </span>
                            <span id="memberPlanBadge" class="h-5 sm:h-6 px-2 sm:px-2.5 py-0.5 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-wide bg-amber-50 text-amber-800 border border-amber-200 inline-flex items-center justify-center">
                                {{ $user_pacakge_plan->membership_name }}
                            </span>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5 flex-wrap leading-tight">
                        <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-subtle-pulse shrink-0"></span>
                        <span id="memberMetaSubText" class="truncate">ID: {{ Session::get('user_phone') }}
                            @if($user_pacakge_plan->description == 'diabetic-care' || $user_pacakge_plan->description == 'anual-health-care')• Next Checkup: {{ date('d M Y', strtotime($user_detail->next_booking)) }}
                             </span>
                            @endif
                    </p>
                </div>
            </div>

            <!-- Header Quick Stats Chips & Action CTA -->
            <div id="memberStatsWrapper" class="grid grid-cols-3 md:flex md:items-center gap-2 sm:gap-3 lg:gap-4 w-full md:w-auto">
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Certificate</p>
                    <p id="chipMemberFasting" class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5"><a href="{{ url('download-certificate') }}"><i class="fa fa-download"></i></a></p>
                </div>
                @if($user_pacakge_plan->membership_name != 'bachat-card')
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">Fasting</p>
                    <p id="chipMemberFasting" class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5">{{ $latest_vitals_log->fasting_sugar??'NA' }}</p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">PP Sugar</p>
                    <p id="chipMemberPP" class="text-sm sm:text-base font-black text-amber-600 font-mono leading-none mt-1.5">{{ $latest_vitals_log->pp_sugar??'NA' }}</p>
                </div>
                <div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider leading-none">HbA1c</p>
                    <p id="chipMemberHbA1c" class="text-sm sm:text-base font-black text-brand-blue font-mono leading-none mt-1.5">{{ $latest_vitals_log->hba1c??'NA' }}</p>
                </div>
                @endif
                <div class="col-span-3 md:col-auto w-full md:w-auto mt-0.5 md:mt-0">
                    <button id="memberBtnBookCheckupHeader" onclick="switchTab('tab-book-test')" class="w-full md:w-auto min-h-[44px] px-5 py-2.5 rounded-xl bg-brand-green hover:bg-brand-green-hover text-white text-xs font-bold shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i class="fas fa-calendar-plus"></i>
                        <span data-lang="hi">+ जांच बुक करें</span>
                        <span data-lang="en" class="hide-lang opacity-0">+ Book Checkup</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Dashboard Main Grid: Sidebar Tabs + Content Area -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            
            <!-- Sidebar Navigation Menu (6 Tabs from Screenshot) -->
            <aside class="lg:col-span-4 xl:col-span-3 bg-white rounded-3xl p-3 sm:p-4 shadow-card border border-slate-200/80 sticky top-28 z-10 isolate">
                <!-- Mobile Horizontal Tab Scroll (on small screens) -->
                <div class="lg:hidden flex overflow-x-auto gap-2 pb-2 mb-2 border-b border-slate-100 no-scrollbar">
                    <button onclick="switchTab('tab-book-test')" data-target="tab-book-test" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-bold bg-brand-green text-white shadow-glow-green flex items-center gap-2">
                        <i class="fas fa-user-check"></i>
                        <span data-lang="hi">जांच बुक करें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Book Test</span>
                    </button>
                    <button onclick="switchTab('tab-test-report')" data-target="tab-test-report" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-file-medical-alt"></i>
                        <span data-lang="hi">जांच रिपोर्ट / भोजन की सूची</span>
                        <span data-lang="en" class="hide-lang opacity-0">Test Report / Diet Chart</span>
                    </button>
                    <button onclick="switchTab('tab-vitals')" data-target="tab-vitals" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-heartbeat"></i>
                        <span data-lang="hi">वाइटल्स इतिहास</span>
                        <span data-lang="en" class="hide-lang opacity-0">Vitals History</span>
                    </button>
                    <button onclick="switchTab('tab-payment-history')" data-target="tab-payment-history" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-heartbeat"></i>
                        <span data-lang="hi">भुगतान इतिहास</span>
                        <span data-lang="en" class="hide-lang opacity-0">Payment History</span>
                    </button>
                    <button onclick="switchTab('tab-update-address')" data-target="tab-update-address" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt"></i>
                        <span data-lang="hi">पता अपडेट</span>
                        <span data-lang="en" class="hide-lang opacity-0">Update Address</span>
                    </button>
                    <button onclick="switchTab('tab-profile')" data-target="tab-profile" class="tab-btn shrink-0 px-4 py-2 rounded-full text-xs font-medium text-slate-700 hover:bg-slate-50 flex items-center gap-2">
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
                <nav class="hidden lg:flex flex-col space-y-1.5" aria-label="Member Dashboard Tabs">
                    <!-- Tab 1: Book Test (Default Active) -->
                    <button onclick="switchTab('tab-book-test')" data-target="tab-book-test" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-bold bg-brand-green text-white shadow-glow-green transition-all duration-200 border border-brand-green group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-white/20 text-white flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">जांच बुक करें</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Book Test</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-white tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 2: Test Report -->
                    <button onclick="switchTab('tab-test-report')" data-target="tab-test-report" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-file-medical-alt"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">जांच रिपोर्ट / भोजन की सूची</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Test Report / Diet Chart</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <!-- Tab 3: Vitals History (Read-only) -->
                    <button onclick="switchTab('tab-vitals')" data-target="tab-vitals" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">वाइटल्स इतिहास</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Vitals History</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-xs text-slate-400 tab-chevron transition-transform group-hover:translate-x-1"></i>
                    </button>

                    <button onclick="switchTab('tab-payment-history')" data-target="tab-payment-history" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
                        <div class="flex items-center gap-3">
                            <div class="tab-icon-box w-9 h-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-sm shrink-0 transition-colors">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div>
                                <span data-lang="hi" class="block leading-tight">भुगतान इतिहास</span>
                                <span data-lang="en" class="block leading-tight hide-lang opacity-0">Payment History</span>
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
                    <button onclick="switchTab('tab-profile')" data-target="tab-profile" class="tab-btn w-full flex items-center justify-between p-3.5 rounded-2xl text-left text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-brand-green transition-all duration-200 border border-transparent group">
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
                
                <!-- ── PANEL 1: Book Test (From Screenshot 102) ── -->
                <div id="tab-book-test" class="tab-panel transition-all duration-300">
                    <div class="flex items-center justify-between pb-6 mb-6 border-b border-slate-100">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">जांच बुक करें (Book Test)</h2>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Book Medical Test</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">मासिक शुगर एवं स्वास्थ्य जांच के लिए सुविधाजनक तिथि व समय चुनें</p>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Select convenient date & time for your monthly diabetic checkup</p>
                        </div>
                        <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center text-xl shrink-0">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                    </div>

            @if (count($errors) > 0)
                <div class="msg alert alert-danger">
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
                <form method="post" id="bookingForm" action="#" class="space-y-6 max-w-2xl">
                        @csrf
                        <!-- Membership Benefit Reminder Pill -->
                        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/70 flex items-start gap-3">
                            <i class="fas fa-check-circle text-brand-green text-lg mt-0.5"></i>
                            <div class="text-xs sm:text-sm text-slate-700">
                                <p class="font-bold text-emerald-900" data-lang="hi">यस केयर सदस्यता के अंतर्गत निःशुल्क जांच</p>
                                <p class="font-bold text-emerald-900 hide-lang opacity-0" data-lang="en">Complimentary Checkup Included With Membership</p>
                                <p class="text-slate-600 mt-0.5" data-lang="hi">हेल्थ वर्कर आपके पंजीकृत पते पर आकर रक्त शर्करा (शुगर) एवं स्वास्थ्य जांच करेंगे।</p>
                                <p class="text-slate-600 mt-0.5 hide-lang opacity-0" data-lang="en">A dedicated health worker will visit your registered address for the sample collection.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="pt-2">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">सदस्य चुनें</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Select Member</label>
                                    <select name="member_name" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium">
                                            <option value="">Select member</option>
                                            @foreach($family_members as $fm)
                                                <option value="{{ $fm->name }}">{{ $fm->name }}(Age-{{ $fm->age }})</option>
                                            @endforeach
                                    </select>
                                    <p class="help-block text-danger error-member_name"></p>

                                </div>

                            </div>
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    <i class="far fa-calendar-alt text-brand-green mr-1"></i>
                                    <span data-lang="hi">जांच की तारीख</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Select Date</span>
                                </label>
                                <input type="date" name="booking_date" value="" class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium text-slate-800" required>
                                <p class="help-block text-danger error-booking_date"></p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    <i class="far fa-clock text-brand-green mr-1"></i>
                                    <span data-lang="hi">जांच का समय</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Select Time</span>
                                </label>
                                <input type="time" name="booking_time" value="" class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium text-slate-800" required>
                                <p class="help-block text-danger error-booking_date"></p>
                            </div>
                        </div>

                        <!-- Instructions / Fasting note -->
                        <div class="pt-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                <span data-lang="hi">जांच प्रकार (Test Type)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Test Type</span>
                            </label>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @if($user_pacakge_plan->description == 'diabetic-care' || $user_pacakge_plan->description == 'anual-health-care')
                                <?php $package_disable = ''; $package_checked = 'checked'; $other_package_checked = ''; ?>
                                @else
                                <?php $package_disable = 'disabled'; $package_checked = ''; $other_package_checked = 'checked'; ?>
                                @endif
                                <label class="flex items-center p-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white cursor-pointer transition-all" onclick="show_hide_prescription('package');">
                                    <input type="radio" name="test_type" value="Package" {{ $package_disable }} {{ $package_checked }} class="accent-brand-green mr-3">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800" data-lang="hi">पैकेज जांच (Package)</p>
                                        <p class="text-xs font-bold text-slate-800 hide-lang opacity-0" data-lang="en">Package Test</p>
                                        <p class="text-[10px] text-slate-500" data-lang="hi">सदस्यता प्लान अंतर्गत शामिल नियमित जांच</p>
                                        <p class="text-[10px] text-slate-500 hide-lang opacity-0" data-lang="en">Included in membership plan</p>
                                    </div>
                                </label>
                                <label class="flex items-center p-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white cursor-pointer transition-all" onclick="show_hide_prescription('other');">
                                    <input type="radio" name="test_type" value="Other" class="accent-brand-green mr-3" {{ $other_package_checked }}>
                                    <div>
                                        <p class="text-xs font-bold text-slate-800" data-lang="hi">अन्य जांच (Other)</p>
                                        <p class="text-xs font-bold text-slate-800 hide-lang opacity-0" data-lang="en">Other / Custom Test</p>
                                        <p class="text-[10px] text-slate-500" data-lang="hi">अतिरिक्त अथवा अन्य विशेष स्वास्थ्य जांच</p>
                                        <p class="text-[10px] text-slate-500 hide-lang opacity-0" data-lang="en">Additional custom diagnostic checkup</p>
                                    </div>
                                </label>
                                <p class="help-block text-danger error-test_type"></p>

                            </div>
                            <div class="prescription grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 d-none" style="display: block;">
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    <i class="far fa-file text-brand-green mr-1"></i>
                                    <span data-lang="hi">डॉक्टर का पर्चा</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Prescription</span>
                                </label>
                                <input type="file" name="prescription" value="" class="w-full px-4 py-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium text-slate-800">
                            </div>
                        </div>
                        <div class="pt-2">
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">
                                <span data-lang="hi">डॉक्टर से मुलाकात (Docter Visit Type)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Docter Visit Type</span>
                            </label>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <label class="flex items-center p-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white cursor-pointer transition-all">
                                    <input type="radio" name="visit_type" id="visit_type" value="Home" checked class="accent-brand-green mr-3" onclick="show_hide_label('Home');">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800" data-lang="hi">घर पर जाकर जांच (Home Visit)</p>
                                        <p class="text-xs font-bold text-slate-800 hide-lang opacity-0" data-lang="en">Home Visit</p>
                                        <p class="text-[10px] text-slate-500" data-lang="hi">सदस्य के घर जाकर जाँच करना</p>
                                        <p class="text-[10px] text-slate-500 hide-lang opacity-0" data-lang="en">Visit the member’s home for verification</p>
                                    </div>
                                </label>
                                <label class="flex items-center p-3.5 rounded-2xl border border-slate-200 bg-slate-50/50 hover:bg-white cursor-pointer transition-all">
                                    <input type="radio" name="visit_type" value="Centre" class="accent-brand-green mr-3" onclick="show_hide_label('Centre');">
                                    <div>
                                        <p class="text-xs font-bold text-slate-800" data-lang="hi">केंद्र पर जाकर जांच (Centre Visit)</p>
                                        <p class="text-xs font-bold text-slate-800 hide-lang opacity-0" data-lang="en">Centre Visit</p>
                                        <p class="text-[10px] text-slate-500" data-lang="hi">जाँच के लिए केंद्र पर जाना</p>
                                        <p class="text-[10px] text-slate-500 hide-lang opacity-0" data-lang="en">Visit the center for checkup</p>
                                    </div>
                                </label>
                                <p class="help-block text-danger error-visit_type"></p>

                            </div>
                        </div>
                        <div class="pt-2 centrediv" style="width:49%;display: inline-block;">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">केंद्र का प्रकार चयन करें (Select Centre Type)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Select Centre Type</label>
                                <select name="centre_type" id="centre_type" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium" onchange="get_centre_list(this.value);">
                                        <option value="">Select centre type</option>
                                        <option value="Diagnostic centre">Diagnostic centre</option>
                                        <option value="Medical store">Medical store</option>
                                        <option value="Hospital">Hospital</option>
                                        <option value="Doctor clinic">Doctor clinic</option>
                                </select>
                                <p class="help-block text-danger error-centre_type"></p>

                            </div>
                        </div>
                        <input type="hidden" name="centre_branch_id" value="" id="centre_branch_id">
                        <div class="pt-2 centrediv" style="width:49%;display: inline-block;">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">केंद्र का चयन करें (Select Centre)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Select Centre</label>
                                <select name="centre" id="centre_list" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-medium" onchange="set_collection_charge();">
                                        <option value="" data-charge="NA">Select centre</option>
                                </select>
                                <p class="help-block text-danger error-centre"></p>

                            </div>
                        </div>
                            <p id="collection_charge" style="color:red;"></p>
                            <p id="centre_address" style="color:green;"></p>
                            <p id="centre_error" style="color:red;"></p>

                        <div class="pt-4">
                            <button type="submit" id="rzp-booking" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-2">
                                <i class="fas fa-calendar-check"></i>
                                <span data-lang="hi">अभी बुक करें (Book Now)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Book Now</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ── PANEL 2: Test Report (From Screenshot 103) ── -->
                <div id="tab-test-report" class="tab-panel hidden transition-all duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 mb-6 border-b border-slate-100 gap-4">
                        <div>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">जांच रिपोर्ट (Test Report)</h2>
                            <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Test Report</h2>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">अपनी पूर्व जांच रिपोर्ट एवं स्वास्थ्य रिकॉर्ड देखें</p>
                            <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">View diagnostic records & health checkup reports</p>
                        </div>
                        @if($diet_chart)
                        <div>
                            <hr style="border-right: 2px solid lightgray;height: 61px;">
                        </div>
                        <div>
                            <a href="{{ url('/') }}/yes/diet_chart/{{ $diet_chart->diet_chart }}" download=""><div class="px-3 py-2.5 sm:px-4 sm:py-3 rounded-2xl bg-slate-50 border border-slate-200/80 text-center flex flex-col justify-center items-center min-w-0 md:min-w-[92px] shadow-2xs">
                                <p class="text-[20px] font-bold text-slate-400 uppercase tracking-wider leading-none">Diet Chart</p>
                                <p class="text-sm sm:text-base font-black text-slate-900 font-mono leading-none mt-1.5" style="font-size: 20px;"><i class="fa fa-download"></i></p>
                            </div></a>
                        </div>
                        @endif
                    </div>

                    <!-- Test Report Table (Exact Columns Preserved) -->
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/90 shadow-sm">
                        <table class="datatable w-full text-left text-xs sm:text-sm text-slate-700">
                            <thead class="bg-gradient-to-r from-[#2a8b3f] to-brand-green text-white uppercase text-[11px] sm:text-xs font-bold tracking-wider">
                                <tr>
                                    <th class="py-3.5 px-4 sm:px-5">
                                        <span data-lang="hi">रिपोर्ट फाइल</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Report File</span>
                                    </th>
                                    <th class="py-3.5 px-4">
                                        <span data-lang="hi">बुकिंग नं.</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Booking No</span>
                                    </th>
                                    <th class="py-3.5 px-4">
                                        <span data-lang="hi">बुकिंग तारीख</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Booking Date</span>
                                    </th>
                                    <th class="py-3.5 px-4">
                                        <span data-lang="hi">समय</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Booking Time</span>
                                    </th>
                                    <th class="py-3.5 px-4">
                                        <span data-lang="hi">डॉक्टर से मुलाकात</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Docter Visit Type</span>
                                    </th>
                                    <th class="py-3.5 px-4">
                                        <span data-lang="hi">स्थिति</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Status</span>
                                    </th>
                                    <th class="py-3.5 px-4">
                                        <span data-lang="hi">हेल्थ वर्कर नाम</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Health Worker Name</span>
                                    </th>
                                    <th class="py-3.5 px-4 text-center">
                                        <span data-lang="hi">कार्रवाई</span>
                                        <span data-lang="en" class="hide-lang opacity-0">Action</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($bookings as $um)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="py-4 px-4 sm:px-5 font-medium text-slate-500">
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            <i class="fas fa-clock text-[10px] text-amber-500"></i>
                                            <span data-lang="hi">@if(empty($um->report_file)) अपलोड प्रतीक्षारत @else <a href="{{ url('/') }}" download> Download </a> @endif</span>
                                            <span data-lang="en" class="hide-lang opacity-0">@if(empty($um->report_file)) Not uploaded yet @else <a href="{{ url('/') }}" download> Download </a> @endif</span>
                                        </span>
                                    </td>
                                    <td class="py-4 px-4 font-mono font-bold text-slate-900">
                                        {{ $um->booking_no }}
                                    </td>
                                    <td class="py-4 px-4 font-medium text-slate-700">
                                        {{ $um->booking_date }}
                                    </td>
                                    <td class="py-4 px-4 text-slate-600">
                                        {{ $um->booking_time }}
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
                                            <span data-lang="hi">विवरण</span>
                                            <span data-lang="en" class="hide-lang opacity-0">Details</span>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- ── PANEL 2b: Vitals History (Read-only – Own vitals only) ── -->
                <div id="tab-vitals" class="tab-panel hidden transition-all duration-300">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 mb-6 border-b border-slate-100 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0 border border-rose-100">
                                <i class="fas fa-heartbeat"></i>
                            </div>
                            <div>
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">वाइटल्स एवं शुगर इतिहास</h2>
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Vitals & Sugar History</h2>
                                <p class="text-xs sm:text-sm text-slate-500 mt-0.5" data-lang="hi">हेल्थ वर्कर द्वारा दर्ज की गई होम-विजिट रीडिंग्स (केवल पढ़ने योग्य)</p>
                                <p class="text-xs sm:text-sm text-slate-500 mt-0.5 hide-lang opacity-0" data-lang="en">Home-visit readings recorded by your Health Worker (read-only)</p>
                            </div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                            <i class="fas fa-lock text-[10px]"></i>
                            <span data-lang="hi">केवल देखें</span>
                            <span data-lang="en" class="hide-lang opacity-0">View only</span>
                        </span>
                    </div>
                    <div id="memberVitalsSummary" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 mb-6">
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-2xs">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Fasting</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $latest_vitals_log->fasting_sugar??'NA'}}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-2xs">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">PP (Post Prandial)</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $latest_vitals_log->pp_sugar??'NA'}}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-2xs">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">HbA1c</p>
                            <p class="text-sm font-extrabold text-brand-blue mt-0.5">{{ $latest_vitals_log->hba1c??'NA'}}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-2xs">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">BP</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $latest_vitals_log->blood_pressure??'NA'}}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-white border border-slate-200 text-center shadow-2xs">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Weight</p>
                            <p class="text-sm font-extrabold text-slate-900 mt-0.5">{{ $latest_vitals_log->body_weight??'NA'}}</p>
                        </div>
                    </div>
                    <div class="p-3 rounded-2xl bg-amber-50 border border-amber-200/70 flex items-start gap-2.5 mb-5">
                        <i class="fas fa-info-circle text-amber-600 mt-0.5 text-sm"></i>
                        <p class="text-xs leading-relaxed text-amber-900">
                            <span data-lang="hi"><strong>ध्यान दें:</strong> वाइटल्स केवल आपके असाइन्ड हेल्थ वर्कर द्वारा दर्ज किए जाते हैं। यदि कोई मान गलत लगे तो अपने हेल्थ वर्कर से संपर्क करें — आप स्वयं इसे संपादित नहीं कर सकते।</span>
                            <span data-lang="en" class="hide-lang opacity-0"><strong>Note:</strong> Vitals are logged only by your assigned Health Worker. If a value looks incorrect, contact your Health Worker — you cannot edit it yourself.</span>
                        </p>
                    </div>
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/90 shadow-sm">
                        <table class="datatable w-full text-left text-xs sm:text-sm text-slate-700">
                            <thead class="bg-gradient-to-r from-[#2a8b3f] to-brand-green text-white uppercase text-[10px] sm:text-xs font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-4"><span data-lang="hi">तारीख</span><span data-lang="en" class="hide-lang opacity-0">Date</span></th>
                                    <th class="py-3 px-3">Fasting (mg/dL)</th>
                                    <th class="py-3 px-3">PP (mg/dL)</th>
                                    <th class="py-3 px-3">HbA1c</th>
                                    <th class="py-3 px-3">BP</th>
                                    <th class="py-3 px-3">Weight</th>
                                    <th class="py-3 px-3"><span data-lang="hi">दर्जकर्ता</span><span data-lang="en" class="hide-lang opacity-0">Recorded By</span></th>
                                </tr>
                            </thead>
                            <tbody id="memberVitalsBody" class="divide-y divide-slate-100 bg-white">
                                @foreach($vitals_log as $vl)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-800">{{ $vl->checkup_date }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-slate-900">{{ $vl->fasting_sugar }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-slate-900">{{ $vl->pp_sugar }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-brand-blue font-mono">{{ $vl->body_weight }}</td>
                                    <td class="py-3 px-3 text-xs text-slate-700">{{ $vl->blood_pressure }}</td>
                                    <td class="py-3 px-3 text-xs text-slate-700">{{ $vl->body_weight }}</td>
                                    <td class="py-3 px-3 text-[11px] text-slate-600 font-medium">{{ $vl->user_name }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p id="memberVitalsCount" class="mt-3 text-xs text-slate-500 px-1 font-medium">Showing 3 reading(s)</p>
                </div>

                <!-- tab payment history -->
                <div id="tab-payment-history" class="tab-panel hidden transition-all duration-300">
                        <div class="flex items-center gap-3">
                            <div>
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">भुगतान इतिहास</h2>
                                <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Payment History</h2>
                            </div>
                        </div>
                    <div class="overflow-x-auto rounded-2xl border border-slate-200/90 shadow-sm">
                        <table class="datatable w-full text-left text-xs sm:text-sm text-slate-700">
                            <thead class="bg-gradient-to-r from-[#2a8b3f] to-brand-green text-white uppercase text-[10px] sm:text-xs font-bold tracking-wider">
                                <tr>
                                    <th class="py-3 px-3">Amount</th>
                                    <th class="py-3 px-3">Payment status</th>
                                    <th class="py-3 px-3">Payment method</th>
                                    <th class="py-3 px-3">Transaction id</th>
                                    <th class="py-3 px-3">Created at</th>
                                </tr>
                            </thead>
                            <tbody id="memberVitalsBody" class="divide-y divide-slate-100 bg-white">
                                @foreach($user_payment as $up)
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="py-3 px-4 font-mono text-xs font-semibold text-slate-800">{{ $up->amount }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-slate-900">{{ $up->payment_status }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-slate-900">{{ $up->payment_method }}</td>
                                    <td class="py-3 px-3 font-bold text-xs text-brand-blue font-mono">{{ $up->transaction_id }}</td>
                                    <td class="py-3 px-3 text-xs text-slate-700">{{ $up->created_at }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p id="memberVitalsCount" class="mt-3 text-xs text-slate-500 px-1 font-medium">Showing 3 reading(s)</p>
                </div>
                <!-- ── PANEL 3: Update Address (From Screenshot 104) ── -->
                <div id="tab-update-address" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">पता की जानकारी (Address Information)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Address Information</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">घर या कार्यालय का पता अपडेट करें जहां हेल्थ वर्कर जांच के लिए पहुंच सकें</p>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Update your residential or office address for home sample visits</p>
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

                <!-- ── PANEL 4: Profile (From Screenshot 105) ── -->
                <div id="tab-profile" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">प्रोफाइल विवरण (Personal & Medical Profile)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Profile Information</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">अपनी व्यक्तिगत एवं मधुमेह स्वास्थ्य स्थिति की जानकारी प्रबंधित करें</p>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Manage your personal details and diabetes medical history</p>
                    </div>
                    <!-- Inner Profile Sub-Tabs (first tab default) -->
                    <div class="flex gap-2 mb-6 flex-wrap">
                        <button onclick="switchProfileInnerTab('tab-profile','profile-sub-personal')" data-profile-sub="profile-sub-personal" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-bold bg-brand-green text-white shadow-sm transition-colors">Personal</button>
                        <button onclick="switchProfileInnerTab('tab-profile','profile-sub-medical')" data-profile-sub="profile-sub-medical" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Medical</button>
                        <button onclick="switchProfileInnerTab('tab-profile','profile-sub-emergency')" data-profile-sub="profile-sub-emergency" class="profile-sub-btn px-4 py-2 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 hover:bg-slate-200 transition-colors">Emergency Contact</button>
                    </div>

                    <form method="post" action="#" id="profileform" class="space-y-8 max-w-3xl">
                        @csrf
                        <div id="profile-sub-personal" class="profile-sub-panel space-y-6">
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
                            </div>
                        </div>

                        </div>
                        <div id="profile-sub-medical" class="profile-sub-panel hidden space-y-6">
                        <!-- 2. Medical Information Section (Exact Fields from Screenshot) -->
                        <div class="pt-0">
                            <h3 class="text-base font-bold text-brand-blue flex items-center gap-2 mb-4">
                                <i class="fas fa-heartbeat"></i>
                                <span data-lang="hi">चिकित्सा संबंधी जानकारी (Medical Information)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Medical Information</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">आपको मधुमेह कब से है?</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Since when do you have diabetes?</label>
                                    <input type="text" name="duration_of_diabetes" value="{{ $user_detail->duration_of_diabetes }}" placeholder="e.g. 2 years" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">कोई अन्य बीमारी?</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Any other illness?</label>
                                    <input type="text" name="other_medical_conditions" value="{{ $user_detail->other_medical_conditions }}" placeholder="e.g. Hypertension" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">कोई एलर्जी?</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Any allergies?</label>
                                    <input type="text" name="have_any_allergies" value="{{ $user_detail->have_any_allergies }}" placeholder="e.g. None / Penicillin" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>
                            </div>
                        </div>

                        </div>
                        <div id="profile-sub-emergency" class="profile-sub-panel hidden space-y-6">
                        <!-- 3. Emergency Contact Section -->
                        <div class="pt-0">
                            <h3 class="text-base font-bold text-rose-600 flex items-center gap-2 mb-4">
                                <i class="fas fa-phone-square-alt"></i>
                                <span data-lang="hi">आपातकालीन संपर्क (Emergency Contact Person)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Emergency Contact Person</span>
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">संपर्क व्यक्ति का नाम (Name)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Contact Person Name</label>
                                    <input type="text" name="emergency_person_name" value="{{ $user_detail->emergency_person_name }}" placeholder="e.g. Ramesh Singh" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">संबंध (Relationship)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Relationship</label>
                                    <input type="text" name="emergency_relationship" value="{{ $user_detail->emergency_relationship }}" placeholder="e.g. Spouse / Brother" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">आपातकालीन मोबाइल (Phone)</label>
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Emergency Mobile</label>
                                    <input type="tel" name="emergency_contact_no" value="{{ $user_detail->emergency_contact_no }}" placeholder="10-digit mobile" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm font-mono">
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="pt-2">
                            <button type="submit" id="updateprofilebtn" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all">
                                <span data-lang="hi">विवरण सुरक्षित करें (Update)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Update Profile</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ── PANEL 5: Change Password (From Screenshot 106) ── -->
                <div id="tab-change-password" class="tab-panel hidden transition-all duration-300">
                    <div class="pb-6 mb-6 border-b border-slate-100">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight" data-lang="hi">सुरक्षा एवं पासवर्ड (Security)</h2>
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">Security & Password</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1" data-lang="hi">अपने यस केयर खाते की सुरक्षा के लिए पासवर्ड बदलें</p>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1 hide-lang opacity-0" data-lang="en">Update your account password for enhanced security</p>
                    </div>

                    <form method="post" id="changepasswordform" action="#" class="space-y-5 max-w-xl">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">वर्तमान पासवर्ड (Current Password)</label>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Current Password</label>
                            <input type="password" name="current_password" placeholder="Enter current password" data-placeholder-hi="वर्तमान पासवर्ड दर्ज करें" data-placeholder-en="Enter current password" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">नया पासवर्ड (Password)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">New Password</label>
                                <input type="password" name="password" placeholder="Enter password" data-placeholder-hi="नया पासवर्ड दर्ज करें" data-placeholder-en="Enter password" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" required>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2" data-lang="hi">पासवर्ड की पुष्टि (Confirm Password)</label>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2 hide-lang opacity-0" data-lang="en">Confirm Password</label>
                                <input type="password" name="confirm_password" placeholder="Confirm password" data-placeholder-hi="नए पासवर्ड की पुष्टि करें" data-placeholder-en="Confirm password" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green transition-all text-sm" required>
                            </div>
                        </div>

                        <div class="pt-4">
                            <button type="submit" id="updatepasswordbtn" class="w-full sm:w-auto px-8 py-3.5 text-sm font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-[1.02] active:scale-95 transition-all">
                                <span data-lang="hi">पासवर्ड अपडेट करें (Update)</span>
                                <span data-lang="en" class="hide-lang opacity-0">Update Password</span>
                            </button>
                        </div>
                    </form>
                </div>

            </main>
        </div>
    </main>
   @include('includes.footer')
   <script>
        function get_centre_list(centre_type)
        {
            $("#centre_error").html('');
            let visit_type = $('input[name="visit_type"]:checked').val();
            $.ajax({
             url: "{{ route('get-centre-list') }}",
             type: 'POST',
             data: {
                "_token": "{{ csrf_token() }}",
                 "centre_type":centre_type,
                 "visit_type":visit_type
                },
             error: function() {
                swal("OOPS !", "Something is wrong !", "error");
             },
             success: function(res) {
                var html = `<option value="" data-charge="NA">Select centre</option>`;
                if(res.length > 0)
                {
                    $.each(res, function(key,val) {
                        html += `<option value="`+val.c_id+`" data-address="`+val.address+`" data-charge="`+val.collection_charge+`">`+val.centre_name+`</option>`;
                    });
                }
                else
                {
                    $("#centre_error").html('No centre is available at your location. Please check or update your address.');
                }
                $("#centre_list").html(html);
                $("#collection_charge").html('');
                $("#centre_address").html('');

             }
          });
        }
        function set_collection_charge()
        {
            let visitType = $('input[name="visit_type"]:checked').val();
            var charge = $('#centre_list').find(':selected').data('charge');
            var centre_address = $('#centre_list').find(':selected').data('address');
            if(visitType == 'Home' && charge != 0)
            {
            var html = `<span style="font-weight: bold;">Note</span>: A sample collection fee of ₹`+charge+` is applicable.`;
            }
            else
            {
                var html = '';
            }
            if(charge == 'NA')
            {
                $("#collection_charge").html('');
            }
            else
            {
                $("#collection_charge").html(html);
            }
            $("#centre_address").html('Centre address: '+centre_address);

        }
       function show_hide_label(type)
       {
            if(type == 'Centre')
            {
                $("#collection_charge").html('');
            }
            else
            {
                set_collection_charge();
            }
            $("#centre_type").val('');
            $("#centre_error").html('');
            $("#centre_address").html('');
            $("#centre_list").html('<option value="" data-charge="NA">Select centre</option>');

       }
        function show_hide_prescription(type)
       {
            if(type == 'package')
            {
                $(".prescription").addClass('d-none');
            }
            else
            {
                $(".prescription").removeClass('d-none');
            }
       }
   </script>