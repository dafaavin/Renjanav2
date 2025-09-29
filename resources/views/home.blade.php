@extends('layouts.app')

@section('title', 'Home - Renjana Cashew')

@section('content')
<!-- Hero Banner with Video -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <!-- Video Background -->
    <div class="absolute inset-0 w-full h-full">
        <video class="w-full h-full object-cover" autoplay muted loop playsinline>
            <source src="{{ asset('assets/img/Hero_Vid.mp4') }}" type="video/mp4">
            <!-- Fallback background image for browsers that don't support video -->
            <div class="w-full h-full bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1599599810694-57a2ca8276a8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2370&q=80');"></div>
        </video>
        <!-- Dark overlay for better text readability -->
        <div class="absolute inset-0 bg-black bg-opacity-40 z-10"></div>
    </div>
    
    <div class="relative z-20 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-bold mb-6">Renjana Cashew</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto">
            Kacang Mede Premium dengan Cita Rasa Menawan dan Berkualitas Tinggi
        </p>
        <div class="space-x-4">
            <a href="{{ route('product') }}" class="inline-block bg-white text-secondary-dark-brown px-8 py-4 rounded-full font-semibold hover:bg-light transition-colors">
                Jelajahi Produk
            </a>
            <a href="{{ route('about') }}" class="inline-block border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-secondary-dark-brown transition-colors">
                Tentang Kami
            </a>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce z-20">
        <i class="ri-arrow-down-line text-2xl"></i>
    </div>
</section>

