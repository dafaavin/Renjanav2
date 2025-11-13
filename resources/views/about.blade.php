@extends('layouts.app')

@section('title', 'Tentang Kami - Renjana Cashew')

@section('content')
<!-- Hero Banner -->
<section class="relative h-[600px] flex items-center justify-center bg-gradient-to-r from-renjana-brown to-renjana-gray-orange">

    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <!-- Background Image -->
    @if($banners && $banners->banner_file)
    <img src="{{ asset('storage/' . $banners->banner_file) }}" alt="About Us Banner" class="absolute inset-0 w-full h-full object-cover object-center md:object-[50%_30%]">
    @else
    <img src="{{ asset('assets/img/about_us/banner.jpg') }}" alt="About Us Banner" class="absolute inset-0 w-full h-full object-cover object-center md:object-[50%_30%]">
    @endif
    </div>
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">Tentang Renjana</h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Mengenal lebih dekat dengan filosofi, visi misi, dan nilai-nilai yang kami junjung tinggi
        </p>
    </div>
    {{-- <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
        <i class="ri-arrow-down-line text-2xl"></i>
    </div> --}}
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
</section>

<!-- Our Story -->
<!-- Profil Perusahaan & Produk -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Our Story</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Cerita Perusahaan Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="prose prose-lg text-secondary-gray-orange space-y-6">
                    <p class="text-lg leading-relaxed mb-6">
                        <strong class="text-secondary-dark-brown">PT. Renjana Adika Nusantara</strong> adalah perusahaan yang bergerak di bidang
                        makanan ringan premium dengan produk unggulan kacang mete. Kami percaya
                        bahwa setiap camilan tidak hanya sekadar makanan pendamping, melainkan juga
                        sebuah pengalaman rasa yang mampu menghadirkan momen istimewa bagi setiap
                        orang. Karena itu, sejak awal berdirinya, Renjana berkomitmen menghadirkan
                        produk berkualitas tinggi dengan cita rasa otentik, tekstur renyah, serta standar
                        kebersihan dan pengolahan yang terjaga.
                    </p>
                    <p class="text-lg leading-relaxed mb-6">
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

            <div class="relative">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('assets/img/about_us/logo.png') }}"
                        alt="Renjana Factory" class="w-full h-96 object-cover">
                </div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-light rounded-2xl flex items-center justify-center shadow-lg">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-primary-gold">2021</div>
                        <div class="text-sm text-secondary-gray-orange">Didirikan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Renjana Story -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Renjana Story</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Passion Behind Our Brand
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
        </div>

        <!-- Image Gallery Grid -->
        <div class="space-y-6 mb-12">
            <!-- Baris 1 - 2 Gambar Landscape -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-1.jpg') }}"
                        alt="Renjana Gallery 1"
                        class="w-full h-80 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-2.jpg') }}"
                        alt="Renjana Gallery 2"
                        class="w-full h-80 object-cover">
                </div>
            </div>

            <!-- Baris 2 - 3 Gambar Portrait -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-3.jpg') }}"
                        alt="Renjana Gallery 3"
                        class="w-full h-96 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-4jpg.jpg') }}"
                        alt="Renjana Gallery 4"
                        class="w-full h-96 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-5jpg.jpg') }}"
                        alt="Renjana Gallery 5"
                        class="w-full h-96 object-cover">
                </div>
            </div>

            <!-- Baris 3 - 2 Gambar Landscape -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-6jpg.jpg') }}"
                        alt="Renjana Gallery 6"
                        class="w-full h-80 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-7jpg.jpg') }}"
                        alt="Renjana Gallery 7"
                        class="w-full h-80 object-cover">
                </div>
            </div>

            <!-- Baris 4 - 3 Gambar Portrait -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-8jpg.jpg') }}"
                        alt="Renjana Gallery 8"
                        class="w-full h-96 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-9jpg.jpg') }}"
                        alt="Renjana Gallery 9"
                        class="w-full h-96 object-cover">
                </div>
                <div class="overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('assets/img/about_us/pb/pb-10.jpg') }}"
                        alt="Renjana Gallery 10"
                        class="w-full h-96 object-cover">
                </div>
            </div>
        </div>

        <!-- Text Content -->
        <div class="max-w-4xl mx-auto">
            <div class="prose prose-lg text-secondary-gray-orange">
                <p class="text-lg leading-relaxed mb-6">
                    Our product is roasted cashew nuts coated with premium flour and flavored with various unique flavors. We use whole cashew nuts as the main ingredient of our product.
                </p>
                <p class="text-lg leading-relaxed mb-6">
                    Our Flavored Roasted Coated Cashew Nuts are presented differently and uniquely compared to our competitors, bigger size of nuts from Indonesia, crunchy texture, and specially crafted flavors.
                </p>
                <p class="text-lg leading-relaxed mb-6">
                    The cashew nuts are accumulated fairly and carefully by Indonesian farmers. We use <strong class="text-primary-gold">"Renjana"</strong> as our brand name, Renjana(/ren·ja·na/n) = rasa hati yang kuat (rindu, cinta kasih, berahi, dan sebagainya) = a strong affection (refers to longing, love, or lust); passion.
                </p>
                <p class="text-lg leading-relaxed">
                    Renjana describes the passion of our local farmers to grow the cashew carefully to be loved and attract the international market's heart.
                </p>
            </div>
        </div>

    </div>
