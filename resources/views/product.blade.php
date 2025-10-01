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

