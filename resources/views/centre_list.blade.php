@include('includes.header')
<style>
    tbody.divide-y.divide-slate-100.text-slate-700{
        font-size: 14px;
    }
    .d-none {
        display: none !important;
    }
</style>
    <section class="py-20 px-4 sm:px-6 lg:px-8 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto">

            <div class="scroll-reveal text-center max-w-2xl mx-auto mb-12">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-brand-orange-light text-brand-orange text-xs font-bold uppercase tracking-wider mb-3">
                    <span data-lang="hi">सहयोगी केंद्र</span>
                    <span data-lang="en" class="hide-lang opacity-0">TIE-UP CENTRES</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-3" data-lang="hi">
                    बेहतर स्वास्थ्य के लिए विश्वसनीय सहयोगी केंद्र खोजें।
                </h1>

                <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight mb-3 hide-lang opacity-0" data-lang="en">
                    Find Trusted Tie-Up Centres for Better Healthcare.
                </h1>

                <p class="text-slate-600 text-base" data-lang="hi">
                    अपने नज़दीकी सहयोगी केंद्र की जानकारी प्राप्त करें और आवश्यक मेडिकल जांच एवं स्वास्थ्य सेवाओं का लाभ उठाएं।
                </p>

                <p class="text-slate-600 text-base hide-lang opacity-0" data-lang="en">
                    Explore our network of diagnostic centres offering essential medical tests and health checkup services to help you access reliable and affordable healthcare.
                </p>
            </div>


        <div class="scroll-reveal delay-100 bg-white rounded-3xl p-8 sm:p-12 border border-slate-200/90 shadow-card mx-auto">
                <div class="text-center mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-amber-50 text-brand-orange flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="fas fa-hospital"></i>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900" data-lang="hi">अपने क्षेत्र के पिनकोड/शहर का उपयोग करके केंद्र खोजें</h2>
                    <h2 class="text-xl font-bold text-slate-900 hide-lang opacity-0" data-lang="en">Find a centre using your area pincode/city</h2>
                </div>
        <div class="overflow-x-auto w-full">
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 sm:grid-cols-1 gap-2">
                            <div>
                                <label for="fw-zip" class="block text-xs font-semibold text-slate-700 mb-1" data-lang="hi">पिनकोड/शहर*</label>
                                <label for="fw-zip" class="block text-xs font-semibold text-slate-700 mb-1 hide-lang opacity-0" data-lang="en">Pincode/City</label>
                                <input type="text" id="search_key" name="search_key" inputmode="numeric" maxlength="10" placeholder="Enter Pincode or city" class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:outline-none focus:ring-2 focus:ring-brand-orange/40 focus:border-brand-orange text-sm">
                            </div>
                            <div style="margin-top: 13px;">
                                <button type="button" class="w-full bg-brand-orange text-white font-bold text-base py-4 rounded-full hover:bg-brand-orange-hover shadow-glow-orange hover:scale-[0.99] active:scale-95 transition-all" onclick="show_centre_list();">
                                    <span data-lang="hi">खोजें</span>
                                    <span data-lang="en" class="hide-lang opacity-0">Search</span>
                                </button>
                            </div>
                        </div>
                    </div>
            <table class="w-full text-left text-xs d-none" id="centre_data">
                <thead class="bg-slate-50 text-slate-500 font-bold uppercase text-[10px] tracking-wider border-b border-slate-200/80">
                    <tr>
                        <th class="p-4">Centre Name</th>
                        <th class="p-4">Type</th>
                    </tr>
                </thead>

        <tbody class="divide-y divide-slate-100 text-slate-700" id="centre_list">
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="p-4">
                        <p class="font-bold text-slate-900 text-xs">
                            No centre available at this location.
                        </p>
                    </td>
                </tr>
        </tbody>
    </table>
</div>
            </div>
        </div>
    </section>
    @include('includes.footer')

    <script>
// $( document ).ready(function() {
//         show_centre_list();
// });
    function show_centre_list()
    {
        var search_key = $("#search_key").val();
        if(search_key == '')
        {
            return false;
        }
        $.ajax({
            type:'POST',
            url:"get-centre-by-searchkey",
            data: { search_key:search_key },
            headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
            },
            success:function(res){
                $("#centre_data").removeClass('d-none');
                var resp = JSON.parse(res);
                if(resp.status == true)
                {
                    if(resp.centre_list.length > 0)
                    {
                        var html = ``;
                        $.each(resp.centre_list, function (key, val) {
                            html += `<tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    <p class="font-bold text-slate-900 text-xs">
                                        `+val.centre_name+`
                                    </p>
                                </td>
                                <td class="p-4">`+val.type+`</td>
                            </tr>`;
                        });
                    }
                    else
                    {
                        html += `<tr class="hover:bg-slate-50 transition-colors">
                                <td class="p-4">
                                    <p class="font-bold text-slate-900 text-xs">
                                        No centre available at this location.
                                    </p>
                                </td>
                            </tr>`;
                    }
                    $("#centre_list").html(html);

                }
            },
            error:function(xhr){
                $("#centre_list").addClass('d-none');
                console.log("xhr.responseText");
                console.log(xhr.responseText);
            }
        });
    }
    </script>