   @include('includes.header')

    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto">
            <div class="scroll-reveal text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-green-light text-brand-green text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">हमारी योजनाएं</span>
                    <span data-lang="en" class="hide-lang opacity-0">OUR PACKAGE</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4" data-lang="hi">
                    अपने और अपने परिवार के लिए सही योजनाएं चुनें
                </h1>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-4 hide-lang opacity-0" data-lang="en">
                    Choose the right Package for you & your family
                </h1>
                <p class="text-slate-600 text-base sm:text-lg" data-lang="hi">
                    पारदर्शी वार्षिक शुल्क। वास्तविक चिकित्सा लाभ। कोई छिपा हुआ शुल्क नहीं।
                </p>
                <p class="text-slate-600 text-base sm:text-lg hide-lang opacity-0" data-lang="en">
                    Transparent annual pricing. Real medical benefits. No hidden charges.
                </p>
            </div>

            <!-- 3 Package Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto mb-16">
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/banner6.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/banner6.jpeg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                    <a href="{{ url('members') }}?type=bachat-card" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">सदस्यता के लिए आवेदन करें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Apply for Member</span>
                    </a>
                </div>

                <div class="scroll-reveal delay-200 bg-white rounded-3xl p-6 border-2 border-brand-orange shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center relative">
                    <div class="absolute -top-4 bg-brand-orange text-white text-xs font-extrabold uppercase tracking-wider px-4 py-1.5 rounded-full shadow-md flex items-center gap-1">
                        <i class="fas fa-star text-[10px]"></i>
                        <span data-lang="hi">लोकप्रिय</span>
                        <span data-lang="en" class="hide-lang opacity-0">POPULAR</span>
                    </div>
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-amber-50/40 p-2">
                        <img src="assets/yes/banner5.jpeg" alt="Silver Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/banner5.jpeg" alt="Silver Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                    <a href="{{ url('members')}}?type=anual-health-care" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-orange hover:bg-brand-orange-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">अभी जुड़ें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Join Now</span>
                    </a>
                </div>

                <!-- Package 3 (Registration) -->
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/package3.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/package3eng.jpg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                    <a href="{{ url('members') }}?type=pre-diabetic" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">अभी जुड़ें (Join Now)</span>
                        <span data-lang="en" class="hide-lang opacity-0">Join Now</span>
                    </a>
                </div>

                <!-- Package 1 (Silver Package - Popular) -->
                <div class="scroll-reveal delay-200 bg-white rounded-3xl p-6 border-2 border-brand-orange shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center relative">
                    <div class="absolute -top-4 bg-brand-orange text-white text-xs font-extrabold uppercase tracking-wider px-4 py-1.5 rounded-full shadow-md flex items-center gap-1">
                        <i class="fas fa-star text-[10px]"></i>
                        <span data-lang="hi">लोकप्रिय</span>
                        <span data-lang="en" class="hide-lang opacity-0">POPULAR</span>
                    </div>
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-amber-50/40 p-2">
                        <img src="assets/yes/banner7.jpeg" alt="Silver Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/banner7.jpeg" alt="Silver Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                    <a href="{{ url('members') }}?type=diabetic-care" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-orange hover:bg-brand-orange-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">अभी जुड़ें (Join Now)</span>
                        <span data-lang="en" class="hide-lang opacity-0">Join Now</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
   @include('includes.footer')
    