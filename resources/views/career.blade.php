@extends('layouts.app')

@section('title', 'career - Renjana Cashew')

@section('content')
<!-- Banner career -->
<section class="relative h-[600px] flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <!-- Background Image -->
    @if($banners && $banners->banner_file)
    <img src="{{ asset('storage/' . $banners->banner_file) }}" alt="Event Banner" class="absolute inset-0 w-full h-full object-cover bg-opacity-50">
    @else
    <img src="{{ asset('assets/img/about_us/banner.jpg') }}" alt="Event Banner" class="absolute inset-0 w-full h-full object-cover bg-opacity-50">
    @endif
    </div>

    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Careers At Renjana</h1>
        <h2 class="text-2xl md:text-3xl font-semibold mb-4 text-primary-gold ">
            Tumbuh Bersama. Berkarya Bersama
        </h2>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Jadi Bagian dari Renjana
        </p>
    </div>
</section>

<!-- Hero Message -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <!-- Content Section -->
            <div>
                <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                    Be Part Of Our Story
                </h3>
                <div class="w-24 h-1 bg-gradient-gold mb-8"></div>
                <div class="prose prose-lg text-secondary-gray-orange space-y-6">
                    <p class="text-lg leading-relaxed">
                        <strong class="text-secondary-dark-brown">PT. Renjana Adika Nusantara</strong> adalah perusahaan yang bergerak di bidang
                        makanan ringan premium dengan produk unggulan kacang mete. Kami percaya
                        bahwa setiap camilan tidak hanya sekadar makanan pendamping, melainkan juga
                        sebuah pengalaman rasa yang mampu menghadirkan momen istimewa bagi setiap
                        orang. Karena itu, sejak awal berdirinya, Renjana berkomitmen menghadirkan
                        produk berkualitas tinggi dengan cita rasa otentik, tekstur renyah, serta standar
                        kebersihan dan pengolahan yang terjaga.
                    </p>
                    <p class="text-lg leading-relaxed">
                        Menggunakan kacang mete pilihan terbaik yang berasal dari daerah unggulan di
                        Indonesia, setiap produk Renjana diracik dengan penuh perhatian untuk menjaga
                        keaslian rasa serta memberikan pengalaman menikmati kacang mete yang berbeda
                        dari yang lain. Kami terus berinovasi, tidak hanya dalam varian rasa, tetapi juga
                        dalam cara menghadirkan produk yang sesuai dengan selera konsumen modern
                        yang menginginkan kualitas, kepraktisan, dan keunikan dalam setiap gigitan.
                    </p>
                    <p class="text-lg leading-relaxed">
                        Dalam perjalanan ke depan, PT. Renjana Adika Nusantara memiliki visi untuk
                        berkembang menjadi pelopor snack premium nomor satu di Indonesia. Dimulai
                        dari Surabaya sebagai pusat pengembangan, kami bertekad memperluas
                        jangkauan ke berbagai kota besar di seluruh Indonesia dan nantinya ke pasar
                        internasional. Dengan semangat inovasi, kualitas tanpa kompromi, dan
                        keistimewaan produk, Renjana hadir untuk menjadi brand kebanggaan Indonesia
                        yang mampu bersaing di pasar global.
                    </p>
                </div>
            </div>

            <!-- Image Section -->
            <div class="relative">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('assets/img/benefit.jpeg') }}"
                        alt="Renjana Factory" class="w-full h-full object-cover">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Value Internal -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Nilai Perusahaan</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                The Benefits Of Working At Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Nilai-nilai yang menjadi fondasi budaya kerja dan karakter Renjana dalam mencapai visi dan misi perusahaan
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Berdedikasi -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L3 7l9 5 9-5-9-5zM3 17l9 5 9-5M3 12l9 5 9-5" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Berdedikasi</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Prinsip yang mencerminkan dedikasi penuh dalam menyelesaikan tugas
                </p>
            </div>

            <!-- Edukasi -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6L23 9l-11-6zM18.82 9L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Edukasi</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Renjana menjadi landasan bagi anggota untuk belajar dari kesalahan, berkembang, dan mencari solusi terbaik
                </p>
            </div>

            <!-- Relasi -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16 4c0-1.11.89-2 2-2s2 .89 2 2-.89 2-2 2-2-.89-2-2zM4 18v-4h3v4h2v-7.5c0-.83.67-1.5 1.5-1.5S12 9.67 12 10.5V15h2v3h3v-3h1l-2.54-7.63A1.5 1.5 0 0 0 14.09 7H9.91c-.68 0-1.3.43-1.53 1.06L6 16v2H4z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Relasi</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Renjana mengutamakan membangun hubungan kerja yang baik tanpa diskriminasi, dengan rasa kebersamaan
                </p>
            </div>

            <!-- Keterbukaan -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Keterbukaan</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Renjana mendukung kebebasan berpendapat dan mendukung ide-ide baru dari semua anggota
                </p>
            </div>

            <!-- Akses -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 11H7v9h2v-9zm4 0h-2v9h2v-9zm4 0h-2v9h2v-9zm2.5-9H18V1h-2v1H8V1H6v1H4.5C3.11 2 2 3.11 2 4.5v15C2 20.89 3.11 22 4.5 22h15c1.39 0 2.5-1.11 2.5-2.5v-15C22 3.11 20.89 2 19.5 2z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Akses</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Believing that every action today will create opportunities in the future
                </p>
            </div>

            <!-- Resolusi -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H9v-2h3v2zm0-4H9V7h3v6z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Resolusi</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Renjana guarantees problem solving through deliberation and family spirit
                </p>
            </div>

            <!-- Integritas -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M10,17L6,13L7.41,11.59L10,14.17L16.59,7.58L18,9L10,17Z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Integritas</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Belief in integrity is the basis for gaining trust and good reputation
                </p>
            </div>

            <!-- Advance -->
            <div class="bg-white rounded-3xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-2xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M4,2A2,2 0 0,0 2,4V20A2,2 0 0,0 4,22H20A2,2 0 0,0 22,20V4A2,2 0 0,0 20,2H4M4,4H20V20H4V4M6,6V18H8V9H10V18H12V6H6M14,6V18H16V12H18V18H20V6H14Z" />
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Advance</h4>
                <p class="text-secondary-gray-orange text-sm leading-relaxed">
                    Emphasizes the commitment to move forward and develop in achieving the best potential
                </p>
            </div>
        </div>

    </div>
