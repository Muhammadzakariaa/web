<?= $this->extend('Admin/layout') ?>

<?= $this->section('content') ?>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }
</style>

<div class="p-8 w-full bg-gray-50 min-h-screen">
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">Total Lokasi</p>
                <h3 class="text-2xl font-bold text-gray-800">1,248</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-comment-dots"></i>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">Review Masuk</p>
                <h3 class="text-2xl font-bold text-gray-800">850</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">User Aktif</p>
                <h3 class="text-2xl font-bold text-gray-800">3,120</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
            <div class="w-12 h-12 bg-red-100 text-red-600 rounded-xl flex items-center justify-center text-xl">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <p class="text-sm text-gray-400 font-medium uppercase tracking-wider">Pending</p>
                <h3 class="text-2xl font-bold text-gray-800">14</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-white">
                    <h3 class="font-bold text-gray-700">Ulasan Butuh Moderasi</h3>
                    <a href="#" class="text-orange-500 text-sm font-semibold hover:underline">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-400 text-[10px] uppercase tracking-widest font-bold">
                            <tr>
                                <th class="px-6 py-4 text-center">Rating</th>
                                <th class="px-6 py-4">Reviewer</th>
                                <th class="px-6 py-4">Tempat</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="px-6 py-4 text-center text-yellow-500 font-bold">⭐ 4.0</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-800 text-sm">Budi Santoso</div>
                                    <div class="text-gray-500 italic text-xs leading-relaxed truncate w-48">"Satenya enak bgt tapi antrinya..."</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">Sate Madura Cak Muiz</td>
                                <td class="px-6 py-4 text-right">
                                    <button class="text-green-500 hover:bg-green-50 p-2 rounded-lg mr-1"><i class="fas fa-check"></i></button>
                                    <button class="text-red-400 hover:bg-red-50 p-2 rounded-lg"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-700 mb-4 text-sm uppercase tracking-wider flex items-center gap-2">
                    <i class="fas fa-fire text-orange-500"></i> Terpopuler
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Baso Aci Akang</span>
                        <span class="text-[10px] bg-orange-100 text-orange-600 px-2 py-1 rounded-full font-bold">1.2k views</span>
                    </div>
                    <div class="flex items-center justify-between border-t pt-4 border-gray-50">
                        <span class="text-sm font-medium text-gray-700">Kopi Kenangan</span>
                        <span class="text-[10px] bg-orange-100 text-orange-600 px-2 py-1 rounded-full font-bold">980 views</span>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-red-600 p-6 rounded-2xl shadow-lg text-white">
                <h4 class="font-bold mb-2 flex items-center gap-2">💡 Info</h4>
                <p class="text-xs opacity-90 leading-relaxed">Ada 14 laporan lokasi tutup yang perlu divalidasi hari ini.</p>
                <button class="mt-4 w-full bg-white text-orange-600 py-2 rounded-xl text-xs font-bold hover:bg-orange-50 transition">Cek Sekarang</button>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>