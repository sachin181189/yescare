   @include('includes.header')

    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto space-y-16">
            <!-- Header -->
            <div class="scroll-reveal text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-green-light text-brand-green text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">हमारे बारे में</span>
                    <span data-lang="en" class="hide-lang opacity-0">ABOUT US</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4">
                    Healthcare with Care, Trust & Savings
                </h1>
                <p class="text-slate-600 text-base sm:text-lg" data-lang="hi">
                    यस केयर फाउंडेशन शुगर के मरीजों के शारीरिक, मानसिक और आर्थिक स्वास्थ्य की देख-भाल करने के लिए समर्पित संस्थान है।
                </p>
                <p class="text-slate-600 text-base sm:text-lg hide-lang opacity-0" data-lang="en">
                    YES Care Foundation is dedicated to caring for the physical, mental, and financial well-being of diabetic patients.
                </p>
            </div>

            <!-- Content Card with Side-by-Side Banner Graphic (banner3.PNG) -->
            <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <!-- Text Block -->
                    <div class="w-full md:w-3/5 space-y-4">
                        <h2 class="text-2xl font-extrabold text-slate-900" data-lang="hi">हमारा दृष्टिकोण और कार्यप्रणाली</h2>
                        <h2 class="text-2xl font-extrabold text-slate-900 hide-lang opacity-0" data-lang="en">Our Approach & Philosophy</h2>
                        <p class="text-slate-600 leading-relaxed" data-lang="hi">
                            आज की भाग दौड़ भरी ज़िंदगी में लोग अपने वाहनों की सर्विस तो नियमित रूप से करवाते हैं लेकिन अपने और परिवार के स्वास्थ्य की अनदेखी कर देते हैं। यस केयर फाउंडेशन का उद्देश्य हेल्थ वर्करों के माध्यम से घर-घर जाकर नियमित जांच और मार्गदर्शन उपलब्ध कराना है।
                        </p>
                        <p class="text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">
                            In today's fast-paced world, regular health checkups often take a backseat. YES Care Foundation is bridging this gap by sending trained Health Workers directly to patients' doorsteps for regular monitoring, blood tests, and doctor consultations.
                        </p>
                        <div class="flex items-center gap-4 sm:gap-6 pt-2">
                            <div class="flex-1 space-y-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                    <span>Affordable Annual Fees</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                    <span>Preventive Healthcare</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                    <span>Regular Health Monitoring</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                    <span>Doctor Support</span>
                                </div>
                            </div>
                            <!-- Smaller banner3.PNG for Mobile/Tablet -->
                            <div class="md:hidden w-32 sm:w-44 shrink-0">
                                <div class="rounded-2xl overflow-hidden shadow-card border border-slate-200/90 bg-slate-50 p-1.5 sm:p-2">
                                    <img src="{{ URL::asset('assets/yes/banner3.PNG') }}" alt="Healthcare Banner" class="w-full h-auto object-contain rounded-xl">
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Desktop Banner Graphic (Full Size) -->
                    <div class="hidden md:flex w-full md:w-2/5 justify-center">
                        <img src="{{ URL::asset('assets/yes/banner3.PNG') }}" alt="YES Care Healthcare Support" class="w-full max-w-xs h-auto object-contain rounded-2xl shadow-sm border border-slate-100">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-16">
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <iframe src="{{ URL::asset('assets/docs/COI.pdf') }}" width="100%" height="300px" style="border:none;"></iframe>
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="en" class="hide-lang opacity-0">COI</span>
                    </a>
                </div>
                                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <iframe src="{{ URL::asset('assets/docs/E MOA.pdf') }}" width="100%" height="300px" style="border:none;"></iframe>
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="en" class="hide-lang opacity-0">E MOA</span>
                    </a>
                </div>
                                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <iframe src="{{ URL::asset('assets/docs/Section 8 License.pdf') }}" width="100%" height="300px" style="border:none;"></iframe>
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="en" class="hide-lang opacity-0">Section 8 License</span>
                    </a>
                </div>
            </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto mb-16">
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <iframe src="{{ URL::asset('assets/docs/Unlock Pan.pdf') }}" width="100%" height="300px" style="border:none;"></iframe>
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="en" class="hide-lang opacity-0">PAN</span>
                    </a>
                </div>
                                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <iframe src="{{ URL::asset('assets/docs/Unlock Tan.pdf') }}" width="100%" height="300px" style="border:none;"></iframe>
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="en" class="hide-lang opacity-0">TAN</span>
                    </a>
                </div>
                                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="{{ URL::asset('assets/docs/IMG-20260701-WA0001.jpg') }}" width="100%" height="300px;" style="object-fit: cover;">
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="en" class="hide-lang opacity-0">ARPAN</span>
                    </a>
                </div>
            </div>

        </div>
    </section>
   @include('includes.footer')
   