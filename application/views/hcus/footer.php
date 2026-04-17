</div> 

   
    <footer class="bg-gray-900 text-white pt-12 pb-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
       
            <div>
                <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                    <i class="fas fa-tshirt text-blue-400"></i> WeClean Laundry
                </h3>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Solusi laundry profesional untuk pakaian kesayangan Anda. 
                    Bersih, wangi, rapi, dan tepat waktu.
                </p>
            </div>
            
        
            <div>
                <h4 class="text-lg font-bold mb-4">Link Cepat</h4>
                <ul class="space-y-2 text-gray-400 text-sm">
                    <li><a href="<?= base_url('web_cus') ?>" class="hover:text-blue-400 transition">Beranda</a></li>
                    <li><a href="<?= base_url('web_cus/layanan') ?>" class="hover:text-blue-400 transition">Daftar Harga</a></li>
                    <li><a href="<?= base_url('web_cus/cek_status') ?>" class="hover:text-blue-400 transition">Lacak Pesanan</a></li>
                </ul>
            </div>

           
            <div>
                <h4 class="text-lg font-bold mb-4">Hubungi Kami</h4>
                <ul class="space-y-3 text-gray-400 text-sm">
                    <li class="flex items-center gap-2"><i class="fab fa-whatsapp text-green-500 text-lg"></i> 0812-3456-7890</li>
                    <li class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-red-500 text-lg"></i> Jl. Mawar No. 10, Jakarta</li>
                    <li class="flex items-center gap-2"><i class="fas fa-clock text-yellow-500 text-lg"></i> Senin - Sabtu (08.00 - 20.00)</li>
                </ul>
            </div>
        </div>
        
        <div class="border-t border-gray-800 pt-8 text-center text-gray-500 text-sm">
            &copy; <?= date('Y') ?> WeClean Laundry System. All Rights Reserved.
        </div>
    </footer>

</body>
</html>