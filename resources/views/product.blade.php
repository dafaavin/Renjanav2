@extends('layouts.app')

@section('title', 'Produk - Renjana Cashew')

@section('content')
<!-- Banner Produk -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-gold opacity-90"></div>
    <div class="absolute inset-0 bg-black opacity-20"></div>
    
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1599599810694-57a2ca8276a8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2370&q=80');">
    </div>
    
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Produk Kami</h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Koleksi lengkap kacang mede premium dengan berbagai varian rasa yang menggugah selera
        </p>
    </div>
</section>

<!-- 2 Kategori: Individual Products & Signature Hampers -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Kategori Produk</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Pilihan Produk Terbaik
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Individual Products -->
            <div class="bg-light rounded-2xl p-8">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-gift-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-3xl font-bold text-secondary-dark-brown mb-4">Individual Products</h4>
                    <p class="text-secondary-gray-orange">
                        Produk kacang mede premium dalam kemasan individual untuk konsumsi pribadi atau keluarga.
                    </p>
                </div>
                
                <!-- Product Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <!-- Product 1 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow cursor-pointer product-item" data-product="original">
                        <div class="relative mb-4">
                            <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                 alt="Renjana Original" class="w-full h-40 object-cover rounded-lg">
                            <div class="absolute top-2 left-2 bg-primary-gold text-white px-2 py-1 rounded-full text-xs font-medium">
                                Bestseller
                            </div>
                        </div>
                        <h5 class="text-lg font-bold text-secondary-dark-brown mb-2">Renjana Original</h5>
                        <p class="text-secondary-gray-orange text-sm mb-3">
                            Kacang mede original dengan rasa gurih alami, tanpa tambahan penyedap.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-primary-gold">Rp 85.000</span>
                            <span class="text-sm text-secondary-gray-orange">250g</span>
                        </div>
                    </div>

                    <!-- Product 2 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow cursor-pointer product-item" data-product="honey">
                        <div class="relative mb-4">
                            <img src="https://images.unsplash.com/photo-1599599810694-57a2ca8276a8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                 alt="Renjana Honey" class="w-full h-40 object-cover rounded-lg">
                            <div class="absolute top-2 left-2 bg-secondary-gray-orange text-white px-2 py-1 rounded-full text-xs font-medium">
                                Premium
                            </div>
                        </div>
                        <h5 class="text-lg font-bold text-secondary-dark-brown mb-2">Renjana Honey</h5>
                        <p class="text-secondary-gray-orange text-sm mb-3">
                            Perpaduan manis madu alami dengan gurihnya kacang mede premium.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-primary-gold">Rp 95.000</span>
                            <span class="text-sm text-secondary-gray-orange">250g</span>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow cursor-pointer product-item" data-product="spicy">
                        <div class="relative mb-4">
                            <img src="https://images.unsplash.com/photo-1580013759032-c96505e24cff?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                 alt="Renjana Spicy" class="w-full h-40 object-cover rounded-lg">
                            <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                Spicy
                            </div>
                        </div>
                        <h5 class="text-lg font-bold text-secondary-dark-brown mb-2">Renjana Spicy</h5>
                        <p class="text-secondary-gray-orange text-sm mb-3">
                            Sensasi pedas yang menggugah dengan bumbu rempah tradisional.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-primary-gold">Rp 90.000</span>
                            <span class="text-sm text-secondary-gray-orange">250g</span>
                        </div>
                    </div>

                    <!-- Product 4 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow cursor-pointer product-item" data-product="bbq">
                        <div class="relative mb-4">
                            <img src="https://images.unsplash.com/photo-1599599877506-7d517b780923?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                 alt="Renjana BBQ" class="w-full h-40 object-cover rounded-lg">
                            <div class="absolute top-2 left-2 bg-orange-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                New
                            </div>
                        </div>
                        <h5 class="text-lg font-bold text-secondary-dark-brown mb-2">Renjana BBQ</h5>
                        <p class="text-secondary-gray-orange text-sm mb-3">
                            Rasa BBQ smoky yang unik dengan sentuhan bumbu Indonesia.
                        </p>
                        <div class="flex justify-between items-center">
                            <span class="text-xl font-bold text-primary-gold">Rp 92.000</span>
                            <span class="text-sm text-secondary-gray-orange">250g</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Signature Hampers -->
            <div class="bg-light rounded-2xl p-8">
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-gift-2-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-3xl font-bold text-secondary-dark-brown mb-4">Signature Hampers</h4>
                    <p class="text-secondary-gray-orange">
                        Paket hampers eksklusif dengan berbagai varian rasa, cocok untuk hadiah atau acara spesial.
                    </p>
                </div>
                
                <!-- Hampers Grid -->
                <div class="space-y-6">
                    <!-- Hampers 1 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <div class="relative flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1549298916-b41d501d3772?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                     alt="Hampers Classic" class="w-32 h-32 object-cover rounded-lg">
                                <div class="absolute top-2 left-2 bg-primary-gold text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Popular
                                </div>
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Classic</h5>
                                <p class="text-secondary-gray-orange text-sm mb-3">
                                    Paket 3 varian rasa: Original, Honey, dan Spicy dalam kemasan premium
                                </p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-primary-gold">Rp 250.000</span>
                                    <span class="text-sm text-secondary-gray-orange">3 x 250g</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hampers 2 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <div class="relative flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1607083206968-13611e3d76db?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                     alt="Hampers Premium" class="w-32 h-32 object-cover rounded-lg">
                                <div class="absolute top-2 left-2 bg-purple-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Exclusive
                                </div>
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Premium</h5>
                                <p class="text-secondary-gray-orange text-sm mb-3">
                                    Paket 4 varian lengkap: Original, Honey, Spicy, BBQ dengan box eksklusif
                                </p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-primary-gold">Rp 350.000</span>
                                    <span class="text-sm text-secondary-gray-orange">4 x 250g</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hampers 3 -->
                    <div class="bg-white rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                        <div class="flex flex-col md:flex-row items-center gap-6">
                            <div class="relative flex-shrink-0">
                                <img src="https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=500&q=80" 
                                     alt="Hampers Corporate" class="w-32 h-32 object-cover rounded-lg">
                                <div class="absolute top-2 left-2 bg-blue-500 text-white px-2 py-1 rounded-full text-xs font-medium">
                                    Corporate
                                </div>
                            </div>
                            <div class="flex-1 text-center md:text-left">
                                <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Corporate</h5>
                                <p class="text-secondary-gray-orange text-sm mb-3">
                                    Paket corporate gift dengan custom branding dan kemasan mewah
                                </p>
                                <div class="flex justify-between items-center">
                                    <span class="text-2xl font-bold text-primary-gold">Rp 450.000</span>
                                    <span class="text-sm text-secondary-gray-orange">Custom</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Link ke Pilihan E-commerce -->
