@extends('layouts.app')

@section('title', 'Event & Promo - Renjana Cashew')

@section('content')
<!-- Banner Event -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-gold opacity-90"></div>
    <div class="absolute inset-0 bg-black opacity-20"></div>
    
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80');">
    </div>
    
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Event & Promo</h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Jangan lewatkan event menarik dan promo spesial dari Renjana Cashew
        </p>
    </div>
</section>

<!-- Promo Bulan Ini -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Promo Aktif</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Promo Bulan Ini
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Promo 1 -->
            <div class="bg-light rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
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
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">September Ceria</h4>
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
                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Sisa waktu:</span>
                            <span class="text-lg font-bold text-red-600">2 hari</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Promo 2 -->
            <div class="bg-light rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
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
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Member Spesial</h4>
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
                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Sisa waktu:</span>
                            <span class="text-lg font-bold text-green-600">17 hari</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Promo 3 -->
            <div class="bg-light rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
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
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Corporate Gift</h4>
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
                    <div class="border-t pt-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Sisa waktu:</span>
                            <span class="text-lg font-bold text-blue-600">94 hari</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Jadwal Event -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Jadwal Event</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Event Mendatang
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>
        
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
                        
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">Festival Kuliner Nusantara 2025</h4>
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
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button class="bg-gradient-gold text-white px-6 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                                Daftar Sekarang
                            </button>
                            <button class="border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-colors">
                                Detail Event
                            </button>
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
                        
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">Workshop "Mengenal Kacang Mede"</h4>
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
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button class="bg-gradient-gold text-white px-6 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                                Daftar Workshop
                            </button>
                            <button class="border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-colors">
                                Info Lengkap
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event 3 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="md:flex">
                    <div class="md:w-1/3">
                        <img src="https://images.unsplash.com/photo-1559329007-40df8c9345d8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Grand Opening" class="w-full h-48 md:h-full object-cover">
                    </div>
                    <div class="md:w-2/3 p-8">
                        <div class="flex items-center mb-4">
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm font-medium mr-3">
                                Grand Opening
                            </span>
                            <span class="text-sm text-secondary-gray-orange">
                                <i class="ri-map-pin-line mr-1"></i>
                                Malang
                            </span>
                        </div>
                        
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">Grand Opening Outlet Malang</h4>
                        <p class="text-secondary-gray-orange mb-6">
                            Perayaan pembukaan outlet pertama kami di Malang! Nikmati diskon 50% untuk 100 pembeli pertama 
                            dan berbagai hadiah menarik lainnya.
                        </p>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                            <div class="flex items-center text-secondary-gray-orange">
                                <i class="ri-calendar-line text-primary-gold mr-2"></i>
                                <span>20 November 2025</span>
                            </div>
                            <div class="flex items-center text-secondary-gray-orange">
                                <i class="ri-time-line text-primary-gold mr-2"></i>
                                <span>08:00 - 21:00 WIB</span>
                            </div>
                            <div class="flex items-center text-secondary-gray-orange">
                                <i class="ri-store-line text-primary-gold mr-2"></i>
                                <span>Malang Town Square</span>
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button class="bg-gradient-gold text-white px-6 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                                Set Reminder
                            </button>
                            <button class="border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-colors">
                                Lihat Lokasi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- List Event Yang Sudah Berlangsung -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Event Sebelumnya</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Event yang Telah Berlangsung
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Past Event 1 -->
            <div class="bg-light rounded-xl overflow-hidden shadow-lg">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1567696911980-2eed69a46042?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Jakarta Food Expo" class="w-full h-48 object-cover opacity-75">
                    <div class="absolute top-4 left-4 bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        SELESAI
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Jakarta Food Expo 2025</h4>
                    <p class="text-secondary-gray-orange mb-4">
                        Partisipasi sukses di Jakarta Food Expo dengan ribuan pengunjung mencicipi produk kami.
                    </p>
                    <div class="flex justify-between items-center text-sm text-secondary-gray-orange">
                        <span><i class="ri-calendar-line mr-1"></i>15-18 Agustus 2025</span>
                        <span><i class="ri-map-pin-line mr-1"></i>JIExpo Kemayoran</span>
                    </div>
                </div>
            </div>

            <!-- Past Event 2 -->
            <div class="bg-light rounded-xl overflow-hidden shadow-lg">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1530103862676-de8c9debad1d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Cooking Class" class="w-full h-48 object-cover opacity-75">
                    <div class="absolute top-4 left-4 bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        SELESAI
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Cashew Cooking Class</h4>
                    <p class="text-secondary-gray-orange mb-4">
                        Workshop masak menggunakan kacang mede sebagai bahan utama. Resep eksklusif dari chef profesional.
                    </p>
                    <div class="flex justify-between items-center text-sm text-secondary-gray-orange">
                        <span><i class="ri-calendar-line mr-1"></i>25 Juli 2025</span>
                        <span><i class="ri-map-pin-line mr-1"></i>Online</span>
                    </div>
                </div>
            </div>

            <!-- Past Event 3 -->
            <div class="bg-light rounded-xl overflow-hidden shadow-lg">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                         alt="Charity Event" class="w-full h-48 object-cover opacity-75">
                    <div class="absolute top-4 left-4 bg-gray-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        SELESAI
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Charity Event Ramadhan</h4>
                    <p class="text-secondary-gray-orange mb-4">
                        Berbagi kebahagiaan dengan menyalurkan 1000 paket takjil kacang mede untuk anak yatim piatu.
                    </p>
                    <div class="flex justify-between items-center text-sm text-secondary-gray-orange">
                        <span><i class="ri-calendar-line mr-1"></i>10 April 2025</span>
                        <span><i class="ri-map-pin-line mr-1"></i>Berbagai Lokasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Subscription -->
<section class="py-20 bg-secondary-dark-brown text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Jangan Lewatkan Event & Promo Terbaru!
        </h2>
        <p class="text-xl text-gray-300 mb-8">
            Daftarkan email Anda untuk mendapatkan notifikasi event dan promo eksklusif dari Renjana Cashew.
        </p>
        
        <form class="max-w-md mx-auto">
            <div class="flex flex-col sm:flex-row gap-4">
                <input type="email" placeholder="Masukkan email Anda" 
                    class="flex-1 px-6 py-4 rounded-full bg-white text-secondary-dark-brown focus:outline-none focus:ring-2 focus:ring-primary-gold">
                <button type="submit" class="bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                    Subscribe
                </button>
            </div>
        </form>
        
        <p class="text-sm text-gray-400 mt-4">
            * Kami menghargai privasi Anda dan tidak akan spam email Anda
        </p>
    </div>
</section>
@endsection