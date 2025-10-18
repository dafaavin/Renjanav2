<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\Banner;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::latest()->get();

        $banners = Banner::where('banner_key', 'contact')
            ->first();

        // Office and factory information
        $offices = [
            [
                'type' => 'head_office',
                'name' => 'Kantor Pusat',
                'icon' => 'ri-building-line',
                'address' => 'Eastwood EW, 7, RW.15, Citraland, Kec. Sambikerep, Surabaya, Jawa Timur 60217',
                'hours' => 'Senin - Jumat: 08:00 - 17:00 WIB
Sabtu, Minggu & Hari Libur: Tutup',
                'phone' => '+62 821-8978-8920',
                'map_url' => 'https://maps.app.goo.gl/Rrzfcwx9ZUHVyAAC8',
                'whatsapp' => '+62 821-8978-8920',
            ],
            [
                'type' => 'factory',
                'name' => 'Outlet',
                'icon' => 'ri-building-line',
                'address' => 'Pakuwon Mall Surabaya
Jl. Puncak Indah Lontar No. 2
Surabaya, Jawa Timur',
                'hours' => 'Senin - Jumat: 07:00 - 16:00 WIB
Sabtu: 07:00 - 14:00 WIB',
                'phone' => '+62 821-8978-8920',
                'email' => 'Renjanacashew@gmail.com',
                'map_url' => 'https://maps.app.goo.gl/WQYwQYuv1VHybUUh8',
            ]
        ];

        // Social media information
        $socialMedia = [
            [
                'platform' => 'Instagram',
                'icon' => 'ri-instagram-line',
                'username' => '@renjanacashew',
                'url' => 'https://instagram.com/renjanacashew',
                'color_from' => 'purple-600',
                'color_to' => 'pink-600',
                'followers' => '25.5K followers',
            ],
            [
                'platform' => 'TikTok',
                'icon' => 'ri-tiktok-line',
                'username' => '@renjanacashew',
                'url' => 'https://tiktok.com/@renjana.cashew',
                'color_from' => 'black',
                'color_to' => 'black',
                'followers' => '15.2K followers',
            ],
            [
                'platform' => 'Facebook',
                'icon' => 'ri-facebook-line',
                'username' => 'Renjana Cashew',
                'url' => 'https://facebook.com/renjanacashew',
                'color_from' => 'blue-600',
                'color_to' => 'blue-600',
                'followers' => '12.8K followers',
            ],
            [
                'platform' => 'YouTube',
                'icon' => 'ri-youtube-line',
                'username' => 'Renjana Cashew',
                'url' => 'https://youtube.com/@renjanacashew',
                'color_from' => 'red-600',
                'color_to' => 'red-600',
                'followers' => '8.7K subscribers',
            ]
        ];

        return view('contact', compact('contacts', 'offices', 'socialMedia', 'banners'));
    }
}
