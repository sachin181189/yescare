
   @include('includes.header')
   <style>
.job-notice {
    height: 36px;
    display: flex;
    align-items: center;
    overflow: hidden;
    background: #991b1b;
    font-family: Arial, sans-serif;
}

.job-label {
    background: #facc15;
    color: #991b1b;
    padding: 0 12px;
    height: 100%;
    display: flex;
    align-items: center;
    font-size: 13px;
    font-weight: bold;
    white-space: nowrap;
}

.job-label span {
    margin-right: 5px;
    animation: blink 0.7s infinite alternate;
}

.job-marquee {
    flex: 1;
    overflow: hidden;
    white-space: nowrap;
}

.job-marquee a {
    display: inline-block;
    padding-left: 100%;
    color: #fff;
    font-size: 13px;
    font-weight: bold;
    text-decoration: none;
    animation: scroll 16s linear infinite;
}

.job-marquee a:hover {
    animation-play-state: paused;
}

.job-apply {
    background: #facc15;
    color: #991b1b;
    padding: 6px 12px;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    white-space: nowrap;
    margin-right: 6px;
    border-radius: 3px;
}

.job-apply:hover {
    background: #fff;
}

.job-star {
    color: #facc15;
    animation: blink 0.7s infinite alternate;
}

@keyframes scroll {
    from { transform: translateX(0); }
    to { transform: translateX(-100%); }
}

@keyframes blink {
    from { opacity: 0.3; }
    to { opacity: 1; }
}
</style>
   <div class="job-notice">

    <div class="job-label">
        <span>★</span> JOB ALERT
    </div>

    <div class="job-marquee">
        <a href="{{ url('careers') }}">
            <span class="job-star">★</span>
            WE ARE HIRING! Apply Now for Job Opportunities
            <span class="job-star">★</span>
        </a>
    </div>

    <a href="{{ url('careers') }}"
       class="job-apply">
        CLICK NOW →
    </a>

</div>
        <section class="py-15 sm:px-6 lg:px-8 bg-slate-50/80 border-b border-slate-200/60" id="plans">
        <div class="max-w-7xl mx-auto">

            <!-- 3 Package Cards Grid (Using package1, package2, package3 images as finished marketing thumbnails) -->
            <div class="grid grid-cols-1 md:grid-cols-1 gap-8 max-w-12xl mx-auto">
                <div class="scroll-reveal delay-100 flex flex-col items-center revealed opacity-100 translate-y-0 translate-x-0 scale-100">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <a href="{{ url('donation') }}" target="_blank"><img src="assets/yes/banner8.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition"></a>
                        <a href="{{ url('donation') }}" target="_blank"><img src="assets/yes/banner8.jpeg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0"></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
<!-- <div class="w-full relative overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">

    <video
        id="bannerVideo"
        class="w-full h-auto object-contain rounded-xl shadow-sm"
        autoplay
        muted
        loop
        playsinline
        preload="auto"
        style="cursor:pointer;">

        <source src="{{ asset('assets/yes/banner-video.mp4') }}" type="video/mp4">
    </video>

    <button
        type="button"
        id="muteToggle"
        style="position:absolute; bottom:20px; right:20px; z-index:10;"
        class="bg-black/80 text-white px-4 py-2 rounded-full">

        🔇 Unmute
    </button>

</div> -->
<div class="w-full mb-6 grid grid-cols-1 md:grid-cols-2 gap-4">
@foreach($yescare_latest_videos as $ycv)
            @php
            $youtube_url = $ycv->video_url;

            preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $youtube_url, $matches);

            if (isset($matches[1])) {
                $latest_embed_url = "https://www.youtube.com/embed/" . $matches[1];
                $final_embed_url = $latest_embed_url."?autoplay=0&mute=1&loop=1&playlist=".$matches[1]."&controls=1&rel=0";
            } else {
                $latest_embed_url = $url;
                $final_embed_url = $latest_embed_url."?autoplay=0&mute=1&loop=1&controls=1&rel=0";
            }
            @endphp
    <div class="relative overflow-hidden rounded-2xl bg-slate-50 p-2">
        <div class="relative w-full" style="aspect-ratio:9/16; max-height:350px;">
            <iframe
                class="absolute inset-0 w-full h-full rounded-xl"
                src="{{ $final_embed_url }}"
                title="Second Video"
                frameborder="0"
                allow="autoplay; encrypted-media; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div>
@endforeach
    <!-- Video 1 -->
<!--     <div class="relative overflow-hidden rounded-2xl bg-slate-50 p-2">
        <div class="relative w-full" style="aspect-ratio:9/16; max-height:350px;">
            <iframe
                class="absolute inset-0 w-full h-full rounded-xl"
                src="https://www.youtube.com/embed/TxfaGUJhX_M?autoplay=0&mute=1&loop=1&playlist=TxfaGUJhX_M&controls=1&rel=0"
                title="Donation Video"
                frameborder="0"
                allow="autoplay; encrypted-media; picture-in-picture"
                allowfullscreen>
            </iframe>
        </div>
    </div> -->

    <!-- Video 2 -->