<!-- Renjana Story (brand meaning & filosofi) -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Renjana Story</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Filosofi & Makna Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="prose prose-lg text-secondary-gray-orange">
                    <p class="text-xl leading-relaxed mb-6">
                        We use <strong class="text-primary-gold">"Renjana"</strong> as our brand name, Renjana(/ren·ja·na/n) = rasa hati yang kuat (rindu, cinta kasih, berahi , dan sebagainya) = a strong affection (refers to longing, love, or lust); passion.
                    </p>
                    <p class="text-lg leading-relaxed mb-6">
                        Renjana describes the passion of our local farmers to grow the cashew carefully to be loved and attract the international market's heart.
                    </p>
                    <div class="mt-8">
                        <a href="{{ route('about') }}" class="inline-flex items-center px-6 py-3 bg-gradient-gold text-white font-semibold rounded-full hover:opacity-90 transition-opacity">
                            Selengkapnya
                            <i class="ri-arrow-right-line ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="relative">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="https://images.unsplash.com/photo-1508747703725-719777637510?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                         alt="Renjana Story" class="w-full h-96 object-cover">
                </div>
                <div class="absolute -bottom-6 -left-6 w-24 h-24 bg-primary-gold rounded-full flex items-center justify-center">
                    <i class="ri-heart-3-fill text-3xl text-white"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us / Keunggulan -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Keunggulan</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Mengapa Memilih Renjana?
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8">
            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mb-6">
                    <i class="ri-map-pin-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Sourced from the finest</h4>
                <p class="text-secondary-gray-orange">
                    whole cashew nuts in Kendari, Sulawesi dengan kualitas terbaik dan seleksi ketat
                </p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mb-6">
                    <i class="ri-fire-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">We Bake, Not Fried</h4>
                <p class="text-secondary-gray-orange">
                    Proses pemanggangan untuk hasil yang lebih sehat dan renyah tanpa minyak berlebih
                </p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mb-6">
                    <i class="ri-palette-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Various Unique Flavors</h4>
                <p class="text-secondary-gray-orange">
                    Berbagai varian rasa unik dan inovatif yang tidak akan Anda temukan di tempat lain
                </p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mb-6">
                    <i class="ri-heart-3-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Made with Love</h4>
                <p class="text-secondary-gray-orange">
                    All homemade with love and care, diproduksi dengan penuh perhatian dan kasih sayang
                </p>
            </div>

            <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mb-6">
                    <i class="ri-time-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Long Shelf Life</h4>
                <p class="text-secondary-gray-orange">
                    Daya tahan yang lama dengan kemasan berkualitas untuk menjaga kesegaran produk
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 3 Produk Unggulan -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Produk Unggulan</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Produk Terbaik Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Produk 1 -->
            <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow group">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Original Cashew" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-primary-gold text-white px-3 py-1 rounded-full text-sm font-medium">
                        Terlaris
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Original</h4>
                    <p class="text-secondary-gray-orange mb-4">
                        Kacang mede original dengan cita rasa gurih alami, tanpa tambahan penyedap.
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-primary-gold">Rp 85.000</span>
                        <a href="{{ route('product') }}" class="bg-gradient-gold text-white px-4 py-2 rounded-full hover:opacity-90 transition-opacity">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Produk 2 -->
            <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow group">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1599599810694-57a2ca8276a8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Honey Cashew" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-secondary-gray-orange text-white px-3 py-1 rounded-full text-sm font-medium">
                        Premium
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Honey</h4>
                    <p class="text-secondary-gray-orange mb-4">
                        Perpaduan manis madu alami dengan gurihnya kacang mede premium pilihan.
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-primary-gold">Rp 95.000</span>
                        <a href="{{ route('product') }}" class="bg-gradient-gold text-white px-4 py-2 rounded-full hover:opacity-90 transition-opacity">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>

            <!-- Produk 3 -->
            <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow group">
                <div class="relative overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1580013759032-c96505e24cff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Spicy Cashew" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                        Spesial
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Spicy</h4>
                    <p class="text-secondary-gray-orange mb-4">
                        Sensasi pedas yang menggugah selera dengan bumbu rempah tradisional Indonesia.
                    </p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-primary-gold">Rp 90.000</span>
                        <a href="{{ route('product') }}" class="bg-gradient-gold text-white px-4 py-2 rounded-full hover:opacity-90 transition-opacity">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('product') }}" class="inline-flex items-center px-8 py-4 bg-gradient-gold text-white font-semibold rounded-full hover:opacity-90 transition-opacity">
                Lihat Semua Produk
                <i class="ri-arrow-right-line ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Promo & Event Bulan Ini -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Promo & Event</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Promo & Event Bulan Ini
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Promo Card -->
            <div class="bg-white rounded-xl p-8 shadow-lg">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                        <i class="ri-percent-line text-xl text-green-600"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-secondary-dark-brown">Promo September Ceria</h4>
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm font-medium">Aktif</span>
                    </div>
                </div>
                <p class="text-secondary-gray-orange mb-4">
                    Dapatkan diskon hingga 25% untuk pembelian paket hampers spesial Renjana.
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-secondary-gray-orange">Valid: 1-30 September 2025</span>
                    <a href="{{ route('event') }}" class="text-primary-gold font-semibold hover:text-primary-light-gold">
                        Selengkapnya →
                    </a>
                </div>
            </div>

            <!-- Event Card -->
            <div class="bg-white rounded-xl p-8 shadow-lg">
                <div class="flex items-center mb-6">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                        <i class="ri-calendar-event-line text-xl text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-secondary-dark-brown">Festival Kuliner Nusantara</h4>
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">Akan Datang</span>
                    </div>
                </div>
                <p class="text-secondary-gray-orange mb-4">
                    Kunjungi booth Renjana di Festival Kuliner Nusantara, Surabaya.
                </p>
                <div class="flex justify-between items-center">
                    <span class="text-sm text-secondary-gray-orange">15-17 Oktober 2025</span>
                    <a href="{{ route('event') }}" class="text-primary-gold font-semibold hover:text-primary-light-gold">
                        Selengkapnya →
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('event') }}" class="inline-flex items-center px-8 py-4 bg-gradient-gold text-white font-semibold rounded-full hover:opacity-90 transition-opacity">
                Lihat Selengkapnya
                <i class="ri-arrow-right-line ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Testimoni (pelanggan & kolaborasi) -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Testimoni</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Apa Kata Mereka?
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            
            <!-- Category Toggle -->
            <div class="flex justify-center mb-12">
                <div class="bg-light rounded-full p-2 inline-flex">
                    <button class="testimonial-tab active px-6 py-2 rounded-full font-semibold transition-all" data-tab="customer">
                        Testimoni Pelanggan
                    </button>
                    <button class="testimonial-tab px-6 py-2 rounded-full font-semibold transition-all" data-tab="collaboration">
                        Testimoni Kolaborasi
                    </button>
                </div>
            </div>
        </div>

        <!-- Customer Testimonials -->
        <div id="customer-testimonials" class="testimonial-content active">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimoni Pelanggan 1 -->
                <div class="bg-light rounded-xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg mr-4">
                            AS
                        </div>
                        <div>
                            <h4 class="font-bold text-secondary-dark-brown">Aulia Sari</h4>
                            <p class="text-secondary-gray-orange text-sm">Pelanggan Setia</p>
                        </div>
                    </div>
                    <p class="text-secondary-gray-orange italic mb-4">
                        "Kacang mede Renjana benar-benar premium! Rasanya gurih dan segar, tidak berminyak berlebihan. Keluarga saya sangat suka, terutama varian honey yang manis alami."
                    </p>
                    <div class="flex text-primary-gold">
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                    </div>
                </div>

                <!-- Testimoni Pelanggan 2 -->
                <div class="bg-light rounded-xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg mr-4">
                            RH
                        </div>
                        <div>
                            <h4 class="font-bold text-secondary-dark-brown">Rizki Hakim</h4>
                            <p class="text-secondary-gray-orange text-sm">Pelanggan Jakarta</p>
                        </div>
                    </div>
                    <p class="text-secondary-gray-orange italic mb-4">
                        "Pengiriman cepat dan packaging rapi. Produknya fresh dan renyah, cocok banget buat camilan sehat. Sudah repeat order berkali-kali!"
                    </p>
                    <div class="flex text-primary-gold">
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                    </div>
                </div>

                <!-- Testimoni Pelanggan 3 -->
                <div class="bg-light rounded-xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg mr-4">
                            ML
                        </div>
                        <div>
                            <h4 class="font-bold text-secondary-dark-brown">Maya Lestari</h4>
                            <p class="text-secondary-gray-orange text-sm">Ibu Rumah Tangga</p>
                        </div>
                    </div>
                    <p class="text-secondary-gray-orange italic mb-4">
                        "Anak-anak suka banget sama Renjana Spicy! Pedasnya pas dan tidak terlalu asin. Jadi camilan favorit keluarga untuk nonton bareng."
                    </p>
                    <div class="flex text-primary-gold">
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Collaboration Testimonials -->
        <div id="collaboration-testimonials" class="testimonial-content hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimoni Kolaborasi 1 -->
                <div class="bg-light rounded-xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg mr-4">
                            BC
                        </div>
                        <div>
                            <h4 class="font-bold text-secondary-dark-brown">Buana Coffee</h4>
                            <p class="text-secondary-gray-orange text-sm">Partner B2B</p>
                        </div>
                    </div>
                    <p class="text-secondary-gray-orange italic mb-4">
                        "Kerja sama dengan Renjana sangat profesional. Kualitas produk konsisten, pengiriman tepat waktu, dan harga yang kompetitif membuat cafe kami selalu stock produk Renjana."
                    </p>
                    <div class="flex text-primary-gold">
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                    </div>
                </div>

                <!-- Testimoni Kolaborasi 2 -->
                <div class="bg-light rounded-xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg mr-4">
                            DR
                        </div>
                        <div>
                            <h4 class="font-bold text-secondary-dark-brown">Dinda Ramadhani</h4>
                            <p class="text-secondary-gray-orange text-sm">Reseller</p>
                        </div>
                    </div>
                    <p class="text-secondary-gray-orange italic mb-4">
                        "Sebagai reseller, saya sangat terbantu dengan sistem yang mudah dan keuntungan yang menggiurkan. Customer saya juga puas dengan kualitas produk Renjana."
                    </p>
                    <div class="flex text-primary-gold">
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                    </div>
                </div>

                <!-- Testimoni Kolaborasi 3 -->
                <div class="bg-light rounded-xl p-8 shadow-lg">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 rounded-full bg-gradient-gold flex items-center justify-center text-white font-bold text-lg mr-4">
                            SM
                        </div>
                        <div>
                            <h4 class="font-bold text-secondary-dark-brown">Surabaya Mart</h4>
                            <p class="text-secondary-gray-orange text-sm">Distributor</p>
                        </div>
                    </div>
                    <p class="text-secondary-gray-orange italic mb-4">
                        "Partnership dengan Renjana memberikan value yang baik untuk toko kami. Produk cepat laku dan margin yang diberikan sangat kompetitif."
                    </p>
                    <div class="flex text-primary-gold">
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                        <i class="ri-star-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Kerjasama dengan Renjana -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Kerjasama</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Bangun Bisnis Bersama Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Kami membuka peluang kerja sama dengan berbagai pihak untuk memperluas jangkauan pasar dan menciptakan nilai tambah bagi semua pihak.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                    <i class="ri-store-3-line text-3xl text-primary-gold"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">Reseller</h4>
                <p class="text-secondary-gray-orange text-sm">Jual produk kami dengan sistem yang mudah dan untung menarik</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                    <i class="ri-team-line text-3xl text-primary-gold"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">Affiliate</h4>
                <p class="text-secondary-gray-orange text-sm">Program afiliasi dengan komisi menarik untuk setiap penjualan</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                    <i class="ri-building-line text-3xl text-primary-gold"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">B2B Partnership</h4>
                <p class="text-secondary-gray-orange text-sm">Kerja sama bisnis ke bisnis dengan harga khusus grosir</p>
            </div>

            <div class="text-center group">
                <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow">
                    <i class="ri-truck-line text-3xl text-primary-gold"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">Distributor</h4>
                <p class="text-secondary-gray-orange text-sm">Jadilah distributor resmi di wilayah Anda</p>
            </div>
        </div>

        <div class="text-center mt-12">
            <a href="{{ route('collaboration') }}" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>
