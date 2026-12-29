<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>YES CARE CENTRE - Login</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="Favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/svg+xml" href="Favicon/favicon.svg" />
    <link rel="shortcut icon" href="Favicon/favicon.ico" />
    <link rel="apple-touch-icon" sizes="180x180" href="Favicon/apple-touch-icon.png" />
    <link rel="manifest" href="Favicon/site.webmanifest" />
    <meta name="theme-color" content="#64AA2D">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="YES Care">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (Compiled) & FontAwesome -->
    <link href="{{ URL::asset('assets/css/tailwind-compiled.css') }}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Logo Header -->
        <div class="text-center mb-8">
            <a href="{{ url('/') }}" class="inline-flex flex-col items-center gap-2">
                <img src="{{ URL::asset('assets/yes/finallogo.png') }}" alt="YES Care Foundation" class="h-14 w-auto object-contain">
                <div class="mt-2">
                    <span class="text-brand-green font-extrabold text-lg tracking-tight uppercase">YES CARE CENTRE</span>
                    <span class="block text-[11px] text-brand-blue font-bold uppercase tracking-wider">Management Control Center</span>
                </div>
            </a>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl p-8 shadow-card border border-slate-200/80 space-y-6">
            <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-100 rounded-xl mb-8">

                <a href="{{ url('login') }}"
                    class="p-2 py-3 rounded-lg text-sm font-bold transition-all
                    {{ request()->is('login') ? 'bg-brand-green text-white shadow-sm' : 'text-slate-600 hover:bg-white' }}">
                    <i class="fas fa-user mr-1"></i> Member Login
                </a>

                <a href="{{ url('yescare-centre') }}"
                    class="p-2 py-3 rounded-lg text-sm font-bold transition-all
                    {{ !request()->is('login') ? 'bg-brand-green text-white shadow-sm' : 'text-slate-600 hover:bg-white' }}">
                    <i class="fas fa-hospital mr-1"></i> Centre Login
                </a>

            </div>
            <div class="text-left pb-2 border-b border-slate-100">
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Centre Sign In</h1>
                <p class="text-xs text-slate-500 mt-1">Authorized personnel and foundation centres only.</p>
            </div>
                @if (session('msg'))
                <div id="loginErrorAlert" class="p-3 rounded-xl bg-red-50 text-red-700 border border-red-200 text-xs font-semibold">{{ session('msg') }}</div>
                @endif

            <form id="adminLoginForm" method="POST" class="space-y-4" action="{{ route('centre.login') }}">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Centre Email / Username</label>
                    <div class="relative">
                        <i class="fas fa-user-shield absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="email" name="email" id="adminAuthId" value="" required placeholder="admin@yescarefoundation.org" class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green text-xs transition-all">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Password</label>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="password" name="password" id="adminPassword" value="" required placeholder="Enter password" class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand-green/30 focus:border-brand-green text-xs transition-all">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                        <input type="checkbox" checked class="rounded border-slate-300 text-brand-green focus:ring-brand-green">
                        <span>Keep me signed in</span>
                    </label>
                    <!-- <a href="{{URL::to('forget-password')}}" class="font-bold text-brand-green hover:underline">Forgot password?</a> -->
                </div>

                <button type="submit" id="adminSubmitBtn" class="w-full py-3.5 px-6 rounded-2xl bg-brand-green hover:bg-brand-green-hover text-white font-bold text-xs tracking-wide uppercase transition-all shadow-glow-green hover:scale-[1.01] active:scale-95 flex items-center justify-center gap-2 mt-4 cursor-pointer">
                    <span>Access Centre Portal</span>
                    <i class="fas fa-arrow-right text-xs"></i>
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-center text-xs text-slate-500">
                <p>Protected by YES Care 256-bit SSL Security</p>
                <div class="mt-2 flex justify-center gap-3 text-[11px] text-brand-blue font-medium">
                    <a href="{{ url('/') }}" class="hover:underline">Back to Main Website</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