</div>

    <!-- HERO / WHO WE ARE SECTION (Deep, Confident Layout with Trust Signals) -->
    <section class="relative pt-8 px-4 sm:px-6 lg:px-8 overflow-hidden bg-gradient-to-b from-slate-50/90 via-white to-slate-50/60 border-b border-slate-200/60">
        <!-- Ambient radial glow -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[850px] h-[550px] bg-gradient-to-tr from-brand-green/10 via-emerald-100/20 to-brand-blue/10 rounded-full blur-3xl -z-10 pointer-events-none"></div>

        <div class="max-w-5xl mx-auto text-center">
            
            <!-- Hindi Hero Content -->
            <div class="lang-transition" data-lang="hi">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.12] mb-6">
                    यस केयर फाउंडेशन
                </h1>

                <p class="text-xl sm:text-2xl font-bold text-brand-blue max-w-3xl mx-auto leading-relaxed mb-4">
                    शुगर के मरीज़ों की देखभाल के लिए समर्पित संस्थान।
                </p>

                <p class="text-base sm:text-lg text-slate-600 max-w-3xl mx-auto leading-relaxed mb-8">
                    मधुमेह (शुगर) के मरीजों के शारीरिक, मानसिक और आर्थिक स्वास्थ्य की देख भाल करने के लिए संकल्पित है।
                </p>

                <!-- Hero Trust Row (Under Headline) -->
                <div class="scroll-reveal flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-xs sm:text-sm font-semibold text-slate-700 mb-10">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-brand-green">
                        <i class="fas fa-user-md text-brand-green"></i> 500+ सत्यापित डॉक्टर्स
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-brand-blue">
                        <i class="fas fa-stethoscope text-brand-blue"></i> 24/7 टेली-परामर्श
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-brand-orange">
                        <i class="fas fa-shield-alt text-brand-orange"></i> नियमित मासिक जांच
                    </span>
                </div>

                <!-- Dual Action CTAs -->
                <div class="scroll-reveal delay-100 flex flex-wrap items-center justify-center gap-4 mb-16">
                    <a href="{{ url('members')}}" class="inline-flex items-center justify-center gap-2 px-8 py-4 text-base font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-105 active:scale-95 transition-all duration-200">
                        <span>अभी जुड़ें (Join Now)</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="https://youtube.com/@yescarefoundation?si=hT-Xp5bvFcc5UR3g" target="_blank" class="inline-flex items-center justify-center gap-2 px-8 py-4 text-base font-bold text-brand-blue bg-white hover:bg-slate-50 border-2 border-brand-blue/30 rounded-full shadow-sm hover:scale-105 active:scale-95 transition-all duration-200">
                        <i class="fas fa-play-circle text-base text-brand-blue"></i>
                        <span>वीडियो देखें (Watch Video)</span>
                    </a>
                </div>

                <!-- 4 Numbered Objectives Cards (Exact client-provided text) -->
                <div class="text-left mb-6">
                    <div class="scroll-reveal text-center mb-8">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 inline-block border-b-2 border-brand-green pb-1">
                            संस्थान का मुख्य उद्देश्य :-
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                        <!-- Objective 1 -->
                        <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-brand-green-light text-brand-green flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-brand-green uppercase tracking-wider block mb-1">उद्देश्य 01</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    शुगर के मरीजों को सदस्य बनाकर उनकी देखभाल करना।
                                </p>
                            </div>
                        </div>

                        <!-- Objective 2 -->
                        <div class="scroll-reveal delay-200 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-brand-blue uppercase tracking-wider block mb-1">उद्देश्य 02</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    शुगर के मरीजों का ब्लड-शुगर टेस्ट, ब्लड प्रेशर, वजन और खान-पान का हर महीने नियमित जांच करके उनको सतर्क रखना।
                                </p>
                            </div>
                        </div>

                        <!-- Objective 3 -->
                        <div class="scroll-reveal delay-300 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-brand-orange flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-brand-orange uppercase tracking-wider block mb-1">उद्देश्य 03</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    शुगर से अचानक होने वाली गंभीर बीमारी जैसे- आँखों की रोशनी जाना, किसी भी अंग का काम न करना, किडनी फेल हो जाना, ब्रेन स्ट्रोक और हार्ट अटैक आदि से बचे रहने में मदद करना।
                                </p>
                            </div>
                        </div>

                        <!-- Objective 4 -->
                        <div class="scroll-reveal delay-500 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block mb-1">उद्देश्य 04</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    मासिक वेतन पर फ़ील्ड वर्करों की भर्ती करके ज्यादा से ज्यादा रोजगार देना।
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- English Hero Content -->
            <div class="lang-transition hide-lang opacity-0" data-lang="en">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-slate-900 leading-[1.12] mb-6">
                    YES Care Foundation
                </h1>

                <p class="text-xl sm:text-2xl font-bold text-brand-blue max-w-3xl mx-auto leading-relaxed mb-4">
                    Dedicated exclusively to caring for diabetic patients.
                </p>

                <p class="text-base sm:text-lg text-slate-600 max-w-3xl mx-auto leading-relaxed mb-8">
                    YES Care Foundation is dedicated to caring for the physical, mental, and financial health of diabetic (sugar) patients.
                </p>

                <!-- Hero Trust Row (Under Headline) -->
                <div class="scroll-reveal flex flex-wrap items-center justify-center gap-3 sm:gap-6 text-xs sm:text-sm font-semibold text-slate-700 mb-10">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-brand-green">
                        <i class="fas fa-user-md text-brand-green"></i> 500+ Verified Doctors
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-brand-blue">
                        <i class="fas fa-stethoscope text-brand-blue"></i> 24/7 Tele-Consultation
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-slate-200 shadow-sm text-brand-orange">
                        <i class="fas fa-shield-alt text-brand-orange"></i> Regular Health Checkups
                    </span>
                </div>

                <!-- Dual Action CTAs -->
                <div class="scroll-reveal delay-100 flex flex-wrap items-center justify-center gap-4 mb-16">
                    <a href="{{ url('members')}}" class="inline-flex items-center justify-center gap-2 px-8 py-4 text-base font-bold text-white bg-brand-green hover:bg-brand-green-hover rounded-full shadow-glow-green hover:scale-105 active:scale-95 transition-all duration-200">
                        <span>Join Now</span>
                        <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="#videos" class="inline-flex items-center justify-center gap-2 px-8 py-4 text-base font-bold text-brand-blue bg-white hover:bg-slate-50 border-2 border-brand-blue/30 rounded-full shadow-sm hover:scale-105 active:scale-95 transition-all duration-200">
                        <i class="fas fa-play-circle text-base text-brand-blue"></i>
                        <span>Watch Video</span>
                    </a>
                </div>

                <!-- 4 Numbered Objectives Cards (Exact client-provided text) -->
                <div class="text-left mb-6">
                    <div class="scroll-reveal text-center mb-8">
                        <h2 class="text-xl sm:text-2xl font-bold text-slate-900 inline-block border-b-2 border-brand-green pb-1">
                            Main objectives of the organization:
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                        <!-- Objective 1 -->
                        <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-brand-green-light text-brand-green flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-brand-green uppercase tracking-wider block mb-1">Objective 01</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    To enroll diabetic patients as members and take care of them.
                                </p>
                            </div>
                        </div>

                        <!-- Objective 2 -->
                        <div class="scroll-reveal delay-200 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-brand-blue uppercase tracking-wider block mb-1">Objective 02</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    To conduct regular monthly check-ups of diabetic patients' blood-sugar tests, blood pressure, weight, and diet, and keep them alert.
                                </p>
                            </div>
                        </div>

                        <!-- Objective 3 -->
                        <div class="scroll-reveal delay-300 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-brand-orange flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-brand-orange uppercase tracking-wider block mb-1">Objective 03</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    To help patients stay safe from sudden serious illnesses caused by diabetes, such as loss of eyesight, organ failure, kidney failure, brain stroke, and heart attack.
                                </p>
                            </div>
                        </div>

                        <!-- Objective 4 -->
                        <div class="scroll-reveal delay-500 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover transition-all duration-300 flex items-start gap-4 group">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 font-extrabold text-lg group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-emerald-600 uppercase tracking-wider block mb-1">Objective 04</span>
                                <p class="text-slate-800 font-medium text-base leading-relaxed">
                                    To provide maximum employment opportunities by recruiting Field workers on a monthly salary.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50/80 border-b border-slate-200/60" id="plans">
        <div class="max-w-7xl mx-auto">

            <!-- 3 Package Cards Grid (Using package1, package2, package3 images as finished marketing thumbnails) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/bachat.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/bachat.jpeg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                </div>
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/anual.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/anual.jpeg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                </div>
                <!-- Package 3 (Registration) -->
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/pre_monthly.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/pre_monthly.jpeg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                </div>

                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/yearly.jpeg" alt="Registration Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/yearly.jpeg" alt="Registration Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- IMPACT METRICS CARDS SECTION (Interactive Hover Cards) -->
    <section class="bg-[#002456] text-white py-16 px-4 sm:px-6 lg:px-8 border-y border-blue-900/50 relative overflow-hidden">
        <!-- Background Ambient Glow -->
        <div class="absolute inset-0 bg-gradient-to-b from-blue-950/50 via-transparent to-blue-950/50 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 sm:gap-6">
                <!-- Card 1 (₹5/day) -->
                <div class="scroll-reveal delay-100 group bg-white/[0.06] hover:bg-white/[0.12] backdrop-blur-sm rounded-3xl p-6 sm:p-7 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-[0_15px_35px_rgba(0,0,0,0.4)] hover:-translate-y-2 transition-all duration-300 flex flex-col items-center justify-center text-center relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-emerald-400 group-hover:text-emerald-300 tracking-tight transition-colors">
                        ₹5<span class="text-base sm:text-lg font-normal text-blue-200">/day</span>
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-blue-100/90 group-hover:text-white uppercase tracking-wider mt-2.5 transition-colors">
                        <span data-lang="hi" class="lang-transition">प्रति दिन खर्च</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Per Day Cost</span>
                    </div>
                </div>

                <!-- Card 2 (₹30) -->
                <div class="scroll-reveal delay-200 group bg-white/[0.06] hover:bg-white/[0.12] backdrop-blur-sm rounded-3xl p-6 sm:p-7 border border-white/10 hover:border-brand-orange/60 shadow-lg hover:shadow-[0_15px_35px_rgba(0,0,0,0.4)] hover:-translate-y-2 transition-all duration-300 flex flex-col items-center justify-center text-center relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-brand-orange to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-orange group-hover:text-amber-300 tracking-tight transition-colors">
                        365
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-blue-100/90 group-hover:text-white uppercase tracking-wider mt-2.5 transition-colors">
                        <span data-lang="hi" class="lang-transition">दिन देखभाल</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Day care</span>
                    </div>
                </div>

                <!-- Card 3 (50%) -->
                <div class="scroll-reveal delay-300 group bg-white/[0.06] hover:bg-white/[0.12] backdrop-blur-sm rounded-3xl p-6 sm:p-7 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-[0_15px_35px_rgba(0,0,0,0.4)] hover:-translate-y-2 transition-all duration-300 flex flex-col items-center justify-center text-center relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-emerald-400 group-hover:text-emerald-300 tracking-tight transition-colors">
                        <span class="text-base sm:text-lg font-normal text-blue-200">Upto</span>50%
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-blue-100/90 group-hover:text-white uppercase tracking-wider mt-2.5 transition-colors">
                        <span data-lang="hi" class="lang-transition">पैथोलॉजी छूट</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">OFF on Diagnostics</span>
                    </div>
                </div>

                <!-- Card 4 (1,000+) -->
                <div class="scroll-reveal delay-500 group bg-white/[0.06] hover:bg-white/[0.12] backdrop-blur-sm rounded-3xl p-6 sm:p-7 border border-white/10 hover:border-brand-orange/60 shadow-lg hover:shadow-[0_15px_35px_rgba(0,0,0,0.4)] hover:-translate-y-2 transition-all duration-300 flex flex-col items-center justify-center text-center relative overflow-hidden">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-brand-orange to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-orange group-hover:text-amber-300 tracking-tight transition-colors">
                        1,000+
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-blue-100/90 group-hover:text-white uppercase tracking-wider mt-2.5 transition-colors">
                        <span data-lang="hi" class="lang-transition">फ़ील्ड वर्कर भर्ती</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Field Workers</span>
                    </div>
                </div>

                <!-- Card 5 (4.5Cr) -->
                <div class="scroll-reveal delay-700 group bg-white/[0.06] hover:bg-white/[0.12] backdrop-blur-sm rounded-3xl p-6 sm:p-7 border border-white/10 hover:border-emerald-400/50 shadow-lg hover:shadow-[0_15px_35px_rgba(0,0,0,0.4)] hover:-translate-y-2 transition-all duration-300 flex flex-col items-center justify-center text-center relative overflow-hidden col-span-2 md:col-span-1">
                    <div class="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-transparent via-emerald-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-emerald-400 group-hover:text-emerald-300 tracking-tight transition-colors">
                        4.5<span class="text-xl sm:text-2xl">Cr</span>
                    </div>
                    <div class="text-xs sm:text-sm font-semibold text-blue-100/90 group-hover:text-white uppercase tracking-wider mt-2.5 transition-colors">
                        <span data-lang="hi" class="lang-transition">शुगर मरीज़ (UP)</span>
                        <span data-lang="en" class="lang-transition hide-lang opacity-0">Diabetics in UP</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PLANS SECTION (3 Package Cards Grid - Raw Thumbnails Kept Intact) -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-slate-50/80 border-b border-slate-200/60" id="plans">
        <div class="max-w-7xl mx-auto">
            <div class="scroll-reveal text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">हमारी योजनाएं</span>
                    <span data-lang="en" class="hide-lang opacity-0">OUR PACKAGE</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-3" data-lang="hi">
                    अपने और अपने परिवार के लिए सही पैकेज चुनें
                </h2>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-3 hide-lang opacity-0" data-lang="en">
                    Choose the right package for you & your family
                </h2>
                <p class="text-slate-600 text-base sm:text-lg" data-lang="hi">
                    पारदर्शी वार्षिक शुल्क। वास्तविक स्वास्थ्य लाभ। कोई छिपा हुआ शुल्क नहीं।
                </p>
                <p class="text-slate-600 text-base sm:text-lg hide-lang opacity-0" data-lang="en">
                    Transparent annual pricing. Real medical benefits. No hidden charges.
                </p>
            </div>

            <!-- 3 Package Cards Grid (Using package1, package2, package3 images as finished marketing thumbnails) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-6xl mx-auto">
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
                    <a href="{{ url('members')}}?type=pre-diabetic" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">अभी जुड़ें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Join Now</span>
                    </a>
                </div>

                <!-- Package 1 (Silver Plan - Popular) -->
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
                    <a href="{{ url('members')}}?type=diabetic-care" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-orange hover:bg-brand-orange-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">अभी जुड़ें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Join Now</span>
                    </a>
                </div>
                

                <!-- Package 2 (Gold Plan) -->