</section>

<!-- Sertifikasi -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Sertifikasi</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Sertifikasi & Penghargaan
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Produk kami telah tersertifikasi dan memenuhi standar kualitas nasional dan internasional.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow p-2">
                    <img src="{{ asset('assets/img/HKI.png') }}" alt="HKI Logo" class="w-full h-full object-contain">
                </div>
                <h4 class="font-bold text-secondary-dark-brown mb-2">HKI</h4>
                <p class="text-secondary-gray-orange text-sm">Memenuhi standar kualitas nasional</p>
            </div>

            <div class="text-center group">
                <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow p-2">
                    <img src="{{ asset('assets/img/Halal indonesia logo.jpg') }}" alt="Halal MUI Logo" class="w-full h-full object-contain">
                </div>
                <h4 class="font-bold text-secondary-dark-brown mb-2">Halal MUI</h4>
                <p class="text-secondary-gray-orange text-sm">Tersertifikasi halal dari MUI</p>
            </div>

            <div class="text-center group">
                <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow p-2">
                    <img src="{{ asset('assets/img/IRT.png') }}" alt="P-IRT Logo" class="w-full h-full object-contain">
                </div>
                <h4 class="font-bold text-secondary-dark-brown mb-2">P-IRT</h4>
                <p class="text-secondary-gray-orange text-sm">Sistem manajemen keamanan pangan</p>
            </div>

            <div class="text-center group">
                <div class="w-24 h-24 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover:shadow-xl transition-shadow p-2">
                    <img src="{{ asset('assets/img/BPOM.png') }}" alt="BPOM Logo" class="w-full h-full object-contain">
                </div>
                <h4 class="font-bold text-secondary-dark-brown mb-2">BPOM RI</h4>
                <p class="text-secondary-gray-orange text-sm">Terdaftar di Badan POM RI</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section id="faq" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">FAQ</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Frequently Asked Questions
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Temukan jawaban atas pertanyaan yang sering diajukan tentang produk dan layanan Renjana Cashew
            </p>
        </div>
        
        <!-- FAQ Categories -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- Product & Quality -->
            <div class="bg-light rounded-2xl p-8 text-center hover:shadow-xl transition-shadow cursor-pointer" 
                 onclick="scrollToSection('product-quality-faq')">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-product-hunt-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Produk & Kualitas</h4>
                <p class="text-secondary-gray-orange mb-4 text-sm">
                    Pertanyaan seputar produk, kualitas, sertifikasi, dan spesifikasi kacang mede
                </p>
                <div class="text-primary-gold font-semibold">8 Pertanyaan</div>
            </div>

            <!-- Order & Shipping -->
            <div class="bg-light rounded-2xl p-8 text-center hover:shadow-xl transition-shadow cursor-pointer" 
                 onclick="scrollToSection('order-shipping-faq')">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-truck-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Pemesanan & Pengiriman</h4>
                <p class="text-secondary-gray-orange mb-4 text-sm">
                    Cara pemesanan, metode pembayaran, ongkos kirim, dan tracking pengiriman
                </p>
                <div class="text-primary-gold font-semibold">12 Pertanyaan</div>
            </div>

            <!-- Partnership & Business -->
            <div class="bg-light rounded-2xl p-8 text-center hover:shadow-xl transition-shadow cursor-pointer" 
                 onclick="scrollToSection('partnership-business-faq')">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-handshake-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Kemitraan & Bisnis</h4>
                <p class="text-secondary-gray-orange mb-4 text-sm">
                    Program reseller, partnership, affiliate, dan kerjasama bisnis lainnya
                </p>
                <div class="text-primary-gold font-semibold">6 Pertanyaan</div>
            </div>
        </div>
        
        <!-- Product & Quality FAQ -->
        <div id="product-quality-faq" class="mb-16">
            <div class="text-center mb-12">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-product-hunt-line text-2xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-secondary-dark-brown mb-4">Produk & Kualitas</h2>
                <div class="w-16 h-1 bg-gradient-gold mx-auto"></div>
            </div>
            
            <div class="space-y-4 max-w-4xl mx-auto">
                <!-- FAQ Item 1 -->
                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Apa yang membedakan kacang mede Renjana dengan produk lain di pasaran?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Kacang mede Renjana dipilih dari bahan baku premium dengan standar kualitas internasional. Kami menggunakan proses roasting yang tepat untuk menghasilkan tekstur renyah dan rasa gurih alami. Produk kami telah tersertifikasi HACCP, ISO 22000, dan mendapat sertifikat halal MUI. Selain itu, kami tidak menggunakan MSG, pengawet buatan, atau bahan kimia berbahaya.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Berapa lama masa simpan produk kacang mede Renjana?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Masa simpan kacang mede Renjana adalah 12 bulan dari tanggal produksi jika disimpan dalam kondisi yang tepat (tempat sejuk, kering, dan tertutup rapat). Setelah kemasan dibuka, disarankan untuk menghabiskan dalam waktu 1-2 bulan untuk menjaga kualitas rasa dan tekstur optimal. Simpan dalam wadah kedap udara setelah dibuka.
                        </p>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Apakah semua produk Renjana sudah bersertifikat halal?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Ya, semua produk kacang mede Renjana telah memiliki sertifikat halal dari MUI (Majelis Ulama Indonesia). Kami juga memiliki sertifikasi internasional lainnya seperti HACCP, ISO 22000 untuk keamanan pangan, dan GMP (Good Manufacturing Practice) untuk memastikan proses produksi yang higienis dan berkualitas.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order & Shipping FAQ -->
        <div id="order-shipping-faq" class="mb-16">
            <div class="text-center mb-12">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-truck-line text-2xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-secondary-dark-brown mb-4">Pemesanan & Pengiriman</h2>
                <div class="w-16 h-1 bg-gradient-gold mx-auto"></div>
            </div>
            
            <div class="space-y-4 max-w-4xl mx-auto">
                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Bagaimana cara memesan produk Renjana Cashew?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Anda bisa memesan melalui: 1) Website resmi renjanacashew.com, 2) Marketplace (Shopee, Tokopedia, Blibli), 3) WhatsApp Business di +62 812-3456-789, 4) Datang langsung ke outlet Pakuwon Mall. Untuk pemesanan grosir/dalam jumlah besar, hubungi tim sales kami untuk mendapatkan harga khusus.
                        </p>
                    </div>
                </div>

                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Berapa ongkos kirim ke seluruh Indonesia?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Ongkos kirim bervariasi berdasarkan lokasi dan berat paket. Untuk pembelian minimal Rp 150.000, kami berikan free ongkir ke seluruh Java. Estimasi biaya: Jabodetabek (Rp 15.000), Jawa (Rp 20.000), Sumatra/Kalimantan (Rp 30.000), Sulawesi/Papua (Rp 40.000). Gunakan kurir terpercaya: JNE, J&T, SiCepat, atau Anteraja.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Partnership FAQ -->
        <div id="partnership-business-faq" class="mb-16">
            <div class="text-center mb-12">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-handshake-line text-2xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold text-secondary-dark-brown mb-4">Kemitraan & Bisnis</h2>
                <div class="w-16 h-1 bg-gradient-gold mx-auto"></div>
            </div>
            
            <div class="space-y-4 max-w-4xl mx-auto">
                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Bagaimana cara bergabung menjadi reseller Renjana?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Daftar melalui email sales@renjanacashew.com atau WhatsApp +62 823-4567-890. Syarat: memiliki toko fisik/online, komitmen minimum order, dan mengikuti training produk. Benefit: margin 15-35%, support marketing, training gratis, dan sistem dropship. Ada 3 level: Silver (15%), Gold (25%), dan Platinum (35%) dengan syarat berbeda.
                        </p>
                    </div>
                </div>

                <div class="bg-light rounded-xl border border-gray-200 overflow-hidden">
                    <button class="w-full px-6 py-4 text-left hover:bg-gray-50 focus:outline-none focus:bg-gray-50"
                            onclick="toggleFaq(this)">
                        <div class="flex justify-between items-center">
                            <h4 class="text-lg font-semibold text-secondary-dark-brown pr-4">
                                Apakah ada program affiliate marketing?
                            </h4>
                            <i class="ri-arrow-down-s-line text-2xl text-primary-gold transform transition-transform"></i>
                        </div>
                    </button>
                    <div class="px-6 pb-4 hidden">
                        <p class="text-secondary-gray-orange">
                            Ya, kami memiliki program affiliate dengan komisi 10% dari setiap penjualan. Cocok untuk content creator, blogger, dan influencer. Benefit: link tracking khusus, dashboard analytics, payment bulanan, dan bonus tier untuk top performer. Minimum payout Rp 100.000 dengan cookie duration 30 hari.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Event Section -->
