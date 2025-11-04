@extends('layouts.app')

@section('title', $activeCategory ? "{$activeCategory} | Knowledge Base IT Support" : 'Knowledge Base IT Support')
@section('meta_description', 'Artikel troubleshooting dan panduan operasional harian untuk mempermudah pekerjaan IT Support.')

@section('content')
    <section class="border-b border-slate-900 bg-slate-950/90">
        <div class="mx-auto flex max-w-6xl flex-col gap-12 px-4 py-12 lg:flex-row lg:items-center lg:gap-16 lg:py-16">
            <div class="flex-1 space-y-6">
                <p class="text-xs uppercase tracking-[0.35em] text-amber-300">IT Support Playbook</p>
                <h1 class="text-3xl font-semibold leading-tight text-white sm:text-4xl">
                    {{ $activeCategory ? "Solusi {$activeCategory} untuk tim operasional kamu" : 'Solusi cepat untuk masalah IT harian kantor' }}
                </h1>
                <p class="max-w-xl text-base text-slate-300">
                    Kumpulan panduan troubleshooting, konfigurasi perangkat, serta best practice keamanan yang kami temui
                    saat mendukung operasional harian. Gunakan sebagai knowledge base untuk tim atau referensi blog AdSense Anda.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="rounded-full border border-slate-700 px-4 py-1 text-sm text-slate-200 transition hover:border-amber-400 hover:text-amber-200 {{ $activeCategory ? '' : 'border-amber-500/60 bg-amber-500/10 text-amber-200' }}">
                        Semua artikel
                    </a>
                    @foreach ($categories as $category)
                        <a href="{{ route('home', ['category' => $category->category]) }}"
                            class="rounded-full border border-slate-700 px-4 py-1 text-sm transition hover:border-amber-400 hover:text-amber-200 {{ $activeCategory === $category->category ? 'border-amber-500/60 bg-amber-500/10 text-amber-200' : 'text-slate-300' }}">
                            {{ $category->category }}
                            <span class="text-xs text-slate-500">({{ $category->total }})</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="flex-1 rounded-3xl border border-slate-800 bg-slate-900/60 p-6 shadow-lg shadow-black/20">
                <h2 class="text-sm font-semibold uppercase tracking-tight text-amber-300">Kenapa knowledge base?</h2>
                <p class="mt-4 text-sm text-slate-300">
                    • Mempercepat onboarding dan transfer knowledge internal<br>
                    • Menambah kredibilitas blog niche IT Support untuk monetisasi AdSense<br>
                    • Konten evergreen mudah dioptimasi SEO dan diperbarui
                </p>
                <p class="mt-6 text-sm text-slate-400">
                    Mulai tambahkan artikel baru melalui panel admin. Gunakan gambar, highlight langkah, dan sertakan kata kunci populer.
                </p>
                <a href="{{ url('/admin') }}" class="mt-8 inline-flex items-center justify-center gap-2 rounded-full border border-amber-400/60 bg-amber-500/20 px-5 py-2 text-sm font-semibold text-amber-200 transition hover:border-amber-300 hover:bg-amber-400/30 hover:text-white">
                    Masuk panel admin
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    @if ($featured)
        @php
            $featuredDate = optional($featured->published_at ?? $featured->created_at)->format('d M Y');
            $featuredExcerpt = \Illuminate\Support\Str::words(strip_tags($featured->answer), 40, '...');
        @endphp
        <section class="border-b border-slate-900/80 bg-gradient-to-br from-slate-900 via-slate-950 to-slate-950">
            <div class="mx-auto max-w-6xl px-4 py-12 md:py-16">
                <div class="grid gap-10 md:grid-cols-[1.2fr,0.8fr] md:items-center">
                    <div class="space-y-4">
                        <span class="inline-flex items-center gap-2 rounded-full border border-amber-400/30 bg-amber-500/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-200">
                            Artikel unggulan
                        </span>
                        <h2 class="text-3xl font-semibold text-white sm:text-4xl">
                            <a href="{{ route('faqs.show', $featured->slug) }}" class="transition hover:text-amber-300">
                                {{ $featured->question }}
                            </a>
                        </h2>
                        <p class="text-base leading-relaxed text-slate-300">
                            {{ $featuredExcerpt }}
                        </p>
                        <div class="flex flex-wrap items-center gap-3 text-sm text-slate-400">
                            @if ($featured->category)
                                <span class="inline-flex items-center gap-1 rounded-full border border-slate-700 px-3 py-1 text-xs uppercase tracking-wide text-slate-300">
                                    {{ $featured->category }}
                                </span>
                            @endif
                            @if ($featuredDate)
                                <span>Dipublikasikan {{ $featuredDate }}</span>
                            @endif
                        </div>
                        <a href="{{ route('faqs.show', $featured->slug) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-amber-200 transition hover:text-amber-100">
                            Baca selengkapnya
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                    <div class="rounded-3xl border border-slate-800 bg-slate-900/60 p-6 text-sm text-slate-300">
                        <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-200">Tips optimasi</h3>
                        <ul class="mt-4 space-y-3">
                            <li class="flex items-start gap-3">
                                <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                Update konten secara berkala, tambahkan screenshot dan langkah numerik agar mudah diikuti pengguna.
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                Gunakan keyword long-tail seperti “cara memperbaiki printer offline Windows 11”.
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1 inline-block h-2.5 w-2.5 rounded-full bg-amber-400"></span>
                                Tambahkan internal link antar artikel FAQ untuk meningkatkan sesi halaman.
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="bg-slate-950/95 py-14">
        <div class="mx-auto max-w-6xl px-4">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-semibold text-white">Artikel terbaru</h2>
                    <p class="text-sm text-slate-400">
                        {{ $activeCategory ? "Menampilkan kategori {$activeCategory}" : 'Semua topik troubleshooting terkini' }}
                    </p>
                </div>
                <a href="{{ url('/admin') }}" class="hidden rounded-full border border-slate-700 px-4 py-1.5 text-xs text-slate-300 transition hover:border-amber-400 hover:text-amber-200 md:inline-flex">
                    Tambah artikel baru
                </a>
            </div>

            @if ($latest->isNotEmpty())
                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($latest as $item)
                        @php
                            $itemDate = optional($item->published_at ?? $item->created_at)->format('d M Y');
                            $itemExcerpt = \Illuminate\Support\Str::words(strip_tags($item->answer), 24, '...');
                        @endphp
                        <article class="group flex h-full flex-col justify-between rounded-2xl border border-slate-900 bg-slate-900/70 p-6 transition hover:border-amber-400/50 hover:bg-slate-900">
                            <div class="space-y-3">
                                @if ($item->category)
                                    <a href="{{ route('home', ['category' => $item->category]) }}" class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wide text-amber-300 transition hover:text-amber-200">
                                        {{ $item->category }}
                                    </a>
                                @endif
                                <h3 class="text-lg font-semibold text-white group-hover:text-amber-200">
                                    <a href="{{ route('faqs.show', $item->slug) }}">
                                        {{ $item->question }}
                                    </a>
                                </h3>
                                <p class="text-sm leading-relaxed text-slate-400">
                                    {{ $itemExcerpt }}
                                </p>
                            </div>
                            <div class="mt-6 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $itemDate }}</span>
                                <a href="{{ route('faqs.show', $item->slug) }}" class="inline-flex items-center gap-1 text-amber-300 transition hover:text-amber-200">
                                    Baca
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="mt-12 rounded-2xl border border-dashed border-slate-800 bg-slate-900/40 px-6 py-12 text-center text-slate-400">
                    <p class="text-sm">
                        Belum ada konten untuk kategori ini. Tambahkan artikel baru melalui panel admin untuk mulai menarik trafik organik.
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection
