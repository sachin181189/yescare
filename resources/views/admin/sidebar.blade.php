    <style>
        i.fa.fa-times{
            border: 1px solid lightgray;
    padding: 4px;
        }
    </style>
    <!-- Desktop & Tablet Sidebar -->
    <aside id="adminSidebar" class="fixed top-0 bottom-0 left-0 w-64 bg-white border-r border-slate-200/80 z-40 flex flex-col transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-sm">
        <!-- Sidebar Brand Header -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-slate-100 shrink-0">
            <a href="{{ url('dashboard') }}" class="flex items-center gap-2.5">
                <img src="{{ URL::asset('assets/yes/finallogo.png') }}" alt="YES Care Logo" class="h-10 w-auto object-contain">
                <div class="flex flex-col">
                    <span class="text-brand-green font-extrabold text-sm tracking-tight leading-none uppercase">YES CARE ADMIN</span>
                    <span class="text-[9px] text-brand-blue font-bold uppercase tracking-wider mt-0.5">Control Center</span>
                </div>
            </a>
            <button id="closeSidebarBtn" class="lg:hidden text-slate-400 hover:text-slate-700 p-1.5 rounded-lg hover:bg-slate-100" aria-label="Close sidebar">
                <i class="fas fa-times text-lg"></i>
            </button>
        </div>

        <!-- Navigation Menu -->
        <div class="flex-1 overflow-y-auto px-3 py-6 space-y-1.5 custom-scrollbar">
            <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Main Navigation</p>
            
        <a href="{{ url('admin/dashboard') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm bg-emerald-50 text-emerald-700 font-bold border-l-4 border-brand-green shadow-xs">
            <i class="fas fa-th-large w-5 text-center text-base transition-transform group-hover:scale-110 text-brand-green"></i>
            <span>Dashboard</span>
        </a>
        
        <a href="{{ url('admin/member-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-users w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Members</span>
        </a>
        
        <a href="{{ url('admin/health-worker-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Health Workers</span>
        </a>
        
        <a href="{{ url('admin/field-worker-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-briefcase-medical w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Field Workers</span>
        </a>
        
        <a href="{{ url('admin/booking-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-calendar-check w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Bookings</span>
        </a>

        <a href="{{ url('admin/centre-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Tie-Up Centers</span>
        </a>

<!--         <a href="{{ url('admin/centre-settlement') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Center Settlement</span>
        </a> -->

        <a href="{{ url('admin/payment-transfer') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Payment Transfer</span>
        </a>

        <a href="{{ url('admin/query') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Contact Query</span>
        </a>
        <a href="{{ url('admin/donation-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Donation List</span>
        </a>
        <a href="{{ url('admin/admin-user-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Admin User List</span>
        </a>

        <a href="{{ url('admin/video-list') }}" class="flex items-center gap-3.5 px-4 py-3 rounded-xl transition-all duration-200 group text-sm text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium">
            <i class="fas fa-user-nurse w-5 text-center text-base transition-transform group-hover:scale-110 text-slate-400 group-hover:text-slate-700"></i>
            <span>Video List</span>
        </a>
        

            <p class="px-4 text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-6 mb-2">Public Website</p>
            <a href="{{ url('/') }}" target="_blank" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-brand-green transition-colors">
                <span class="flex items-center gap-2.5"><i class="fas fa-globe text-slate-400"></i> Public Website</span>
                <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
            </a>
        </div>

        <!-- Admin Profile Footer -->
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            <div class="flex items-center gap-3 p-2 rounded-xl bg-white border border-slate-200/80 shadow-2xs">
                <div class="w-9 h-9 rounded-full bg-brand-green/10 text-brand-green flex items-center justify-center font-bold text-xs shrink-0 ring-2 ring-brand-green/20">
                    YC
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-bold text-slate-800 truncate">Super Admin</p>
                    <p class="text-[10px] text-slate-500 truncate">yescarefoundation@gmail.com</p>
                </div>
                <a href="{{ url('admin/logout') }}" title="Sign Out" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors cursor-pointer">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </aside>