</section>

<!-- About Founder -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">About Founder</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Pendiri Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
        </div>

        <div class="max-w-4xl mx-auto">
            <div class="bg-light rounded-2xl p-8 md:p-12 shadow-lg">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
                    <div class="md:col-span-1">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl mx-auto max-w-xs">
                            <img src="{{ asset('assets/img/Founder.jpg') }}"
                                alt="Founder" class="w-full h-80 object-cover">
                        </div>
                        <div class="text-center mt-6">
                            <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Timothy Jason L., S.M., M.M.</h4>
                            <p class="text-primary-gold font-semibold">Founder & CEO</p>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="prose prose-lg text-secondary-gray-orange">
                            <p class="text-lg leading-relaxed mb-6">
                                <strong class="text-secondary-dark-brown">Timothy Jason L. merupakan CEO muda dari PT. Renjana Adika Nusantara,</strong> perusahaan yang bergerak di bidang Fast Moving Consumer Goods (FMCG) dengan fokus pada produk olahan kacang mete. Selain memimpin perusahaan, Timothy juga aktif sebagai lecturer, speaker, dan content creator.
                                Dikenal sebagai sosok yang gemar berbagi wawasan seputar bisnis, pengembangan diri, dan networking, serta sering menjadi pembicara di berbagai forum kewirausahaan.
                                Aktif di berbagai komunitas profesional seperti JCI (Junior Chamber International), APKRINDO, dan TDA (Tangan Di Atas), Timothy terus membangun relasi dan menginspirasi generasi muda untuk berani berwirausaha dan berkembang di dunia bisnis modern.
                                <!-- Renjana was founded by a graduate student from <strong class="text-primary-gold">Ciputra University</strong> master's degree in management, IBM-IC. Renjana initially emerged as part of fulfilling a business assignment during his undergraduate studies in 2019-2021. -->
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Vision & Mission</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Visi & Misi Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Vision -->
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mr-6">
                        <i class="ri-eye-line text-2xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown">Visi</h4>
                </div>
                <p class="text-lg text-secondary-gray-orange leading-relaxed">
                    We aspire to become Indonesia’s No. 1 premium snack brand, beginning in
                    Surabaya, by crafting high-quality flavors and creating a delightful experience in
                    every bite.
                </p>
            </div>

            <!-- Mission -->
            <div class="bg-white rounded-2xl p-8 shadow-lg">
                <div class="flex items-center mb-6">
                    <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mr-6">
                        <i class="ri-flag-line text-2xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown">Misi</h4>
                </div>
                <ul class="space-y-4 text-secondary-gray-orange">
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <span>Renjana is a premium snack and souvenir from Surabaya that is always remembered by the public.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <span>Spreading the presence of the Renjana brand throughout Surabaya as the main choice of premium snacks.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <span>Becomes the "number 1 premium snack in Surabaya" through event marketing, digitalization, and strategic partnerships.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <span>Renjana is committed to improving stakeholder welfare through collaborative programs that strengthen relationships.</span>
                    </li>
                </ul>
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
                Value Internal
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

