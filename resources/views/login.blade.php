   @include('includes.header')
      <style>
       .p-4.rounded-2xl.bg-red-50\/70.border.border-emerald-200\/70.flex.items-start.gap-3{
        background: #ff000038;
       }
   </style>
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen flex items-center justify-center">
        <div class="scroll-reveal max-w-md w-full bg-white rounded-3xl shadow-card p-8 sm:p-10 border border-slate-200/90">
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
            <div class="text-center mb-8">
                <div class="w-14 h-14 rounded-2xl bg-brand-green-light text-brand-green flex items-center justify-center mx-auto mb-3 text-xl font-bold">
                    <i class="fas fa-lock"></i>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mb-1" data-lang="hi">वापसी पर स्वागत है</h1>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 mb-1 hide-lang opacity-0" data-lang="en">Welcome Back</h1>
                <p class="text-sm text-slate-500" data-lang="hi">अपने यस केयर खाते में लॉगिन करें</p>
                <p class="text-sm text-slate-500 hide-lang opacity-0" data-lang="en">Sign in to your YES Care account</p>
            @if (session('error'))
                <div class="error-control msg p-4 rounded-2xl bg-red-50/70 border border-emerald-200/70 flex items-start gap-3 mt-2">
                    <i class="fas fa-times text-brand-green text-lg mt-0.5 text-danger"></i>
                    <div class="text-xs sm:text-sm text-slate-700">
                        <p class="font-bold text-emerald-900">{{ session('error') }}</p>
                    </div>
                </div>
            @endif
            </div>
            <form method="post" action="{{ route('user-auth') }}" autocomplete="off" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">मोबाइल नंबर</label>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Mobile Number</label>
                    <input type="text" name="auth_id" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all text-sm" placeholder="Enter your mobile number" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">पासवर्ड</label>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all text-sm" placeholder="Enter your password" required>
                </div>
                <div class="flex items-center justify-between mt-2">
<!--                     <label class="flex items-center text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox" class="mr-2 accent-brand-green rounded"> 
                        <span data-lang="hi">मुझे याद रखें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Remember me</span>
                    </label> -->
                    
                        <span data-lang="hi">पासवर्ड भूल गए? <a href="#" class="text-xs text-brand-green hover:underline font-semibold"> अपना पासवर्ड रीसेट करने के लिए यहाँ क्लिक करें  </a></span> 
                        <span data-lang="en" class="hide-lang opacity-0">Forgot Password? <a href="#" class="text-xs text-brand-green hover:underline font-semibold"> Click Here to reset your password</a></span>
                    
                </div>
                <button type="submit" class="w-full bg-brand-green text-white font-bold text-base py-3.5 rounded-full hover:bg-brand-green-hover shadow-glow-green hover:scale-[0.99] active:scale-95 transition-all mt-4">
                    <span data-lang="hi">लॉगिन (Sign In)</span>
                    <span data-lang="en" class="hide-lang opacity-0">Sign In</span>
                </button>
            </form>

<!--             <div class="mt-8 text-center text-xs text-slate-600">
                <span data-lang="hi">खाता नहीं है? <a href="members.html" class="text-brand-green font-bold hover:underline">पंजीकरण करें</a></span>
                <span data-lang="en" class="hide-lang opacity-0">Don't have an account? <a href="members.html" class="text-brand-green font-bold hover:underline">Register now</a></span>
            </div> -->
        </div>
    </section>
@include('includes.footer')
<script>
        setTimeout(function () {

            $('.error-control').remove();

        }, 5000);

</script>