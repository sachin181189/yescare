    @include('includes.header')
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto">
            <div class="scroll-reveal text-center mb-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">फील्ड प्रतिनिधि भर्ती</span>
                    <span data-lang="en" class="hide-lang opacity-0">FIELD TEAM RECRUITMENT</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2" data-lang="hi">
                    फील्ड वर्कर पंजीकरण
                </h1>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 hide-lang opacity-0" data-lang="en">
                    Field Worker Registration
                </h1>
                <p class="text-slate-600" data-lang="hi">अपने क्षेत्र में यस केयर फाउंडेशन के अधिकृत प्रतिनिधि बनें।</p>
                <p class="text-slate-600 hide-lang opacity-0" data-lang="en">Become a registered representative for YES Care Foundation in your area.</p>
            </div>

            <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
                <form method="post" id="registerForm" action="#" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <!-- Section 1: Personal Information -->
                    <input type="hidden" name="refer" value="{{ request('ref') }}">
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
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पूरा नाम*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Full Name*</label>
                                <input type="text" name="fname" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                <p class="help-block text-danger error-fname"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">ईमेल पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Email Address*</label>
                                <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                <p class="help-block text-danger error-email"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लिंग*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Gender*</label>
                                <select name="gender" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange bg-white text-sm" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                                <p class="help-block text-danger error-gender"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">रूप में पंजीकृत है*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Registered as*</label>
                                <select name="registered_as" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue bg-white text-sm" required>
                                    <option value="Freelancer">Freelancer</option>
                                    <option value="Salaried">Salaried</option>
                                </select>
                                <p class="help-block text-danger error-registered_as"></p>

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
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पूरा पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Full Address*</label>
                                <textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required></textarea>
                                <p class="help-block text-danger error-address"></p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फ्लैट / मकान नं.</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Flat / House No.</label>
                                    <input type="text" name="flat" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">क्षेत्र / इलाका</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Area</label>
                                    <input type="text" name="area" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लैंडमार्क</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Landmark</label>
                                    <input type="text" name="landmark" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">शहर / ज़िला*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">City*</label>
                                    <input type="text" name="city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                    <p class="help-block text-danger error-city"></p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">राज्य*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">State*</label>
                                    <input type="text" name="state" value="Uttar Pradesh" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                    <p class="help-block text-danger error-state"></p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode*</label>
                                    <input type="text" name="pincode" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                    <p class="help-block text-danger error-pincode"></p>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पते का प्रकार</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Address Type</label>
                                    <select name="address_type" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange bg-white text-sm">
                                        <option value="1">Home</option>
                                        <option value="2">Office</option>
                                    </select>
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
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">निवास प्रमाण पत्र*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Address proof*</label>
                                <input type="file" name="address_proof" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                                <p class="help-block text-danger error-address_proof"></p>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">योग्यता (Qualification)</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Qualification</label>
                                <input type="file" name="qualification" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फील्ड वर्क अनुभव</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Field Work Experience</label>
                                <input type="text" name="field_work_experience" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">चिकित्सीय स्थिति (यदि कोई हो)</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Medical Condition (If Any)</label>
                                <input type="text" name="medical_condition" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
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
                    <div class="flex items-start gap-2 pt-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="agree" value="1" id="agree-fw" class="mt-1 accent-brand-orange rounded cursor-pointer" required>
                        <label for="agree-fw" class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">गोपनीयता नीति (Privacy Policy)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">Privacy Policy</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-agree"></p>
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="terms" value="1" id="terms-fw" class="mt-1 accent-brand-orange rounded cursor-pointer" required>

                        <label class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a href="https://yescarefoundation.org/field-worker/term-condition" target="_blank" class="text-brand-orange font-bold hover:underline">नियम और शर्तें (Terms & Conditions)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a href="https://yescarefoundation.org/field-worker/term-condition" target="_blank" class="text-brand-orange font-bold hover:underline">Terms & Conditions</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-terms"></p>

                    <!-- Submit Button -->
                    <button type="submit" id="rzp-button_field_worker" class="w-full bg-brand-orange text-white font-bold text-base py-4 rounded-full hover:bg-brand-orange-hover shadow-glow-orange hover:scale-[0.99] active:scale-95 transition-all">
                        <span data-lang="hi">अभी पंजीकरण करें (Register Now)</span>
                        <span data-lang="en" class="hide-lang opacity-0">Register Now</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
    @include('includes.footer')
