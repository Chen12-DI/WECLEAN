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
                <i class="fas fa-history"></i>
            </div>
            <span class="font-bold text-lg text-gray-700">Riwayat Transaksi</span>
        </div>
        
       
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-8">
    
    
        <div class="flex flex-col md:flex-row justify-between items-end mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Arsip Pesanan Selesai</h1>
                <p class="text-gray-500 text-sm mt-1">Data pesanan yang sudah LUNAS, Selesai, atau Diambil.</p>
            </div>
            
            <div class="flex gap-4 mt-4 md:mt-0">
                <div class="bg-white border border-gray-200 px-4 py-2 rounded-lg text-sm shadow-sm">
                    <span class="text-gray-500 block text-xs">Total Transaksi</span>
                    <span class="font-bold text-gray-800 text-lg"><?= count($riwayat) ?></span>
                </div>
                <div class="bg-green-50 border border-green-200 px-4 py-2 rounded-lg text-sm shadow-sm">
                    <span class="text-green-600 block text-xs font-semibold">Total Pemasukan</span>
                    <span class="font-bold text-green-700 text-lg">Rp <?= number_format($total_omset, 0, ',', '.') ?></span>
                </div>
            </div>
        </div>

       
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-4 font-bold">No</th>
                            <th class="px-6 py-4 font-bold">Tgl Update</th>
                            <th class="px-6 py-4 font-bold">Pelanggan</th>
                            <th class="px-6 py-4 font-bold">Layanan & Berat</th>
                            <th class="px-6 py-4 font-bold text-right">Nominal</th>
                            <th class="px-6 py-4 font-bold text-center">Status Akhir</th>
                            <th class="px-6 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php if(empty($riwayat)): ?>
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                                    <i class="fas fa-archive text-4xl mb-3 opacity-30"></i><br>
                                    Belum ada riwayat transaksi.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach($riwayat as $r): ?>
                            <tr class="hover:bg-blue-50 transition">
                                <td class="px-6 py-4 text-gray-400"><?= $no++ ?></td>
                                <td class="px-6 py-4">
                                    <div class="text-gray-800 font-medium"><?= date('d/m/Y', strtotime($r->tgl_update)) ?></div>
                                    <small class="text-gray-500"><?= date('H:i', strtotime($r->tgl_update)) ?> WIB</small>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-gray-900">#<?= $r->id ?> - <?= $r->nama_pelanggan ?></div>
                                    <div class="text-xs text-gray-500 mt-1"><?= $r->no_hp ?></div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-block bg-blue-50 text-blue-700 px-2 py-1 rounded text-xs font-semibold border border-blue-100">
                                        <?= $r->jenis_layanan ?>
                                    </span>
                                    <div class="text-gray-600 text-xs mt-1 font-medium">
                                        <?= $r->berat_kg ?> Kg
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-green-600">
                                    Rp <?= number_format($r->total_bayar, 0, ',', '.') ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <?php
                                        $badge_color = 'bg-gray-100 text-gray-600 border-gray-200';
                                        if ($r->status == 'LUNAS' || $r->status == 'Diambil') {
                                            $badge_color = 'bg-green-100 text-green-700 border-green-200';
                                        } elseif ($r->status == 'Selesai') {
                                            $badge_color = 'bg-blue-100 text-blue-700 border-blue-200';
                                        } elseif ($r->status == 'Dibatalkan') {
                                            $badge_color = 'bg-red-100 text-red-700 border-red-200';
                                        }
                                    ?>
                                    <span class="<?= $badge_color ?> px-3 py-1 rounded-full text-xs font-bold border inline-block">
                                        <?= strtoupper($r->status) ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                  
                                    <a href="<?= base_url('web_admin/cetak_nota/'.$r->id) ?>" target="_blank" 
                                       class="text-gray-400 hover:text-gray-800 p-2 transition" title="Cetak Ulang Nota">
                                       <i class="fas fa-print text-lg"></i>
                                    </a>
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