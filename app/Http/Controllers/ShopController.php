<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Banner;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $onlineShops = Shop::latest()->get();

        $banners = Banner::where('banner_key', 'shop')
            ->first();

        // Offline shop data
        $offlineShop = [
            'name' => 'Renjana Cashew Store',
            'location' => 'Outlet Resmi Pakuwon Mall',
            'address' => 'Pakuwon Mall, Lantai 2 Unit 2A-15, Jl. Puncak Indah Lontar No. 2, Surabaya, Jawa Timur 60216',
            'hours' => 'Setiap Hari: 10:00 - 22:00 WIB',
            'phone' => '+62 821-8978-8920',
            'whatsapp' => '+62 821-8978-8920',
            'gallery' => [
                [
                    'image' => 'assets/img/shop/1.jpeg',
                    'title' => 'Renjana Outlet',
                    // 'description' => 'Lokasi strategis di Pakuwon Mall dengan akses mudah'
                ],
                [
                    'image' => 'assets/img/shop/2.jpeg',
                    'title' => 'Renjana Outlet',
                    // 'description' => 'Suasana nyaman dengan display produk yang menarik'
                ],
                [
                    'image' => 'assets/img/shop/3.jpeg',
                    'title' => 'Renjana Outlet',
                    // 'description' => 'Berbagai varian kacang mede tersedia lengkap'
                ]
            ],
            'video' => 'assets/img/outlet-arah-1.mov'
        ];

        return view('shop', compact('onlineShops', 'offlineShop', 'banners'));
    }
}
