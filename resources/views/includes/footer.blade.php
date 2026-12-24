<!-- Footer (Deep Blue - Exact Links & Branding Preserved) -->
    <footer class="bg-[#002456] text-white pt-20 pb-10 px-4 sm:px-6 lg:px-8 border-t-4 border-brand-green relative overflow-hidden">
        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-16">
                <!-- Brand Column (finallogo.png prominent, exact matching style to navbar) -->
                <div class="lg:col-span-2 space-y-5">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-3 group focus:outline-none">
                        <img src="{{ URL::asset('assets/yes/finallogo-footer.png') }}" alt="YES Care Foundation Logo" class="h-10 sm:h-12 md:h-14 w-auto object-contain transition-transform group-hover:scale-105">
                        <div class="flex flex-col min-w-0">
                            <span class="text-white font-extrabold text-base sm:text-xl md:text-2xl tracking-tight leading-none uppercase whitespace-nowrap">Care Foundation</span>
                            <span class="text-[8px] sm:text-[10px] md:text-[11px] text-emerald-400 font-bold tracking-tight sm:tracking-wider mt-0.5 whitespace-nowrap">(Health • Employment • Education)</span>
                        </div>
                    </a>
                    <p class="text-blue-100/80 text-sm leading-relaxed max-w-md lang-transition" data-lang="hi">
                        यस केयर फाउंडेशन शुगर के मरीजों के शारीरिक, मानसिक और आर्थिक स्वास्थ्य की देख-भाल करने के लिए संकल्पित है।
                    </p>
                    <p class="text-blue-100/80 text-sm leading-relaxed max-w-md lang-transition hide-lang opacity-0" data-lang="en">
                        YES Care Foundation is committed to caring for the physical, mental, and financial well-being of people living with diabetes.
                    </p>
                    <div class="flex items-center gap-3 pt-2">
                        <a href="https://facebook.com/yescarefoundation" target="_blank" class="w-10 h-10 rounded-full bg-white/10 hover:bg-brand-green text-white flex items-center justify-center transition-all duration-200" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com/yescarefoundation" target="_blank" class="w-10 h-10 rounded-full bg-white/10 hover:bg-pink-600 text-white flex items-center justify-center transition-all duration-200" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://youtube.com/@yescarefoundation?si=hT-Xp5bvFcc5UR3g" target="_blank" class="w-10 h-10 rounded-full bg-white/10 hover:bg-emerald-500 text-white flex items-center justify-center transition-all duration-200" aria-label="youtube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Company Column -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-5" data-lang="hi">कंपनी</h4>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-5 hide-lang opacity-0" data-lang="en">Company</h4>
                    <ul class="space-y-3 text-sm text-blue-100/80 font-medium">
                        <li>
                            <a href="{{ url('about-us') }}" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">यस केयर के बारे में</span>
                                <span data-lang="en" class="hide-lang opacity-0">About YES Care</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('health-plan') }}" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">सदस्यता योजनाएं</span>
                                <span data-lang="en" class="hide-lang opacity-0">Membership Package</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">यह कैसे काम करता है</span>
                                <span data-lang="en" class="hide-lang opacity-0">How it works</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('contact-us') }}" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">संपर्क करें</span>
                                <span data-lang="en" class="hide-lang opacity-0">Contact Us</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Resources Column -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-5" data-lang="hi">संसाधन</h4>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-5 hide-lang opacity-0" data-lang="en">Resources</h4>
                    <ul class="space-y-3 text-sm text-blue-100/80 font-medium">
                        <li>
                            <a href="#" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">अक्सर पूछे जाने वाले सवाल</span>
                                <span data-lang="en" class="hide-lang opacity-0">FAQ</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">ऐप डाउनलोड करें</span>
                                <span data-lang="en" class="hide-lang opacity-0">Download App</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">प्रेस एवं मीडिया</span>
                                <span data-lang="en" class="hide-lang opacity-0">Press & Media</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('careers') }}" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">करियर</span>
                                <span data-lang="en" class="hide-lang opacity-0">Careers</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Legal & Contact Column -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-5" data-lang="hi">कानूनी</h4>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-emerald-400 mb-5 hide-lang opacity-0" data-lang="en">Legal</h4>
                    <ul class="space-y-3 text-sm text-blue-100/80 font-medium">
                        <li>
                            <a href="{{ url('privacy-policy') }}" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">गोपनीयता नीति</span>
                                <span data-lang="en" class="hide-lang opacity-0">Privacy Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('term-condition') }}" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">नियम एवं शर्तें</span>
                                <span data-lang="en" class="hide-lang opacity-0">Terms & Conditions</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">रिफंड नीति</span>
                                <span data-lang="en" class="hide-lang opacity-0">Refund Policy</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-white hover:translate-x-1 inline-block transition-transform">
                                <span data-lang="hi">अस्वीकरण</span>
                                <span data-lang="en" class="hide-lang opacity-0">Disclaimer</span>
                            </a>
                        </li>
                    </ul>
                    <div class="mt-6 pt-4 border-t border-blue-900/60 text-xs text-blue-200/70 space-y-1.5">
                        <p><i class="fas fa-map-marker-alt text-brand-orange mr-1.5"></i> 80, Raipur Raja, Bahraich 271801</p>
                        <p><i class="fas fa-phone-alt text-emerald-400 mr-1.5"></i> +91 7355671735</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-blue-900/80 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-blue-200/60">
                <p>© YES Care Foundation, All Right Reserved.</p>
                <p class="text-center sm:text-right">
                    <span data-lang="hi">मधुमेह रोगी के लिए समर्पित संस्थान</span>
                    <span data-lang="en" class="hide-lang opacity-0">Dedicated Institute for Diabetic Patients</span>
                </p>
            </div>
        </div>
    </footer>
    