<section id="event" class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Event & Promo</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Event & Promo Terbaru
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Jangan lewatkan event menarik dan promo spesial dari Renjana Cashew
            </p>
        </div>
        
        <!-- Event Mendatang -->
        <div class="mb-16">
            <h4 class="text-2xl font-bold text-secondary-dark-brown mb-8 text-center">Event Mendatang</h4>
            
            <div class="space-y-8">
                <!-- Event 1 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="md:flex">
                        <div class="md:w-1/3">
                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Festival Kuliner Nusantara" class="w-full h-48 md:h-full object-cover">
                        </div>
                        <div class="md:w-2/3 p-8">
                            <div class="flex items-center mb-4">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium mr-3">
                                    Upcoming Event
                                </span>
                                <span class="text-sm text-secondary-gray-orange">
                                    <i class="ri-map-pin-line mr-1"></i>
                                    Surabaya
                                </span>
                            </div>
                            
                            <h5 class="text-2xl font-bold text-secondary-dark-brown mb-3">Festival Kuliner Nusantara 2025</h5>
                            <p class="text-secondary-gray-orange mb-6">
                                Bergabunglah dengan kami di festival kuliner terbesar Jawa Timur! Dapatkan kesempatan mencicipi 
                                semua varian produk Renjana dengan harga spesial dan doorprize menarik.
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                <div class="flex items-center text-secondary-gray-orange">
                                    <i class="ri-calendar-line text-primary-gold mr-2"></i>
                                    <span>15-17 Oktober 2025</span>
                                </div>
                                <div class="flex items-center text-secondary-gray-orange">
                                    <i class="ri-time-line text-primary-gold mr-2"></i>
                                    <span>10:00 - 22:00 WIB</span>
                                </div>
                                <div class="flex items-center text-secondary-gray-orange">
                                    <i class="ri-map-pin-line text-primary-gold mr-2"></i>
                                    <span>Grand City Mall Surabaya</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Event 2 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="md:flex">
                        <div class="md:w-1/3">
                            <img src="https://images.unsplash.com/photo-1505236858219-8359eb29e329?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                                 alt="Workshop Cashew" class="w-full h-48 md:h-full object-cover">
                        </div>
                        <div class="md:w-2/3 p-8">
                            <div class="flex items-center mb-4">
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium mr-3">
                                    Workshop
                                </span>
                                <span class="text-sm text-secondary-gray-orange">
                                    <i class="ri-map-pin-line mr-1"></i>
                                    Online & Offline
                                </span>
                            </div>
                            
                            <h5 class="text-2xl font-bold text-secondary-dark-brown mb-3">Workshop "Mengenal Kacang Mede"</h5>
                            <p class="text-secondary-gray-orange mb-6">
                                Pelajari seluk-beluk kacang mede, mulai dari proses penanaman, pengolahan, hingga manfaat kesehatannya. 
                                Gratis untuk 50 peserta pertama!
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                                <div class="flex items-center text-secondary-gray-orange">
                                    <i class="ri-calendar-line text-primary-gold mr-2"></i>
                                    <span>5 November 2025</span>
                                </div>
                                <div class="flex items-center text-secondary-gray-orange">
                                    <i class="ri-time-line text-primary-gold mr-2"></i>
                                    <span>14:00 - 17:00 WIB</span>
                                </div>
                                <div class="flex items-center text-secondary-gray-orange">
                                    <i class="ri-group-line text-primary-gold mr-2"></i>
                                    <span>50 peserta</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Promo Bulan Ini -->
        <div class="mb-16">
            <h4 class="text-2xl font-bold text-secondary-dark-brown mb-8 text-center">Promo Aktif Bulan Ini</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Promo 1 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1607472586893-edb57bdc0e39?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Promo September" class="w-full h-48 object-cover">
                        <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            AKTIF
                        </div>
                        <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            25% OFF
                        </div>
                    </div>
                    <div class="p-6">
                        <h5 class="text-xl font-bold text-secondary-dark-brown mb-3">September Ceria</h5>
                        <p class="text-secondary-gray-orange mb-4">
                            Dapatkan diskon hingga 25% untuk pembelian paket hampers spesial. Cocok untuk hadiah atau konsumsi pribadi.
                        </p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-secondary-gray-orange">
                                <i class="ri-calendar-line mr-1"></i>
                                1-30 September 2025
                            </span>
                            <span class="bg-primary-gold text-white px-3 py-1 rounded-full text-sm font-medium">
                                Min. Rp 200K
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Promo 2 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Promo Member" class="w-full h-48 object-cover">
                        <div class="absolute top-4 left-4 bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            MEMBER
                        </div>
                        <div class="absolute top-4 right-4 bg-primary-gold text-white px-3 py-1 rounded-full text-sm font-bold">
                            Buy 2 Get 1
                        </div>
                    </div>
                    <div class="p-6">
                        <h5 class="text-xl font-bold text-secondary-dark-brown mb-3">Member Spesial</h5>
                        <p class="text-secondary-gray-orange mb-4">
                            Khusus member VIP, beli 2 produk individual dapat 1 gratis. Berlaku untuk semua varian rasa.
                        </p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-secondary-gray-orange">
                                <i class="ri-calendar-line mr-1"></i>
                                15 Sept - 15 Okt 2025
                            </span>
                            <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                VIP Only
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Promo 3 -->
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Promo Corporate" class="w-full h-48 object-cover">
                        <div class="absolute top-4 left-4 bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            CORPORATE
                        </div>
                        <div class="absolute top-4 right-4 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                            30% OFF
                        </div>
                    </div>
                    <div class="p-6">
                        <h5 class="text-xl font-bold text-secondary-dark-brown mb-3">Corporate Gift</h5>
                        <p class="text-secondary-gray-orange mb-4">
                            Diskon 30% untuk pembelian corporate hampers dengan minimum order 50 pcs. Custom packaging tersedia.
                        </p>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-secondary-gray-orange">
                                <i class="ri-calendar-line mr-1"></i>
                                1 Sept - 31 Des 2025
                            </span>
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-medium">
                                Min. 50 pcs
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
            </div>
        </div>
    </div>
