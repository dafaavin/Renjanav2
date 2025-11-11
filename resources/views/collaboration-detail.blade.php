@extends('layouts.app')
@section('title', $collaboration->title . ' - Renjana Cashew')
@section('content')

<!-- Banner Detail Kolaborasi -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <!-- Background Image -->
    @if($banners && $banners->banner_file)
    <img src="{{ asset('storage/' . $banners->banner_file) }}" alt="Collaboration Banner" class="absolute inset-0 w-full h-full object-cover">
    @else
    <img src="{{ asset('assets/img/about_us/banner.jpg') }}" alt="Collaboration Banner" class="absolute inset-0 w-full h-full object-cover">
    @endif

    <div class="relative z-10 text-center text-white px-4">
        <nav class="mb-6">
            <ol class="flex justify-center items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                <li><i class="ri-arrow-right-s-line text-gray-400"></i></li>
                <li><a href="{{ route('collaboration') }}" class="text-gray-300 hover:text-white">Kolaborasi</a></li>
                <li><i class="ri-arrow-right-s-line text-gray-400"></i></li>
                <li><span class="text-primary-gold">{{ $collaboration->title }}</span></li>
            </ol>
        </nav>
        <h1 class="text-4xl md:text-6xl font-bold mb-4">{{ $collaboration->title }}</h1>
        <p class="text-xl md:text-2xl max-w-3xl mx-auto">
            Detail Program Kolaborasi
        </p>
    </div>
</section>

<!-- Detail Kolaborasi -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Back Button -->
        <div class="mb-8">
            <a href="{{ route('collaboration') }}" class="inline-flex items-center text-primary-gold hover:text-secondary-dark-brown transition-colors">
                <i class="ri-arrow-left-line mr-2"></i>
                Kembali ke Halaman Kolaborasi
            </a>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            @if($collaboration->image)
            <!-- Hero Image -->
            <div class="w-full flex justify-center py-8">
                <img src="{{ asset('storage/' . $collaboration->image) }}"
                    alt="{{ $collaboration->title }}"
                    class="max-w-full h-auto rounded-lg">
            </div>
            @endif

            <!-- Content -->
            <div class="p-8 lg:p-12">

                <!-- Title & Description -->
                <div class="mb-8">
                    <h2 class="text-3xl md:text-4xl font-bold text-secondary-dark-brown mb-6">
                        {{ $collaboration->title }}
                    </h2>
                    <div class="w-24 h-1 bg-gradient-gold mb-6"></div>
                    <div class="text-lg text-secondary-gray-orange leading-relaxed">
                        {!! nl2br(e($collaboration->description)) !!}
                    </div>
                </div>

                <!-- Benefits -->
                @if($collaboration->benefits)
                <div class="mb-8">
                    <h3 class="text-2xl font-bold text-secondary-dark-brown mb-6">
                        Manfaat & Keuntungan
                    </h3>
                    <div class="bg-light rounded-2xl p-6">
                        <ul class="space-y-4">
                            @foreach(array_filter(explode("\n", $collaboration->benefits)) as $benefit)
                            @if(!empty(trim($benefit)))
                            <li class="flex items-start">
                                <div class="w-6 h-6 bg-gradient-gold rounded-full flex items-center justify-center mr-4 flex-shrink-0 mt-0.5">
                                    <i class="ri-check-line text-white text-sm"></i>
                                </div>
                                <span class="text-secondary-gray-orange">{{ trim($benefit) }}</span>
                            </li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
                @endif

                <!-- CTA Section -->
                <div class="bg-secondary-dark-brown text-white rounded-2xl p-8 text-center">
                    <h4 class="text-2xl md:text-3xl font-bold mb-4">
                        Tertarik dengan Program Ini?
                    </h4>
                    <p class="text-gray-300 mb-6">
                        Hubungi tim kami untuk informasi lebih lanjut dan mulai kolaborasi yang menguntungkan
                    </p>

                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="{{ route('contact') }}" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                            <i class="ri-mail-line mr-2"></i>
                            Hubungi Tim Kami
                        </a>
                        <a href="https://wa.me/6281234567890?text=Halo, saya tertarik dengan program {{ urlencode($collaboration->title) }}" target="_blank" class="inline-block border-2 border-white text-white px-8 py-4 rounded-full font-semibold 
                            hover:bg-gradient-to-r hover:from-[#d4af37] hover:to-[#f6e27a] 
                            hover:text-white hover:border-transparent 
                            transition-all duration-300 ease-in-out">
                            <i class="ri-whatsapp-line mr-2"></i>
                            Chat WhatsApp
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Related Collaborations -->
@php
$relatedCollaborations = App\Models\Collaboration::where('id', '!=', $collaboration->id)
->latest()
->limit(3)
->get();
@endphp

@if($relatedCollaborations->count() > 0)
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h3 class="text-3xl md:text-4xl font-bold text-secondary-dark-brown mb-4">
                Program Kolaborasi Lainnya
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-{{ min(3, $relatedCollaborations->count()) }} gap-8">
            @foreach($relatedCollaborations as $related)
            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow">

                @if($related->image)
                <div class="mb-4 flex justify-center">
                    <img src="{{ asset('storage/' . $related->image) }}"
                        alt="{{ $related->title }}"
                        class="max-w-full h-auto rounded-lg">
                </div>
                @endif

                <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">
                    {{ $related->title }}
                </h4>

                <p class="text-secondary-gray-orange mb-4">
                    {{ Str::limit($related->description, 120) }}
                </p>

                <div class="flex gap-3">
                    <a href="{{ route('collaboration.detail', $related->id) }}" class="flex-1 bg-gradient-gold text-white py-2 rounded-full font-semibold hover:opacity-90 transition-opacity text-center text-sm">
                        Lihat Detail
                    </a>
                    <a href="{{ route('contact') }}" class="flex-1 border-2 border-primary-gold text-primary-gold py-2 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-colors text-center text-sm">
                        Hubungi Kami
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('collaboration') }}" class="inline-block border-2 border-primary-gold text-primary-gold px-8 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-colors">
                Lihat Semua Program Kolaborasi
            </a>
        </div>
    </div>
</section>
@endif

@endsection