<!-- Gallery -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Gallery</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Galeri Renjana
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Lihat momen-momen berharga dan proses pembuatan produk berkualitas Renjana Cashew
            </p>
        </div>

        <!-- Carousel Container -->
        <div class="relative">
            <!-- Slide 1 -->
            <div class="gallery-slide active">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Top Row - 2 Images -->
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Gallery Image 1 -->
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/20240908_145736.jpg') }}"
                                alt="Renjana Gallery 1"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>

                        <!-- Gallery Image 2 -->
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/DSC00594.jpg') }}"
                                alt="Renjana Gallery 2"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>

                    <!-- Right Column - Large Image -->
                    <div class="overflow-hidden rounded-2xl shadow-lg">
                        <div class="overflow-hidden rounded-2xl shadow-lg h-full">
                            <img src="{{ asset('assets/img/about_us/DSC00604.jpg') }}"
                                alt="Renjana Gallery 3"
                                class="w-full h-64 md:h-80 lg:h-full object-cover">
                        </div>
                    </div>

                    <!-- Bottom Row - 2 Images -->
                    <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Gallery Image 4 -->
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/DSC00607.jpg') }}"
                                alt="Renjana Gallery 4"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>

                        <!-- Gallery Image 5 -->
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/DSC00804.jpg') }}"
                                alt="Renjana Gallery 5"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="gallery-slide">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Top Row - 2 Images -->
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 2 1.jpg') }}"
                                alt="Renjana Gallery Slide 2-1"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 2 2 .jpg') }}"
                                alt="Renjana Gallery Slide 2-2"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>

                    <!-- Right Column - Large Image -->
                    <div class="overflow-hidden rounded-2xl shadow-lg">
                        <div class="overflow-hidden rounded-2xl shadow-lg h-full">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 2 3.jpg') }}"
                                alt="Renjana Gallery Slide 2-3"
                                class="w-full h-64 md:h-80 lg:h-full object-cover">
                        </div>
                    </div>

                    <!-- Bottom Row - 1 Image (centered) -->
                    <div class="lg:col-span-3 flex justify-center">
                        <div class="overflow-hidden rounded-2xl shadow-lg w-full md:w-1/2">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 2 4.jpg') }}"
                                alt="Renjana Gallery Slide 2-4"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="gallery-slide">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Top Row - 2 Images -->
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 3 1.jpg') }}"
                                alt="Renjana Gallery Slide 3-1"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 3 2.jpg') }}"
                                alt="Renjana Gallery Slide 3-2"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>

                    <!-- Right Column - Large Image -->
                    <div class="overflow-hidden rounded-2xl shadow-lg">
                        <div class="overflow-hidden rounded-2xl shadow-lg h-full">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 3 3.jpg') }}"
                                alt="Renjana Gallery Slide 3-3"
                                class="w-full h-64 md:h-80 lg:h-full object-cover">
                        </div>
                    </div>

                    <!-- Bottom Row - 2 Images -->
                    <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 3 4.jpg') }}"
                                alt="Renjana Gallery Slide 3-4"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 3 5.jpg') }}"
                                alt="Renjana Gallery Slide 3-5"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 4 -->
            <div class="gallery-slide">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Top Row - 2 Landscape Images -->
                    <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 4 1.jpg') }}"
                                alt="Renjana Gallery Slide 4-1"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 4 2.jpg') }}"
                                alt="Renjana Gallery Slide 4-2"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>

                    <!-- Bottom Row - 3 Portrait Images -->
                    <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 4 3.jpg') }}"
                                alt="Renjana Gallery Slide 4-3"
                                class="w-full h-64 md:h-96 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 4 4.jpg') }}"
                                alt="Renjana Gallery Slide 4-4"
                                class="w-full h-64 md:h-96 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 4 5.jpg') }}"
                                alt="Renjana Gallery Slide 4-5"
                                class="w-full h-64 md:h-96 object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 5 -->
            <div class="gallery-slide">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Top Row - 2 Images -->
                    <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 5 1.jpg') }}"
                                alt="Renjana Gallery Slide 5-1"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 5 2.jpg') }}"
                                alt="Renjana Gallery Slide 5-2"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>

                    <!-- Right Column - Large Image -->
                    <div class="overflow-hidden rounded-2xl shadow-lg">
                        <div class="overflow-hidden rounded-2xl shadow-lg h-full">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 5 3.jpg') }}"
                                alt="Renjana Gallery Slide 5-3"
                                class="w-full h-64 md:h-80 lg:h-full object-cover">
                        </div>
                    </div>

                    <!-- Bottom Row - 2 Images -->
                    <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 5 4.jpg') }}"
                                alt="Renjana Gallery Slide 5-4"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                        <div class="overflow-hidden rounded-2xl shadow-lg">
                            <img src="{{ asset('assets/img/about_us/pb/new/slide 5 5.jpg') }}"
                                alt="Renjana Gallery Slide 5-5"
                                class="w-full h-64 md:h-80 object-cover">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <button onclick="changeGallerySlide(-1)" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-secondary-dark-brown rounded-full p-4 shadow-lg transition-all z-10">
                <i class="ri-arrow-left-s-line text-2xl"></i>
            </button>
            <button onclick="changeGallerySlide(1)" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white text-secondary-dark-brown rounded-full p-4 shadow-lg transition-all z-10">
                <i class="ri-arrow-right-s-line text-2xl"></i>
            </button>

            <!-- Slide Indicators -->
            <div class="flex justify-center gap-3 mt-8">
                <button onclick="goToGallerySlide(0)" class="gallery-indicator active w-3 h-3 rounded-full bg-primary-gold transition-all"></button>
                <button onclick="goToGallerySlide(1)" class="gallery-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all"></button>
                <button onclick="goToGallerySlide(2)" class="gallery-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all"></button>
                <button onclick="goToGallerySlide(3)" class="gallery-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all"></button>
                <button onclick="goToGallerySlide(4)" class="gallery-indicator w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-all"></button>
            </div>
        </div>
    </div>
