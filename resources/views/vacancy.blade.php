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
        <h5>Processing...</h5>
        <p>Please wait, do not refresh or close this page.</p>
    </div>
</div>
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-3xl mx-auto">
            <div class="scroll-reveal text-center mb-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-blue-light text-brand-blue text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">रोजगार / भर्ती</span>
                    <span data-lang="en" class="hide-lang opacity-0">HEALTHCARE RECRUITMENT</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2" data-lang="hi">
                    YES Care Foundation – Job Application Form
                </h1>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 hide-lang opacity-0" data-lang="en">
                    YES Care Foundation – Job Application Form
                </h1>
                <p class="text-slate-600" data-lang="hi">मासिक वेतन पर हमारे स्वास्थ्य कर्मियों के नेटवर्क से जुड़ें।</p>
                <p class="text-slate-600 hide-lang opacity-0" data-lang="en">Join our dedicated team of healthcare professionals on monthly salary.</p>
            </div>

            <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
                <form method="post" action="#" class="space-y-8" id="jobForm" enctype="multipart/form-data">
                    @csrf
                    <!-- Section 1: Personal Information -->
                    <input type="hidden" name="refer" value="{{ request('ref') }}">
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-xs flex items-center justify-center">1</span>
                            <span data-lang="hi">व्यक्तिगत जानकारी (Personal Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">आप किस पद के लिए आवेदन कर रहे हैं?*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Position Applied For*</label>
                                <select name="position_applied" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue bg-white text-sm" required>
                                    <option value="Field Worker" data-price="50">Field Worker – Application Fee ₹50</option>
                                    <option value="Public Relations Officer" data-price="50">Public Relations Officer (PRO) – Application Fee ₹50</option>
                                </select>
                                <p class="help-block text-danger error-position_applied"></p>

                            </div>
                            <div>
                                <label for="hw-mobile_number" class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">मोबाइल नंबर (WhatsApp सहित)*</label>
                                <label for="hw-mobile_number" class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Active Mobile Number (Including WhatsApp Number)*</label>
                                <input type="tel" id="mobile_number" name="mobile_number" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" oninput="validateMobile(this)" required>
                                <p class="help-block text-danger error-mobile_number"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">उम्मीदवार का पूरा निाम (हाईस्कू ल प्रमाण पत्रि के अनिुसार)*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Candidate's Full Name (As per High School Certificate)*</label>
                                <input type="text" name="candidate_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-candidate_name"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिता / पति का नाम*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Father's / Husband's Name*</label>
                                <input type="text" name="father_husband_name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-father_husband_name"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi"> जन्म तिथि (Date of Birth)*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Date of Birth*</label>
                                <input type="date" name="date_of_birth" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-date_of_birth"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">ईमेल पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Email Address*</label>
                                <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-email"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लिंग*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Gender*</label>
                                <select name="gender" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue bg-white text-sm" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                                <p class="help-block text-danger error-gender"></p>

                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Address Information -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-xs flex items-center justify-center">2</span>
                            <span data-lang="hi">पता संबंधी जानकारी (Address Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Address Information</span>
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पूरा पता*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Full Address*</label>
                                <textarea name="address" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required></textarea>
                                <p class="help-block text-danger error-address"></p>

                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फ्लैट / मकान नं.</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Flat / House No.</label>
                                    <input type="text" name="flat" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">क्षेत्र / इलाका</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Area</label>
                                    <input type="text" name="area" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लैंडमार्क</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Landmark</label>
                                    <input type="text" name="landmark" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm">
                                </div>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">शहर / ज़िला*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">City*</label>
                                    <input type="text" name="city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-city"></p>

                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">राज्य*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">State*</label>
                                    <input type="text" name="state" value="Uttar Pradesh" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-state"></p>

                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode*</label>
                                    <input type="text" name="pincode" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-pincode"></p>

                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Professional Information -->
                    <div class="space-y-4">
                        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-brand-blue text-white text-xs flex items-center justify-center">3</span>
                            <span data-lang="hi">व्यावसायिक जानकारी (Professional Information)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Professional Information</span>
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">उच्चतम शैक्षणिक योग्यता (10वीं / 12वीं / स्नातक / परास्नातक)*</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Highest Educational Qualification*</label>
                                    <input type="text" name="qualification" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                    <p class="help-block text-danger error-qualification"></p>

                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">क्या आपको सामाजिक कार्य या फील्ड वर्क का पूर्व अनुभव है?</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Do You Have Any Previous Experience in Social Work or Field Work?</label>
                                    <select name="has_experience" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue bg-white text-sm">
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">यदि हाँ, तो कार्य अनुभव का संक्षिप्त विवरण दें</label>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">If Yes, Please Provide a Brief Description of Your Work Experience</label>
                                    <textarea name="experience_details" rows="2" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm"></textarea>

                                </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासपोर्ट साइज फोटो*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Upload Passport Size Photograph*</label>
                                <input type="file" name="candidate_photo" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-candidate_photo"></p>

                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">आधार कार्ड / पहचान पत्र*</label>
                                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Upload Aadhaar Card / Identity Proof*</label>
                                <input type="file" name="identity_proof" placeholder="e.g. D.Pharma / GNM / ANM / BSc" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-blue/40 focus:border-brand-blue text-sm" required>
                                <p class="help-block text-danger error-identity_proof"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Terms & Conditions Checkbox -->
                    <div class="flex items-start gap-2 pt-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="declaration_accepted" id="declaration_accepted" value="Yes" class="mt-1 accent-brand-blue rounded cursor-pointer" required>
                        <label for="terms-hw" class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">Declaration : मैं प्रमाणित करता/करती हूँ कि मेरे द्वारा दी गई सभी जानकारियाँ सत्य हैं और मैं YES Care Foundation के नियमों का पालन करूँगा/करूँगी</span>
                            <span data-lang="en" class="hide-lang opacity-0">Declaration : मैं प्रमाणित करता/करती हूँ कि मेरे द्वारा दी गई सभी जानकारियाँ सत्य हैं और मैं YES Care Foundation के नियमों का पालन करूँगा/करूँगी</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-declaration_accepted"></p>

                    <!-- Submit Button -->
                    <button type="submit" id="rzp-apply-job" class="w-full bg-brand-blue text-white font-bold text-base py-4 rounded-full hover:bg-brand-blue-hover shadow-md hover:scale-[0.99] active:scale-95 transition-all">
                        <span data-lang="hi" class="submittxt">Submit Application</span>
                        <span data-lang="en" class="hide-lang opacity-0 submittxt">Submit Application</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
    @include('includes.footer')
    