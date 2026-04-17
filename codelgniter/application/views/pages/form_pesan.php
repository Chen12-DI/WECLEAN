<div class="py-12 bg-gray-50">
    <div class="max-w-3xl mx-auto px-4">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-900">Formulir Pemesanan</h1>
            <p class="text-gray-500 mt-2">Isi data di bawah, kurir kami akan segera menjemput cucian Anda.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            
            <!-- Notifikasi Pesan Sukses/Gagal -->
            <?php if($this->session->flashdata('pesan') == 'sukses'): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded">
                    <p class="font-bold">Pesanan Terkirim!</p>
                    <p>Mohon tunggu sebentar, admin kami akan menghubungi via WhatsApp untuk konfirmasi penjemputan.</p>
                </div>
            <?php elseif($this->session->flashdata('pesan') == 'gagal'): ?>
                 <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded">
                    <p class="font-bold">Gagal!</p>
                    <p>Terjadi kesalahan sistem. Silakan coba lagi.</p>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('web_cus/proses_pesan') ?>" method="POST" class="space-y-6">
                <!-- Info Kontak -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fas fa-user"></i></span>
                            <input type="text" name="nama" required class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Contoh: Budi Santoso">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor WhatsApp</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400"><i class="fab fa-whatsapp"></i></span>
                            <input type="number" name="no_hp" required class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="081234567890">
                        </div>
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Penjemputan</label>
                    <div class="relative">
                        <span class="absolute top-3 left-3 text-gray-400"><i class="fas fa-map-marker-alt"></i></span>
                        <textarea name="alamat" rows="3" required class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Nama Jalan, Nomor Rumah, RT/RW, Patokan..."></textarea>
                    </div>
                </div>

                <!-- Detail Pesanan -->
                <div class="p-6 bg-blue-50 rounded-xl border border-blue-100">
                    <h3 class="font-bold text-blue-800 mb-4 border-b border-blue-200 pb-2">Detail Cucian</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Layanan</label>
                            <select name="layanan" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer">
                                <option value="Cuci Komplit">Cuci Komplit</option>
                                <option value="Cuci Kering">Cuci Kering</option>
                                <option value="Setrika Saja">Setrika Saja</option>
                                <option value="Dry Clean">Dry Clean</option>
                                <option value="Express 1 Hari">Express 1 Hari</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Perkiraan Berat (Opsional)</label>
                            <input type="number" step="0.1" name="berat" class="w-full px-4 py-3 bg-white border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition" placeholder="Contoh: 5 Kg">
                            <p class="text-xs text-gray-500 mt-1"></p>
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition transform active:scale-95">
                    Kirim Pesanan Sekarang <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </form>
        </div>
    </div>
</div>