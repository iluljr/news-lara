@extends('layouts.app')

@section('title', "{$faq->question} | Knowledge Base IT Support")
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($faq->answer), 150))

@section('content')
    <section class="border-b border-slate-900 bg-slate-950/90">
        <div class="mx-auto max-w-4xl px-4 py-12 md:py-16">
            <a href="{{ route('home', ['category' => $faq->category]) }}" class="inline-flex items-center gap-2 text-xs uppercase tracking-wide text-slate-400 transition hover:text-amber-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali ke {{ $faq->category ?: 'semua kategori' }}
            </a>

            <h1 class="mt-6 text-3xl font-semibold text-white sm:text-4xl">{{ $faq->question }}</h1>

            <div class="mt-4 flex flex-wrap items-center gap-4 text-sm text-slate-400">
                @if ($faq->category)
                    <span class="inline-flex items-center gap-2 rounded-full border border-slate-800 px-3 py-1 text-xs uppercase tracking-wide text-amber-200">
                        {{ $faq->category }}
                    </span>
                @endif
                <span>Dipublikasikan {{ optional($faq->published_at ?? $faq->created_at)->format('d M Y') }}</span>
            </div>
        </div>
    </section>

    <section class="bg-slate-950/95 py-12">
        <div class="mx-auto max-w-4xl px-4">
            <article class="prose prose-invert max-w-none prose-headings:text-white prose-a:text-amber-200 prose-strong:text-white">
                {!! $faq->answer !!}
            </article>

            <div class="mt-12 rounded-2xl border border-slate-900 bg-slate-900/60 p-6">
                <h2 class="text-base font-semibold text-white">Checklist singkat untuk pembaca</h2>
                <ul class="mt-4 list-outside list-disc space-y-2 pl-5 text-sm text-slate-300">
                    <li>Ikuti langkah demi langkah, mulai dari pengecekan dasar.</li>
                    <li>Simpan artikel ini dan bagikan ke rekan kerja yang mengalami kendala serupa.</li>
                    <li>Jika solusi belum berhasil, catat detail error dan konsultasikan ke tim IT Support.</li>
                </ul>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-slate-900/80 bg-slate-950/90 py-12">
            <div class="mx-auto max-w-5xl px-4">
                <h2 class="text-xl font-semibold text-white">Artikel terkait</h2>
                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    @foreach ($related as $item)
                        @php
                            $relatedExcerpt = \Illuminate\Support\Str::words(strip_tags($item->answer), 18, '...');
                        @endphp
                        <a href="{{ route('faqs.show', $item->slug) }}" class="group rounded-2xl border border-slate-900 bg-slate-900/60 p-5 transition hover:border-amber-400/50 hover:bg-slate-900">
                            <p class="text-sm font-semibold text-white group-hover:text-amber-200">{{ $item->question }}</p>
                            <p class="mt-2 text-xs text-slate-400">{{ $relatedExcerpt }}</p>
                            <div class="mt-3 inline-flex items-center gap-2 text-xs text-amber-300">
                                Baca selengkapnya
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
