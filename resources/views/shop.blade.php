@extends('layouts.app')

@section('title', 'Shop - Renjana Cashew')

@section('content')
<!-- Banner Shop -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0 bg-gradient-gold opacity-90"></div>
    <div class="absolute inset-0 bg-black opacity-20"></div>
    
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1472851294608-062f824d29cc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
    </div>
    
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-6xl font-bold mb-6">Renjana Shop</h1>
        <p class="text-xl md:text-2xl max-w-2xl mx-auto">
            Belanja produk premium kami dalam berbagai kategori pilihan
        </p>
    </div>
</section>

<!-- KATEGORI 1: KACANG METE -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Kategori Produk</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Kacang Mete Premium
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Koleksi lengkap kacang mete premium dengan berbagai varian rasa yang menggugah selera
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Produk Mete 1 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1599599810769-bcde5a160d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Original Cashew" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        BEST SELLER
                    </div>
                    <div class="absolute top-4 right-4 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        15% OFF
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Original</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang mete original dengan rasa gurih alami tanpa tambahan bumbu</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(245 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-sm text-secondary-gray-orange line-through">Rp 85.000</span>
                            <span class="text-xl font-bold text-secondary-dark-brown ml-2">Rp 72.250</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Mete 2 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1582049194936-bd4eaa5c2ad4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Honey Roasted" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        NEW
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Honey Roasted</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang mete dengan lapisan madu alami yang memberikan rasa manis gurih</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(187 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 89.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Mete 3 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1599599810769-bcde5a160d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Spicy" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Spicy</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang mete dengan bumbu pedas yang pas, cocok untuk pencinta makanan pedas</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(156 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 82.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Mete 4 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1582049194936-bd4eaa5c2ad4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Salted Caramel" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Salted Caramel</h4>
                    <p class="text-secondary-gray-orange mb-4">Perpaduan rasa manis karamel dan asin yang menciptakan sensasi unik</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(203 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 95.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Mete 5 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1599599810769-bcde5a160d32?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana BBQ" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana BBQ Flavour</h4>
                    <p class="text-secondary-gray-orange mb-4">Rasa BBQ yang smoky dan gurih memberikan pengalaman rasa yang berbeda</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(89 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 87.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Mete 6 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1582049194936-bd4eaa5c2ad4?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Sea Salt" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Sea Salt</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang mete dengan garam laut alami yang memberikan rasa gurih premium</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(312 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 79.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI 2: KACANG ALMOND -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Kacang Almond Premium
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Kacang almond berkualitas tinggi dengan berbagai varian rasa yang kaya nutrisi dan lezat
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Produk Almond 1 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1508747703725-719777637510?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Almond Natural" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        PREMIUM
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Almond Natural</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang almond natural tanpa tambahan garam, cocok untuk diet sehat</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(189 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 125.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">400g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Almond 2 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1508747703725-719777637510?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Almond Roasted" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Almond Roasted</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang almond panggang dengan rasa gurih yang sempurna</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(156 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 135.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">400g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Almond 3 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1508747703725-719777637510?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Almond Chocolate" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-orange-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        NEW
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Almond Chocolate</h4>
                    <p class="text-secondary-gray-orange mb-4">Kacang almond berlapis coklat premium yang manis dan lezat</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(98 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 149.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">350g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Almond 4 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1508747703725-719777637510?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Almond Honey" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Almond Honey</h4>
                    <p class="text-secondary-gray-orange mb-4">Perpaduan almond premium dengan madu alami yang manis dan bergizi</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(234 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 142.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">400g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>

            <!-- Produk Almond 5 -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1508747703725-719777637510?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Renjana Almond Wasabi" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Renjana Almond Wasabi</h4>
                    <p class="text-secondary-gray-orange mb-4">Sensasi pedas wasabi yang unik pada kacang almond premium</p>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(76 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 145.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">400g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-shopping-cart-line mr-2"></i>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- KATEGORI 3: HAMPERS -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Hampers & Gift Set
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Paket hampers eksklusif untuk berbagai acara spesial, tersaji dalam kemasan premium yang elegan
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Hampers 1 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1549508463-ac0b714c4fdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Hampers Premium Classic" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        BEST GIFT
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Premium Classic</h4>
                    <p class="text-secondary-gray-orange mb-4">Paket lengkap berisi 3 varian kacang mete premium dalam kemasan eksklusif</p>
                    
                    <div class="mb-4">
                        <p class="text-sm text-secondary-gray-orange mb-2">Isi Paket:</p>
                        <ul class="text-xs text-secondary-gray-orange space-y-1">
                            <li>• Renjana Original 300g</li>
                            <li>• Renjana Honey 300g</li>
                            <li>• Renjana Spicy 300g</li>
                            <li>• Box Premium + Greeting Card</li>
                        </ul>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(145 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-sm text-secondary-gray-orange line-through">Rp 285.000</span>
                            <span class="text-xl font-bold text-secondary-dark-brown ml-2">Rp 249.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">900g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-gift-line mr-2"></i>
                        Pesan Hampers
                    </button>
                </div>
            </div>

            <!-- Hampers 2 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1549508463-ac0b714c4fdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Hampers Executive" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-gold-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        LUXURY
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Executive</h4>
                    <p class="text-secondary-gray-orange mb-4">Paket premium untuk corporate gift dengan kemasan mewah</p>
                    
                    <div class="mb-4">
                        <p class="text-sm text-secondary-gray-orange mb-2">Isi Paket:</p>
                        <ul class="text-xs text-secondary-gray-orange space-y-1">
                            <li>• Mix Cashew & Almond 400g</li>
                            <li>• Renjana Honey Roasted 400g</li>
                            <li>• Premium Wooden Box</li>
                            <li>• Custom Corporate Card</li>
                        </ul>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(89 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 399.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">800g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-gift-line mr-2"></i>
                        Pesan Hampers
                    </button>
                </div>
            </div>

            <!-- Hampers 3 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1549508463-ac0b714c4fdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Hampers Family Pack" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Family Pack</h4>
                    <p class="text-secondary-gray-orange mb-4">Paket keluarga dengan berbagai varian untuk selera berbeda</p>
                    
                    <div class="mb-4">
                        <p class="text-sm text-secondary-gray-orange mb-2">Isi Paket:</p>
                        <ul class="text-xs text-secondary-gray-orange space-y-1">
                            <li>• Renjana Original 250g (2 pack)</li>
                            <li>• Renjana Spicy 250g</li>
                            <li>• Almond Natural 200g</li>
                            <li>• Canvas Tote Bag</li>
                        </ul>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(203 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 325.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">950g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-gift-line mr-2"></i>
                        Pesan Hampers
                    </button>
                </div>
            </div>

            <!-- Hampers 4 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1549508463-ac0b714c4fdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Hampers Wedding Special" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-pink-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                        WEDDING
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Wedding Special</h4>
                    <p class="text-secondary-gray-orange mb-4">Paket khusus pernikahan dengan kemasan romantic dan elegan</p>
                    
                    <div class="mb-4">
                        <p class="text-sm text-secondary-gray-orange mb-2">Isi Paket:</p>
                        <ul class="text-xs text-secondary-gray-orange space-y-1">
                            <li>• Renjana Honey 300g</li>
                            <li>• Almond Chocolate 200g</li>
                            <li>• Custom Wedding Box</li>
                            <li>• Personalized Card</li>
                        </ul>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-line text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(67 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 275.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">500g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-gift-line mr-2"></i>
                        Pesan Hampers
                    </button>
                </div>
            </div>

            <!-- Hampers 5 -->
            <div class="bg-light rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow group">
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1549508463-ac0b714c4fdc?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" 
                         alt="Hampers Eid Collection" class="w-full h-64 object-cover group-hover:scale-105 transition-transform">
                    <div class="absolute top-4 left-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                        EID SPECIAL
                    </div>
                </div>
                <div class="p-6">
                    <h4 class="text-xl font-bold text-secondary-dark-brown mb-2">Hampers Eid Collection</h4>
                    <p class="text-secondary-gray-orange mb-4">Paket spesial Lebaran dengan kemasan tradisional modern</p>
                    
                    <div class="mb-4">
                        <p class="text-sm text-secondary-gray-orange mb-2">Isi Paket:</p>
                        <ul class="text-xs text-secondary-gray-orange space-y-1">
                            <li>• Renjana Original 400g</li>
                            <li>• Renjana Salted Caramel 300g</li>
                            <li>• Traditional Ketupat Box</li>
                            <li>• Eid Mubarak Card</li>
                        </ul>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <div class="flex text-primary-gold mr-2">
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                            <i class="ri-star-fill text-sm"></i>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">(178 reviews)</span>
                    </div>
                    
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <span class="text-xl font-bold text-secondary-dark-brown">Rp 289.000</span>
                        </div>
                        <span class="text-sm text-secondary-gray-orange">700g</span>
                    </div>
                    
                    <button class="w-full bg-gradient-gold text-white py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                        <i class="ri-gift-line mr-2"></i>
                        Pesan Hampers
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Toko Online -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Toko Online</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Belanja Online di Platform Terpercaya
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Nikmati kemudahan berbelanja produk Renjana Cashew di berbagai platform e-commerce favorit Anda dengan berbagai promo menarik.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Shopee -->
            <a href="https://shopee.co.id/search?keyword=renjana%20cashew" target="_blank" class="group">
                <div class="bg-light rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-20 h-20 bg-orange-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="ri-shopping-bag-3-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">Shopee</h4>
                    <p class="text-secondary-gray-orange mb-4">Belanja mudah dengan berbagai promo menarik dan cashback</p>
                    
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-secondary-gray-orange">Rating Toko:</span>
                            <div class="flex items-center">
                                <span class="text-orange-500 font-bold mr-1">4.9</span>
                                <div class="flex text-orange-500">
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Followers:</span>
                            <span class="text-sm font-bold text-secondary-dark-brown">12.5K</span>
                        </div>
                    </div>
                    
                    <button class="w-full bg-orange-500 text-white py-3 rounded-full font-semibold hover:bg-orange-600 transition-colors">
                        Kunjungi Toko
                    </button>
                </div>
            </a>

            <!-- TikTok Shop -->
            <a href="https://shop.tiktok.com/@renjanacashew" target="_blank" class="group">
                <div class="bg-light rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-20 h-20 bg-black rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="ri-tiktok-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">TikTok Shop</h4>
                    <p class="text-secondary-gray-orange mb-4">Belanja sambil menonton video produk yang menarik</p>
                    
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-secondary-gray-orange">Followers:</span>
                            <span class="text-sm font-bold text-secondary-dark-brown">8.2K</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Video Views:</span>
                            <span class="text-sm font-bold text-secondary-dark-brown">156K</span>
                        </div>
                    </div>
                    
                    <button class="w-full bg-black text-white py-3 rounded-full font-semibold hover:bg-gray-800 transition-colors">
                        Kunjungi Toko
                    </button>
                </div>
            </a>

            <!-- Tokopedia -->
            <a href="https://tokopedia.com/renjanacashew" target="_blank" class="group">
                <div class="bg-light rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="ri-store-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">Tokopedia</h4>
                    <p class="text-secondary-gray-orange mb-4">Platform belanja online terpercaya di Indonesia</p>
                    
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-secondary-gray-orange">Rating Toko:</span>
                            <div class="flex items-center">
                                <span class="text-green-500 font-bold mr-1">4.8</span>
                                <div class="flex text-green-500">
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-line text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Badge:</span>
                            <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full font-medium">Power Merchant</span>
                        </div>
                    </div>
                    
                    <button class="w-full bg-green-500 text-white py-3 rounded-full font-semibold hover:bg-green-600 transition-colors">
                        Kunjungi Toko
                    </button>
                </div>
            </a>

            <!-- Blibli -->
            <a href="https://blibli.com/merchant/renjana-cashew" target="_blank" class="group">
                <div class="bg-light rounded-xl p-8 text-center hover:shadow-xl transition-all group-hover:scale-105">
                    <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="ri-shopping-cart-line text-3xl text-white"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-3">Blibli</h4>
                    <p class="text-secondary-gray-orange mb-4">Belanja premium dengan layanan terbaik</p>
                    
                    <div class="bg-white rounded-lg p-4 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-secondary-gray-orange">Rating:</span>
                            <div class="flex items-center">
                                <span class="text-blue-500 font-bold mr-1">4.7</span>
                                <div class="flex text-blue-500">
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-fill text-sm"></i>
                                    <i class="ri-star-line text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-secondary-gray-orange">Official Store:</span>
                            <i class="ri-verified-badge-fill text-blue-500 text-lg"></i>
                        </div>
                    </div>
                    
                    <button class="w-full bg-blue-500 text-white py-3 rounded-full font-semibold hover:bg-blue-600 transition-colors">
                        Kunjungi Toko
                    </button>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- Toko Offline -->
<section class="py-20 bg-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Toko Offline</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Kunjungi Outlet Fisik Kami
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto mb-8"></div>
            <p class="text-xl text-secondary-gray-orange max-w-3xl mx-auto">
                Rasakan pengalaman berbelanja langsung di outlet fisik kami di Pakuwon Mall Surabaya
            </p>
        </div>
        
        <!-- Outlet Pakuwon Mall -->
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="lg:flex">
                <!-- Image Gallery -->
                <div class="lg:w-1/2">
                    <div class="relative h-96 lg:h-full">
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" 
                             alt="Renjana Outlet Pakuwon Mall" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <div class="bg-white rounded-lg p-4">
                                <h4 class="font-bold text-secondary-dark-brown mb-2">Renjana Cashew Store</h4>
                                <p class="text-sm text-secondary-gray-orange">Outlet Resmi Pakuwon Mall</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Store Info -->
                <div class="lg:w-1/2 p-8 lg:p-12">
                    <div class="h-full flex flex-col justify-center">
                        <h4 class="text-3xl font-bold text-secondary-dark-brown mb-6">
                            Outlet Pakuwon Mall Surabaya
                        </h4>
                        
                        <div class="space-y-6 mb-8">
                            <div class="flex items-start">
                                <i class="ri-map-pin-line text-primary-gold text-2xl mr-4 mt-1"></i>
                                <div>
                                    <h5 class="font-bold text-secondary-dark-brown mb-1">Alamat:</h5>
                                    <p class="text-secondary-gray-orange">
                                        Pakuwon Mall, Lantai 2 Unit 2A-15<br>
                                        Jl. Puncak Indah Lontar No. 2<br>
                                        Surabaya, Jawa Timur 60216
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <i class="ri-time-line text-primary-gold text-2xl mr-4 mt-1"></i>
                                <div>
                                    <h5 class="font-bold text-secondary-dark-brown mb-1">Jam Operasional:</h5>
                                    <p class="text-secondary-gray-orange">
                                        Senin - Jumat: 10:00 - 22:00 WIB<br>
                                        Sabtu - Minggu: 10:00 - 23:00 WIB
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-start">
                                <i class="ri-phone-line text-primary-gold text-2xl mr-4 mt-1"></i>
                                <div>
                                    <h5 class="font-bold text-secondary-dark-brown mb-1">Kontak:</h5>
                                    <p class="text-secondary-gray-orange">
                                        <a href="tel:+6231-7345-6789" class="hover:text-primary-gold transition-colors">
                                            +62 31-7345-6789
                                        </a><br>
                                        <a href="https://wa.me/6281234567890" target="_blank" class="hover:text-primary-gold transition-colors">
                                            WhatsApp: +62 812-3456-7890
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row gap-4">
                            <a href="https://maps.google.com/?q=Pakuwon+Mall+Surabaya" target="_blank" 
                               class="flex-1 bg-gradient-gold text-white py-4 px-6 rounded-full font-semibold text-center hover:opacity-90 transition-opacity">
                                <i class="ri-navigation-line mr-2"></i>
                                Petunjuk Arah
                            </a>
                            <a href="https://wa.me/6281234567890" target="_blank" 
                               class="flex-1 border-2 border-primary-gold text-primary-gold py-4 px-6 rounded-full font-semibold text-center hover:bg-primary-gold hover:text-white transition-colors">
                                <i class="ri-whatsapp-line mr-2"></i>
                                Chat WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Foto Outlet - Galeri 3 Foto -->
         <div class="mt-16">
            <div class="text-center mb-8">
                    <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">
                        Galeri Outlet
                    </h4>
                    <p class="text-secondary-gray-orange">
                        Lihat Foto untuk menemukan outlet kami di Pakuwon Mall dengan mudah
                    </p>
            </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <img src="{{ asset('assets/img/outlet-exterior.jpg') }}" 
                     alt="Tampak Luar Outlet Renjana Cashew" 
                     class="w-full h-64 object-cover">
                <div class="p-4">
                    <h5 class="font-bold text-secondary-dark-brown mb-2">Tampak Luar Toko</h5>
                    <p class="text-sm text-secondary-gray-orange">Lokasi strategis di Pakuwon Mall dengan akses mudah</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <img src="{{ asset('assets/img/outlet-interior.jpg') }}" 
                     alt="Interior Outlet Renjana Cashew" 
                     class="w-full h-64 object-cover">
                <div class="p-4">
                    <h5 class="font-bold text-secondary-dark-brown mb-2">Interior Toko</h5>
                    <p class="text-sm text-secondary-gray-orange">Suasana nyaman dengan display produk yang menarik</p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <img src="{{ asset('assets/img/outlet-products.jpg') }}" 
                     alt="Display Produk Renjana Cashew" 
                     class="w-full h-64 object-cover">
                <div class="p-4">
                    <h5 class="font-bold text-secondary-dark-brown mb-2">Display Produk</h5>
                    <p class="text-sm text-secondary-gray-orange">Berbagai varian kacang mede tersedia lengkap</p>
                </div>
            </div>
        </div>
    </div>
        
        <!-- Video Petunjuk Arah -->
        <div class="mt-16">
            <div class="text-center mb-8">
                <h4 class="text-2xl font-bold text-secondary-dark-brown mb-4">
                    Video Petunjuk Arah ke Outlet
                </h4>
                <p class="text-secondary-gray-orange">
                    Tonton video panduan untuk menemukan outlet kami di Pakuwon Mall dengan mudah
                </p>
            </div>
            
            <div class="max-w-4xl mx-auto">
                <div class="relative bg-secondary-dark-brown rounded-2xl p-8 text-center">
                    <div class="relative bg-light rounded-xl p-12">
                        <i class="ri-play-circle-line text-6xl text-primary-gold mb-4"></i>
                        <h5 class="text-xl font-bold text-secondary-dark-brown mb-2">Video Petunjuk Arah</h5>
                        <p class="text-secondary-gray-orange mb-6">
                            Panduan lengkap menuju outlet Renjana Cashew di Pakuwon Mall Surabaya
                        </p>
                        <button class="bg-gradient-gold text-white px-8 py-3 rounded-full font-semibold hover:opacity-90 transition-opacity">
                            <i class="ri-play-line mr-2"></i>
                            Tonton Video
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Keunggulan Belanja di Renjana -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-sm font-semibold text-primary-gold tracking-wide uppercase mb-4">Keunggulan</h2>
            <h3 class="text-4xl md:text-5xl font-bold text-secondary-dark-brown mb-6">
                Mengapa Belanja di Renjana?
            </h3>
            <div class="w-24 h-1 bg-gradient-gold mx-auto"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-truck-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Pengiriman Cepat</h4>
                <p class="text-secondary-gray-orange">Free ongkir untuk pembelian di atas Rp 150.000 ke seluruh Indonesia</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-shield-check-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Garansi Kualitas</h4>
                <p class="text-secondary-gray-orange">100% uang kembali jika produk tidak sesuai ekspektasi</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-customer-service-2-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Customer Service 24/7</h4>
                <p class="text-secondary-gray-orange">Tim support siap membantu Anda kapan saja melalui berbagai channel</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-gradient-gold rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="ri-gift-line text-2xl text-white"></i>
                </div>
                <h4 class="text-xl font-bold text-secondary-dark-brown mb-3">Packaging Premium</h4>
                <p class="text-secondary-gray-orange">Kemasan eksklusif yang aman dan menarik, cocok untuk hadiah</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 bg-secondary-dark-brown text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-6">
            Siap Mencoba Kelezatan Renjana Cashew?
        </h2>
        <p class="text-xl text-gray-300 mb-8">
            Pilih platform belanja favorit Anda dan rasakan pengalaman berbelanja kacang mede premium terbaik
        </p>
        
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{ route('product') }}" class="inline-block bg-gradient-gold text-white px-8 py-4 rounded-full font-semibold hover:opacity-90 transition-opacity">
                Lihat Semua Produk
            </a>
            <a href="{{ route('contact') }}" class="inline-block border-2 border-white text-white px-8 py-4 rounded-full font-semibold hover:bg-white hover:text-secondary-dark-brown transition-colors">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>
@endsection