</section>

<!-- Employee Benefits -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Program Intern</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Opportunities You’ll Get As Renjana Intern
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <!-- <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Program magang yang dirancang khusus untuk Gen Z dengan berbagai fasilitas dan benefit menarik
            </p> -->
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Networking -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-global-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Networking</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Networking dengan para Business owner dan profesional dari segala bidang industri.
                </p>
            </div>

            <!-- Monthly Fee -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-money-dollar-circle-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Monthly Fee</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Mendapatkan kompensasi sebagai bentuk apresiasi atas kontribusi yang diberikan selama program.
                </p>
            </div>

            <!-- Gen Z Partner -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-group-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Gen Z Partner</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Dikelilingi partner sesama Gen Z yang sefrekuensi. Buat proses kerja jadi lebih seru, terbuka, dan suportif.
                </p>
            </div>

            <!-- Boardgame Session -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-gamepad-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Boardgame Session</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Sesi boardgame sebagai media interaktif yang mendorong kolaborasi tim, strategi, bonding antar peserta.
                </p>
            </div>

            <!-- Kelas Pengembangan -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-teal-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-graduation-cap-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Kelas Pengembangan</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Tidak hanya "Ikut Kerja" tapi juga "Bertumbuh Bersama". Belajar langsung dari lingkungan profesional dan memahami bagaimana teori diterapkan dalam praktik.
                </p>
            </div>

            <!-- Mentoring Bisnis -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-user-star-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Mentoring Bisnis</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Mendapat kesempatan untuk mengikuti sesi mentoring bersama praktisi berpengalaman dari luar kantor. Memberikan wawasan industri yang lebih luas, perspektif baru, serta arahan pengembangan Karir secara nyata dan aplikatif.
                </p>
            </div>

            <!-- Sesi Konseling -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-indigo-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-mental-health-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Sesi Konseling</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Konseling langsung terkait dengan masalah pribadi ataupun keluhan selama magang bebas dengan HR.
                </p>
            </div>

            <!-- Makan Bersama -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-yellow-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-restaurant-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Makan Bersama</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Momen makan bersama untuk mempererat relasi, menciptakan lingkungan kerja yang hangat dan inklusif.
                </p>
            </div>

            <!-- Bonding -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-team-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Bonding</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Kegiatan bonding untuk memperkuat kerja sama tim, refreshing, dan menjaga semangat kerja.
                </p>
            </div>
        </div>

        <!-- Additional Benefits -->
        <!-- <div class="mt-16 bg-secondary-dark-brown rounded-2xl p-8 lg:p-12 text-white">
            <h4 class="text-2xl font-bold text-center mb-8">Program Magang Gen Z</h4>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="text-center">
                    <i class="ri-calendar-check-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">Fleksibel</h5>
                    <p class="text-sm text-gray-300">Jadwal kerja yang fleksibel menyesuaikan kebutuhan</p>
                </div>

                <div class="text-center">
                    <i class="ri-road-map-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">career Path</h5>
                    <p class="text-sm text-gray-300">Jalur Karir yang jelas dan terstruktur</p>
                </div>

                <div class="text-center">
                    <i class="ri-home-wifi-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">Hybrid Working</h5>
                    <p class="text-sm text-gray-300">Kombinasi work from home dan on site</p>
                </div>
            </div>
        </div> -->
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <!-- <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Program Intern</h2> -->
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Get A Glimpse Of Life At Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <!-- <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Program magang yang dirancang khusus untuk Gen Z dengan berbagai fasilitas dan benefit menarik
            </p> -->
        </div>

        <!-- Animated Logo Slider -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg py-8">
            <!-- Gradient overlay untuk smooth edge effect -->
            <div class="absolute left-0 top-0 bottom-0 w-16 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-16 bg-gradient-to-l from-white to-transparent z-10"></div>

            <!-- Animasi Foto Dokumentasi -->
            <div class="animate-scroll-left-glimpse">
                <div class="flex items-center space-x-8 min-w-max">
                    <!-- Set 1: Foto 1-15 -->
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/1.jpg') }}"
                            alt="Renjana Documentation 1"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/2.jpg') }}"
                            alt="Renjana Documentation 2"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/3.jpg') }}"
                            alt="Renjana Documentation 3"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/4.jpg') }}"
                            alt="Renjana Documentation 4"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/5.jpg') }}"
                            alt="Renjana Documentation 5"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/6.jpg') }}"
                            alt="Renjana Documentation 6"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/7.jpg') }}"
                            alt="Renjana Documentation 7"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/8.jpg') }}"
                            alt="Renjana Documentation 8"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/9.jpg') }}"
                            alt="Renjana Documentation 9"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/10.jpg') }}"
                            alt="Renjana Documentation 10"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/11.jpg') }}"
                            alt="Renjana Documentation 11"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/12.jpg') }}"
                            alt="Renjana Documentation 12"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/13.jpg') }}"
                            alt="Renjana Documentation 13"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/14.jpg') }}"
                            alt="Renjana Documentation 14"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/15.jpg') }}"
                            alt="Renjana Documentation 15"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>

                    <!-- Set 2: Duplikasi untuk infinite loop (Foto 1-15 lagi) -->
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/1.jpg') }}"
                            alt="Renjana Documentation 1"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/2.jpg') }}"
                            alt="Renjana Documentation 2"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/3.jpg') }}"
                            alt="Renjana Documentation 3"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/4.jpg') }}"
                            alt="Renjana Documentation 4"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/5.jpg') }}"
                            alt="Renjana Documentation 5"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/6.jpg') }}"
                            alt="Renjana Documentation 6"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/7.jpg') }}"
                            alt="Renjana Documentation 7"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/8.jpg') }}"
                            alt="Renjana Documentation 8"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/9.jpg') }}"
                            alt="Renjana Documentation 9"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/10.jpg') }}"
                            alt="Renjana Documentation 10"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/11.jpg') }}"
                            alt="Renjana Documentation 11"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/12.jpg') }}"
                            alt="Renjana Documentation 12"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/13.jpg') }}"
                            alt="Renjana Documentation 13"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/14.jpg') }}"
                            alt="Renjana Documentation 14"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/15.jpg') }}"
                            alt="Renjana Documentation 15"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/7.jpg') }}"
                            alt="Renjana Documentation 7"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/8.jpg') }}"
                            alt="Renjana Documentation 8"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/9.jpg') }}"
                            alt="Renjana Documentation 9"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/10.jpg') }}"
                            alt="Renjana Documentation 10"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/11.jpg') }}"
                            alt="Renjana Documentation 11"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/12.jpg') }}"
                            alt="Renjana Documentation 12"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/13.jpg') }}"
                            alt="Renjana Documentation 13"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/14.jpg') }}"
                            alt="Renjana Documentation 14"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                    <div class="flex items-center justify-center w-96 h-64 overflow-hidden rounded-2xl shadow-lg flex-shrink-0">
                        <img src="{{ asset('assets/img/karir/glimpse/15.jpg') }}"
                            alt="Renjana Documentation 15"
                            class="w-full h-full object-cover transition-all hover:scale-105">
                    </div>
                </div>
            </div>
        </div>
