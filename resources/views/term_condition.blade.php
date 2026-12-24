    @include('includes.header')
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="scroll-reveal max-w-4xl mx-auto bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card">
            <div class="text-center mb-10 pb-6 border-b border-slate-200">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight mb-2">Terms & Conditions</h1>
                <p class="text-sm text-slate-500">YES Care Foundation • Last Updated: 2026</p>
            </div>
            @if(request()->route('type') == 'hospital')
            <iframe
                src="{{ asset('yes/terms/hospital.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'diagnostic-centre')
            <iframe
                src="{{ asset('yes/terms/diagnostic.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            <iframe
                src="{{ asset('yes/terms/diagnostic2.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'medical-store')
            <iframe
                src="{{ asset('yes/terms/medical.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'doctor-clinic')
            <iframe
                src="{{ asset('yes/terms/clinic.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'bachat-card')
            <iframe
                src="{{ asset('yes/terms/bachat_card.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'pre-diabetic')
            <iframe
                src="{{ asset('yes/terms/monthly_benifit_pre.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'anual-health-care')
            <iframe
                src="{{ asset('yes/terms/anual.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'diabetic')
            <iframe
                src="{{ asset('yes/terms/yearly_benifit.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'diabetic-care')
            <iframe
                src="{{ asset('yes/terms/yearly_benifit.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @elseif(request()->route('type') == 'field-worker')
            <iframe
                src="{{ asset('yes/terms/fieldworker.pdf') }}"
                width="100%"
                height="700px"
                style="border: none;">
            </iframe>
            @else
            <div class="prose prose-slate max-w-none text-slate-700 space-y-6 text-sm sm:text-base leading-relaxed">
                <p>
                    Welcome to YES Care Foundation. By registering as a member, applying as a healthcare/field worker, or accessing our services, you agree to comply with and be bound by the following terms and conditions.
                </p>
                
                <h3 class="text-lg font-bold text-slate-900">1. Nature of Services</h3>
                <p>
                    YES Care Foundation is a non-profit organization providing preventive healthcare monitoring, awareness, and subsidized diagnostic facilitation for diabetic patients. Our services are supplementary to regular clinical medical care and do not replace emergency hospital treatment.
                </p>
                
                <h3 class="text-lg font-bold text-slate-900">2. Membership & Benefits</h3>
                <p>
                    Membership packages (Silver, Gold, Registration) provide defined benefits including monthly blood sugar monitoring, tele-consultation access, and discounts on pathology tests as per plan specifications for the validity period.
                </p>
                
                <h3 class="text-lg font-bold text-slate-900">3. Health Worker Role</h3>
                <p>
                    Health workers are trained field personnel who assist with basic vital screening and test coordination. They do not prescribe medications independently; all prescriptions are facilitated through certified doctor tele-consultations.
                </p>
                
                <h3 class="text-lg font-bold text-slate-900">4. Governing Law</h3>
                <p>
                    These terms are governed by the laws of India, under the jurisdiction of courts in Uttar Pradesh.
                </p>
            </div>
            @endif
        </div>
    </section>
@include('includes.footer')
