@extends('layouts.app')

@section('title', 'carrier - Renjana Cashew')

@section('content')
<!-- Banner carrier -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-gold opacity-90"></div>
    <div class="absolute inset-0 bg-black opacity-20"></div>
    
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1600880292203-757bb62b4baf?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
    </div>
    
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Karier</h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Bergabunglah dengan tim Renjana Cashew dan kembangkan karier Anda bersama kami
        </p>
    </div>
</section>

<!-- Why Join Us -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Mengapa Renjana?</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Alasan Bergabung dengan Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Renjana Cashew menawarkan lingkungan kerja yang dinamis, budaya perusahaan yang positif, dan kesempatan pengembangan karier yang luas
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-rocket-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Pertumbuhan Cepat</h4>
                <p class="text-secondary-gray-orange">Perusahaan yang berkembang pesat memberikan banyak peluang karier dan promosi internal</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-team-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Tim Solid</h4>
                <p class="text-secondary-gray-orange">Bekerja dengan tim yang kompak, saling mendukung, dan memiliki visi yang sama</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-lightbulb-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Inovasi</h4>
                <p class="text-secondary-gray-orange">Dorong kreativitas dan inovasi dalam mengembangkan produk dan strategi bisnis</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-book-read-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Pengembangan Diri</h4>
                <p class="text-secondary-gray-orange">Program training dan pengembangan keterampilan untuk meningkatkan potensi karyawan</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-heart-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Work-Life Balance</h4>
                <p class="text-secondary-gray-orange">Keseimbangan antara kehidupan pribadi dan profesional yang sehat</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-gift-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Benefit Menarik</h4>
                <p class="text-secondary-gray-orange">Paket kompensasi dan benefit yang kompetitif serta program reward karyawan</p>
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
                <button onclick="filterJobs('all')" class="filter-btn active bg-gradient-gold text-white px-6 py-3 rounded-full font-semibold hover:opacity-90 transition-all">
                    Semua Posisi
                </button>
                <button onclick="filterJobs('fulltime')" class="filter-btn bg-white border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Full-time
                </button>
                <button onclick="filterJobs('parttime')" class="filter-btn bg-white border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Part-time
                </button>
                <button onclick="filterJobs('intern')" class="filter-btn bg-white border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Internship
                </button>
                <button onclick="filterJobs('freelance')" class="filter-btn bg-white border-2 border-primary-gold text-primary-gold px-6 py-3 rounded-full font-semibold hover:bg-primary-gold hover:text-white transition-all">
                    Freelance
                </button>
            </div>
        </div>
        
        <div id="jobsContainer" class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Job 1 -->
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="fulltime">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">Digital Marketing Manager</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gradient-gold text-white px-3 py-1 rounded-full text-sm">Full-time</span>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Marketing</span>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Surabaya</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">Rp 8-12 Juta</div>
                        <div class="text-sm text-secondary-gray-orange">/bulan</div>
                    </div>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Tanggung Jawab:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• Mengembangkan strategi digital marketing</li>
                            <li>• Mengelola media sosial dan content marketing</li>
                            <li>• Melakukan analisis performa campaign</li>
                            <li>• Mengelola budget marketing digital</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Kualifikasi:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• S1 Marketing/Komunikasi</li>
                            <li>• Min. 3 tahun pengalaman digital marketing</li>
                            <li>• Menguasai Google Ads, Facebook Ads, Instagram</li>
                            <li>• Kemampuan analisis data yang baik</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('carrier.detail', 'digital-marketing-manager') }}" class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity text-center">
                        Lihat Detail
                    </a>
                    <button class="px-4 py-3 border-2 border-primary-gold text-primary-gold rounded-full hover:bg-primary-gold hover:text-white transition-colors">
                        <i class="ri-bookmark-line"></i>
                    </button>
                </div>
            </div>

            <!-- Job 2 -->
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="fulltime">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">Production Supervisor</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gradient-gold text-white px-3 py-1 rounded-full text-sm">Full-time</span>
                            <span class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm">Production</span>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Surabaya</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">Rp 6-9 Juta</div>
                        <div class="text-sm text-secondary-gray-orange">/bulan</div>
                    </div>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Tanggung Jawab:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• Mengawasi proses produksi kacang mede</li>
                            <li>• Memastikan quality control produk</li>
                            <li>• Mengelola tim produksi</li>
                            <li>• Optimalisasi efisiensi produksi</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Kualifikasi:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• S1 Teknik Industri/Pangan</li>
                            <li>• Min. 2 tahun pengalaman produksi</li>
                            <li>• Memahami sistem quality control</li>
                            <li>• Leadership dan communication skills</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        Lamar Sekarang
                    </button>
                    <button class="px-4 py-3 border-2 border-primary-gold text-primary-gold rounded-full hover:bg-primary-gold hover:text-white transition-colors">
                        <i class="ri-bookmark-line"></i>
                    </button>
                </div>
            </div>

            <!-- Job 3 -->
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="fulltime">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">Sales Executive</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-gradient-gold text-white px-3 py-1 rounded-full text-sm">Full-time</span>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Sales</span>
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Jakarta</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">Rp 5-8 Juta</div>
                        <div class="text-sm text-secondary-gray-orange">+ Komisi</div>
                    </div>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Tanggung Jawab:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• Mencari dan mengembangkan klien baru</li>
                            <li>• Menjaga hubungan dengan existing client</li>
                            <li>• Mencapai target penjualan bulanan</li>
                            <li>• Melakukan presentasi produk</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Kualifikasi:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• S1 semua jurusan</li>
                            <li>• Pengalaman sales min. 1 tahun</li>
                            <li>• Kemampuan komunikasi excellent</li>
                            <li>• Target oriented dan self-motivated</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        Lamar Sekarang
                    </button>
                    <button class="px-4 py-3 border-2 border-primary-gold text-primary-gold rounded-full hover:bg-primary-gold hover:text-white transition-colors">
                        <i class="ri-bookmark-line"></i>
                    </button>
                </div>
            </div>

            <!-- Job 4 -->
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="parttime">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">Social Media Admin</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm">Part-time</span>
                            <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Creative</span>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Remote</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">Rp 4-7 Juta</div>
                        <div class="text-sm text-secondary-gray-orange">/bulan</div>
                    </div>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Tanggung Jawab:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• Membuat design packaging produk</li>
                            <li>• Design materi marketing dan promosi</li>
                            <li>• Membuat konten visual untuk social media</li>
                            <li>• Maintain brand identity consistency</li>
                        </ul>
                    </div>
                    
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Kualifikasi:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• S1/D3 Desain Grafis/DKV</li>
                            <li>• Menguasai Adobe Creative Suite</li>
                            <li>• Portfolio design yang menarik</li>
                            <li>• Kreatif dan detail oriented</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <button class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        Lamar Sekarang
                    </button>
                    <button class="px-4 py-3 border-2 border-primary-gold text-primary-gold rounded-full hover:bg-primary-gold hover:text-white transition-colors">
                        <i class="ri-bookmark-line"></i>
                    </button>
                </div>
            </div>

            <!-- Job 5 - Internship -->
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="intern">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">Marketing Intern</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm">Internship</span>
                            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">Marketing</span>
                            <span class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm">Surabaya</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">Rp 1.5-2 Juta</div>
                        <div class="text-sm text-secondary-gray-orange">/bulan</div>
                    </div>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Tanggung Jawab:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• Membantu campaign digital marketing</li>
                            <li>• Membuat content untuk social media</li>
                            <li>• Riset pasar dan kompetitor</li>
                            <li>• Support event marketing</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('carrier.detail', 'marketing-intern') }}" class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity text-center">
                        Lihat Detail
                    </a>
                    <button class="px-4 py-3 border-2 border-primary-gold text-primary-gold rounded-full hover:bg-primary-gold hover:text-white transition-colors">
                        <i class="ri-bookmark-line"></i>
                    </button>
                </div>
            </div>

            <!-- Job 6 - Freelance -->
            <div class="job-card bg-white rounded-2xl p-8 hover:shadow-xl transition-shadow" data-category="freelance">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h4 class="text-2xl font-bold text-secondary-dark-brown mb-2">Content Writer</h4>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span class="bg-orange-500 text-white px-3 py-1 rounded-full text-sm">Freelance</span>
                            <span class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm">Content</span>
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">Remote</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-lg font-bold text-primary-gold">Rp 50-100K</div>
                        <div class="text-sm text-secondary-gray-orange">/artikel</div>
                    </div>
                </div>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <h5 class="font-bold text-secondary-dark-brown mb-2">Tanggung Jawab:</h5>
                        <ul class="text-secondary-gray-orange space-y-1 text-sm">
                            <li>• Menulis artikel blog dan website</li>
                            <li>• Membuat copy untuk social media</li>
                            <li>• Riset topik dan keyword SEO</li>
                            <li>• Edit dan proofread content</li>
                        </ul>
                    </div>
                </div>
                
                <div class="flex gap-3">
                    <a href="{{ route('carrier.detail', 'content-writer-freelance') }}" class="flex-1 bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity text-center">
                        Lihat Detail
                    </a>
                    <button class="px-4 py-3 border-2 border-primary-gold text-primary-gold rounded-full hover:bg-primary-gold hover:text-white transition-colors">
                        <i class="ri-bookmark-line"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-12">
            <p class="text-secondary-gray-orange mb-6">
                Tidak menemukan posisi yang sesuai? Kirimkan CV dan surat lamaran untuk posisi lainnya.
            </p>
            <a href="mailto:hr@renjanacashew.com" class="inline-block bg-gradient-gold text-white px-8 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                Kirim Lamaran Umum
            </a>
        </div>
    </div>
