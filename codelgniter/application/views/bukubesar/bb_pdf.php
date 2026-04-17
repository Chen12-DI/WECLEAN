<!DOCTYPE html>
<html>
<head>
    <title>Buku Besar - <?php echo $judul; ?></title>
    <style>
        /* Mengadopsi CSS dari template Neraca Saldo */
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .table-container { width: 100%; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px 8px; } /* Padding dikurangi sedikit agar lebih padat */
        th { background-color: #f2f2f2; text-align: center; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .bg-danger { background-color: #dc3545; color: white; }
        
        /* Header Laporan */
        .company-name { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 0px; }
        .report-title { font-size: 14px; text-align: center; margin-bottom: 5px; }
        .report-period { font-size: 12px; text-align: center; margin-bottom: 20px; }
        
        /* Style Tambahan untuk Buku Besar */
        .akun-header { 
            background-color: #e8f4fd; 
            font-weight: bold; 
            font-size: 11pt; 
            border-bottom: none; 
            border-top: 2px solid #000; /* Pemisah visual antar Akun */
        }
        .saldo-akhir {
            border-top: 2px solid #2980b9 !important;
            font-weight: bold;
            background-color: #f8f8f8;
        }
        .saldo-awal {
            font-style: italic;
        }
    </style>
</head>
<body>

    <div class="company-name">
        <?php echo isset($nama_perusahaan) ? $nama_perusahaan : 'Nama Perusahaan Anda'; ?> 
    </div>
    <div class="report-title">
        LAPORAN BUKU BESAR
    </div>
    <div class="report-period">
        Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
    </div>
    <div class="table-container">
        
        <?php 
        if (empty($laporan)): ?>
            <p class="text-center">Data Buku Besar tidak ditemukan untuk periode ini.</p>
        <?php else: 
            // Variabel untuk menghitung TOTAL KESELURUHAN (TOTAL DEBIT/KREDIT KESELURUHAN)
            $grand_total_debit = 0;
            $grand_total_kredit = 0;

            // ===============================================
            // KELOMPOKKAN DATA BERDASARKAN ID_TIPEAKUN
            // ===============================================
            $grouped = [];
            foreach ($laporan as $row) {
                $grouped[$row->id_tipeakun]['nama_tipeakun'] = $row->nama_tipeakun;
                $grouped[$row->id_tipeakun]['data'][] = $row;
            }
            
            // LOOPING SETIAP AKUN
            foreach ($grouped as $id_akun => $akun_data):
                $nama_tipeakun = $akun_data['nama_tipeakun'];
                $transaksi = $akun_data['data'];
                $saldo = 0; // Saldo awal dimulai dari 0 (asumsi: tidak ada perhitungan saldo awal s/d tgl_awal)
                
                $akun_debit_total = 0; // Total Debit untuk 1 Akun ini
                $akun_kredit_total = 0; // Total Kredit untuk 1 Akun ini
        ?>
        
        <table>
            <thead>
                <tr>
                    <td colspan="5" class="akun-header">
                        AKUN: <?php echo $id_akun . ' - ' . $nama_tipeakun; ?>
                    </td>
                </tr>
                <tr class="table-head">
                    <th width="10%">Tanggal</th>
                    <th width="40%">Keterangan</th>
                    <th width="15%" class="text-end">Debit</th>
                    <th width="15%" class="text-end">Kredit</th>
                    <th width="20%" class="text-end">Saldo</th>
                </tr>
            </thead>
            <tbody>
                <tr class="saldo-awal">
                    <td colspan="3" class="text-end">Saldo Awal</td>
                    <td class="text-end"></td>
                    <td class="text-end">
                        <?php echo number_format($saldo, 0, ',', '.'); ?>
                    </td>
                </tr>

                <?php foreach ($transaksi as $j): 
                    $akun_debit_total += $j->debit;
                    $akun_kredit_total += $j->kredit;
                ?>
                    <tr>
                        <td><?php echo date('d-m-Y', strtotime($j->tanggal)); ?></td>
                        <td><?php echo $j->keterangan; ?></td>
                        <td class="text-end"><?php echo number_format($j->debit, 0, ',', '.'); ?></td>
                        <td class="text-end"><?php echo number_format($j->kredit, 0, ',', '.'); ?></td>

                        <?php 
                        // Hitung saldo berjalan
                        $saldo = $saldo + $j->debit - $j->kredit;
                        ?>
                        <td class="text-end"><?php echo number_format($saldo, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>

                <tr class="saldo-akhir">
                    <td colspan="2" class="text-end">TOTAL DEBIT/KREDIT</td>
                    <td class="text-end"><?php echo number_format($akun_debit_total, 0, ',', '.'); ?></td>
                    <td class="text-end"><?php echo number_format($akun_kredit_total, 0, ',', '.'); ?></td>
                    <td class="text-end"><?php echo number_format($saldo, 0, ',', '.'); ?></td>
                </tr>
            </tbody>
        </table>

        <?php 
            // Akumulasi Grand Total
            $grand_total_debit += $akun_debit_total;
            $grand_total_kredit += $akun_kredit_total;
            endforeach; 
        ?>

        <table style="margin-top: 15px;">
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end"> TOTAL SELURUH TRANSAKSI</th>
                    <th class="text-end">
                        <?php echo number_format($grand_total_debit, 0, ',', '.'); ?>
                    </th>
                    <th class="text-end">
                        <?php echo number_format($grand_total_kredit, 0, ',', '.'); ?>
                    </th>
                </tr>
                <?php if ($grand_total_debit != $grand_total_kredit): ?>
                    <tr>
                        <th colspan="5" class="text-center bg-danger">
                            TRANSAKSI TIDAK SEIMBANG! (Pastikan semua jurnal telah di-input dengan benar)
                        </th>
                    </tr>
                <?php endif; ?>
            </tfoot>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>