</section>

<!-- Collaboration Section -->
<section id="kolaborasi" class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Kolaborasi</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Kolaborasi Bersama Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Mari bersama membangun kemitraan yang saling menguntungkan dan berkelanjutan
            </p>
        </div>

        <!-- Types of Collaboration -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
            <!-- Partnership -->
            <div class="bg-light rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-handshake-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">Partnership</h4>
                    <p class="text-secondary-gray-orange mb-6">
                        Strategic business partnerships for mutual growth
                    </p>
                </div>
                
                <div class="mb-6">
                    <h5 class="font-bold text-secondary-dark-brown mb-3">Benefits:</h5>
                    <ul class="space-y-2 text-secondary-gray-orange text-sm">
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Joint marketing campaigns</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Product co-development</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Market expansion opportunities</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Shared resources and expertise</span>
                        </li>
                    </ul>
                </div>
                
                <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                    Learn More
                </button>
            </div>

            <!-- Reseller Program -->
            <div class="bg-light rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-store-3-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">Reseller Program</h4>
                    <p class="text-secondary-gray-orange mb-6">
                        Join our network of authorized resellers
                    </p>
                </div>
                
                <div class="mb-6">
                    <h5 class="font-bold text-secondary-dark-brown mb-3">Benefits:</h5>
                    <ul class="space-y-2 text-secondary-gray-orange text-sm">
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Competitive wholesale pricing</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Marketing support materials</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Product training sessions</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Exclusive territory rights</span>
                        </li>
                    </ul>
                </div>
                
                <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                    Learn More
                </button>
            </div>

            <!-- Affiliate Marketing -->
            <div class="bg-light rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow">
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-links-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">Affiliate Marketing</h4>
                    <p class="text-secondary-gray-orange mb-6">
                        Earn commissions by promoting our products
                    </p>
                </div>
                
                <div class="mb-6">
                    <h5 class="font-bold text-secondary-dark-brown mb-3">Benefits:</h5>
                    <ul class="space-y-2 text-secondary-gray-orange text-sm">
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Up to 15% commission</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Real-time tracking dashboard</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Marketing materials provided</span>
                        </li>
                        <li class="flex items-center">
                            <i class="ri-check-circle-fill text-primary-gold mr-2"></i>
                            <span>Monthly bonus incentives</span>
                        </li>
                    </ul>
                </div>
                
                <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                    Learn More
                </button>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-secondary-dark-brown text-white rounded-2xl p-8 lg:p-12 text-center">
            <h4 class="text-3xl md:text-4xl font-bold mb-6">
                Siap Memulai Kolaborasi Bersama Kami?
            </h4>
            <p class="text-xl text-gray-300 mb-8">
                Mari bergabung dengan jaringan mitra Renjana dan ciptakan peluang bisnis yang saling menguntungkan
            </p>
            
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="mailto:partnership@renjanacashew.com" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                    Hubungi Tim Kolaborasi
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" class="inline-block border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-secondary-dark-brown transition-colors">
                    <i class="ri-whatsapp-line mr-2"></i>
                    Chat WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>


<script>
function toggleFaq(button) {
    const content = button.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.style.transform = 'rotate(180deg)';
    } else {
        content.classList.add('hidden');
        icon.style.transform = 'rotate(0deg)';
    }
}

function scrollToSection(sectionId) {
    document.getElementById(sectionId).scrollIntoView({
        behavior: 'smooth'
    });
}
</script>
@endsection