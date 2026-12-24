
@include('includes.header')
<style>
    .pdf-container {
    width: 100%;
    height: 600px;
}

.pdf-container iframe {
    width: 100%;
    height: 100%;
    border: none;
}

@media(max-width: 768px) {
    .pdf-container {
        height: 75vh;
    }
}
</style>
<section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
    <div class="scroll-reveal max-w-4xl mx-auto bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">

        <div class="text-center mb-10 pb-6 border-b border-slate-200">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 lang-transition" data-lang="en">
                Job & Careers
            </h1>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2 lang-transition" data-lang="hi">
                नौकरी एवं करियर
            </h1>
            <p class="text-sm text-slate-500 lang-transition" data-lang="en">
                YES Care Foundation • Last Updated: 2026
            </p>
            <p class="text-sm text-slate-500 lang-transition" data-lang="hi">
                यस केयर फाउंडेशन • अंतिम अपडेट: 2026
            </p>
        </div>

        <!-- Apply Button -->
<div class="flex justify-end mb-5">
    <a href="{{ url('apply-for-job') }}"
       style="background-color: #2563eb; color: #ffffff;"
       onmouseover="this.style.backgroundColor='#1d4ed8'"
       onmouseout="this.style.backgroundColor='#2563eb'"
       class="inline-flex items-center gap-2 px-6 py-3 font-semibold rounded-xl shadow-md transition duration-300">

        <i class="fas fa-briefcase"></i>
        <p class="lang-transition" data-lang="en">Apply for Job</p>
        <p class="lang-transition" data-lang="hi">नौकरी के लिए आवेदन करें</p>
    </a>
</div>
        <div class="text-center mb-10 pb-6 border-b border-slate-200">
            <h3 class="font-extrabold text-slate-900 tracking-tight mb-2 lang-transition" data-lang="en">
                Open PDF for job details.
            </h3>
            <h3 class="font-extrabold text-slate-900 tracking-tight mb-2 lang-transition" data-lang="hi">
                नौकरी का विवरण देखने के लिए PDF खोलें।
            </h3>
        </div>
        <!-- Vacancy PDF -->
        <iframe
            src="{{ asset('yes/vacancy/yescarevacancy.pdf') }}"
            width="100%"
            height="700px"
            style="border: none;">
        </iframe>

    </div>
</section>

@include('includes.footer')
