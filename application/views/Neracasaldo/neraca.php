    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="table-container">
    <div class="table-header" style="text-align: center; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <h2 style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 5px;">
            <?php echo $this->session->userdata('nama_perusahaan'); ?>
        </h2>
        <h3 style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 5px;">LAPORAN POSISI KEUANGAN (NERACA)</h3>
        <p style="color: #95a5a6; font-size: 0.9rem;">
            Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
        </p>
    </div>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px; padding: 20px;">
        
        <div style="flex: 1; min-width: 300px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #3498db; color: white;">
                        <th colspan="2" style="padding: 10px; text-align: left;">ASET</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="2" style="height: 10px;"></td></tr>
                    <?php 
                    $total_aset = 0;
                    foreach ($semua_akun['list'] as $row) {
                        // Ambil akun dengan kode awal '1' (Aset)
                        if (substr($row->id_tipeakun, 0, 1) == '1') { 
                            $saldo = $row->debit_ns - $row->kredit_ns;
                            $total_aset += $saldo;
                    ?>
                        <tr>
                            <td style="padding: 8px; border-bottom: 1px solid #eee; color: #555;">
                                <?php echo $row->nama_tipeakun; ?>
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right; font-weight: 500;">
                                Rp <?php echo number_format($saldo, 0, ',', '.'); ?>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } 
                    ?>
                    
                    <tr><td colspan="2" style="height: 20px;"></td></tr>
                </tbody>
                <tfoot>
                    <tr style="background-color: #ecf0f1; font-weight: bold; color: #2c3e50;">
                        <td style="padding: 12px;">TOTAL ASET</td>
                        <td style="padding: 12px; text-align: right; border-top: 2px solid #bdc3c7;">
                            Rp <?php echo number_format($total_aset, 0, ',', '.'); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div style="flex: 1; min-width: 300px;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background-color: #3498db; color: white;">
                        <th colspan="2" style="padding: 10px; text-align: left;">KEWAJIBAN DAN EKUITAS</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="2" style="padding: 10px 8px 5px; font-weight: bold; color: #34495e; text-transform: uppercase; font-size: 0.85rem;">
                            Kewajiban (Liabilitas)
                        </td>
                    </tr>
                    <?php 
                    $total_kewajiban = 0;
                    foreach ($semua_akun['list'] as $row) {
                        // Ambil akun dengan kode awal '2' (Kewajiban)
                        if (substr($row->id_tipeakun, 0, 1) == '2') { 
                            $saldo = $row->kredit_ns - $row->debit_ns;
                            $total_kewajiban += $saldo;
                    ?>
                        <tr>
                            <td style="padding: 8px 8px 8px 25px; border-bottom: 1px solid #eee; color: #555;">
                                <?php echo $row->nama_tipeakun; ?>
                            </td>
                            <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">
                                Rp <?php echo number_format($saldo, 0, ',', '.'); ?>
                            </td>
                        </tr>
                    <?php 
                        } 
                    } 
                    ?>
                    <tr style="font-weight: bold; color: #7f8c8d; background-color: #fdfdfd;">
                        <td style="padding: 8px 8px 8px 25px;">Total Kewajiban</td>
                        <td style="padding: 8px; text-align: right; border-top: 1px solid #ddd;">
                            Rp <?php echo number_format($total_kewajiban, 0, ',', '.'); ?>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" style="padding: 15px 8px 5px; font-weight: bold; color: #34495e; text-transform: uppercase; font-size: 0.85rem;">
                            Ekuitas (Modal)
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 8px 8px 8px 25px; border-bottom: 1px solid #eee; color: #555;">
                            Modal Akhir Pemilik
                        </td>
                        <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;">
                            Rp <?php echo number_format($modal_akhir, 0, ',', '.'); ?>
                        </td>
                    </tr>
                    <tr style="font-weight: bold; color: #7f8c8d; background-color: #fdfdfd;">
                        <td style="padding: 8px 8px 8px 25px;">Total Ekuitas</td>
                        <td style="padding: 8px; text-align: right; border-top: 1px solid #ddd;">
                            Rp <?php echo number_format($modal_akhir, 0, ',', '.'); ?>
                        </td>
                    </tr>

                    <tr><td colspan="2" style="height: 20px;"></td></tr>
                </tbody>
                <tfoot>
                    <tr style="background-color: #ecf0f1; font-weight: bold; color: #2c3e50;">
                        <td style="padding: 12px;">TOTAL KEWAJIBAN & EKUITAS</td>
                        <td style="padding: 12px; text-align: right; border-top: 2px solid #bdc3c7;">
                            Rp <?php echo number_format($total_kewajiban + $modal_akhir, 0, ',', '.'); ?>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <?php 
    $total_pasiva = $total_kewajiban + $modal_akhir;
    $selisih = $total_aset - $total_pasiva;
    ?>
    
    <?php if ($selisih != 0): ?>
        <div style="margin: 0 20px 20px; padding: 15px; background-color: #e74c3c; color: white; text-align: center; border-radius: 5px; font-weight: bold;">
            ⚠️ NERACA TIDAK SEIMBANG! Selisih: Rp <?php echo number_format(abs($selisih), 0, ',', '.'); ?>
        </div>
    <?php else: ?>
        
    <?php endif; ?>

    <div class="form-actions" style="padding: 20px; border-top: 1px solid #eee;">
        <a href="<?php echo base_url('neracasaldo/neraca'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Filter
        </a>
        <a href="<?php echo base_url('neracasaldo/cetak_neraca_pdf/' . $tgl_awal . '/' . $tgl_akhir); ?>" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>