</section>

<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <!-- <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Partner Event</h2> -->
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Universitas yang Sudah Berkolaborasi
            </h3>
            <!-- <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Bergabunglah dengan jaringan partner terpercaya yang telah mengadakan event bersama Renjana Cashew
            </p> -->
        </div>

        <!-- Animated Logo Slider -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg py-8">
            <!-- Gradient overlay untuk smooth edge effect -->
            <div class="absolute left-0 top-0 bottom-0 w-16 bg-gradient-to-r from-white to-transparent z-10"></div>
            <div class="absolute right-0 top-0 bottom-0 w-16 bg-gradient-to-l from-white to-transparent z-10"></div>

            <!-- Animasi Logo Berjalan -->
            <div class="flex items-center justify-start animate-scroll-left">
                <!-- Logo Set 1 -->
                <div class="flex items-center space-x-12 min-w-max">
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/istts.webp') }}"
                            alt="ISTTS"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/its.webp') }}"
                            alt="ITS"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/petra.webp') }}"
                            alt="PETRA"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/tel-u-surabaya.webp') }}"
                            alt="TELKOM UNIVERSITY SURABAYA"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/unair.png') }}"
                            alt="UNAIR"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/unbraw.webp') }}"
                            alt="UNBRAW"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/unesa.webp') }}"
                            alt="UNESA"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/uwk.png') }}"
                            alt="UWK"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/uwm.webp') }}"
                            alt="UWM"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>

                    <!-- Duplicate set untuk infinite loop -->
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/istts.webp') }}"
                            alt="ISTTS"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/its.webp') }}"
                            alt="ITS"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/petra.webp') }}"
                            alt="PETRA"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/tel-u-surabaya.webp') }}"
                            alt="TELKOM UNIVERSITY SURABAYA"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/unair.png') }}"
                            alt="UNAIR"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/unbraw.webp') }}"
                            alt="UNBRAW"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/unesa.webp') }}"
                            alt="UNESA"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/uwk.png') }}"
                            alt="UWK"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                    <div class="flex items-center justify-center w-32 h-20">
                        <img src="{{ asset('assets/img/karir/univ/uwm.webp') }}"
                            alt="UWM"
                            class="max-h-16 max-w-full object-contain grayscale hover:grayscale-0 transition-all">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Job Openings -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Lowongan Kerja</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Posisi Terbuka
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Temukan posisi yang sesuai dengan keahlian dan passion Anda di Renjana Cashew
            </p>
        </div>

        <!-- Filter Kategori Jabatan -->
        <div class="mb-12">
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('career') }}" class="filter-btn {{ !request('type') ? 'active bg-gradient-gold text-white' : 'bg-white border-2 border-primary-gold text-primary-gold' }} px-6 py-3 rounded-full font-semibold hover:opacity-90 transition-all">
                    Semua Posisi
                </a>
                <a href="{{ route('career', ['type' => 'full-time']) }}" class="filter-btn {{ request('type') == 'full-time' ? 'active bg-gradient-gold text-white' : 'bg-white border-2 border-primary-gold text-primary-gold' }} px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Full-time
                </a>
                <a href="{{ route('career', ['type' => 'part-time']) }}" class="filter-btn {{ request('type') == 'part-time' ? 'active bg-gradient-gold text-white' : 'bg-white border-2 border-primary-gold text-primary-gold' }} px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Part-time
                </a>
                <a href="{{ route('career', ['type' => 'internship']) }}" class="filter-btn {{ request('type') == 'internship' ? 'active bg-gradient-gold text-white' : 'bg-white border-2 border-primary-gold text-primary-gold' }} px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Internship
                </a>
                <a href="{{ route('career', ['type' => 'freelance']) }}" class="filter-btn {{ request('type') == 'freelance' ? 'active bg-gradient-gold text-white' : 'bg-white border-2 border-primary-gold text-primary-gold' }} px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Freelance
                </a>
            </div>
        </div>

        <!-- Job Listings -->
        <div id="jobsContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            @forelse($careers as $career)
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="{{ str_replace('-', '', $career->type) }}">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">{{ $career->job_title }}</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gradient-gold text-white px-3 py-1 rounded-full text-sm">{{ ucfirst($career->type) }}</span>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ $career->division }}</span>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">{{ $career->city }}</span>
                        </div>
                    </div>
                    @if($career->range_salary)
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">{{ $career->range_salary }}</div>
                        <div class="text-sm text-secondary-gray-orange">/bulan</div>
                    </div>
                    @endif
                </div>

                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Deskripsi:</h5>
                        <div class="text-secondary-gray-orange text-sm">
                            {!! Str::limit(nl2br(e($career->description)), 150) !!}
                        </div>
                    </div>

                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Kualifikasi:</h5>
                        <div class="text-secondary-gray-orange text-sm">
                            {!! Str::limit(nl2br(e($career->qualification)), 150) !!}
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <a href="{{ route('career.detail', $career->id) }}" class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity text-center">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-2 text-center py-12">
                <div class="text-6xl text-gray-300 mb-4">
                    <i class="ri-file-search-line"></i>
                </div>
                <h3 class="text-2xl font-bold text-secondary-dark-brown mb-2">Tidak Ada Lowongan Tersedia</h3>
                <p class="text-secondary-gray-orange">Saat ini tidak ada lowongan kerja yang tersedia. Silakan cek kembali nanti.</p>
            </div>
            @endforelse
        </div>

        <div class="text-center mt-12">
            <p class="text-secondary-gray-orange mb-6">
                Tidak menemukan posisi yang sesuai? Kirimkan CV dan surat lamaran untuk posisi lainnya.
            </p>
            <a href="mailto:Renjanacashew@gmail.com" class="inline-block bg-gradient-gold text-white px-8 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                Kirim Lamaran Umum
            </a>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-20 bg-secondary-dark-brown text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Mulai Karir Impian Anda Bersama Renjana
        </h2>
        <p class="text-xl text-gray-300 mb-8">
            Bergabunglah dengan tim yang passionate dan berkembang bersama perusahaan yang terus tumbuh
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="mailto:Renjanacashew@gmail.com" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                <i class="ri-mail-line mr-2"></i>
                Email HR Team
            </a>
            <a href="https://wa.me/6281234567890?text=Halo, saya ingin mengetahui informasi lowongan kerja di Renjana Cashew" target="_blank" class="inline-block border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-secondary-dark-brown transition-colors">
                <i class="ri-whatsapp-line mr-2"></i>
                WhatsApp HR
            </a>
        </div>
    </div>
