<div class="py-16 bg-gray-50 min-h-[60vh]">
    <div class="max-w-2xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Lacak Status Cucian</h2>
        <p class="text-gray-500 mb-8">Masukkan nomor WhatsApp Anda untuk melihat status pesanan terbaru.</p>

        <!-- Form Pencarian -->
        <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 mb-8">
            <form action="" method="POST" class="flex gap-2"> 
                <input type="text" name="kode_resi" class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: 08123456789" required>
                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-700 transition">
                    <i class="fas fa-search"></i> Cek
                </button>
            </form>
        </div>

        <!-- Hasil Pencarian -->
        <?php if(isset($hasil_tracking)): ?>
            <?php if($hasil_tracking): ?>
                <div class="bg-white rounded-xl shadow-md border-l-4 border-blue-500 overflow-hidden text-left animate-fade-in-up">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row justify-between items-start mb-4 gap-2">
                            <div>
                                <h3 class="font-bold text-lg text-gray-800">Pesanan a.n <?= $hasil_tracking->nama_pelanggan ?></h3>
                                <p class="text-sm text-gray-500"><?= $hasil_tracking->jenis_layanan ?> - <?= date('d M Y', strtotime($hasil_tracking->tanggal_pesan)) ?></p>
                            </div>
                            <?php 
                                $statusColor = 'bg-gray-100 text-gray-700';
                                $st = $hasil_tracking->status; // Singkat variabel
                                
                                if($st == 'Pending') $statusColor = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                elseif($st == 'Divalidasi') $statusColor = 'bg-blue-100 text-blue-700 border-blue-200';
                                elseif($st == 'Sedang Dicuci') $statusColor = 'bg-purple-100 text-purple-700 border-purple-200';
                                elseif($st == 'Selesai' || $st == 'LUNAS' || $st == 'Diambil') $statusColor = 'bg-green-100 text-green-700 border-green-200';
                                elseif($st == 'MENUNGGU_PEMBAYARAN') $statusColor = 'bg-orange-100 text-orange-700 border-orange-200 animate-pulse';
                                elseif($st == 'Dibatalkan') $statusColor = 'bg-red-100 text-red-700 border-red-200';
                            ?>
                            <span class="px-3 py-1 <?= $statusColor ?> rounded-full text-xs font-bold border">
                                <?= $st ?>
                            </span>
                        </div>
                        
                        <!-- Progress Bar Visual -->
                        <div class="relative pt-1 mb-6">
                            <div class="flex mb-2 items-center justify-between">
                                <div><span class="text-xs font-semibold inline-block text-blue-600">Proses</span></div>
                                <div class="text-right"><span class="text-xs font-semibold inline-block text-blue-600"><?= $st ?></span></div>
                            </div>
                            <div class="overflow-hidden h-2 mb-2 text-xs flex rounded bg-blue-200">
                                <?php 
                                    $width = '10%';
                                    if($st == 'Pending') $width = '10%';
                                    if($st == 'Divalidasi') $width = '35%';
                                    if($st == 'Sedang Dicuci') $width = '65%';
                                    if($st == 'MENUNGGU_PEMBAYARAN') $width = '85%'; // Hampir selesai, tinggal bayar
                                    if($st == 'Selesai' || $st == 'LUNAS' || $st == 'Diambil') $width = '100%';
                                    if($st == 'Dibatalkan') $width = '0%';
                                ?>
                                <div style="width: <?= $width ?>" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-blue-500 transition-all duration-1000"></div>
                            </div>
                        </div>

                        <!-- AREA TOMBOL BAYAR (HANYA MUNCUL JIKA MENUNGGU PEMBAYARAN) -->
                        <?php if($st == 'MENUNGGU_PEMBAYARAN'): ?>
                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6 text-center mb-4">
                                <div class="text-orange-800 font-bold mb-2">Tagihan Anda Siap Dibayar</div>
                                <div class="text-3xl font-bold text-gray-800 mb-4">
                                    Rp <?= number_format($hasil_tracking->total_bayar, 0, ',', '.') ?>
                                </div>
                                <a href="<?= base_url('payment/checkout/' . $hasil_tracking->id) ?>" 
                                   class="inline-flex items-center justify-center bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-full shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                                    <i class="fas fa-wallet mr-2"></i> BAYAR SEKARANG
                                </a>
                                <p class="text-xs text-orange-600 mt-3">Pembayaran aman via Microservice C#</p>
                            </div>
                        <?php endif; ?>
                        
                        <p class="text-xs text-gray-400 mt-2 text-right italic">
                            <?php 
                                if (!empty($hasil_tracking->tgl_update)) {
                                    $waktu_tampil = $hasil_tracking->tgl_update;
                                    $label = "Terakhir diupdate";
                                } else {
                                    $waktu_tampil = $hasil_tracking->tanggal_pesan;
                                    $label = "Waktu Pemesanan";
                                }
                            ?>
                            <?= $label ?>: <?= date('d M Y, H:i', strtotime($waktu_tampil)) ?> WIB
                        </p>
                    </div>
                </div>
            <?php else: ?>
                <div class="bg-red-50 text-red-600 p-6 rounded-xl border border-red-200 flex flex-col items-center">
                    <i class="fas fa-search-minus text-4xl mb-2 opacity-50"></i>
                    <p class="font-bold">Data tidak ditemukan.</p>
                    <p class="text-sm">Pastikan nomor WhatsApp yang dimasukkan sudah benar.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>