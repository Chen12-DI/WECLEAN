<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 text-gray-800">

    <nav class="bg-white border-b border-gray-200 px-6 py-3 flex justify-between items-center sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600 text-white p-2 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd" d="M10 1.944A11.954 11.954 0 012.166 5C2.056 5.649 2 6.319 2 7c0 5.225 3.34 9.67 8 11.317C14.66 16.67 18 12.225 18 7c0-.682-.057-1.35-.166-2.001A11.954 11.954 0 0110 1.944zM11 14a1 1 0 11-2 0 1 1 0 012 0zm0-7a1 1 0 10-2 0v3a1 1 0 102 0V7z" clip-rule="evenodd" />
                </svg>
            </div>
            <span class="font-bold text-lg text-gray-700">Panel Admin</span>
        </div>
        
        <div class="flex items-center gap-4">
            <a href="<?= base_url('web_cus') ?>" target="_blank" class="text-sm text-gray-500 hover:text-blue-600 flex items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg> 
                Lihat Website
            </a>
        
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
    
        <div class="flex flex-col md:flex-row justify-between items-end mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Daftar Pesanan Masuk</h1>
                <p class="text-gray-500 text-sm mt-1">Kelola status laundry pelanggan di sini.</p>
            </div>
            <div class="mt-4 md:mt-0 bg-blue-50 text-blue-700 px-4 py-2 rounded-lg text-sm font-bold border border-blue-100">
                Total: <?= count($pesanan) ?> Pesanan
            </div>
        </div>

        <?php if($this->session->flashdata('pesan')): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= $this->session->flashdata('pesan') ?></span>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline"><?= $this->session->flashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-bold">No</th>
                            <th class="px-6 py-4 font-bold">Pelanggan & Kontak</th>
                            <th class="px-6 py-4 font-bold">Layanan & Berat</th>
                            <th class="px-6 py-4 font-bold text-center">💰 Total Biaya</th> 
                            <th class="px-6 py-4 font-bold text-center">Status</th>
                            <th class="px-6 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(empty($pesanan)): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                    </svg>
                                    <br>
                                    Belum ada pesanan masuk.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($pesanan as $p): 
                                $total_biaya_set = !empty($p->total_bayar) && $p->total_bayar > 0;
                                $berat_aktual_set = !empty($p->berat_kg) && $p->berat_kg > 0;
                                $form_id = "form_order_" . $p->id;
                            ?>
                            <tr class="hover:bg-blue-50 transition group">
                                <td class="px-6 py-4 text-gray-400 w-10"><?= $no++ ?></td>
                                
                                <td class="px-6 py-4 align-top">
                                    <div class="font-bold text-gray-900">#<?= $p->id ?> - <?= $p->nama_pelanggan ?></div>
                                    <div class="text-xs text-gray-400 mt-1 mb-2 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <?= date('d M Y, H:i', strtotime($p->tanggal_pesan)) ?>
                                    </div>

                                    <?php
                                        $no_hp_link = (substr($p->no_hp, 0, 1) == '0') ? '62' . substr($p->no_hp, 1) : $p->no_hp;
                                        $pesan_wa = "Halo Kak " . $p->nama_pelanggan . ", status pesanan #" . $p->id . ": " . strtoupper($p->status) . ".";
                                        if($total_biaya_set) {
                                            $pesan_wa .= " Total Biaya: Rp " . number_format($p->total_bayar);
                                        }
                                    ?>
                                    
                                    <a href="https://wa.me/<?= $no_hp_link ?>?text=<?= urlencode($pesan_wa) ?>" target="_blank" 
                                        class="inline-flex items-center gap-1 bg-green-100 text-green-700 border border-green-200 px-2 py-1 rounded text-xs font-bold hover:bg-green-600 hover:text-white transition">
                                        Hubungi WA
                                    </a>
                                    
                                    <div class="mt-2 text-xs text-gray-500 bg-gray-50 p-2 rounded border border-gray-100 max-w-xs truncate" title="<?= $p->alamat ?>">
                                        <?= $p->alamat ?>
                                    </div>
                                </td>

                              
                                <td class="px-6 py-4 align-top">
                                    <div class="mb-2">
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded font-semibold border border-blue-200">
                                            <?= $p->jenis_layanan ?>
                                        </span>
                                    </div>
                                    
                               
                                    <div class="flex items-center gap-2">
                                        <input type="number" step="0.01" name="berat_kg" value="<?= $p->berat_kg ?>" form="<?= $form_id ?>"
                                               class="w-20 border border-gray-300 rounded px-2 py-1 text-sm font-bold text-center focus:ring-2 focus:ring-blue-500 outline-none" 
                                               placeholder="0.0">
                                        <span class="text-xs text-gray-500 font-medium">Kg</span>
                                    </div>
                                </td>

                           
                                <td class="px-6 py-4 text-center font-bold align-middle">
                                    <?php if ($total_biaya_set): ?>
                                        <div class="text-green-600 text-lg">
                                            <?= 'Rp ' . number_format($p->total_bayar, 0, ',', '.') ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-red-400 italic text-xs bg-red-50 px-2 py-1 rounded">Belum Hitung</span>
                                    <?php endif; ?>
                                </td>

                          
                                <td class="px-6 py-4 text-center align-top">
                                    <select name="status" form="<?= $form_id ?>" class="text-xs border rounded-lg px-2 py-2 focus:ring-2 focus:ring-blue-500 outline-none cursor-pointer w-full font-medium
                                        <?php
                                            if ($p->status == 'LUNAS' || $p->status == 'Selesai') echo 'text-green-600 border-green-200 bg-green-50';
                                            elseif ($p->status == 'Pending') echo 'text-yellow-600 border-yellow-200 bg-yellow-50';
                                            else echo 'text-gray-700 border-gray-300 bg-white';
                                        ?>">
                                        <option value="Pending" <?= $p->status == 'Pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                        <option value="Divalidasi" <?= $p->status == 'Divalidasi' ? 'selected' : '' ?>>✅ Divalidasi</option>
                                        <option value="Sedang Dicuci" <?= $p->status == 'Sedang Dicuci' ? 'selected' : '' ?>>🫧 Sedang Dicuci</option>
                                        <option value="Selesai" <?= $p->status == 'Selesai' ? 'selected' : '' ?>>📦 Selesai</option>
                                        <option value="MENUNGGU_PEMBAYARAN" <?= $p->status == 'MENUNGGU_PEMBAYARAN' ? 'selected' : '' ?>>💳 Tagih Bayar</option>
                                        <option value="LUNAS" <?= $p->status == 'LUNAS' ? 'selected' : '' ?>>💰 LUNAS</option>
                                        <option value="Diambil" <?= $p->status == 'Diambil' ? 'selected' : '' ?>>🤝 Diambil</option>
                                        <option value="Dibatalkan" <?= $p->status == 'Dibatalkan' ? 'selected' : '' ?>>❌ Dibatalkan</option>
                                    </select>
                                </td>
                                
                          
                                <td class="px-6 py-4 text-center align-top">
                                    <div class="flex flex-col gap-2 items-center w-full">

                                        <?php if ($total_biaya_set && $p->status != 'LUNAS' && $p->status != 'Dibatalkan' && $p->status != 'Diambil'): ?>
                                            <a href="<?= base_url('payment/checkout/' . $p->id) ?>" 
                                               class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded text-xs font-bold shadow-sm w-full transition flex justify-center items-center gap-1 mb-1">
                                            
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                  <path d="M4 4a2 2 0 00-2 2v1h16V6a2 2 0 00-2-2H4z" />
                                                  <path fill-rule="evenodd" d="M18 9H2v5a2 2 0 002 2h12a2 2 0 002-2V9zM4 13a1 1 0 011-1h1a1 1 0 110 2H5a1 1 0 01-1-1zm5-1a1 1 0 100 2h1a1 1 0 100-2H9z" clip-rule="evenodd" />
                                                </svg>
                                                Bayar
                                            </a>
                                        <?php endif; ?>
                                        
                                       
                                        <form id="<?= $form_id ?>" action="<?= base_url('web_admin/proses_hitung') ?>" method="POST" style="width: 100%;">
                                            <input type="hidden" name="id" value="<?= $p->id ?>">
                                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-bold shadow-sm w-full transition flex justify-center items-center gap-1">
                                               
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor">
                                                  <path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V6h5a2 2 0 012 2v7a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2h5v5.586l-1.293-1.293zM9 4a1 1 0 012 0v2H9V4z" />
                                                </svg>
                                                Simpan
                                            </button>
                                        </form>

                                        <div class="flex gap-2 justify-center w-full mt-1">
                                           
                                            <a href="<?= base_url('web_admin/cetak_nota/'.$p->id) ?>" target="_blank" 
                                               class="w-8 h-8 bg-gray-200 text-gray-700 hover:bg-gray-300 rounded flex items-center justify-center transition shadow-sm" 
                                               title="Cetak Nota">
                                           
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                                </svg>
                                            </a>

                                           
                                            <a href="<?= base_url('web_admin/hapus/'.$p->id) ?>" onclick="return confirm('Hapus pesanan ini?')" 
                                               class="w-8 h-8 bg-red-100 text-red-600 hover:bg-red-600 hover:text-white rounded flex items-center justify-center transition shadow-sm" 
                                               title="Hapus">
                                         
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>