</section>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .job-card {
        transition: all 0.3s ease-in-out;
        animation: fadeIn 0.5s ease-in-out;
    }

    .filter-btn {
        transition: all 0.3s ease-in-out;
    }
</style>

<style>
    /* Animasi Galeri Foto Dokumentasi */
    @keyframes scroll-left-glimpse {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .animate-scroll-left-glimpse {
        animation: scroll-left-glimpse 60s linear infinite;
        width: max-content;
        display: flex;
    }

    /* Pause animasi saat hover untuk UX yang lebih baik */
    .animate-scroll-left-glimpse:hover {
        animation-play-state: paused;
    }

    /* Smooth scroll untuk anchor link */
    html {
        scroll-behavior: smooth;
    }

    /* Responsive adjustments untuk animasi */
    @media (max-width: 1024px) {
        .animate-scroll-left-glimpse {
            animation-duration: 50s;
        }
    }

    @media (max-width: 768px) {
        .animate-scroll-left-glimpse {
            animation-duration: 40s;
        }
    }
</style>

<style>
    /* Animasi Logo Universitas */
    @keyframes scroll-left-university {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }

    .animate-scroll-left {
        animation: scroll-left-university 25s linear infinite;
    }

    /* Pause animasi saat hover untuk UX yang lebih baik */
    .animate-scroll-left:hover {
        animation-play-state: paused;
    }

    /* Smooth scroll untuk anchor link */
    html {
        scroll-behavior: smooth;
    }

    /* Responsive adjustments untuk animasi */
    @media (max-width: 1024px) {
        .animate-scroll-left {
            animation-duration: 20s;
        }
    }

    @media (max-width: 768px) {
        .animate-scroll-left {
            animation-duration: 18s;
        }
    }
</style>

<script>
    // Modal Functions untuk Event Brochure
    function openEventBrochureModal() {
        const modal = document.getElementById('eventBrochureModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeEventBrochureModal() {
        const modal = document.getElementById('eventBrochureModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = 'auto';
    }

    function downloadEventBrochure() {
        const link = document.createElement('a');
        link.href = '{{ asset("assets/pdf/renjana-event-brochure.pdf") }}';
        link.download = 'renjana-event-brochure.pdf';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    // Close modal ketika click outside
    document.getElementById('eventBrochureModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEventBrochureModal();
        }
    });

    // Close modal dengan ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeEventBrochureModal();
        }
    });

    // Smooth scroll untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
</script>
@endsection