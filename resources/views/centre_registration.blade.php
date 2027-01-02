    @include('includes.header')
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
        <h5>Processing Payment...</h5>
        <p>Please wait, do not refresh or close this page.</p>
    </div>
</div>
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto">
            <div class="scroll-reveal text-center mb-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">सेंटर के साथ साझेदारी</span>
                    <span data-lang="en" class="hide-lang opacity-0">Centre Tie-up</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2" data-lang="hi">
                    केंद्र साझेदारी पंजीकरण
                </h1>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 hide-lang opacity-0" data-lang="en">
                    Centre Tie-up Registration
                </h1>
                <p class="text-slate-600" data-lang="hi">स्वास्थ्य सेवाओं के विस्तार में हमारा साझेदार बनें।</p>
                <p class="text-slate-600 hide-lang opacity-0" data-lang="en">Become Our Partner in Expanding Healthcare Services.</p>
            </div>

            <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
                <form method="post" id="centreRegisterForm" action="#" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <!-- Section 1: Personal Information -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-orange text-white text-xs flex items-center justify-center">1</span>
                            <span data-lang="hi">व्यक्तिगत जानकारी (Personal Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="fw-mobile" class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">मोबाइल नंबर*</label>
                                <label for="fw-mobile" class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Mobile Number*</label>
                                <input type="tel" id="mobile" name="phone" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" oninput="validateMobile(this)" required>
                                <p class="help-block text-danger error-phone"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">केंद्र का नाम*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Centre Name*</label>
                                <input type="text" name="centre_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                <p class="help-block text-danger error-centre_name"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">केंद्र कोड(If any)</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Centre Code(If any)</label>
                                <input type="text" name="centre_code" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                <p class="help-block text-danger error-code"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">केंद्र मालिक का नाम*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Centre Owner Name*</label>
                                <input type="text" name="owner_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                <p class="help-block text-danger error-owner_name"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">ईमेल पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Email Address*</label>
                                <input type="email" name="email" value="" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                <p class="help-block text-danger error-email"></p>
                            </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">केंद्र का प्रकार</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Centre Type</label>
                                    <select name="centre_type" id="centre_type" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange bg-white text-sm">
                                        <option value="Medical store">Medical store</option>
                                        <option value="Diagnostic centre">Diagnostic centre</option>
                                        <option value="Doctor clinic">Doctor clinic</option>
                                        <option value="Hospital">Hospital</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">सेवा का प्रकार</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Service Type</label>
                                    <select name="service_type" id="service_type" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange bg-white text-sm" onchange="set_collection(this.value);">
                                        <option value="Home">Home Visit</option>
                                        <option value="Centre">Centre Visit</option>
                                        <option value="Both">Both</option>
                                    </select>
                                </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">होम विज़िट शुल्क*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Home Visit Charge*</label>
                                <input type="number" name="collection_charge" id="collection_charge" min="0" value="0" placeholder="0" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                <p class="help-block text-danger error-collection_charge"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Address Information -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-orange text-white text-xs flex items-center justify-center">2</span>
                            <span data-lang="hi">पता संबंधी जानकारी (Address Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Address Information</span>
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Address*</label>
                                <textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required></textarea>
                                <p class="help-block text-danger error-address"></p>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-1 gap-2">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">शहर / ज़िला*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">City*</label>
                                    <input type="text" name="city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                    <p class="help-block text-danger error-city"></p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">राज्य*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">State*</label>
                                    <input type="text" name="state" value="" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                    <p class="help-block text-danger error-state"></p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लैंडमार्क</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Landmark</label>
                                    <input type="text" name="landmark" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode*</label>
                                    <input type="text" name="pincode" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                    <p class="help-block text-danger error-pincode"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Professional Information -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-orange text-white text-xs flex items-center justify-center">3</span>
                            <span data-lang="hi">व्यावसायिक जानकारी (Professional Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Professional Information</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-1 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पंजीकरण प्रमाण पत्र</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Registration Certificate</label>
                                <input type="file" name="registration_copy" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                <p class="help-block text-danger error-registration_copy"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Security -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-orange text-white text-xs flex items-center justify-center">4</span>
                            <span data-lang="hi">सुरक्षा (Security)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Security</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Password*</label>
                                <input type="password" name="password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                <p class="help-block text-danger error-password"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड की पुष्टि करें*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Confirm Password*</label>
                                <input type="password" name="confirm_password" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                <p class="help-block text-danger error-confirm_password"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Conditions Checkbox -->
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="agree" value="1" id="privacy-fw" class="mt-1 accent-brand-orange rounded cursor-pointer" required>
                        <label for="privacy-fw" class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">गोपनीयता नीति (Privacy Policy)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">Privacy Policy</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-agree"></p>
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="terms" value="1" id="terms-fw" class="mt-1 accent-brand-orange rounded cursor-pointer" required>

                        <label class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a class="text-brand-orange font-bold hover:underline" onclick="gototerms();" style="cursor:pointer;">नियम और शर्तें (Terms & Conditions)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a class="text-brand-orange font-bold hover:underline" onclick="gototerms();" style="cursor:pointer;">Terms & Conditions</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-terms"></p>

                    <!-- Submit Button -->
                    <button type="submit" id="rzp-button_centre" class="w-full bg-brand-orange text-white font-bold text-base py-4 rounded-full hover:bg-brand-orange-hover shadow-glow-orange hover:scale-[0.99] active:scale-95 transition-all">
                        <span data-lang="hi">अभी पंजीकरण करें (Register Now)</span>
                        <span data-lang="en" class="hide-lang opacity-0">Register Now</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
    @include('includes.footer')
    <script>
        function gototerms()
        {
            var centre_type = $('#centre_type option:selected').val();
            var url = "https://yescarefoundation.org/diagnostic-centre/term-condition";

            if (centre_type == 'Diagnostic centre') {
                url = "https://yescarefoundation.org/diagnostic-centre/term-condition";
            } else if (centre_type == 'Medical store') {
                url = "https://yescarefoundation.org/medical-store/term-condition";
            } else if (centre_type == 'Doctor clinic') {
                url = "https://yescarefoundation.org/doctor-clinic/term-condition";
            } else if (centre_type == 'Hospital') {
                url = "https://yescarefoundation.org/hospital/term-condition";
            }

            window.open(url, '_blank');
        }
        function set_collection(val) {
            if (val == 'Centre') {
                $("#collection_charge").prop('disabled', true).val(0);
            } else {
                $("#collection_charge").prop('disabled', false).val(0);
            }
        }
    </script>
