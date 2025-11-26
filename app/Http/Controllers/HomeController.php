<?php

namespace App\Http\Controllers;

use App\Models\Menu; 
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
       
        $menus = Menu::latest()->take(6)->get();

        $hero = [
            'title' => 'Meat Ball Mart',
            'subtitle' => 'Sebagai pionir toko perlengkapan bakso, Meat Ball Mart selalu berusaha menjaga konsistensi kualitas menu dan layanan terbaik setiap harinya.',
            'button' => 'Lihat Menu',
            'image' => asset('images/hero.jpg')
        ];

        
        return view('home', compact('hero', 'menus'));
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function kontak()
    {
        return view('kontak');
    }
}
