   @include('includes.header')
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
                <div class="p-5 bg-slate-800/80">
                    <p class="text-base font-bold text-white">{{ $ycv->title }}</p>
                    <p class="text-xs text-slate-400 mt-1 hide-lang opacity-0" data-lang="en">{{ $ycv->title }}</p>
                </div>
            </div></a>
            @endforeach
        </div>

    </div>
</section>
   @include('includes.footer')