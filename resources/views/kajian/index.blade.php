@extends('layouts.app')

@section('title', 'Majelisku | Jadwal Kajian Sunnah & Waktu Sholat')

@section('content')
<div class="max-w-md mx-auto px-4 pt-4 pb-8 space-y-5">
  
    <!-- Header Area (desain mockup 2026-10-29: lokasi + sholat berikutnya di
       baris atas, salam + judul + avatar di bawahnya) -->
  <header class="pt-2">
    <div class="flex items-center gap-2">
      <button type="button" onclick="openLocationModal()" class="inline-flex items-center gap-1.5 bg-[#1D4D4F] text-white text-xs font-bold px-3.5 py-2 rounded-full shadow-xs touch-btn transition shrink-0 max-w-[45%]">
        <span>📍</span>
        <span id="currentLocationName" class="truncate">Mendeteksi Lokasi...</span>
      </button>
      <a href="{{ route('kajian.sholat') }}" class="inline-flex items-center justify-center gap-1.5 bg-[#E6F4F1] dark:bg-[#162526] text-[#1D4D4F] dark:text-[#E8EDED] text-xs font-bold px-3.5 py-2 rounded-full shadow-xs touch-btn transition flex-1 min-w-0">
        <span>🕌</span>
        <span id="nextPrayerName" class="whitespace-nowrap">—</span>
        <span id="nextPrayerTime" class="whitespace-nowrap">—</span>
        <span class="text-[#607072] dark:text-[#9BA8A9]">•</span>
        <span id="nextPrayerCountdown" class="whitespace-nowrap">—</span>
      </a>
    </div>

    <div class="flex items-start justify-between gap-3 mt-3">
      <div class="min-w-0">
        <p class="text-xs text-[#607072] dark:text-[#9BA8A9] font-medium">Assalamu'alaikum, {{ Auth::check() ? Auth::user()->name : 'Tamu' }} 👋</p>
        <h1 class="text-[26px] leading-tight font-extrabold text-[#1D4D4F] dark:text-[#E8EDED] tracking-tight mt-0.5">Temukan Majelis Ilmu</h1>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <!-- Tombol Masukan Info Kajian (tetap: fitur kirim info kajian) -->
        <button type="button" onclick="openSubmitModal()" title="Masukan Info Kajian" class="w-10 h-10 rounded-full bg-white dark:bg-[#162526] border border-[#E5ECEB] dark:border-[#1E2E2F] text-[#1D4D4F] flex items-center justify-center shadow-xs touch-btn transition" aria-label="Masukan Info Kajian">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"></path>
          </svg>
        </button>

        <!-- Tombol Foto Profil (Langsung ke Halaman Profil) -->
        <a href="{{ route('profile') }}" title="Lihat Profil Saya" class="w-10 h-10 rounded-full overflow-hidden bg-[#1D4D4F] text-white flex items-center justify-center font-extrabold text-sm border-2 border-white shadow-xs ring-2 ring-[#1D4D4F]/20 touch-btn hover:opacity-90 transition shrink-0 relative" aria-label="Profil Saya">
          <img id="headerUserAvatarImg" src="{{ Auth::check() && !empty(Auth::user()->avatar) ? Auth::user()->avatar : '' }}" alt="{{ Auth::check() ? Auth::user()->name : 'Tamu' }}" class="w-full h-full object-cover {{ Auth::check() && !empty(Auth::user()->avatar) ? '' : 'hidden' }}">
          <span id="headerUserAvatarInitial" class="{{ Auth::check() && !empty(Auth::user()->avatar) ? 'hidden' : '' }}">
            @auth
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            @else
              <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
              </svg>
            @endauth
          </span>
        </a>
      </div>
    </div>
  </header>

  

    <!-- Kolom Pencarian (desain mockup 2026-10-29: pill + tombol filter + kalender) -->
  <section>
    <div class="flex items-center gap-2">
      <div class="relative flex-1">
        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#607072] dark:text-[#9BA8A9]">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
          </svg>
        </span>
        <input
          type="text"
          id="searchInput"
          placeholder="Cari kajian, ustadz, masjid..."
          class="w-full pl-11 pr-10 py-3 bg-white dark:bg-[#162526] border border-[#E5ECEB] dark:border-[#1E2E2F] rounded-full text-sm text-[#1C2224] dark:text-[#E8EDED] placeholder-[#607072] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F] focus:border-[#1D4D4F] shadow-xs"
          oninput="onSearchFilterChange()"
        >
        <button
          id="clearSearchBtn"
          onclick="clearSearchInput()"
          class="hidden absolute inset-y-0 right-0 pr-4 flex items-center text-[#607072] dark:text-[#9BA8A9] hover:text-[#1C2224] dark:text-[#E8EDED]"
          aria-label="Bersihkan pencarian"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
      </div>
      <button id="viewModeToggle" onclick="openCalendarModal()" class="w-11 h-11 rounded-2xl bg-white dark:bg-[#162526] border border-[#E5ECEB] dark:border-[#1E2E2F] text-[#1D4D4F] flex items-center justify-center shrink-0 shadow-xs touch-btn transition" title="Buka kalender">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
        <span class="hidden" id="viewModeLabel">Kalender</span>
      </button>
    </div>
  </section>

  @php
    $skMonths = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $skTanggalNoYear = function ($date) use ($skMonths) {
      if (!$date) return '';
      $p = explode('-', substr((string) $date, 0, 10));
      if (count($p) !== 3) return '';
      return ((int) $p[2]) . ' ' . ($skMonths[((int) $p[1]) - 1] ?? '');
    };
    $skTanggalIndo = function ($date) use ($skMonths) {
      if (!$date) return '';
      $p = explode('-', substr((string) $date, 0, 10));
      if (count($p) !== 3) return '';
      return ((int) $p[2]) . ' ' . ($skMonths[((int) $p[1]) - 1] ?? '') . ' ' . $p[0];
    };
    $skHariLagi = function ($date) {
      if (!$date) return '';
      $today = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
      $target = \Carbon\Carbon::parse(substr((string) $date, 0, 10))->startOfDay();
      $diff = $today->diffInDays($target, false);
      if ($diff < 0) return '';
      $label = $diff === 0 ? 'Hari ini' : ($diff === 1 ? 'Besok' : $diff . ' hari lagi');
      $bg = $diff === 0 ? '#FEE2E2' : ($diff === 1 ? '#FEF3C7' : '#DCFCE7');
      $fg = $diff === 0 ? '#DC2626' : ($diff === 1 ? '#92400E' : '#166534');
      return '<span style="background:' . $bg . ';color:' . $fg . ';font-size:9px;font-weight:700;padding:2px 8px;border-radius:9999px;white-space:nowrap;flex-shrink:0;">' . $label . '</span>';
    };
    // URL transform Supabase langsung (fallback bila proxy /api/thumbs gagal).
    $skThumbDirect = function ($url, $w = 200) {
      if (!$url) return null;
      $parts = parse_url($url);
      if (!isset($parts['host']) || !str_contains($parts['host'], 'supabase.co')) return $url;
      if (!isset($parts['path']) || !str_contains($parts['path'], '/storage/v1/object/public/')) return $url;
      $path = str_replace('/storage/v1/object/public/', '/storage/v1/render/image/public/', $parts['path']);
      $h = $w <= 240 ? $w : (int) round($w * 0.6);
      return ($parts['scheme'] ?? 'https') . '://' . $parts['host'] . $path . '?width=' . (int) $w . '&height=' . (int) $h . '&quality=60&format=webp&resize=cover';
    };
    // Thumbnail lewat proxy edge Vercel (LCP fix 2026-10-27): Supabase
    // menyajikan gambar no-cache/DYNAMIC, jadi thumb diarahkan ke
    // /api/thumbs/{id}-{w}.webp yang di-cache edge. Hanya untuk flyer di
    // bucket flyers/; URL Supabase lain tetap transform langsung.
    $skThumb = function ($url, $w = 200) use ($skThumbDirect) {
      if (!$url) return null;
      $parts = parse_url($url);
      if (!isset($parts['host']) || !str_contains($parts['host'], 'supabase.co')) return $url;
      if (!isset($parts['path']) || !str_contains($parts['path'], '/storage/v1/object/public/')) return $url;
      if (!str_contains($parts['path'], '/storage/v1/object/public/flyers/')) return $skThumbDirect($url, $w);
      $fid = preg_replace('/\.[^.]+$/', '', basename($parts['path']));
      if (!ctype_digit((string) $fid)) return $skThumbDirect($url, $w);
      return '/api/thumbs/' . $fid . '-' . (int) $w . '.webp';
    };
    $skSourceMeta = function ($source) {
      $map = [
        'instagram' => ['label' => 'Instagram', 'style' => 'background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888)', 'glyph' => 'IG'],
        'facebook' => ['label' => 'Facebook', 'style' => 'background:#1877F2', 'glyph' => 'f'],
        'threads' => ['label' => 'Threads', 'style' => 'background:#111111', 'glyph' => '@'],
      ];
      return $map[$source] ?? $map['facebook'];
    };
    $skSafeUrl = function ($url) {
      if (!$url) return '#';
      $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
      return in_array($scheme, ['http', 'https'], true) ? $url : '#';
    };
  @endphp

  {{-- Preload gambar LCP: slide pertama carousel (masuk <head> via stack styles) --}}
  @if(!empty($serverSpotlight))
    @php $skPreloadImg = $skThumb($serverSpotlight[0]['poster_url'] ?? null, 500) ?: 'https://images.unsplash.com/photo-1542816417-0983c9c9ad53?auto=format&fit=crop&w=500&q=70'; @endphp
    @push('styles')
    <link rel="preload" as="image" fetchpriority="high" href="{{ $skPreloadImg }}">
    @endpush
  @endif

  <!-- Hero Spotlight: Majelis Pilihan Terdekat (Figma Screen 1: KAJIAN PILIHAN) -->
  <!-- Banner carousel: berdiri sendiri sebagai track horizontal, bisa di-swipe -->
  <section id="heroSpotlightContainer">
    <div id="spotlightViewport" class="overflow-hidden rounded-3xl" style="touch-action:pan-y;min-height:240px;height:240px;">
      <div id="spotlightTrack" class="flex will-change-transform" @if(!empty($serverSpotlight)) data-server-rendered="1" @endif>
        @if(!empty($serverSpotlight))
        {{-- Slide server-render (LCP 2026-10-27): 3 slide pertama tampilan default
             dirender di server agar gambar LCP (slide 1, fetchpriority high)
             ketemu saat parse HTML, bukan setelah JS jalan. JS (renderKajianFeed)
             mempertahankan slide ini bila id-nya sama persis dengan hasil
             hitungnya; kalau beda, dibangun ulang seperti biasa. --}}
        @foreach($serverSpotlight as $si => $s)
          @php
            $sThumb = $skThumb($s['poster_url'] ?? null, 500) ?: 'https://images.unsplash.com/photo-1542816417-0983c9c9ad53?auto=format&fit=crop&w=500&q=70';
            $sAddr = !empty($s['address']) ? explode(',', $s['address'])[0] : 'Lokasi belum tersedia';
          @endphp
        <div class="spot-slide relative shrink-0 cursor-pointer overflow-hidden bg-[#153A3B]" style="width:100%;height:240px;" data-slide-idx="{{ $si }}" data-kajian-id="{{ $s['id'] }}">
          <img src="{{ $sThumb }}" data-poster="{{ $s['poster_url'] ?? '' }}" alt="Kajian Pilihan" width="400" height="240" class="w-full h-60 object-cover opacity-90" draggable="false" @if($si === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async" onerror="thumbFallback(this, 500)">
          <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/45 to-black/20"></div>
          <div class="absolute top-3 inset-x-3 flex items-center justify-between gap-2">
            <span class="px-3 py-1.5 rounded-full text-[10px] font-extrabold tracking-wider uppercase bg-black/70 text-white shadow-xs">⭐ KAJIAN PILIHAN</span>
            <span data-dist class="px-3 py-1.5 rounded-full text-[10px] font-bold bg-black/60 text-white shadow-xs whitespace-nowrap">{{ isset($s['distance']) ? number_format((float) $s['distance'], 1) . ' km' : '— km' }}</span>
          </div>
          @if(!empty($s['is_cancelled']))
          <div class="absolute inset-0 flex items-center justify-center pointer-events-none" style="z-index:20;">
            <span style="border:4px solid #dc2626;color:#dc2626;font-weight:900;font-size:30px;letter-spacing:4px;padding:6px 22px;border-radius:8px;transform:rotate(-12deg);background:rgba(255,255,255,0.78);text-transform:uppercase;">Dibatalkan</span>
          </div>
          @endif
          <div class="absolute bottom-0 inset-x-0 p-4">
            <h2 class="text-lg font-extrabold text-white leading-snug line-clamp-2">{{ $s['title'] }}</h2>
            <p class="text-sm font-bold text-amber-300 mt-1 truncate">{{ $s['ustadz'] ?? '' }}</p>
            <p class="text-xs text-white/90 mt-1 truncate">{{ $s['day'] ?? '' }}{{ $s['event_date'] ? ', ' . $skTanggalNoYear($s['event_date']) : '' }} • {{ $s['time'] ?? '' }} • {{ $s['masjid'] }}</p>
            <span class="inline-flex items-center gap-1 mt-3 px-4 py-2 rounded-full bg-white text-[#1D4D4F] text-xs font-extrabold shadow">Lihat Detail Kajian →</span>
          </div>
        </div>
        @endforeach
        @else
        <!-- Skeleton: ruang hero dicadangkan sejak paint pertama agar tidak
             ada lompatan tata letak (CLS) saat JS mengisi carousel (2026-10-25) -->
        <div class="w-full h-52 bg-[#153A3B] animate-pulse shrink-0" aria-hidden="true"></div>
        @endif
      </div>
    </div>
  </section>

  <!-- Filter Chips (desain mockup 2026-10-29: di bawah spotlight, bisa di-scroll) -->
  <section id="filterChipsSection" class="space-y-2.5">
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5 text-xs">
      <button onclick="setCategoryFilter('Semua')" class="category-chip whitespace-nowrap px-4 py-2 rounded-full font-bold transition-all bg-[#1D4D4F] text-white shadow-xs" data-cat="Semua">
        Untukmu
      </button>
      <div class="relative shrink-0">
        <select id="radiusSelect" onchange="setRadiusFilter(parseInt(this.value, 10))" aria-label="Radius pencarian" class="appearance-none whitespace-nowrap pl-4 pr-8 py-2 rounded-full font-bold bg-white dark:bg-[#162526] text-[#1D4D4F] dark:text-[#E8EDED] border border-[#E5ECEB] dark:border-[#1E2E2F] transition cursor-pointer">
          <option value="5">Radius: 5 km</option>
          <option value="15">Radius: 15 km</option>
          <option value="25" selected>Radius: 25 km</option>
          <option value="999">Radius: Semua</option>
        </select>
        <span class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-[#1D4D4F] text-[10px]">▾</span>
      </div>
      <button id="todayToggle" onclick="setTodayFilter()" class="whitespace-nowrap px-4 py-2 rounded-full font-medium transition-all bg-white text-[#607072] dark:text-[#9BA8A9] border border-[#E5ECEB] hover:border-[#1D4D4F] hover:text-[#1D4D4F] shrink-0">
        Hari Ini
      </button>
      @foreach($categories as $cat)
      @if(!preg_match('/^kajian/i', trim($cat)))
      <button onclick="setCategoryFilter('{{ $cat }}')" class="category-chip whitespace-nowrap px-4 py-2 rounded-full font-medium transition-all bg-white dark:bg-[#162526] text-[#607072] dark:text-[#9BA8A9] border border-[#E5ECEB] hover:border-[#1D4D4F] hover:text-[#1D4D4F]" data-cat="{{ $cat }}">
        {{ $cat }}
      </button>
      @endif
      @endforeach
    </div>

    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5 text-xs text-[#607072] dark:text-[#9BA8A9]">
      <span class="text-[11px] font-medium whitespace-nowrap shrink-0">Urutkan:</span>
      <button onclick="setSortMode('tanggal')" class="sort-chip px-3.5 py-1.5 rounded-xl border border-[#1D4D4F] bg-[#E6F4F1] text-[#1D4D4F] font-bold whitespace-nowrap shrink-0" data-sort="tanggal">Tanggal</button>
      <button onclick="setSortMode('jarak')" class="sort-chip px-3.5 py-1.5 rounded-xl border border-[#E5ECEB] dark:border-[#1E2E2F] bg-white dark:bg-[#162526] font-medium hover:border-[#1D4D4F] whitespace-nowrap shrink-0" data-sort="jarak">Terdekat</button>
      <button id="favUstadzToggle" onclick="toggleFavUstadzFilter()" class="px-2.5 py-1 rounded-xl border border-[#E5ECEB] dark:border-[#1E2E2F] bg-white dark:bg-[#162526] font-medium hover:border-amber-500 flex items-center gap-1 transition" title="Hanya ustadz favorit">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
        </svg>
        <span class="text-[11px]">Favorit</span>
      </button>
    </div>
  </section>

  <!-- Feed Section Header (desain mockup 2026-10-29) -->
  <div class="flex items-center justify-between pt-1">
    <h2 class="text-base font-extrabold text-[#1C2224] dark:text-[#E8EDED]">Kajian Terdekat <span id="filteredCountText" class="text-[#607072] dark:text-[#9BA8A9] font-bold">({{ $kajians->count() }})</span></h2>
    <button onclick="resetAllFilters()" class="text-xs font-bold text-[#1D4D4F] hover:underline shrink-0">Lihat Semua</button>
  </div>

  @if($kajianLoadError ?? false)
  <!-- Status error muat data (FE-H6): dibedakan dari keadaan memang kosong -->
  <div class="mb-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-center" role="alert">
    <p class="text-sm font-bold text-red-700">Gagal memuat data kajian</p>
    <p class="text-xs text-red-600 mt-0.5">Server data sedang tidak terjangkau. Periksa koneksi internetmu lalu coba lagi.</p>
    <button onclick="location.reload()" class="mt-2 px-4 py-1.5 rounded-full bg-red-600 text-white text-xs font-bold">Muat Ulang</button>
  </div>
  @endif

  <!-- Feed Daftar Kajian -->
  {{-- Kartu server-render (B+C 2026-10-26): 12 kartu pertama tampilan default
       dirender di server dari koleksi yang sama (tanpa query tambahan),
       agar cat pertama sudah berisi konten, bukan skeleton. JS
       (renderKajianFeed) mempertahankan kartu ini bila urutannya sama
       persis dengan hasil hitungnya; kalau beda, dibangun ulang seperti
       biasa. Bila $serverCards kosong, skeleton lama dipakai fallback. --}}
  <section class="space-y-3" id="kajianCardsList" @if(!empty($serverCards)) data-server-rendered="1" @endif>
    @if(!empty($serverCards))
      @foreach($serverCards as $c)
        @php
          $cThumb = $skThumb($c['poster_url'] ?? null, 200);
          $cMeta = $skSourceMeta($c['source'] ?? 'instagram');
          $cHasSource = !empty($c['source_url']) && $c['source_url'] !== '#';
        @endphp
        <article data-kajian-id="{{ $c['id'] }}" class="bg-white dark:bg-[#162526] rounded-3xl p-3 border border-[#E5ECEB] dark:border-[#1E2E2F] shadow-xs hover:border-[#1D4D4F]/50 transition-all cursor-pointer{{ !empty($c['is_cancelled']) ? ' !border-red-300' : '' }}" style="position:relative;overflow:hidden;">
          @if(!empty($c['is_cancelled']))
          <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;z-index:10;">
            <span style="border:4px solid #dc2626;color:#dc2626;font-weight:900;font-size:28px;letter-spacing:4px;padding:6px 20px;border-radius:8px;transform:rotate(-12deg);background:rgba(255,255,255,0.75);text-transform:uppercase;">Dibatalkan</span>
          </div>
          @endif
          <div class="flex items-start gap-3"@if(!empty($c['is_cancelled'])) style="opacity:0.45;filter:grayscale(0.6);"@endif>
            @if($cThumb)
            <div class="w-[88px] h-[88px] rounded-2xl overflow-hidden shrink-0 bg-slate-100 border border-[#E5ECEB] shadow-xs">
              <img src="{{ $cThumb }}" data-poster="{{ $c['poster_url'] ?? '' }}" alt="Flyer" width="88" height="88" class="w-full h-full object-cover" @if($loop->index >= 2) loading="lazy" @endif decoding="async" onerror="thumbFallback(this, 200, true)">
            </div>
            @else
            <div class="w-[88px] h-[88px] rounded-2xl overflow-hidden shrink-0 bg-[#E6F4F1] text-[#1D4D4F] flex items-center justify-center font-bold text-xs border border-[#E5ECEB]">
              <span>{{ mb_substr($c['category'] ?: 'ILMU', 0, 4) }}</span>
            </div>
            @endif
            <div class="min-w-0 flex-1">
              <div class="flex items-center justify-between gap-2">
                {!! $skHariLagi($c['event_date']) !!}
                <span data-dist class="text-[11px] font-bold text-[#607072] dark:text-[#9BA8A9] whitespace-nowrap ml-auto">{{ isset($c['distance']) ? number_format((float) $c['distance'], 1) . ' km' : '— km' }}</span>
              </div>
              <p class="text-[11px] text-[#607072] dark:text-[#9BA8A9] mt-1 truncate">{{ $c['day'] }}{{ $c['event_date'] ? ', ' . $skTanggalNoYear($c['event_date']) : '' }} • {{ $c['time'] }}</p>
              <h3 class="text-sm font-bold text-[#1C2224] dark:text-[#E8EDED] leading-snug line-clamp-2 hover:text-[#1D4D4F] mt-0.5">{{ $c['title'] }}</h3>
              <p class="text-[11px] text-[#607072] dark:text-[#9BA8A9] mt-0.5 truncate">{{ $c['ustadz'] }} • {{ $c['masjid'] }}</p>
              <div class="flex items-center gap-1.5 mt-2 flex-wrap" onclick="event.stopPropagation();">
                <span class="text-[10px] font-bold text-[#1D4D4F] bg-[#E6F4F1] px-2 py-0.5 rounded-full">{{ $c['category'] ?: 'Umum' }}</span>
                @if($cHasSource)
                <a href="{{ $skSafeUrl($c['source_url']) }}" target="_blank" rel="noopener noreferrer" title="Buka sumber asli di {{ $cMeta['label'] }}" aria-label="Buka sumber asli di {{ $cMeta['label'] }} — kajian #{{ $c['id'] }}" class="inline-flex items-center text-[10px] font-bold text-[#1C2224] bg-[#F3F4F6] px-2 py-0.5 rounded-full no-underline transition hover:opacity-90 cursor-pointer">
                  <span>{{ $cMeta['label'] }} ↗</span>
                </a>
                @endif
              </div>
            </div>
          </div>
        </article>
      @endforeach
    @else
    <!-- Skeleton loading (diganti JS saat data siap) -->
    <div id="feedSkeleton" class="space-y-3" aria-hidden="true">
      <div class="bg-white dark:bg-[#162526] rounded-2xl p-3.5 border border-[#E5ECEB] dark:border-[#1E2E2F]">
        <div class="flex items-start gap-3">
          <div class="w-[88px] h-[88px] rounded-2xl bg-slate-200 dark:bg-[#2A3F40] animate-pulse shrink-0"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3 bg-slate-200 rounded-full animate-pulse w-2/3"></div>
            <div class="h-4 bg-slate-200 rounded animate-pulse w-full"></div>
            <div class="h-3 bg-slate-100 dark:bg-[#223336] rounded animate-pulse w-1/2"></div>
          </div>
        </div>
      </div>
      <div class="bg-white dark:bg-[#162526] rounded-2xl p-3.5 border border-[#E5ECEB] dark:border-[#1E2E2F]">
        <div class="flex items-start gap-3">
          <div class="w-[88px] h-[88px] rounded-2xl bg-slate-200 dark:bg-[#2A3F40] animate-pulse shrink-0"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3 bg-slate-200 rounded-full animate-pulse w-1/2"></div>
            <div class="h-4 bg-slate-200 rounded animate-pulse w-5/6"></div>
            <div class="h-3 bg-slate-100 dark:bg-[#223336] rounded animate-pulse w-2/3"></div>
          </div>
        </div>
      </div>
      <div class="bg-white dark:bg-[#162526] rounded-2xl p-3.5 border border-[#E5ECEB] dark:border-[#1E2E2F]">
        <div class="flex items-start gap-3">
          <div class="w-[88px] h-[88px] rounded-2xl bg-slate-200 dark:bg-[#2A3F40] animate-pulse shrink-0"></div>
          <div class="flex-1 space-y-2">
            <div class="h-3 bg-slate-200 rounded-full animate-pulse w-3/5"></div>
            <div class="h-4 bg-slate-200 rounded animate-pulse w-full"></div>
            <div class="h-3 bg-slate-100 dark:bg-[#223336] rounded animate-pulse w-1/3"></div>
          </div>
        </div>
      </div>
    </div>
    @endif
  </section>

  <!-- Empty State (R-27 compliant) -->
  <div id="emptyStateContainer" class="hidden text-center py-12 px-4 bg-white dark:bg-[#162526] rounded-2xl border border-slate-200 dark:border-[#1E2E2F]">
    <div class="w-12 h-12 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-3">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
      </svg>
    </div>
    <h3 class="text-base font-bold text-slate-800">Tidak ada kajian yang sesuai</h3>
    <p class="text-xs text-slate-500 max-w-xs mx-auto mt-1">
      Coba perbesar radius jarak pencarian atau ubah filter kategori dan hari Anda.
    </p>
    <button onclick="resetAllFilters()" class="mt-4 inline-flex items-center space-x-1.5 bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-semibold py-2 px-4 rounded-xl shadow-sm touch-btn">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
      </svg>
      <span>Reset Semua Filter</span>
    </button>
  </div>

</div>

<!-- Modal Bottom Sheet: Detail Kajian (Sesuai Desain Figma Screen 2) -->
<div id="detailModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-sm p-0 sm:p-4 transition-opacity">
  <div class="bg-white dark:bg-[#162526] w-full max-w-lg rounded-t-3xl sm:rounded-3xl overflow-y-auto overscroll-contain no-scrollbar shadow-2xl p-4 sm:p-5 space-y-4" style="touch-action: pan-y; -webkit-overflow-scrolling: touch; max-height:92vh; max-height:92dvh;">
    <!-- Mobile Drag Handle (juga gagang swipe-down untuk menutup modal) -->
    <div id="detailDragHandle" class="mx-auto sm:hidden py-2" style="touch-action:none;">
      <div class="w-12 h-1 bg-slate-200 rounded-full mx-auto"></div>
    </div>
    
    <!-- Top Navigation Bar: Back Chevron, Title, Bookmark & Share Buttons -->
    <div class="flex items-center justify-between border-b border-[#E5ECEB] pb-3">
      <button onclick="closeDetailModal()" class="w-9 h-9 rounded-full bg-[#F8FAF9] hover:bg-[#E6F4F1] border border-[#E5ECEB] text-[#1D4D4F] flex items-center justify-center touch-btn" aria-label="Kembali">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
      </button>
      <h2 class="text-sm font-bold text-[#1C2224] dark:text-[#E8EDED]">Detail Kajian</h2>
      <div class="flex items-center gap-1.5">
        <button id="modalBookmarkBtn" onclick="toggleModalBookmark()" class="w-9 h-9 rounded-full bg-[#F8FAF9] hover:bg-[#E6F4F1] border border-[#E5ECEB] text-[#607072] dark:text-[#9BA8A9] flex items-center justify-center touch-btn transition" aria-label="Tandai / Simpan">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
        </button>
        <button onclick="shareCurrentKajian()" class="w-9 h-9 rounded-full bg-[#F8FAF9] hover:bg-[#E6F4F1] border border-[#E5ECEB] text-[#1D4D4F] flex items-center justify-center touch-btn" aria-label="Bagikan">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
        </button>
        <button onclick="shareViaWhatsApp()" class="w-9 h-9 rounded-full bg-[#25D366] hover:bg-[#1DA851] text-white flex items-center justify-center touch-btn" aria-label="Bagikan via WhatsApp">
          <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
        </button>
      </div>
    </div>

    <!-- Hero Media Card (Flyer Preview / Mosque) -->
    <div id="modalFlyerWrapper" class="relative rounded-2xl overflow-hidden border border-[#E5ECEB] bg-slate-900 group">
      <img id="modalFlyerImg" src="" alt="Flyer Kajian" class="w-full h-48 sm:h-56 object-cover" loading="lazy">
      <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-transparent to-black/20"></div>

      <!-- Stempel DIBATALKAN -->
      <div id="modalCancelledStamp" class="hidden absolute inset-0 items-center justify-center pointer-events-none" style="z-index:20;">
        <span style="border:4px solid #dc2626;color:#dc2626;font-weight:900;font-size:32px;letter-spacing:4px;padding:8px 24px;border-radius:8px;transform:rotate(-12deg);background:rgba(255,255,255,0.78);text-transform:uppercase;">Dibatalkan</span>
      </div>
      
      <!-- Badges on Image -->
      <div class="absolute top-2.5 inset-x-2.5 flex items-center justify-between">
        <span class="px-2.5 py-0.5 rounded-full text-[9px] font-extrabold uppercase tracking-wider bg-[#E6F4F1] text-[#1D4D4F] shadow-xs">
          KAJIAN PILIHAN
        </span>
        <a id="modalFlyerFullLink" href="#" target="_blank" rel="noopener" class="bg-black/60 hover:bg-black text-white text-[10px] font-bold px-2 py-0.5 rounded-lg backdrop-blur-xs flex items-center gap-1">
          <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
          <span>Buka Penuh ↗</span>
        </a>
      </div>

      <div class="absolute bottom-2.5 inset-x-2.5 text-white">
        <p id="modalHeroSub" class="text-xs text-white/90 font-medium truncate"></p>
      </div>
    </div>

    <!-- Metadata Badges Row -->
    <div class="flex items-center gap-1.5 flex-wrap">
      <span id="modalCategory" class="px-3 py-1 rounded-full text-[10px] font-bold bg-[#E6F4F1] text-[#1D4D4F]">
        Akhlak & Hati
      </span>
      <span id="modalAudience" class="px-3 py-1 rounded-full text-[10px] font-medium bg-[#F8FAF9] text-[#607072] dark:text-[#9BA8A9] border border-[#E5ECEB]">
        Terbuka untuk umum
      </span>
      <span class="px-3 py-1 rounded-full text-[10px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-100">
        Gratis
      </span>
    </div>

    <!-- Main Title Heading -->
    <div>
      <h1 id="modalTitle" class="text-lg font-extrabold text-[#1C2224] dark:text-[#E8EDED] leading-snug">Judul Kajian</h1>
    </div>

    <!-- Detail Cards List (Figma Screen 2) -->
    <div class="space-y-2.5">
      <!-- Card 1: Tanggal & Waktu -->
      <div class="bg-[#F8FAF9] p-3 rounded-2xl border border-[#E5ECEB] flex items-start gap-3">
        <div class="w-9 h-9 rounded-full bg-[#E6F4F1] text-[#1D4D4F] flex items-center justify-center shrink-0 mt-0.5">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#607072] dark:text-[#9BA8A9]">TANGGAL & WAKTU</p>
          <p id="modalDateTimeStr" class="text-xs font-bold text-[#1C2224] dark:text-[#E8EDED] mt-0.5">Ahad • 09:00 WIB</p>
          <p class="text-[11px] text-[#607072] dark:text-[#9BA8A9] mt-0.5">Hadir 15 menit lebih awal untuk menyempurnakan shaf</p>
        </div>
      </div>

      <!-- Card 2: Tempat Kajian -->
      <div class="bg-[#F8FAF9] p-3 rounded-2xl border border-[#E5ECEB] flex items-start gap-3">
        <div class="w-9 h-9 rounded-full bg-[#E6F4F1] text-[#1D4D4F] flex items-center justify-center shrink-0 mt-0.5">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#607072] dark:text-[#9BA8A9]">TEMPAT KAJIAN</p>
          <p id="modalMasjid" class="text-xs font-bold text-[#1C2224] dark:text-[#E8EDED] mt-0.5">Masjid</p>
          <p id="modalAddress" class="text-[11px] text-[#607072] dark:text-[#9BA8A9] mt-0.5">Alamat lengkap...</p>
          <a id="modalRouteBtn" href="#" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#1D4D4F] mt-1.5 hover:underline">
            <span>Lihat petunjuk arah ↗</span>
          </a>
        </div>
      </div>

      <!-- Card 3: Pembicara / Ustadz -->
      <div class="bg-[#F8FAF9] p-3 rounded-2xl border border-[#E5ECEB] flex items-center gap-3">
        <div class="w-9 h-9 rounded-full bg-[#1D4D4F] text-white flex items-center justify-center font-bold text-xs shrink-0">
          <span id="modalSpeakerInitial">U</span>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-[10px] font-extrabold uppercase tracking-wider text-[#607072] dark:text-[#9BA8A9]">PEMBICARA / USTADZ</p>
          <p id="modalSpeaker" class="text-xs font-bold text-[#1C2224] dark:text-[#E8EDED] mt-0.5 truncate">Ustadz</p>
          <p class="text-[10px] text-[#607072] dark:text-[#9BA8A9]">Pengasuh Kajian Sunnah</p>
        </div>
        <button id="modalFavUstadzBtn" onclick="if(currentDetailEvent) toggleFavUstadz(currentDetailEvent.ustadz)" class="p-2 rounded-full text-[#607072] dark:text-[#9BA8A9] hover:text-amber-500 transition touch-btn shrink-0" aria-label="Ustadz favorit" title="Tandai ustadz favorit">
          <svg id="modalFavUstadzIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
          </svg>
        </button>
      </div>
    </div>

    <!-- Deskripsi & Pokok Bahasan -->
    <div class="bg-white p-3.5 rounded-2xl border border-[#E5ECEB] space-y-2">
      <h4 class="text-xs font-bold text-[#1C2224] dark:text-[#E8EDED]">Apa yang akan dibahas?</h4>
      <p id="modalDescription" class="text-xs text-[#607072] dark:text-[#9BA8A9] leading-relaxed">
        Kajian ilmiah sunnah ahlussunnah wal jamaah, terbuka untuk jamaah ikhwan dan akhwat yang ingin memperdalam ilmu syar'i.
      </p>
      <div class="space-y-1.5 pt-1 text-[11px] text-[#1C2224] dark:text-[#E8EDED]">
        <div class="flex items-center gap-2">
          <span class="w-4 h-4 rounded-full bg-[#E6F4F1] text-[#1D4D4F] flex items-center justify-center text-[10px] font-bold shrink-0">✓</span>
          <span>Pembahasan dalil shahih dari Al-Qur'an dan As-Sunnah</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-4 h-4 rounded-full bg-[#E6F4F1] text-[#1D4D4F] flex items-center justify-center text-[10px] font-bold shrink-0">✓</span>
          <span>Tanya jawab seputar persoalan ibadah dan muamalah</span>
        </div>
      </div>
    </div>

    <!-- Tombol Sumber Asli Meta (Facebook / Instagram / Threads) -->
    <a id="modalSourceBtn" href="#" target="_blank" rel="noopener noreferrer" class="hidden w-full touch-btn py-2.5 rounded-2xl text-white font-bold text-xs flex items-center justify-center gap-2 no-underline transition hover:opacity-90">
      <span id="modalSourceGlyph" class="font-extrabold text-sm"></span>
      <span id="modalSourceLabel">Buka Sumber Asli di Facebook ↗</span>
    </a>

    <!-- Sticky Bottom CTA Action (Kajian Tersimpan & Majelis Diikuti) -->
    <div class="pt-2 space-y-2">
      <div class="grid grid-cols-2 gap-2">
        <!-- Tombol 1: Simpan Kajian (Kajian Tersimpan) -->
        <button id="modalSaveBtn" onclick="toggleModalSaveAction()" class="w-full py-3 px-2 rounded-2xl border-2 border-[#1D4D4F] text-[#1D4D4F] bg-[#E6F4F1] hover:bg-[#D1EAE5] text-xs font-extrabold shadow-2xs touch-btn flex items-center justify-center gap-1.5 transition">
          <svg id="modalSaveIcon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
          </svg>
          <span id="modalSaveLabel" class="truncate">Simpan Kajian</span>
        </button>

        <!-- Tombol 2: Ikuti Majelis (Majelis Diikuti) -->
        <button id="modalFollowBtn" onclick="toggleModalFollowAction()" class="w-full py-3 px-2 rounded-2xl bg-[#1D4D4F] hover:bg-[#153A3B] text-white text-xs font-extrabold shadow-sm touch-btn flex items-center justify-center gap-1.5 transition">
          <svg id="modalFollowIcon" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
          </svg>
          <span id="modalFollowLabel" class="truncate">Ikuti Majelis</span>
        </button>

        <!-- Tombol 3: Tambah ke Kalender (full width, di tengah) -->
        <button onclick="if(currentDetailEvent) downloadICS(currentDetailEvent.id)" class="col-span-2 w-full py-3 px-2 rounded-2xl bg-[#E6F4F1] dark:bg-[#1E2E2F] hover:bg-[#D1EAE5] text-[#1D4D4F] dark:text-[#7FC4BC] text-xs font-extrabold shadow-sm touch-btn flex items-center justify-center gap-1.5 transition">
          <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
          </svg>
          <span class="truncate">Tambah ke Kalender</span>
        </button>
      </div>
      <p class="text-[10px] text-center text-[#607072] dark:text-[#9BA8A9]">
        Kajian tersimpan di agenda pribadi dan majelis tercatat diikuti di profil.
      </p>
    </div>
  </div>
</div>

<!-- Modal: Kalender Kajian -->
<div id="calendarModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-sm p-0 sm:p-4">
  <div class="bg-white dark:bg-[#162526] w-full max-w-md rounded-t-3xl sm:rounded-2xl p-5 space-y-4 max-h-[85vh] overflow-y-auto no-scrollbar">
    <div class="flex items-center justify-between border-b border-[#E5ECEB] dark:border-[#1E2E2F] pb-3">
      <h3 class="text-sm font-bold text-[#1C2224] dark:text-[#E8EDED]">Kalender Kajian</h3>
      <button onclick="closeCalendarModal()" class="text-[#607072] dark:text-[#9BA8A9] hover:text-[#1C2224] dark:text-[#E8EDED] p-1" aria-label="Tutup Kalender">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <!-- Navigasi bulan -->
    <div class="flex items-center justify-between">
      <button onclick="changeCalendarMonth(-1)" class="w-9 h-9 rounded-full bg-[#F8FAF9] dark:bg-[#1E2E2F] border border-[#E5ECEB] dark:border-[#1E2E2F] flex items-center justify-center text-[#1D4D4F] dark:text-[#7FC4BC] touch-btn" aria-label="Bulan sebelumnya">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
      </button>
      <h4 id="calendarMonthLabel" class="text-sm font-extrabold text-[#1C2224] dark:text-[#E8EDED]"></h4>
      <button onclick="changeCalendarMonth(1)" class="w-9 h-9 rounded-full bg-[#F8FAF9] dark:bg-[#1E2E2F] border border-[#E5ECEB] dark:border-[#1E2E2F] flex items-center justify-center text-[#1D4D4F] dark:text-[#7FC4BC] touch-btn" aria-label="Bulan berikutnya">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
      </button>
    </div>

    <!-- Grid kalender -->
    <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-bold text-[#607072] dark:text-[#9BA8A9] uppercase">
      <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
    </div>
    <div id="calendarGrid" class="grid grid-cols-7 gap-1"></div>

    <p class="text-[11px] text-[#607072] dark:text-[#9BA8A9] text-center">
      <span class="inline-block w-2 h-2 rounded-full bg-[#1D4D4F] mr-1"></span>Ada kajian
      <span class="inline-block w-2 h-2 rounded-full bg-red-500 ml-3 mr-1"></span>Hari ini
    </p>

    <!-- Daftar kajian tanggal terpilih -->
    <div id="calendarDateList" class="hidden space-y-2">
      <h4 id="calendarDateLabel" class="text-xs font-extrabold text-[#1C2224] dark:text-[#E8EDED]"></h4>
      <div id="calendarDateItems" class="space-y-2 max-h-48 overflow-y-auto no-scrollbar"></div>
    </div>
  </div>
</div>

<!-- Modal: Filter Kajian -->
<div id="filterModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-sm p-0 sm:p-4">
  <div class="bg-white dark:bg-[#162526] w-full max-w-md rounded-t-3xl sm:rounded-2xl p-5 space-y-4">
    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
      <h3 class="text-sm font-bold text-slate-900">Filter Jadwal Kajian</h3>
      <button onclick="closeFilterModal()" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup Filter">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <!-- Pilihan Hari -->
    <div class="space-y-1.5">
      <label class="text-xs font-bold text-slate-700">Hari Pelaksanaan</label>
      <select id="filterDaySelect" class="w-full bg-slate-50 border border-slate-200 rounded-xl py-2 px-3 text-xs focus:ring-2 focus:ring-emerald-700">
        <option value="Semua">Semua Hari</option>
        <option value="Ahad">Ahad</option>
        <option value="Senin">Senin</option>
        <option value="Selasa">Selasa</option>
        <option value="Rabu">Rabu</option>
        <option value="Kamis">Kamis</option>
        <option value="Jumat">Jumat</option>
        <option value="Sabtu">Sabtu</option>
      </select>
    </div>

    <!-- Pilihan Jamaah -->
    <div class="space-y-1.5">
      <label class="text-xs font-bold text-slate-700">Peserta Jamaah</label>
      <div class="grid grid-cols-3 gap-2 text-xs">
        <button type="button" onclick="setAudienceFilter('Semua')" class="audience-btn py-2 rounded-xl border border-emerald-700 bg-emerald-50 text-emerald-800 font-bold" data-audience="Semua">Semua</button>
        <button type="button" onclick="setAudienceFilter('Ikhwan')" class="audience-btn py-2 rounded-xl border border-slate-200 bg-white font-medium hover:border-emerald-700" data-audience="Ikhwan">Ikhwan</button>
        <button type="button" onclick="setAudienceFilter('Akhwat')" class="audience-btn py-2 rounded-xl border border-slate-200 bg-white font-medium hover:border-emerald-700" data-audience="Akhwat">Akhwat</button>
      </div>
    </div>

    <div class="pt-2 flex items-center space-x-2">
      <button onclick="resetAllFilters(); closeFilterModal();" class="w-1/2 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl">
        Reset
      </button>
      <button onclick="applyFilters(); closeFilterModal();" class="w-1/2 py-2.5 bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-bold rounded-xl shadow-sm">
        Terapkan
      </button>
    </div>
  </div>
</div>

<!-- Modal: Pilih Kota / Lokasi Geospasial -->
<div id="locationModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-sm p-0 sm:p-4">
  <div class="bg-white dark:bg-[#162526] w-full max-w-md rounded-t-3xl sm:rounded-2xl p-5 space-y-4 max-h-[85vh] overflow-y-auto no-scrollbar">
    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
      <h3 class="text-sm font-bold text-slate-900">Pilih Lokasi Wilayah</h3>
      <button onclick="closeLocationModal()" class="text-slate-400 hover:text-slate-600 p-1" aria-label="Tutup Lokasi">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <button onclick="useGpsLocation(); closeLocationModal();" class="w-full flex items-center justify-between p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-900 text-xs font-bold">
      <div class="flex items-center space-x-2">
        <svg class="w-4 h-4 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
        </svg>
        <span>Gunakan Titik GPS Akurat Perangkat</span>
      </div>
      <span>Deteksi</span>
    </button>

    <div class="space-y-1.5 text-xs">
      <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Jabodetabek & Jawa Barat</p>
      <div class="grid grid-cols-2 gap-2">
        <button onclick="setCityLocation('Jakarta Selatan', -6.2615, 106.8106)" class="p-2.5 text-left bg-white border border-slate-200 hover:border-emerald-700 rounded-xl font-medium text-slate-800">Jakarta Selatan</button>
        <button onclick="setCityLocation('Jakarta Pusat', -6.1805, 106.8284)" class="p-2.5 text-left bg-white border border-slate-200 hover:border-emerald-700 rounded-xl font-medium text-slate-800">Jakarta Pusat</button>
        <button onclick="setCityLocation('Bekasi', -6.2383, 106.9756)" class="p-2.5 text-left bg-white border border-slate-200 hover:border-emerald-700 rounded-xl font-medium text-slate-800">Bekasi</button>
        <button onclick="setCityLocation('Bogor', -6.5971, 106.8060)" class="p-2.5 text-left bg-white border border-slate-200 hover:border-emerald-700 rounded-xl font-medium text-slate-800">Bogor</button>
        <button onclick="setCityLocation('Karawang', -6.3040, 107.3075)" class="p-2.5 text-left bg-white border border-slate-200 hover:border-emerald-700 rounded-xl font-medium text-slate-800">Karawang</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal: Formulir Ajukan Jadwal Kajian Baru -->
<div id="submitModal" class="hidden fixed inset-0 z-50 flex items-end sm:items-center justify-center bg-black/60 backdrop-blur-sm p-0 sm:p-4">
  <div class="bg-white dark:bg-[#162526] w-full max-w-lg rounded-t-3xl sm:rounded-3xl p-6 space-y-4 max-h-[90vh] overflow-y-auto no-scrollbar border border-[#E5ECEB] shadow-xl">
    <div class="flex items-center justify-between border-b border-[#E5ECEB] pb-3">
      <div class="flex items-center gap-2.5">
        <div class="w-8 h-8 rounded-full bg-[#E6F4F1] text-[#1D4D4F] flex items-center justify-center">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
        </div>
        <div>
          <h3 class="text-sm font-bold text-[#1C2224] dark:text-[#E8EDED]">Ajukan Info Kajian Baru</h3>
          <p class="text-[11px] text-[#607072] dark:text-[#9BA8A9]">Bantu sebarkan majelis ilmu sunnah di sekitar Anda.</p>
        </div>
      </div>
      <button onclick="closeSubmitModal()" class="w-8 h-8 rounded-full bg-[#F8FAF9] text-[#607072] dark:text-[#9BA8A9] hover:text-[#1C2224] dark:text-[#E8EDED] flex items-center justify-center transition" aria-label="Tutup Pengajuan">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
      </button>
    </div>

    <form method="POST" action="{{ route('kajian.store') }}" class="space-y-3.5 text-xs">
      @csrf

      <!-- Anti-Bot Honeypot Trap (Invisible) -->
      <div style="display:none !important; opacity:0; position:absolute; left:-9999px;" aria-hidden="true">
        <input type="text" name="website_trap" tabindex="-1" autocomplete="off" value="">
      </div>
      <div>
        <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Judul / Tema Kajian *</label>
        <input type="text" name="title" required placeholder="Contoh: Kajian Kitab Riyadhus Shalihin" class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Nama Pemateri / Ustadz *</label>
          <input type="text" name="ustadz" required placeholder="Ustadz..." class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
        </div>
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Kategori *</label>
          <select name="category" required class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
            <option value="Tazkiyatun Nufus">Tazkiyatun Nufus</option>
            <option value="Fiqih">Fiqih</option>
            <option value="Aqidah">Aqidah</option>
            <option value="Sirah">Sirah</option>
            <option value="Akhlak">Akhlak</option>
            <option value="Tematik">Tematik</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Nama Masjid *</label>
          <input type="text" name="masjid" required placeholder="Masjid..." class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
        </div>
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Peserta Jamaah *</label>
          <select name="audience" required class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
            <option value="Umum">Umum (Ikhwan & Akhwat)</option>
            <option value="Ikhwan">Khusus Ikhwan</option>
            <option value="Akhwat">Khusus Akhwat</option>
          </select>
        </div>
      </div>

      <div>
        <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Alamat Lengkap Masjid *</label>
        <textarea name="address" required rows="2" placeholder="Jl. Raya..." class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]"></textarea>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Hari Rutin *</label>
          <select name="day" required class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
            <option value="Ahad">Ahad</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
            <option value="Sabtu">Sabtu</option>
          </select>
        </div>
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Waktu / Jam *</label>
          <input type="text" name="time" required placeholder="09:00 WIB / Ba'da Maghrib" class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
        </div>
      </div>

      <div class="grid grid-cols-2 gap-2.5">
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Latitude</label>
          <input type="number" step="any" name="lat" id="submitLat" value="-6.2615" required class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
        </div>
        <div>
          <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Longitude</label>
          <input type="number" step="any" name="lon" id="submitLon" value="106.8106" required class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]">
        </div>
      </div>

      <div>
        <label class="block font-bold text-[#1C2224] dark:text-[#E8EDED] mb-1">Deskripsi & Keterangan Tambahan</label>
        <textarea name="description" rows="2" placeholder="Catatan adab, parkir, streaming YouTube..." class="w-full bg-[#F8FAF9] border border-[#E5ECEB] rounded-2xl p-2.5 text-xs text-[#1C2224] dark:text-[#E8EDED] focus:outline-none focus:ring-2 focus:ring-[#1D4D4F]"></textarea>
      </div>

      <button type="submit" class="w-full py-3 bg-[#1D4D4F] hover:bg-[#143839] text-white text-xs font-bold rounded-full shadow-sm active:scale-98 transition touch-btn">
        Ajukan Jadwal Kajian
      </button>
    </form>
  </div>
</div>
@endsection

@section('scripts')
<script>
  window.__SK_HOME__ = {
    userBookmarks: @json($userBookmarks),
    isLoggedIn: {{ Auth::check() ? 'true' : 'false' }},
    loginUrl: @json(route('login')),
    followUrl: @json(route('majelis.follow')),
    dataUrl: @json(url('/api/home-kajians'))
  };
</script>
<script src="{{ asset('js/home.js') }}?v=20261220a"></script>
@endsection
