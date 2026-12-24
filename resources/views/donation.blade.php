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
        <h5>Processing donation...</h5>
        <p>Please wait, do not refresh or close this page.</p>
    </div>
</div>
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto">
            <div class="scroll-reveal text-center max-w-2xl mx-auto mb-12">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">दान करें</span>
                    <span data-lang="en" class="hide-lang opacity-0">DONATION</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-3" data-lang="hi">
                    आइए, ज़रूरतमंद लोगों के बेहतर जीवन के लिए दान करें।
                </h1>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-3 hide-lang opacity-0" data-lang="en">
                    Let's donate for a better life for people in need.
                </h1>
                <p class="text-slate-600 text-base" data-lang="hi">
                    आपका सहयोग शुगर के गरीब और असहाय मरीजों को नियमित जांच और दवाएं उपलब्ध कराने में मदद करेगा।
                </p>
                <p class="text-slate-600 text-base hide-lang opacity-0" data-lang="en">
                    Your contribution directly supports regular health checkups and subsidized treatment for underprivileged diabetic patients.
                </p>
            </div>

            <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card max-w-xl mx-auto">
                <div class="text-center mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-brand-orange flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900" data-lang="hi">दान विवरण</h2>
                    <h2 class="text-xl font-bold text-slate-900 hide-lang opacity-0" data-lang="en">Donation Details</h2>
                </div>

                <form id="donationFormnew" method="post" class="space-y-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">पूरा नाम*</label>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Full Name*</label>
                        <input type="text" name="donor_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all" required>
                        <p class="help-block text-danger error-donor_name"></p>
                    </div>

                    <div>
                        <label for="donation-email" class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">ईमेल*</label>
                        <label for="donation-email" class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Email*</label>
                        <input type="email" id="donation-email" name="donor_email" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all" required>
                        <p class="help-block text-danger error-donor_email"></p>
                    </div>

                    <div>
                        <label for="donation-mobile" class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">मोबाइल नंबर*</label>
                        <label for="donation-mobile" class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Mobile Number*</label>
                        <input type="tel" id="donation-mobile" name="donor_mobile" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all" required>
                        <p class="help-block text-danger error-donor_mobile"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">पता*</label>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Address*</label>
                        <input type="text" name="donor_address" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all" required>
                        <p class="help-block text-danger error-donor_address"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">दान राशि (₹)*</label>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Donation Amount (₹)*</label>
                        <input type="number" name="amount" id="amount" placeholder="₹500, ₹1000, ₹2500..." class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all" required>
                        <p class="help-block text-danger error-amount"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5" data-lang="hi">टिप्पणी (वैकल्पिक)</label>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5 hide-lang opacity-0" data-lang="en">Remarks (Optional)</label>
                        <input type="text" name="remarks" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green transition-all">
                        <p class="help-block text-danger error-remarks"></p>
                    </div>

                    <button type="submit" class="w-full bg-brand-orange text-white font-bold text-base py-4 rounded-full hover:bg-brand-orange-hover shadow-glow-orange hover:scale-[0.99] active:scale-95 transition-all" id="rzp-buttonnew">
                        <span data-lang="hi">अभी दान करें (Donate Now)</span>
                        <span data-lang="en" class="hide-lang opacity-0">Donate Now</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
    @include('includes.footer')
<script>
</script>
<script>
    window.razorpayKey = @json(config('services.razorpay.key'));
</script>