<!--                 <div class="scroll-reveal delay-300 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 flex flex-col items-center">
                    <div class="w-full overflow-hidden rounded-2xl mb-6 bg-slate-50 p-2">
                        <img src="assets/yes/package2.jpeg" alt="Gold Package" data-lang="hi" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition">
                        <img src="assets/yes/Package2eng.jpg" alt="Gold Package" data-lang="en" class="w-full h-auto object-contain rounded-xl shadow-sm lang-transition hide-lang opacity-0">
                    </div>
                    <a href="{{ url('members')}}" class="w-full text-center py-3.5 px-6 rounded-full font-bold text-white bg-brand-green hover:bg-brand-green-hover shadow-md hover:scale-105 active:scale-95 transition-all">
                        <span data-lang="hi">अभी जुड़ें</span>
                        <span data-lang="en" class="hide-lang opacity-0">Join Now</span>
                    </a>
                </div> -->
            </div>
        </div>
    </section>

    <!-- MISSION SECTION (Editorial High-Contrast Layout) -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-[#0b192e] text-white relative overflow-hidden" id="mission">
        <div class="max-w-4xl mx-auto relative z-10">
            <div class="scroll-reveal text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">हमारा मिशन</span>
                    <span data-lang="en" class="hide-lang opacity-0">OUR MISSION</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white" data-lang="hi">
                    हमारा विश्वास है कि हम आपके साथ मिलकर अधिक जीवन बचा सकते हैं
                </h2>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white hide-lang opacity-0" data-lang="en">
                    We believe that we can save more lifes with you
                </h2>
            </div>

            <!-- Hindi Mission Narrative (Verbatim) -->
            <div class="lang-transition space-y-6 text-lg sm:text-xl font-normal leading-relaxed text-slate-300" data-lang="hi">
                <p class="scroll-reveal delay-100 p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    आज की भाग दौड़ की दुनियां में इंसान अपने कार, बाइक की सर्विस तो समय से करा लेता है मगर अपना या अपने माँ बाप का परिवार का हेल्थ चेकअप चाह कर भी नहीं करा पाता है, जिसकी वजह से आज हर घर में कैंसर और शुगर जैसी बड़ी बीमारी ने जगह बना लिया है।
                </p>
                <p class="scroll-reveal delay-200 p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    अगर हम नियमित रूप से शरीर की कुछ जांच कराते रहते हैं तो हम बीमारी से बहुत दूर रह सकते हैं साथ ही मानसिक रूप से मजबूत भी रह सकते हैं।
                </p>
                <p class="scroll-reveal delay-300 p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    अगर शुगर की जांच हर महीने करते हुए शुगर को नियंत्रित रखा जाए तो शुगर से होने वालें गंभीर रोग जैसे- आँखों की रोशनी चले जाना, शरीर का कोई अंग काम करना बंद कर देना, किडनी फेल हो जाना, ब्रेन स्ट्रोक और हार्ट अटैक आदि बीमारी से इंसान दूर रह सकता है।
                </p>
                <div class="scroll-reveal delay-500 p-8 rounded-3xl bg-gradient-to-r from-brand-green/20 to-emerald-800/30 border-l-4 border-brand-green text-white font-semibold text-xl">
                    हमारी संस्था का यही प्रयास है कि फ़ील्ड वर्कर के माध्यम से शुगर के मरीजों को संस्था का सदस्य बनाया जाए और हर महीने नियमित शुगर, बीपी, वजन आदि की जांच कराकर उन्हें शुगर से होने वाले गंभीर बीमारी से बचाने का प्रयास किया जाए।
                </div>
            </div>

            <!-- English Mission Narrative (Verbatim) -->
            <div class="lang-transition hide-lang opacity-0 space-y-6 text-lg sm:text-xl font-normal leading-relaxed text-slate-300" data-lang="en">
                <p class="scroll-reveal delay-100 p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    In today's fast-paced world, people make sure to service their cars and bikes on time, but often fail to prioritize regular health checkups for themselves, their parents, or their families. As a result, serious diseases such as diabetes and cancer have become increasingly common in almost every household.
                </p>
                <p class="scroll-reveal delay-200 p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    Regular health screenings can help detect potential health issues at an early stage, allowing timely treatment and reducing the risk of severe illnesses. Preventive healthcare not only keeps us physically healthy but also strengthens our mental well-being and improves our overall quality of life.
                </p>
                <p class="scroll-reveal delay-300 p-6 rounded-3xl bg-white/5 border border-white/10 backdrop-blur-sm">
                    For example, if blood sugar levels are monitored every month and kept under control, it can significantly reduce the risk of serious diabetes-related complications such as vision loss, kidney failure, organ damage, stroke, and heart attack.
                </p>
                <div class="scroll-reveal delay-500 p-8 rounded-3xl bg-gradient-to-r from-brand-green/20 to-emerald-800/30 border-l-4 border-brand-green text-white font-semibold text-xl">
                    Our organization is committed to promoting preventive healthcare by enrolling diabetic patients as members through trained Field Workers. We ensure regular monthly monitoring of blood sugar, blood pressure, weight, and other essential health parameters, helping members stay healthier and reducing the risk of life-threatening complications associated with diabetes.
                </div>
            </div>
        </div>
    </section>

    <!-- VISION / FOUNDER'S LETTER (Prestigious Styled Document Layout) -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-200/60" id="vision">
        <div class="max-w-4xl mx-auto">
            <div class="scroll-reveal text-center mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">हमारा दृष्टिकोण</span>
                    <span data-lang="en" class="hide-lang opacity-0">OUR VISION</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight" data-lang="hi">
                    हर परिवार के लिए एक स्वस्थ भविष्य का निर्माण
                </h2>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">
                    Building a Healthier Future for Every Family
                </h2>
            </div>

            <!-- Founder's Letter Card -->
            <div class="scroll-reveal delay-100 bg-gradient-to-br from-slate-50 via-white to-emerald-50/30 rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card relative">
                <i class="fas fa-quote-left text-brand-green/10 text-8xl absolute top-6 left-6 pointer-events-none"></i>

                <!-- Hindi Letter (Verbatim) -->
                <div class="relative z-10 lang-transition space-y-6 text-base sm:text-lg text-slate-700 leading-relaxed" data-lang="hi">
                    <p>
                        यस केयर फाउंडेशन शुगर के मरीजों की देख भाल और उनकी सहायता करने के लिए संकल्पित है। संस्था के फ़ील्ड वर्कर घर पर जाकर शुगर के मरीजों को संस्था के साथ जोड़ेंगे और समय समय पर उनका ध्यान रखेंगे।
                    </p>

                    <!-- Stat Highlight 1 -->
                    <div class="p-6 rounded-2xl bg-white border-l-4 border-brand-green shadow-sm text-slate-900 font-semibold my-6">
                        <i class="fas fa-users text-brand-green mr-2"></i>
                        लखनऊ और देवीपाटन मंडल में फ़ील्ड वर्कर की भर्ती की जा रही है। मेडिकल डिप्लोमा धारक करीब १०० फ़ील्ड वर्कर की भर्ती की प्रक्रिया शुरू हो चुकी है। ३ महीने के अंदर पूरे प्रदेश में करीब एक हजार फ़ील्ड वर्कर की भर्ती की जाएगी।
                    </div>

                    <p>
                        फ़ील्ड वर्कर के द्वारा सभी शुगर के मरीजों को संस्था से जोड़ा जाएगा और उनके शुगर लेवल पर नियमित नज़र रखी जाएगी।
                    </p>

                    <p>
                        संस्थान फ़ील्ड वर्कर के माध्यम से शुगर के मरीजों की देख भाल करने के लिए संकल्पित है, ताकि अनियंत्रित शुगर लेवल से होने वाले गंभीर बीमारी से शुगर के मरीजों को बचाया जा सके।
                    </p>

                    <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-950 font-bold text-lg my-6">
                        सिर्फ उत्तर प्रदेश में करीब साढ़े चार करोड़ लोग शुगर की बीमारी से ग्रसित हैं जिनको शुगर से होने वाले रोगो से बचाने का संकल्प यस केयर फाउंडेशन ने लिया है। जिसमें आप सभी का सहयोग प्रार्थनीय है।
                    </div>

                    <!-- Founder Sign-off -->
                    <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="font-extrabold text-xl text-slate-900">डॉ आर. के. (फाउंडर)</p>
                            <p class="text-xs text-brand-green font-bold uppercase tracking-wider mt-0.5">यस केयर फाउंडेशन</p>
                        </div>
                        <div class="text-right">
                            <p class="text-brand-green font-bold text-lg">धन्यवाद।</p>
                        </div>
                    </div>
                </div>

                <!-- English Letter (Verbatim) -->
                <div class="relative z-10 lang-transition hide-lang opacity-0 space-y-6 text-base sm:text-lg text-slate-700 leading-relaxed" data-lang="en">
                    <p>
                        YES Care Foundation is dedicated to supporting, caring for, and improving the lives of people living with diabetes. Our mission is to ensure that diabetic patients receive regular health monitoring and timely medical guidance to help prevent serious complications caused by uncontrolled blood sugar levels.
                    </p>

                    <p>
                        Our trained Field Workers will visit patients at their homes, enroll them as Foundation members, and provide continuous care and support through regular follow-ups.
                    </p>

                    <!-- Stat Highlight 1 -->
                    <div class="p-6 rounded-2xl bg-white border-l-4 border-brand-green shadow-sm text-slate-900 font-semibold my-6">
                        <i class="fas fa-users text-brand-green mr-2"></i>
                        We have already begun the recruitment of approximately 100 qualified Field Workers with medical diploma backgrounds in Lucknow and the Devipatan Division. Within the next three months, we aim to expand our network by recruiting around 1,000 Field Workers across the state of Uttar Pradesh.
                    </div>

                    <p>
                        Through these Field Workers, diabetic patients will receive regular monitoring of their health, including Monthly Blood Sugar Testing, Blood Pressure Monitoring, Weight Monitoring, Blood & Urine Tests, and Diet and Lifestyle Guidance.
                    </p>

                    <p>
                        All laboratory investigations will be conducted through reputed state-level pathology laboratories to ensure reliable and accurate results.
                    </p>

                    <div class="p-6 rounded-2xl bg-emerald-50 border border-emerald-200/80 text-emerald-950 font-bold text-lg my-6">
                        Today, nearly 45 million people in Uttar Pradesh are living with diabetes. YES Care Foundation has taken the responsibility of helping protect these individuals from diabetes-related complications through timely care, awareness, and regular health monitoring. Together, we can build a healthier and happier society.
                    </div>

                    <!-- Founder Sign-off -->
                    <div class="pt-8 border-t border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="font-extrabold text-xl text-slate-900">Dr. R. K. (Founder)</p>
                            <p class="text-xs text-brand-green font-bold uppercase tracking-wider mt-0.5">YES Care Foundation</p>
                        </div>
                        <div class="text-right">
                            <p class="text-brand-green font-bold text-lg">Thank you.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US (8 Feature Cards with Unified Line SVGs & Dual Language) -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-slate-50/70 border-b border-slate-200/60" id="why-choose-us">
        <div class="max-w-6xl mx-auto">
            <div class="scroll-reveal text-center max-w-3xl mx-auto mb-16">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-green-light text-brand-green text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">हमारी विशेषताएं</span>
                    <span data-lang="en" class="hide-lang opacity-0">OUR ADVANTAGES</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight" data-lang="hi">
                    हमें क्यों चुनें?
                </h2>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight hide-lang opacity-0" data-lang="en">
                    Why Choose Us?
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">निवारक स्वास्थ्य देखभाल</span>
                        <span data-lang="en" class="hide-lang opacity-0">Preventive Healthcare</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">नियमित जांच से स्वास्थ्य समस्याओं की समय पर पहचान।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Catch health issues early with regular screening.</p>
                </div>

                <!-- Card 2 -->
                <div class="scroll-reveal delay-150 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-brand-orange flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">किफायती सदस्यता</span>
                        <span data-lang="en" class="hide-lang opacity-0">Affordable Memberships</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">मात्र ₹999 से पूरे साल की संपूर्ण स्वास्थ्य देखभाल।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Year-round care from just ₹999.</p>
                </div>

                <!-- Card 3 -->
                <div class="scroll-reveal delay-200 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">विशेषज्ञ चिकित्सा मार्गदर्शन</span>
                        <span data-lang="en" class="hide-lang opacity-0">Expert Medical Guidance</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">500+ अनुभवी डॉक्टरों और विशेषज्ञों का नेटवर्क।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">500+ verified doctors and specialists.</p>
                </div>

                <!-- Card 4 -->
                <div class="scroll-reveal delay-300 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">24/7 परामर्श</span>
                        <span data-lang="en" class="hide-lang opacity-0">24/7 Consultation</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">किसी भी समय टेली-डॉक्टर परामर्श की सुविधा।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Tele-doctor access anytime, anywhere.</p>
                </div>

                <!-- Card 5 -->
                <div class="scroll-reveal delay-100 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-brand-blue flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">रियायती डायग्नोस्टिक्स</span>
                        <span data-lang="en" class="hide-lang opacity-0">Discounted Diagnostics</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">पैथोलॉजी और लैब टेस्ट पर 30% तक की छूट।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Save up to 30% on pathology and lab tests.</p>
                </div>

                <!-- Card 6 -->
                <div class="scroll-reveal delay-150 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">रियायती दवाएं</span>
                        <span data-lang="en" class="hide-lang opacity-0">Discounted Medicines</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">निर्धारित दवाओं पर विशेष छूट और बचत।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Get savings on prescribed medications.</p>
                </div>

                <!-- Card 7 -->
                <div class="scroll-reveal delay-200 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-brand-orange flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">स्वास्थ्य ट्रैकिंग</span>
                        <span data-lang="en" class="hide-lang opacity-0">Wellness Tracking</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">नियमित अपडेट के साथ अपने स्वास्थ्य की निगरानी।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Monitor your health journey with regular updates.</p>
                </div>

                <!-- Card 8 -->
                <div class="scroll-reveal delay-300 bg-white rounded-3xl p-6 border border-slate-200/80 shadow-card hover:shadow-card-hover hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-brand-green flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-2">
                        <span data-lang="hi">व्यक्तिगत देखभाल</span>
                        <span data-lang="en" class="hide-lang opacity-0">Personalised Care</span>
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed" data-lang="hi">आपकी व्यक्तिगत स्वास्थ्य आवश्यकताओं के अनुसार योजना।</p>
                    <p class="text-sm text-slate-600 leading-relaxed hide-lang opacity-0" data-lang="en">Tailored health package just for you.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DONATE CTA SECTION (Verbatim Copy) -->
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-brand-green to-emerald-700 text-white relative overflow-hidden">
        <div class="scroll-reveal max-w-5xl mx-auto text-center relative z-10">
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4" data-lang="hi">
                आइए, ज़रूरतमंद लोगों के बेहतर जीवन के लिए दान करें।
            </h2>
            <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight mb-4 hide-lang opacity-0" data-lang="en">
                Let's donate for a better life for people in need.
            </h2>
            <p class="text-emerald-100 text-lg sm:text-xl max-w-2xl mx-auto mb-8 font-medium" data-lang="hi">
                आपका छोटा सा सहयोग किसी मरीज की जान बचा सकता है और उसे एक स्वस्थ जीवन दे सकता है।
            </p>
            <p class="text-emerald-100 text-lg sm:text-xl max-w-2xl mx-auto mb-8 font-medium hide-lang opacity-0" data-lang="en">
                Your small contribution can help save lives and provide essential diabetic healthcare support.
            </p>
            <div class="flex items-center justify-center gap-4">
                <a href="{{ url('donation') }}" class="inline-flex items-center gap-2 px-8 py-4 text-base font-bold text-brand-green bg-white hover:bg-slate-50 rounded-full shadow-2xl hover:scale-105 active:scale-95 transition-all">
                    <i class="fas fa-heart text-brand-orange"></i>
                    <span data-lang="hi">अभी दान करें (Donate Now)</span>
                    <span data-lang="en" class="hide-lang opacity-0">Donate Now</span>
                </a>
            </div>
        </div>
    </section>

    <!-- OUR VIDEOS SECTION (3 YouTube Embeds) -->
    
<section class="py-24 px-4 sm:px-6 lg:px-8 bg-[#0b192e] text-white" id="videos">
    <div class="max-w-6xl mx-auto">

        <div class="scroll-reveal text-center max-w-3xl mx-auto mb-16">
            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-bold uppercase tracking-wider mb-3">
                <span data-lang="hi">वीडियो एवं जागरूकता</span>
                <span data-lang="en" class="hide-lang opacity-0">MEDIA & AWARENESS</span>
            </div>

            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white" data-lang="hi">
                हमारे वीडियो
            </h2>
            <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white hide-lang opacity-0" data-lang="en">
                Our Videos
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($yescare_videos as $ycv)
            @php
            $youtube_url = $ycv->video_url;

            preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $youtube_url, $matches);

            if (isset($matches[1])) {
                $embed_url = "https://www.youtube.com/embed/" . $matches[1];
            } else {
                $embed_url = $url;
            }
            @endphp
            <a href="{{ $youtube_url }}" target="_blank"><div class="scroll-reveal delay-100 rounded-3xl overflow-hidden bg-slate-900 border border-slate-800 shadow-xl group">
                <div class="relative aspect-video w-full">
                    <iframe class="w-full h-full"
                        src="{{ $embed_url }}"
                        title="{{ $ycv->title }}"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-5 bg-slate-800/80" style="min-height: 125px;">
                    <p class="text-base font-bold text-white">{{ $ycv->title }}</p>
                    <p class="text-xs text-slate-400 mt-1 hide-lang opacity-0" data-lang="en">{{ $ycv->title }}</p>
                </div>
            </div></a>
            @endforeach
        </div>

        <!-- View All Videos Button -->
        <div class="text-center mt-12 scroll-reveal">
            <a href="https://youtube.com/@yescarefoundation?si=hT-Xp5bvFcc5UR3g" target="_blank" 
               class="inline-flex items-center gap-3 px-8 py-3.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-[#0b192e] font-bold text-sm transition-all duration-300 shadow-lg hover:shadow-emerald-500/20 hover:-translate-y-1">

                <span data-lang="hi">सभी वीडियो देखें</span>
                <span data-lang="en" class="hide-lang opacity-0">View All Videos</span>

                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

    </div>
