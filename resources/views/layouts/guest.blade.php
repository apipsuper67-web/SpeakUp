<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SpeakUp adalah platform pelatihan public speaking berbasis Gemini AI dan pendampingan mentor profesional dengan timer interaktif, transkrip suara, dan feedback mentor.">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'SpeakUp - Tingkatkan Kemampuan Public Speaking' }}">
    <meta property="og:description" content="Latihan public speaking interaktif dengan timer, perekam suara, evaluasi otomatis Gemini AI, dan bimbingan mentor ahli.">
    <meta property="og:image" content="{{ asset('images/logo.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $title ?? 'SpeakUp - Tingkatkan Kemampuan Public Speaking' }}">
    <meta name="twitter:description" content="Platform latihan public speaking berbasis Gemini AI dan pendampingan mentor profesional.">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    <title>{{ $title ?? 'SpeakUp - Tingkatkan Kemampuan Public Speaking' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=optional" rel="stylesheet"></noscript>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('layouts.partials.clay-styles')
    @livewireStyles
</head>
<body class="bg-[#EEF1F9] text-[#2D3142] antialiased min-h-screen selection:bg-[#7E74F1] selection:text-white relative overflow-x-hidden">
    <!-- Soft Pastel Clay Ambient Blobs -->
    <div class="fixed -top-20 left-1/4 w-[26rem] h-[26rem] bg-[#DDD6FE]/45 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed top-1/3 -right-16 w-[28rem] h-[28rem] bg-[#D9ECFF]/50 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="fixed -bottom-20 left-10 w-[24rem] h-[24rem] bg-[#FFE0DC]/40 rounded-full blur-3xl pointer-events-none -z-10"></div>

    {{ $slot }}

    @livewireScripts
</body>
</html>
