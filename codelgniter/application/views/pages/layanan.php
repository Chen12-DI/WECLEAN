<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Daftar Layanan & Harga</h2>
        <p class="text-gray-500 mb-12 max-w-2xl mx-auto">Pilih layanan yang sesuai dengan kebutuhan Anda. Harga transparan tanpa biaya tersembunyi.</p>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Paket 1 -->
            <div class="border border-gray-200 rounded-2xl p-8 hover:border-blue-500 hover:shadow-xl transition relative overflow-hidden group">
                <div class="absolute top-0 right-0 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg">POPULER</div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Cuci Komplit</h3>
                <p class="text-gray-500 text-sm mb-6">Cuci, Kering, Setrika, Wangi</p>
                <div class="text-4xl font-bold text-blue-600 mb-6">Rp 6.000 <span class="text-sm text-gray-400 font-normal">/kg</span></div>
                <ul class="text-left space-y-3 mb-8 text-gray-600 text-sm">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Pakaian Bersih & Wangi</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Setrika Uap Rapi</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Packing Plastik Rapi</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Selesai 2-3 Hari</li>
                </ul>
                <a href="<?= base_url('web_cus/pesan') ?>" class="block w-full py-3 border-2 border-blue-600 text-blue-600 font-bold rounded-xl hover:bg-blue-600 hover:text-white transition">Pesan Ini</a>
            </div>

            <!-- Paket 2 -->
            <div class="border border-gray-200 rounded-2xl p-8 hover:border-blue-500 hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Cuci Kering</h3>
                <p class="text-gray-500 text-sm mb-6">Tanpa Setrika (Lipat Saja)</p>
                <div class="text-4xl font-bold text-gray-800 mb-6">Rp 4.000 <span class="text-sm text-gray-400 font-normal">/kg</span></div>
                <ul class="text-left space-y-3 mb-8 text-gray-600 text-sm">
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Pakaian Bersih</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Sudah Dikeringkan</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Lipat Rapi</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Selesai 1-2 Hari</li>
                </ul>
                <a href="<?= base_url('web_cus/pesan') ?>" class="block w-full py-3 border-2 border-gray-800 text-gray-800 font-bold rounded-xl hover:bg-gray-800 hover:text-white transition">Pesan Ini</a>
            </div>

            <!-- Paket 3 -->
            <div class="border border-gray-200 rounded-2xl p-8 hover:border-blue-500 hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-gray-800 mb-2">Express 1 Hari</h3>
                <p class="text-gray-500 text-sm mb-6">Butuh Cepat? Paket Kilat!</p>
                <div class="text-4xl font-bold text-gray-800 mb-6">Rp 10.000 <span class="text-sm text-gray-400 font-normal">/kg</span></div>
                <ul class="text-left space-y-3 mb-8 text-gray-600 text-sm">
                    <li class="flex items-center gap-2"><i class="fas fa-bolt text-yellow-500"></i> Selesai Besok</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Layanan Prioritas</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Cuci Komplit</li>
                    <li class="flex items-center gap-2"><i class="fas fa-check text-green-500"></i> Antar Jemput Khusus</li>
                </ul>
                <a href="<?= base_url('web_cus/pesan') ?>" class="block w-full py-3 border-2 border-gray-800 text-gray-800 font-bold rounded-xl hover:bg-gray-800 hover:text-white transition">Pesan Ini</a>
            </div>
        </div>
    </div>
</div>