</section>

<!-- Employee Benefits -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Employee Benefits</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Fasilitas & Benefit Karyawan
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Kami percaya karyawan yang bahagia adalah aset terbesar perusahaan. Karena itu, kami menyediakan berbagai benefit menarik
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Health Insurance -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-heart-pulse-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Asuransi Kesehatan</h4>
                <p class="text-secondary-gray-orange mb-6">
                    BPJS Kesehatan & Ketenagakerjaan plus asuransi kesehatan swasta untuk karyawan dan keluarga
                </p>
                <div class="bg-white rounded-lg p-4">
                    <div class="text-sm text-secondary-gray-orange">Coverage up to</div>
                    <div class="text-2xl font-bold text-green-500">Rp 50 Juta</div>
                </div>
            </div>

            <!-- Annual Leave -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-calendar-check-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Cuti Tahunan</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Cuti tahunan 12 hari kerja plus cuti bersama dan cuti khusus untuk berbagai keperluan
                </p>
                <div class="bg-white rounded-lg p-4">
                    <div class="text-sm text-secondary-gray-orange">Total per tahun</div>
                    <div class="text-2xl font-bold text-blue-500">18+ Hari</div>
                </div>
            </div>

            <!-- Training & Development -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-graduation-cap-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Training & Development</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Program training internal & eksternal, sertifikasi profesional, dan workshop skill development
                </p>
                <div class="bg-white rounded-lg p-4">
                    <div class="text-sm text-secondary-gray-orange">Budget per karyawan</div>
                    <div class="text-2xl font-bold text-purple-500">Rp 5 Juta</div>
                </div>
            </div>

            <!-- Performance Bonus -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-trophy-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Performance Bonus</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Bonus kinerja tahunan, THR, bonus project, dan reward pencapaian target tertentu
                </p>
                <div class="bg-white rounded-lg p-4">
                    <div class="text-sm text-secondary-gray-orange">Up to</div>
                    <div class="text-2xl font-bold text-orange-500">3x Gaji</div>
                </div>
            </div>

            <!-- Flexible Working -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-teal-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-home-wifi-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Flexible Working</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Work from home option, flexible working hours, dan compressed work week untuk posisi tertentu
                </p>
                <div class="bg-white rounded-lg p-4">
                    <div class="text-sm text-secondary-gray-orange">WFH Option</div>
                    <div class="text-2xl font-bold text-teal-500">2 Hari/Week</div>
                </div>
            </div>

            <!-- Employee Discount -->
            <div class="bg-light rounded-2xl p-8 text-center">
                <div class="w-16 h-16 bg-pink-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-price-tag-3-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">Employee Discount</h4>
                <p class="text-secondary-gray-orange mb-6">
                    Diskon khusus untuk pembelian produk Renjana Cashew dan produk partner perusahaan
                </p>
                <div class="bg-white rounded-lg p-4">
                    <div class="text-sm text-secondary-gray-orange">Diskon produk</div>
                    <div class="text-2xl font-bold text-pink-500">25% OFF</div>
                </div>
            </div>
        </div>

        <!-- Additional Benefits -->
        <div class="mt-16 bg-secondary-dark-brown rounded-2xl p-8 lg:p-12 text-white">
            <h4 class="text-2xl font-bold text-center mb-8">Benefit Tambahan</h4>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="text-center">
                    <i class="ri-car-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">Transport Allowance</h5>
                    <p class="text-sm text-gray-300">Tunjangan transportasi bulanan</p>
                </div>
                
                <div class="text-center">
                    <i class="ri-restaurant-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">Meal Allowance</h5>
                    <p class="text-sm text-gray-300">Tunjangan makan dan snack gratis</p>
                </div>
                
                <div class="text-center">
                    <i class="ri-smartphone-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">Communication</h5>
                    <p class="text-sm text-gray-300">Tunjangan pulsa dan internet</p>
                </div>
                
                <div class="text-center">
                    <i class="ri-team-line text-3xl text-primary-gold mb-3"></i>
                    <h5 class="font-bold mb-2">Team Building</h5>
                    <p class="text-sm text-gray-300">Outing dan gathering tim rutin</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Application Process -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Proses Rekrutmen</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Langkah Melamar Kerja
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Proses rekrutmen kami dirancang untuk memberikan pengalaman terbaik bagi kandidat
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Step 1 -->
            <div class="text-center">
                <div class="relative mb-6">
                    <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto">
                        <i class="ri-file-text-line text-2xl text-white"></i>
                    </div>
                    <div class="absolute top-0 right-0 w-6 h-6 bg-secondary-dark-brown text-white rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-3">Submit Application</h4>
                <p class="text-secondary-gray-orange text-sm">
                    Kirimkan CV dan surat lamaran melalui email atau form online kami
                </p>
            </div>

            <!-- Step 2 -->
            <div class="text-center">
                <div class="relative mb-6">
                    <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto">
                        <i class="ri-search-eye-line text-2xl text-white"></i>
                    </div>
                    <div class="absolute top-0 right-0 w-6 h-6 bg-secondary-dark-brown text-white rounded-full flex items-center justify-center text-sm font-bold">
                        2
                    </div>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-3">Initial Screening</h4>
                <p class="text-secondary-gray-orange text-sm">
                    Tim HR akan melakukan screening awal dan menghubungi kandidat terpilih
                </p>
            </div>

            <!-- Step 3 -->
            <div class="text-center">
                <div class="relative mb-6">
                    <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto">
                        <i class="ri-question-answer-line text-2xl text-white"></i>
                    </div>
                    <div class="absolute top-0 right-0 w-6 h-6 bg-secondary-dark-brown text-white rounded-full flex items-center justify-center text-sm font-bold">
                        3
                    </div>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-3">Interview Process</h4>
                <p class="text-secondary-gray-orange text-sm">
                    Interview dengan HR dan user untuk mengenal kandidat lebih dalam
                </p>
            </div>

            <!-- Step 4 -->
            <div class="text-center">
                <div class="relative mb-6">
                    <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto">
                        <i class="ri-checkbox-circle-line text-2xl text-white"></i>
                    </div>
                    <div class="absolute top-0 right-0 w-6 h-6 bg-secondary-dark-brown text-white rounded-full flex items-center justify-center text-sm font-bold">
                        4
                    </div>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-3">Final Decision</h4>
                <p class="text-secondary-gray-orange text-sm">
                    Pemberitahuan hasil dan proses onboarding untuk kandidat terpilih
                </p>
            </div>
        </div>

        <div class="text-center mt-12">
            <div class="bg-white rounded-2xl p-8 max-w-2xl mx-auto">
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-4">
                    Timeline Proses Rekrutmen
                </h4>
                <p class="text-secondary-gray-orange mb-6">
                    Rata-rata proses rekrutmen dari aplikasi hingga keputusan final membutuhkan waktu <strong>7-14 hari kerja</strong>
                </p>
                
                <div class="flex justify-center items-center space-x-4 text-sm">
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                        <span class="text-secondary-gray-orange">Screening: 1-2 hari</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                        <span class="text-secondary-gray-orange">Interview: 3-7 hari</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 bg-primary-gold rounded-full mr-2"></div>
                        <span class="text-secondary-gray-orange">Decision: 2-5 hari</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="py-20 bg-secondary-dark-brown text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Mulai Karier Impian Anda Bersama Renjana
        </h2>
        <p class="text-xl text-gray-300 mb-8">
            Bergabunglah dengan tim yang passionate dan berkembang bersama perusahaan yang terus tumbuh
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="mailto:hr@renjanacashew.com" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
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

<script>
// Filter Jobs by Category
function filterJobs(category) {
    const jobCards = document.querySelectorAll('.job-card');
    const filterBtns = document.querySelectorAll('.filter-btn');
    
    // Update active button
    filterBtns.forEach(btn => {
        btn.classList.remove('active', 'bg-gradient-gold', 'text-white');
        btn.classList.add('bg-white', 'border-2', 'border-primary-gold', 'text-primary-gold');
    });
    
    event.target.classList.add('active', 'bg-gradient-gold', 'text-white');
    event.target.classList.remove('bg-white', 'border-2', 'border-primary-gold', 'text-primary-gold');
    
    // Filter job cards
    jobCards.forEach(card => {
        if (category === 'all' || card.getAttribute('data-category') === category) {
            card.style.display = 'block';
            card.style.animation = 'fadeIn 0.5s ease-in-out';
        } else {
            card.style.display = 'none';
        }
    });
}

// Add CSS for animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .job-card {
        transition: all 0.3s ease-in-out;
    }
    
    .filter-btn {
        transition: all 0.3s ease-in-out;
    }
`;
document.head.appendChild(style);
</script>
@endsection