<!-- Floating Login Button -->
@if(!Session::get('user_id'))
<div class="fixed right-6 z-40" style="bottom: 111px;">
    <a href="{{ url('login') }}"
       class="w-14 h-14 bg-[#163b70] text-white rounded-full flex items-center justify-center text-2xl shadow-lg hover:scale-110 transition-transform duration-200" style="background: #004aad;">

        <i class="fas fa-user"></i>

        <span class="absolute right-16 bg-slate-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg whitespace-nowrap shadow-lg">
            Login Now
        </span>
    </a>
</div>
@endif
<!-- Floating WhatsApp Button -->
<div class="fixed bottom-6 right-6 z-40">
    <a href="https://wa.me/917355671735"
       target="_blank"
       rel="noopener noreferrer"
       class="w-14 h-14 bg-[#25D366] text-white rounded-full flex items-center justify-center text-3xl shadow-[0_8px_25px_rgba(37,211,102,0.45)] hover:scale-110 transition-transform duration-200">

        <i class="fab fa-whatsapp"></i>

        <span class="absolute right-16 bg-slate-900 text-white text-xs font-semibold px-3 py-1.5 rounded-lg whitespace-nowrap shadow-lg">
            WhatsApp Consultation
        </span>
    </a>
</div>


    <!-- First-Visit Announcement / Notice Modal (slider3.jpeg repurposed - full uncropped poster) -->
    <div id="firstVisitNoticeModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6 bg-slate-950/70 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300" style="z-index: 999;">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-200 relative flex flex-col max-h-[92vh] transform transition-transform duration-300">
            <!-- Close Button pinned in top-right -->
            <button onclick="closeNoticeModal()" class="absolute top-3 right-3 z-20 w-8 h-8 bg-slate-900/80 hover:bg-slate-900 text-white rounded-full flex items-center justify-center text-xs shadow-lg transition-all active:scale-95" aria-label="Close Notice">
                <i class="fas fa-times"></i>
            </button>
            
            <!-- Full Uncropped Poster Image -->
            <a href="{{ url('careers') }}"><div class="overflow-y-auto w-full bg-slate-50 flex flex-col items-center">
                <img src="assets/yes/banner9.jpeg" alt="Field Worker Recruitment Notice" class="w-full h-auto object-contain block">
            </div></a>

            <!-- Action Bar -->
<!--             <div class="p-4 bg-white border-t border-slate-100 flex items-center gap-3 shrink-0">
                <a href="{{ url('members') }}?type=bachat-card" onclick="closeNoticeModal()" class="flex-1 text-center py-3 px-4 rounded-full font-bold text-xs text-white bg-brand-orange hover:bg-brand-orange-hover shadow-md hover:scale-[1.02] active:scale-95 transition-all">
                    <span data-lang="hi">सदस्यता के लिए आवेदन करें</span>
                    <span data-lang="en" class="hide-lang opacity-0">Apply for Member</span>
                </a>
                <button onclick="closeNoticeModal()" class="px-5 py-3 rounded-full font-bold text-xs text-slate-700 bg-slate-100 hover:bg-slate-200 transition-colors">
                    <span data-lang="hi">बंद करें</span>
                    <span data-lang="en" class="hide-lang opacity-0">Close</span>
                </button>
            </div> -->
        </div>
    </div>
<button id="installAppBtn" class="install-app-btn" hidden>
    <span class="install-app-icon">
        <svg width="22" height="22" viewBox="0 0 24 24"
             fill="none" stroke="currentColor" stroke-width="2"
             stroke-linecap="round" stroke-linejoin="round"
             aria-hidden="true">
            <rect x="5" y="3" width="14" height="18" rx="2"></rect>
            <path d="M12 7v7"></path>
            <path d="m9 11 3 3 3-3"></path>
            <path d="M9 17h6"></path>
        </svg>
    </span>

    <span class="install-app-text">
        <strong>Add to Home Screen</strong>
        <small>YES Care Foundation</small>
    </span>

    <span class="install-app-arrow" aria-hidden="true">›</span>
</button>
</body>
</html>
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/2.3.3/js/dataTables.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="{{ URL::asset('assets/js/main.js') }}"></script>
<script>
    window.razorpayKey = @json(env('RAZORPAY_KEY'));
    window.donationLogo = @json(asset('assets/yes/finallogo.png'));
</script>

<script>
$(document).ready(function () {

    $('.datatable').DataTable({
        responsive: true,
        autoWidth: false,
        scrollX: false,

        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],

        ordering: true,
        searching: true,
        paging: true,
        info: true,

        columnDefs: [
            {
                targets: [0],
                responsivePriority: 1
            },
            {
                targets: [1],
                responsivePriority: 2
            },
            {
                targets: [2],
                responsivePriority: 3
            }
        ]
    });

});
    </script>
<script>
(function () {
    const btn = document.getElementById('installAppBtn');
    if (!btn) return;

    let deferredPrompt = null;
    const isStandalone = () =>
        window.matchMedia('(display-mode: standalone)').matches ||
        window.navigator.standalone === true;

    if (isStandalone()) return;

    // Browser provides this event when installation is available.
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        deferredPrompt = e;

        if (!isStandalone()) {
            btn.hidden = false;
        }
    });

    btn.addEventListener('click', async function () {
        if (!deferredPrompt) return;

        deferredPrompt.prompt();
        const result = await deferredPrompt.userChoice;

        if (result.outcome === 'accepted') {
            btn.hidden = true;
        }

        deferredPrompt = null;
    });

    window.addEventListener('appinstalled', function () {
        btn.hidden = true;
        deferredPrompt = null;
    });
})();
</script>