<section class="py-20 bg-secondary-dark-brown text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-light-gold tracking-wide uppercase mb-4">Belanja Online</h2>
            <h3 class="text-4xl md:text-5xl font-bold mb-6">
                Temukan Produk Kami di
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">
                Produk Renjana Cashew tersedia di berbagai platform e-commerce terpercaya untuk kemudahan belanja Anda.
            </p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <!-- Shopee -->
            <a href="https://shopee.co.id" target="_blank" class="group">
                <div class="bg-white rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-shopping-bag-3-line text-2xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Shopee</h4>
                    <p class="text-secondary-gray-orange text-sm">Belanja mudah dengan berbagai promo menarik</p>
                </div>
            </a>

            <!-- Tokopedia -->
            <a href="https://tokopedia.com" target="_blank" class="group">
                <div class="bg-white rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-store-line text-2xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Tokopedia</h4>
                    <p class="text-secondary-gray-orange text-sm">Platform belanja online terpercaya di Indonesia</p>
                </div>
            </a>

            <!-- TikTok Shop -->
            <a href="https://shop.tiktok.com" target="_blank" class="group">
                <div class="bg-white rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-tiktok-line text-2xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">TikTok Shop</h4>
                    <p class="text-secondary-gray-orange text-sm">Belanja sambil menonton video produk</p>
                </div>
            </a>

            <!-- Blibli -->
            <a href="https://blibli.com" target="_blank" class="group">
                <div class="bg-white rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-16 h-16 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="ri-shopping-cart-line text-2xl text-white"></i>
                    </div>
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Blibli</h4>
                    <p class="text-secondary-gray-orange text-sm">Belanja premium dengan layanan terbaik</p>
                </div>
            </a>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-16">
            <div class="bg-light rounded-2xl p-8 md:p-12 max-w-4xl mx-auto">
                <h4 class="text-3xl font-bold text-secondary-dark-brown mb-4">
                    Butuh Bantuan Memilih Produk?
                </h4>
                <p class="text-xl text-secondary-gray-orange mb-8">
                    Tim customer service kami siap membantu Anda memilih produk yang sesuai dengan kebutuhan dan preferensi.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('contact') }}" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        Hubungi Kami
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" class="inline-block bg-green-500 text-white px-8 py-4 rounded-full font-semibold hover:bg-green-600 transition-colors">
                        <i class="ri-whatsapp-line mr-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Features -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Keunggulan Produk</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Mengapa Memilih Renjana?
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ri-shield-check-line text-2xl text-white"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">100% Natural</h4>
                <p class="text-secondary-gray-orange text-sm">Tanpa pengawet buatan dan bahan kimia berbahaya</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ri-heart-pulse-line text-2xl text-white"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">Kaya Nutrisi</h4>
                <p class="text-secondary-gray-orange text-sm">Sumber protein, vitamin E, dan magnesium yang baik</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ri-leaf-line text-2xl text-white"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">Fresh & Crispy</h4>
                <p class="text-secondary-gray-orange text-sm">Dipanggang fresh dengan tekstur renyah sempurna</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="ri-truck-line text-2xl text-white"></i>
                </div>
                <h4 class="text-lg font-bold text-secondary-dark-brown mb-2">Fast Delivery</h4>
                <p class="text-secondary-gray-orange text-sm">Pengiriman cepat ke seluruh Indonesia</p>
            </div>
        </div>
    </div>
