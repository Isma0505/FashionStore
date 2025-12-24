<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;

class ServiceController extends Controller
{
    public function index()
    {
        $faqs = [
            [
                'question' => 'Bagaimana cara menambahkan produk baru?',
                'answer' => 'Klik menu "Produk" di sidebar, lalu klik tombol "Tambah Produk". Isi form dengan detail produk dan upload foto produk.'
            ],
            [
                'question' => 'Bagaimana proses pesanan bekerja?',
                'answer' => 'Ketika pelanggan checkout, pesanan akan masuk ke menu "Pesanan". Anda akan menerima notifikasi WhatsApp dari pelanggan dengan detail pesanan.'
            ],
            [
                'question' => 'Bagaimana cara mengubah status pesanan?',
                'answer' => 'Buka detail pesanan di menu "Pesanan", lalu ubah status sesuai progres pesanan (Menunggu Pembayaran, Diproses, Dikirim, Selesai).'
            ],
            [
                'question' => 'Metode pembayaran apa yang tersedia?',
                'answer' => 'Pelanggan dapat memilih QRIS, E-Wallet, atau Transfer Bank. Detail pembayaran dikirim via WhatsApp ke nomor Anda.'
            ],
            [
                'question' => 'Bagaimana cara mengedit profil UMKM?',
                'answer' => 'Klik menu "Profil UMKM" di sidebar untuk mengubah nama usaha, alamat, kontak, dan logo.'
            ],
        ];

        return view('umkm.service', compact('faqs'));
    }
}
