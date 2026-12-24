    @include('includes.header')

    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-6xl mx-auto">
            <div class="scroll-reveal text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">संपर्क करें</span>
                    <span data-lang="en" class="hide-lang opacity-0">GET IN TOUCH</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-3" data-lang="hi">
                    किसी भी प्रश्न के लिए संपर्क करें
                </h1>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-3 hide-lang opacity-0" data-lang="en">
                    Contact for any query
                </h1>
                <p class="text-slate-600 text-base sm:text-lg" data-lang="hi">
                    हम मधुमेह रोगियों, परिवारों और स्वास्थ्य कार्यकर्ताओं के सहयोग के लिए सदैव तत्पर हैं।
                </p>
                <p class="text-slate-600 text-base sm:text-lg hide-lang opacity-0" data-lang="en">
                    We are here to support diabetic patients, families, and healthcare partners.
                </p>
            </div>

            <div class="scroll-reveal delay-100 grid grid-cols-1 lg:grid-cols-2 gap-12 bg-white rounded-3xl shadow-card border border-slate-200/90 overflow-hidden">
                <div class="p-8 sm:p-12 bg-[#002456] text-white flex flex-col justify-between">
                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold mb-6" data-lang="hi">संपर्क जानकारी</h2>
                        <h2 class="text-2xl sm:text-3xl font-extrabold mb-6 hide-lang opacity-0" data-lang="en">Contact Information</h2>
                        <div class="space-y-6 text-blue-100">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-brand-green shrink-0 text-lg">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <p class="text-sm sm:text-base leading-relaxed">
                                    80, Raipur Raja, near S P Bangla<br>Bahraich 271801, Uttar Pradesh
                                </p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-brand-green shrink-0 text-lg">
                                    <i class="fas fa-phone-alt"></i>
                                </div>
                                <p class="text-sm sm:text-base">+91 7355671735</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-brand-green shrink-0 text-lg">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <p class="text-sm sm:text-base">yescarefoundation@gmail.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 mt-8 border-t border-blue-900/60 flex items-center gap-4">
                        <a href="https://wa.me/7355671735" target="_blank" class="px-5 py-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold text-xs flex items-center gap-2 transition-colors">
                            <i class="fab fa-whatsapp text-sm"></i> WhatsApp Us
                        </a>
                        <a href="https://facebook.com/yescarefoundation" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-brand-blue flex items-center justify-center text-sm transition-colors"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com/yescarefoundation" target="_blank" class="w-9 h-9 rounded-full bg-white/10 hover:bg-pink-600 flex items-center justify-center text-sm transition-colors"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div class="p-8 sm:p-12">
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-6" data-lang="hi">हमें संदेश भेजें</h2>
                    <h2 class="text-2xl font-extrabold text-slate-900 mb-6 hide-lang opacity-0" data-lang="en">Send us a Message</h2>
                    <form method="post" action="#" id="contactform" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">आपका नाम*</label>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Your Name*</label>
                            <input type="text" name="name" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm" required>
                            <p class="help-block text-danger error-name"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">ईमेल पता*</label>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Email Address*</label>
                            <input type="email" name="email" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm">
                            <p class="help-block text-danger error-email"></p>
                        </div>
                        <div>
                            <label for="contact-subject" class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">विषय*</label>
                            <label for="contact-subject" class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Subject*</label>
                            <input type="tel" id="contact-subject" name="subject" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm" required>
                            <p class="help-block text-danger error-subject"></p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">संदेश*</label>
                            <label class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Message*</label>
                            <textarea name="message" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-green/40 focus:border-brand-green text-sm" required></textarea>
                            <p class="help-block text-danger error-message"></p>
                        </div>
                        <button type="submit" class="w-full bg-brand-green text-white font-bold text-sm py-3.5 rounded-full hover:bg-brand-green-hover shadow-glow-green hover:scale-[0.99] active:scale-95 transition-all" id="sendMessageButton">
                            <span data-lang="hi">संदेश भेजें (Send Message)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    @include('includes.footer')
  