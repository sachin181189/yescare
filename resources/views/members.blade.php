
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
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-green-light text-brand-green text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">सदस्य पंजीकरण</span>
                    <span data-lang="en" class="hide-lang opacity-0">MEMBERSHIP REGISTRATION</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2" data-lang="hi">
                    संस्थान के सदस्य बनें
                </h1>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 hide-lang opacity-0" data-lang="en">
                    Become a Member
                </h1>
                <p class="text-slate-600" data-lang="hi">यस केयर फाउंडेशन से जुड़ें और वर्ष भर नियमित स्वास्थ्य सेवाएं और परामर्श प्राप्त करें।</p>
                <p class="text-slate-600 hide-lang opacity-0" data-lang="en">Join YES Care Foundation for year-round healthcare monitoring and medical benefits.</p>
            </div>

            <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
                <form method="post" action="#" id="registerForm" class="space-y-8">
    @csrf

    <input type="hidden" name="registered_by" value="0">
    <input type="hidden" name="payment_method" value="Online">

    <!-- Section 1: Select Package -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">पैकेज चुनें (Select Package)*</span>
            <span data-lang="en" class="hide-lang opacity-0">Select Package*</span>
        </h3>

        <select class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green bg-white transition-all text-sm"
                name="package" id="package" onchange="show_hide_family_member_div();" required>
            <option value="">Select a package...</option>
            @foreach($member_package as $m)
                <option data-desc="{{ $m->description }}" value="{{ $m->id }}"
                        data-price="{{ $m->offer_price }}"
                        @if(@$_GET['type'] == $m->description) selected @endif>
                    {{ $m->name }} (₹{{ $m->offer_price }})
                </option>
            @endforeach
        </select>
        <p class="help-block text-danger error-package"></p>
    </div>

    <!-- Section 2: Personal Information -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">व्यक्तिगत जानकारी (Personal Information)</span>
            <span data-lang="en" class="hide-lang opacity-0">Personal Information</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">मोबाइल नंबर*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Mobile Number*</label>
                <input type="tel" id="mobile" name="phone"
                       inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       oninput="validateMobile(this)" required>
                <p class="help-block text-danger error-phone"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पूरा नाम*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Full Name*</label>
                <input type="text" name="fname"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       required>
                <p class="help-block text-danger error-fname"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">ईमेल पता</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Email Address</label>
                <input type="email" name="email"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लिंग (Gender)*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Gender*</label>
                <select name="gender"
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green bg-white text-sm"
                        required>
                    <option value="">Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
                <p class="help-block text-danger error-gender"></p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">उम्र</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Age</label>
                <input type="number" name="age"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>
        </div>
    </div>

    <!-- Section 3: Family Information -->
    <div class="space-y-4 familymemberdiv d-none">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>

            <span data-lang="hi">परिवार के सदस्यों की जानकारी</span>
            <span data-lang="en" class="hide-lang opacity-0">Family Information</span>

            <span id="familyMemberCount" class="px-2 py-1 rounded-full bg-brand-green/10 text-brand-green text-xs font-bold">
                0 Member
            </span>
        </h3>

        <p class="text-sm text-slate-600" data-lang="hi">
            अपने परिवार के अन्य सदस्यों का नाम, उम्र और लिंग जोड़ें। यह जानकारी देना वैकल्पिक है।
        </p>
        <p class="text-sm text-slate-600 hide-lang opacity-0" data-lang="en">
            Add the name, age and gender of your family members. This information is optional.
        </p>

        <div id="familyMembers" class="space-y-4"></div>

        <button type="button" id="addFamilyMember"
                class="inline-flex items-center gap-2 px-4 py-3 rounded-xl border border-brand-green text-brand-green font-bold text-sm hover:bg-brand-green/5 transition-all">
            <span>+</span>
            <span data-lang="hi">परिवार का सदस्य जोड़ें</span>
            <span data-lang="en" class="hide-lang opacity-0">Add Family Member</span>
        </button>
    </div>
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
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
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">फ्लैट/मकान नंबर</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Flat/House No</label>
                    <input type="text" name="flat" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                    <p class="help-block text-danger error-city"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">क्षेत्र</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Area</label>
                    <input type="text" name="area" value="" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                    <p class="help-block text-danger error-state"></p>
                </div>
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
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड*</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode*</label>
                    <input type="text" name="pincode" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm" required>
                    <p class="help-block text-danger error-pincode"></p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">लैंडमार्क</label>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Landmark</label>
                    <input type="text" name="landmark" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                </div>
            </div>
        </div>
    </div>
    <!-- Section 4: Medical Information -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">चिकित्सा संबंधी जानकारी (Medical Information)</span>
            <span data-lang="en" class="hide-lang opacity-0">Medical Information</span>
        </h3>

        <div class="space-y-4">
            <div class="duration_of_diabetes d-none">
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">आपको शुगर कब से है?</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Since when do you have diabetes?</label>
                <input type="text" name="duration_of_diabetes"
                       placeholder="e.g. 2 years / 6 months"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">कोई अन्य बीमारी?</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Any other illness?</label>
                <input type="text" name="other_medical_conditions"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">कोई एलर्जी?</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Any allergies?</label>
                <input type="text" name="have_any_allergies"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
            </div>
        </div>
    </div>

    <!-- Section 5: Security -->
    <div class="space-y-4">
        <h3 class="text-base font-bold text-slate-900 border-b border-slate-200 pb-2 flex items-center gap-2">
            <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs flex items-center justify-center"><i class="fa fa-arrow-right"></i></span>
            <span data-lang="hi">सुरक्षा (Security)</span>
            <span data-lang="en" class="hide-lang opacity-0">Security</span>
        </h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Password*</label>
                <input type="password" name="password"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       required>
                <p class="help-block text-danger error-password"></p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पासवर्ड की पुष्टि करें*</label>
                <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Confirm Password*</label>
                <input type="password" name="confirm_password"
                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                       required>
                <p class="help-block text-danger error-confirm_password"></p>
            </div>
        </div>
    </div>

    <!-- Terms & Conditions -->
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="agree" value="1" id="privacy-mb" class="mt-1 accent-brand-orange rounded cursor-pointer" required>
                        <label for="privacy-mb" class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">गोपनीयता नीति (Privacy Policy)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a href="{{ url('privacy-policy') }}" target="_blank" class="text-brand-orange font-bold hover:underline">Privacy Policy</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-agree"></p>
                    <div class="flex items-start gap-2" style="margin-bottom: 5px;">
                        <input type="checkbox" name="terms" value="1" id="terms-mb" class="mt-1 accent-brand-orange rounded cursor-pointer" required>

                        <label class="text-xs text-slate-600 cursor-pointer">
                            <span data-lang="hi">मैंने <a class="text-brand-orange font-bold hover:underline" onclick="gototerms();" style="cursor:pointer;">नियम और शर्तें (Terms & Conditions)</a> पढ़ ली है और मैं सहमत हूँ।</span>
                            <span data-lang="en" class="hide-lang opacity-0">I have read and agree to the <a class="text-brand-orange font-bold hover:underline" onclick="gototerms();" style="cursor:pointer;">Terms & Conditions</a>.</span>
                        </label>
                    </div>
                    <p class="help-block text-danger error-terms"></p>

    <!-- Submit Button -->
    <button type="submit" id="rzp-button1"
            class="w-full bg-brand-green text-white font-bold text-base py-4 rounded-full hover:bg-brand-green-hover shadow-glow-green hover:scale-[0.99] active:scale-95 transition-all">
        <span data-lang="hi">अभी पंजीकरण करें (Register Now)</span>
        <span data-lang="en" class="hide-lang opacity-0">Register Now</span>
    </button>