</section>

<!-- Gallery Carousel Script -->
<script>
    let currentGallerySlide = 0;
    const gallerySlides = document.querySelectorAll('.gallery-slide');
    const galleryIndicators = document.querySelectorAll('.gallery-indicator');

    function showGallerySlide(n) {
        if (n >= gallerySlides.length) currentGallerySlide = 0;
        if (n < 0) currentGallerySlide = gallerySlides.length - 1;

        gallerySlides.forEach((slide, index) => {
            if (index === currentGallerySlide) {
                slide.classList.add('active');
                slide.style.display = 'block';
            } else {
                slide.classList.remove('active');
                slide.style.display = 'none';
            }
        });

        galleryIndicators.forEach((indicator, index) => {
            if (index === currentGallerySlide) {
                indicator.classList.add('active');
                indicator.classList.remove('bg-gray-300', 'hover:bg-gray-400');
                indicator.classList.add('bg-primary-gold');
            } else {
                indicator.classList.remove('active', 'bg-primary-gold');
                indicator.classList.add('bg-gray-300', 'hover:bg-gray-400');
            }
        });
    }

    function changeGallerySlide(direction) {
        currentGallerySlide += direction;
        showGallerySlide(currentGallerySlide);
    }

    function goToGallerySlide(n) {
        currentGallerySlide = n;
        showGallerySlide(currentGallerySlide);
    }

    // Initialize
    showGallerySlide(currentGallerySlide);
</script>

<style>
    .gallery-slide {
        display: none;
        animation: fadeIn 0.5s ease-in-out;
    }

    .gallery-slide.active {
        display: block;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateX(20px);
        }

        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<!-- Our Values -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Our Values</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Value External
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <!-- Values Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12">
            <!-- Value Item -->
            <div class="text-center px-4">
                <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h5 class="text-lg font-bold text-secondary-dark-brown mb-3">Best Services</h5>
                <p class="text-secondary-gray-orange leading-relaxed">
                    Provide a satisfying service experience and always oriented to customer needs with high standards.
                </p>
            </div>

            <div class="text-center px-4">
                <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h5 class="text-lg font-bold text-secondary-dark-brown mb-3">Responsive</h5>
                <p class="text-secondary-gray-orange leading-relaxed">
                    Quickly respond to every customer problem and need with a deft attitude and the right solution.
                </p>
            </div>

            <div class="text-center px-4">
                <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h5 class="text-lg font-bold text-secondary-dark-brown mb-3">Integrity and Trust</h5>
                <p class="text-secondary-gray-orange leading-relaxed">
                    Maintaining integrity by always conducting business in an honest, open, and trustworthy manner.
                </p>
            </div>

            <div class="text-center px-4">
                <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h5 class="text-lg font-bold text-secondary-dark-brown mb-3">Empathy</h5>
                <p class="text-secondary-gray-orange leading-relaxed">
                    Prioritizing empathy and collaboration to build strong customer relationships.
                </p>
            </div>

            <div class="text-center px-4 sm:col-span-2 lg:col-span-1 mx-auto">
                <div class="w-12 h-12 mx-auto mb-4 rounded-full flex items-center justify-center"
                    style="background: linear-gradient(135deg, #BF902D 0%, #D4AF37 100%);">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h5 class="text-lg font-bold text-secondary-dark-brown mb-3">Impact</h5>
                <p class="text-secondary-gray-orange leading-relaxed">
                    Creating solutions that benefit both parties and ensure sustainable cooperation for the long term.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- Our Strength -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Our Strength</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Kekuatan Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Quality -->
            <div class="bg-white rounded-xl p-8 shadow-lg text-center hover:shadow-xl transition-shadow">
                <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-shield-check-line text-3xl text-white"></i>
                </div>
                <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">Quality</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Renjana maintains high product quality by partnering with a professional manufacturing company equipped with certified, high-tech machinery.
                </p>
            </div>

            <!-- Customer Engagement -->
            <div class="bg-white rounded-xl p-8 shadow-lg text-center hover:shadow-xl transition-shadow">
                <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-heart-3-line text-3xl text-white"></i>
                </div>
                <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">Customer Engagement</h4>
                <p class="text-secondary-gray-orange mb-6">
                    We strive to build close relationships with customers through transparency, allowing them to understand our brand better.
                </p>
            </div>

            <!-- Competitive Price -->
            <div class="bg-white rounded-xl p-8 shadow-lg text-center hover:shadow-xl transition-shadow">
                <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-price-tag-3-line text-3xl text-white"></i>
                </div>
                <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">Competitive Price</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Using a competitive pricing strategy, Renjana targets the middle-upper market with affordable, semi-premium cashews, making the premium taste accessible to everyone.
                </p>
            </div>
        </div>
    </div>
</section>
@endsection