</section>


    <!-- ABOUT US SUMMARY SECTION (banner3.PNG side-by-side with list on mobile & tablet) -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-white border-b border-slate-200/60" id="about-us">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="scroll-reveal space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-green-light text-brand-green text-xs font-bold uppercase tracking-wider">
                        <span data-lang="hi">हमारे बारे में</span>
                        <span data-lang="en" class="hide-lang opacity-0">ABOUT US</span>
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                        Healthcare with Care, Trust & Savings
                    </h2>
                    <p class="text-slate-600 text-base sm:text-lg leading-relaxed" data-lang="hi">
                        यस केयर फाउंडेशन शुगर के मरीजों के शारीरिक, मानसिक और आर्थिक स्वास्थ्य की देख-भाल करने के लिए संकल्पित है।
                    </p>
                    <p class="text-slate-600 text-base sm:text-lg leading-relaxed hide-lang opacity-0" data-lang="en">
                        YES Care Foundation is committed to providing compassionate, regular healthcare monitoring and financial relief to families living with diabetes.
                    </p>

                    <!-- Tags list + Compact Banner on Mobile/Tablet -->
                    <div class="flex items-center gap-4 sm:gap-6 pt-2">
                        <!-- 6 Items List -->
                        <div class="flex-1 space-y-2 sm:space-y-2.5">
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                <span>Affordable Annual Fees</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                <span>Preventive Healthcare</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                <span>Regular Health Monitoring</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                <span>Doctor Support</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                <span>Medicine Discounts</span>
                            </div>
                            <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-slate-700">
                                <i class="fas fa-check-circle text-brand-green text-xs sm:text-sm shrink-0"></i>
                                <span>Family Wellness Programs</span>
                            </div>
                        </div>

                        <!-- Smaller banner3.PNG placed on right of list for Mobile/Tablet -->
                        <div class="lg:hidden w-32 sm:w-44 shrink-0">
                            <div class="rounded-2xl overflow-hidden shadow-card border border-slate-200/90 bg-slate-50 p-1.5 sm:p-2">
                                <img src="{{ URL::asset('assets/yes/banner3.PNG') }}" alt="Healthcare Banner" loading="lazy" class="w-full h-auto object-contain rounded-xl">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4">
                        <a href="{{ url('about-us') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full font-bold text-sm text-brand-green bg-brand-green-light hover:bg-brand-green hover:text-white transition-colors">
                            <span data-lang="hi">और पढ़ें (Read More)</span>
                            <span data-lang="en" class="hide-lang opacity-0">Read More</span>
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Desktop Right Column Banner (Full Size) -->
                <div class="scroll-reveal delay-200 hidden lg:flex items-center justify-center">
                    <div class="rounded-3xl overflow-hidden shadow-card border border-slate-200/80 bg-slate-50 p-3 max-w-md w-full">
                        <img src="{{ URL::asset('assets/yes/banner3.PNG') }}" alt="Healthcare Banner" loading="lazy" class="w-full h-auto object-contain rounded-2xl">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT CTA PREVIEW -->
    <section class="py-24 px-4 sm:px-6 lg:px-8 bg-slate-50/80">
        <div class="scroll-reveal max-w-4xl mx-auto bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-2">
                    <span data-lang="hi">संपर्क करें</span>
                    <span data-lang="en" class="hide-lang opacity-0">GET IN TOUCH</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900" data-lang="hi">किसी भी प्रश्न के लिए संपर्क करें</h2>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 hide-lang opacity-0" data-lang="en">Contact for any query</h2>
                <p class="text-slate-600 text-sm mt-1" data-lang="hi">प्रधान कार्यालय: 80, रायपुर राजा, निकट एसपी बंगला, बहराइच 271801</p>
                <p class="text-slate-600 text-sm mt-1 hide-lang opacity-0" data-lang="en">Head Office: 80, Raipur Raja, near S P Bangla, Bahraich 271801</p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="https://wa.me/7355671735" target="_blank" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-bold text-sm text-white bg-emerald-600 hover:bg-emerald-700 shadow-md transition-all">
                    <i class="fab fa-whatsapp text-lg"></i>
                    <span>+91 7355671735</span>
                </a>
                <a href="{{ url('contact-us') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-bold text-sm text-brand-blue bg-blue-50 hover:bg-brand-blue hover:text-white transition-colors">
                    <i class="fas fa-envelope"></i>
                    <span data-lang="hi">संदेश भेजें</span>
                    <span data-lang="en" class="hide-lang opacity-0">Send Message</span>
                </a>
            </div>
        </div>
    </section>
    
   @include('includes.footer')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const video = document.getElementById('bannerVideo');
    const muteBtn = document.getElementById('muteToggle');

    // Video click redirect
    // video.addEventListener('click', function () {
    //     window.open("https://milaap.org/fundraisers/support-seniors-and-children", "_blank");
    // });

    // Mute / Unmute
    muteBtn.addEventListener('click', function (e) {

        e.preventDefault();
        e.stopPropagation();

        video.muted = !video.muted;

        muteBtn.innerHTML = video.muted
            ? '🔇 Unmute'
            : '🔊 Mute';

    });

});
</script>