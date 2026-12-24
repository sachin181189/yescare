   @include('includes.header')
      <style>
       .p-4.rounded-2xl.bg-red-50\/70.border.border-emerald-200\/70.flex.items-start.gap-3{
        background: #ff000038;
       }
   </style>
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen flex items-center justify-center">
        <div class="scroll-reveal max-w-md w-full bg-white rounded-3xl shadow-card p-8 sm:p-10 border border-slate-200/90">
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
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">ईमेल पता</label>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Email</label>
                    <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all text-sm" placeholder="Enter your mobile number" required>
                </div>
<!--                 <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">पासवर्ड</label>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all text-sm" placeholder="Enter your password" required>
                </div> -->
                <button type="submit" class="w-full bg-brand-green text-white font-bold text-base py-3.5 rounded-full hover:bg-brand-green-hover shadow-glow-green hover:scale-[0.99] active:scale-95 transition-all mt-4">
                    <span data-lang="hi">लॉगिन (Sign In)</span>
                    <span data-lang="en" class="hide-lang opacity-0">Sign In</span>
                </button>
            </form>
        </div>
    </section>
@include('includes.footer')
<script>
        setTimeout(function () {

            $('.error-control').remove();

        }, 5000);
</script>