</section>
@endsection

<!-- E-commerce Selection Modal -->
<div id="ecommerce-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 max-w-md mx-4 relative">
        <button id="close-modal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700">
            <i class="ri-close-line text-2xl"></i>
        </button>
        
        <div class="text-center mb-6">
            <h3 class="text-2xl font-bold text-secondary-dark-brown mb-2">Belanja Lemonilo makin mudah!</h3>
            <p class="text-secondary-gray-orange">Nikmati hidup sehat dengan produk-produk alami dari Lemonilo.</p>
            <p class="text-secondary-gray-orange">Dapatkan semua produk favoritmu dengan sekali klik.</p>
        </div>
        
        <div class="grid grid-cols-3 gap-4">
            <!-- Shopee -->
            <a href="https://shopee.co.id/renjana-cashew" target="_blank" class="group">
                <div class="bg-orange-500 text-white px-4 py-3 rounded-lg text-center hover:bg-orange-600 transition-colors">
                    <i class="ri-shopping-bag-line text-xl mb-1 block"></i>
                    <span class="text-sm font-medium">Shopee</span>
                </div>
            </a>
            
            <!-- Tokopedia -->
            <a href="https://tokopedia.com/renjana-cashew" target="_blank" class="group">
                <div class="bg-green-500 text-white px-4 py-3 rounded-lg text-center hover:bg-green-600 transition-colors">
                    <i class="ri-store-line text-xl mb-1 block"></i>
                    <span class="text-sm font-medium">Tokopedia</span>
                </div>
            </a>
            
            <!-- TikTok Shop -->
            <a href="https://shop.tiktok.com/renjana-cashew" target="_blank" class="group">
                <div class="bg-black text-white px-4 py-3 rounded-lg text-center hover:bg-gray-800 transition-colors">
                    <i class="ri-tiktok-line text-xl mb-1 block"></i>
                    <span class="text-sm font-medium">TikTok Shop</span>
                </div>
            </a>
        </div>
        
        <div class="mt-6 text-center">
            <a href="https://blibli.com/renjana-cashew" target="_blank" class="inline-block bg-blue-500 text-white px-8 py-3 rounded-lg hover:bg-blue-600 transition-colors">
                <i class="ri-shopping-cart-line mr-2"></i>
                Blibli
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productItems = document.querySelectorAll('.product-item');
    const modal = document.getElementById('ecommerce-modal');
    const closeModal = document.getElementById('close-modal');
    
    productItems.forEach(item => {
        item.addEventListener('click', function() {
            modal.classList.remove('hidden');
        });
    });
    
    closeModal.addEventListener('click', function() {
        modal.classList.add('hidden');
    });
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
});
</script>