</form>
            </div>
        </div>
    </section>
    @include('includes.footer')

    <script>
$(document).ready(function () {
    let familyIndex = 0;

    $('#addFamilyMember').on('click', function () {
        const index = familyIndex++;

        const html = `
            <div class="family-member border border-slate-200 rounded-xl p-4 space-y-4 family_member_div">
                <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                    <h4 class="font-bold text-slate-900 text-sm">
                        Family Member ${index + 1}
                    </h4>

                    <button type="button"
                            class="removeFamilyMember text-red-600 text-sm font-semibold">
                        Remove
                    </button>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Full Name*
                    </label>
                    <input type="text"
                           name="family_members[${index}][name]"
                           maxlength="255"
                           placeholder="Enter full name"
                           class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                           required>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Age*
                        </label>
                        <input type="number"
                               name="family_members[${index}][age]"
                               min="0" max="120"
                               placeholder="Enter age"
                               class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm"
                               required>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Gender*
                        </label>
                        <select name="family_members[${index}][gender]"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green bg-white text-sm"
                                required>
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
            <input type="hidden" name="family_members[${index}][is_parent]" value="No">
        `;

        $('#familyMembers').append(html);
        $("#familyMemberCount").text(familyIndex+" Member");
    });

    $(document).on('click', '.removeFamilyMember', function () {
        $(this).closest('.family-member').remove();
        familyIndex = familyIndex-1;
        $("#familyMemberCount").text(familyIndex+" Member");
    });
});

function show_hide_family_member_div()
{
    var package_desc = $('#package').find(':selected').data('desc');
    if(package_desc == 'bachat-card' || package_desc == 'anual-health-care')
    {
        $('#familyMembers').html('');
        $(".familymemberdiv").removeClass('d-none');
        $(".duration_of_diabetes").addClass('d-none');
    }
    else
    {
        $(".familymemberdiv").addClass('d-none');
        $(".duration_of_diabetes").removeClass('d-none');
        $('#familyMembers').html('');
    }
}

function gototerms()
{
    var package = $('#package option:selected').data('desc');
    var url = "https://yescarefoundation.org/diagnostic-centre/term-condition";

    if (package == 'diabetic-care') {
        url = "https://yescarefoundation.org/diabetic-care/term-condition";
    } else if (package == 'diabetic') {
        url = "https://yescarefoundation.org/diabetic/term-condition";
    } else if (package == 'pre-diabetic') {
        url = "https://yescarefoundation.org/pre-diabetic/term-condition";
    } else if (package == 'bachat-card') {
        url = "https://yescarefoundation.org/bachat-card/term-condition";
    } else if (package == 'anual-health-care') {
        url = "https://yescarefoundation.org/anual-health-care/term-condition";
    }else{
        url = "https://yescarefoundation.org/term-condition";
    }

    window.open(url, '_blank');
}
</script>