@extends('layouts.app')

@section('title', 'Tentang Kami - Renjana Cashew')

@section('content')
<!-- Hero Banner -->
<section class="relative h-96 flex items-center justify-center bg-gradient-to-r from-renjana-brown to-renjana-gray-orange">
    <div class="absolute inset-0 bg-black bg-opacity-70"></div>
    <!-- Background Image -->
    @if($banners && $banners->banner_file)
    <img src="{{ asset('storage/' . $banners->banner_file) }}" alt="About Us Banner" class="absolute inset-0 w-full h-full object-cover bg-opacity-50">
    @else
    <img src="{{ asset('assets/img/about_us/banner.jpg') }}" alt="About Us Banner" class="absolute inset-0 w-full h-full object-cover bg-opacity-50">
    @endif
    </div>
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">Tentang Renjana</h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Mengenal lebih dekat dengan filosofi, visi misi, dan nilai-nilai yang kami junjung tinggi
        </p>
    </div>
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 text-white animate-bounce">
        <i class="ri-arrow-down-line text-2xl"></i>
    </div>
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
                        <strong class="text-secondary-dark-brown">PT Manohara Adika Distrindo</strong> adalah perusahaan distribusi yang sejak 2020 mengusung misi "Your Trusted Distribution Partner" untuk memberikan kepuasan kepada stakeholder dan mitra bisnis serta menerapkan tata kelola perusahaan yang baik.
                    </p>
                    <p class="text-lg leading-relaxed mb-6">
                        Saat ini, perusahaan ini memiliki banyak cabang di Pulau Jawa dan Bali, serta menaungi beberapa perusahaan, salah satunya Renjana.
                    </p>
                    <p class="text-lg leading-relaxed">
                        <strong class="text-primary-gold">Renjana</strong>, didirikan pada 2021 di bawah PT Manohara Adika Distrindo, memproduksi kacang mete oven premium dengan berbagai varian rasa unik. Produk utamanya adalah kacang mete utuh berkualitas dari Kendari, berukuran besar, renyah, dan dilapisi tepung premium dengan bumbu khusus.
                    </p>
                </div>
            </div>

            <div class="relative">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('assets/img/about_us/renjana_story.jpg') }}"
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="relative rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ asset('assets/img/about_us/20240908_145736.jpg') }}"
                        alt="Cashew Production" class="w-full h-96 object-cover">
                </div>

            </div>
            <div>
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
                            <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Bapak Founder</h4>
                            <p class="text-primary-gold font-semibold">Founder & CEO</p>
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <div class="prose prose-lg text-secondary-gray-orange">
                            <p class="text-lg leading-relaxed mb-6">
                                Renjana was founded by a graduate student from <strong class="text-primary-gold">Ciputra University</strong> master's degree in management, IBM-IC. Renjana initially emerged as part of fulfilling a business assignment during his undergraduate studies in 2019-2021.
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
                    Being a snack company premium oven Cashew in Indonesia, starting from Surabaya, with high quality taste in every bite.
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

<!-- Our Values -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Our Values</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Nilai-Nilai Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Eksternal Values -->
            <div>
                <h4 class="text-2xl font-bold text-secondary-dark-brown mb-8 text-center">VALUE EXTERNAL</h4>
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Best services</h5>
                            <p class="text-secondary-gray-orange">Provide a satisfying service experience and always oriented to customer needs with high standards.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Responsive</h5>
                            <p class="text-secondary-gray-orange">Quickly respond to every customer problem and need with a deft attitude and the right solution.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Integrity and Trust</h5>
                            <p class="text-secondary-gray-orange">Maintaining integrity by always conducting business in an honest, open, and trustworthy manner.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Empathy</h5>
                            <p class="text-secondary-gray-orange">Prioritizing empathy and collaboration to build strong customer relationships. Sustainable</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Impact</h5>
                            <p class="text-secondary-gray-orange">Creating solutions that benefit both parties and ensure sustainable cooperation for the long term.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Internal Values -->
            <div>
                <h4 class="text-2xl font-bold text-secondary-dark-brown mb-8 text-center">VALUE INTERNAL</h4>
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Berdedikasi</h5>
                            <p class="text-secondary-gray-orange">Prinsip yang mencerminkan dedikasi penuh dalam menyelesaikan tugas.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Edukasi</h5>
                            <p class="text-secondary-gray-orange">Renjana menjadi landasan bagi anggota untuk belajar dari kesalahan, berkembang, dan mencari solusi terbaik.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Relasi</h5>
                            <p class="text-secondary-gray-orange">Renjana mengutamakan membangun hubungan kerja yang baik tanpa diskriminasi, dengan rasa kebersamaan.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Keterbukaan</h5>
                            <p class="text-secondary-gray-orange">Renjana mendukung kebebasan berpendapat dan mendukung ide-ide baru dari semua anggota.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Akses</h5>
                            <p class="text-secondary-gray-orange">Believing that every action today will create opportunities in the future.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Resolusi</h5>
                            <p class="text-secondary-gray-orange">Renjana guarantees problem solving through deliberation and family spirit.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Integritas</h5>
                            <p class="text-secondary-gray-orange">Belief in integrity is the basis for gaining trust and good reputation.</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="w-6 h-6 bg-primary-gold rounded-full flex items-center justify-center mr-3 mt-1 flex-shrink-0">
                            <i class="ri-check-line text-sm text-white"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Advance</h5>
                            <p class="text-secondary-gray-orange">Emphasizes the commitment to move forward and develop in achieving the best potential.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Strength -->
<section class="py-20 bg-light">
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