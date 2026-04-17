
<div class="relative bg-blue-600 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[url('https://images.unsplash.com/photo-1545173168-9f1947eebb8f?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80')] bg-cover bg-center"></div>
    
    <div class="max-w-7xl mx-auto px-4 py-24 md:py-32 relative z-10 flex flex-col md:flex-row items-center justify-between">
        <div class="md:w-1/2 mb-10 md:mb-0">
            <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-6">
                Cucian Numpuk? <br>
                <span class="text-blue-200">Santai Saja!</span>
            </h1>
            <p class="text-lg text-blue-100 mb-8 max-w-lg">
                Kami jemput cucian kotormu, kami cuci dengan teknologi terbaik, dan kami antar kembali dalam keadaan rapi & wangi.
            </p>
            <div class="flex gap-4">
                <a href="<?= base_url('web_cus/pesan') ?>" class="bg-white text-blue-700 px-8 py-4 rounded-full font-bold shadow-lg hover:bg-gray-100 transition transform hover:-translate-y-1">
                    Pesan Sekarang
                </a>
                <a href="<?= base_url('web_cus/layanan') ?>" class="border-2 border-white text-white px-8 py-4 rounded-full font-bold hover:bg-white hover:text-blue-700 transition">
                    Lihat Harga
                </a>
            </div>
        </div>
      
        <div class="md:w-1/2 flex justify-center">
            <div class="bg-white p-6 rounded-3xl shadow-2xl transform rotate-3">
                <i class="fas fa-tshirt text-9xl text-blue-500"></i>
            </div>
        </div>
    </div>
</div>

<!-- Keunggulan -->
<div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-12">Kenapa Pilih WeClean Laundry?</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Box 1 -->
            <div class="p-8 border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg transition">
                <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600 text-2xl">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Antar Jemput Gratis</h3>
                <p class="text-gray-500">Tidak perlu repot keluar rumah. Kurir kami siap menjemput cucian Anda.</p>
            </div>

            <!-- Box 2 -->
            <div class="p-8 border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg transition">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-green-600 text-2xl">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Tepat Waktu</h3>
                <p class="text-gray-500">Kami menjamin cucian selesai sesuai estimasi waktu yang dijanjikan.</p>
            </div>

         
            <div class="p-8 border border-gray-100 rounded-2xl shadow-sm hover:shadow-lg transition">
                <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-purple-600 text-2xl">
                    <i class="fas fa-spray-can"></i>
                </div>
                <h3 class="text-xl font-bold mb-3">Deterjen Premium</h3>
                <p class="text-gray-500">Menggunakan deterjen ramah lingkungan yang menjaga serat kain tetap awet.</p>
            </div>
        </div>
    </div>
</div>