<link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">

<div class="table-container">
    <!-- HEADER LAPORAN (SAMA DENGAN NERACA) -->
    <div class="table-header" style="text-align: center; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <h2 style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 5px;">
            <?php echo $this->session->userdata('nama_perusahaan'); ?>
        </h2>
        <h3 style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 5px;">LAPORAN PERUBAHAN MODAL</h3>
        <p style="color: #95a5a6; font-size: 0.9rem;">
            Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
        </p>
    </div>
    
    <!-- KONTEN TABEL -->
    <div style="padding: 30px; max-width: 900px; margin: 0 auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #3498db; color: white;">
                    <th style="padding: 12px; text-align: left; width: 60%;">KETERANGAN</th>
                    <th style="padding: 12px; text-align: right; width: 40%;">JUMLAH</th>
                </tr>
            </thead>
            <tbody>
                <!-- Spacer -->
                <tr><td colspan="2" style="height: 20px;"></td></tr>

                <!-- MODAL AWAL -->
                <tr>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; font-weight: bold; color: #2c3e50; font-size: 1rem;">
                        Modal Awal
                    </td>
                    <td style="padding: 12px; border-bottom: 1px solid #eee; text-align: right; font-weight: bold; color: #2c3e50; font-size: 1rem;">
                        Rp <?php echo number_format($modal['modal_awal'], 0, ',', '.'); ?>
                    </td>
                </tr>
                
                <!-- Section Perubahan -->
                <tr>
                    <td colspan="2" style="padding: 15px 8px 5px; font-weight: bold; color: #7f8c8d; text-transform: uppercase; font-size: 0.85rem;">
                        Penambahan / (Pengurangan) Modal
                    </td>
                </tr>

                <!-- Setoran Modal -->
                <tr>
                    <td style="padding: 8px 8px 8px 30px; border-bottom: 1px solid #eee; color: #555;">
                        Setoran Modal (Investasi)
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right; color: #27ae60;">
                        + Rp <?php echo number_format($modal['setoran_modal'], 0, ',', '.'); ?>
                    </td>
                </tr>

                <!-- Laba Bersih -->
                <tr>
                    <td style="padding: 8px 8px 8px 30px; border-bottom: 1px solid #eee; color: #555;">
                        Laba Bersih Tahun Berjalan
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right; color: #27ae60;">
                        + Rp <?php echo number_format($modal['laba_bersih'], 0, ',', '.'); ?>
                    </td>
                </tr>

                <!-- Prive -->
                <tr>
                    <td style="padding: 8px 8px 8px 30px; border-bottom: 1px solid #eee; color: #555;">
                        Prive (Penarikan Pemilik)
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right; color: #e74c3c;">
                        (Rp <?php echo number_format($modal['prive'], 0, ',', '.'); ?>)
                    </td>
                </tr>
                
                <!-- Hitung Kenaikan/Penurunan -->
                <?php 
                    $kenaikan = $modal['setoran_modal'] + $modal['laba_bersih'] - $modal['prive'];
                    $color_kenaikan = $kenaikan >= 0 ? '#27ae60' : '#e74c3c';
                    $tanda = $kenaikan >= 0 ? '+' : '';
                ?>

                <!-- Baris Kenaikan Bersih -->
                <tr style="background-color: #fdfdfd;">
                    <td style="padding: 10px; font-weight: 600; color: #34495e;">
                        Kenaikan (Penurunan) Bersih
                    </td>
                    <td style="padding: 10px; text-align: right; font-weight: 600; color: <?php echo $color_kenaikan; ?>; border-top: 1px solid #bdc3c7;">
                        <?php echo $tanda; ?> Rp <?php echo number_format($kenaikan, 0, ',', '.'); ?>
                    </td>
                </tr>
                
                <tr><td colspan="2" style="height: 20px;"></td></tr>
            </tbody>
            
            <tfoot>
                <tr style="background-color: #ecf0f1; color: #2c3e50;">
                    <td style="padding: 15px; font-weight: bold; font-size: 1.1rem;">
                        MODAL AKHIR
                    </td>
                    <td style="padding: 15px; text-align: right; font-weight: bold; font-size: 1.1rem; border-top: 2px solid #bdc3c7; border-bottom: 3px double #bdc3c7;">
                        Rp <?php echo number_format($modal['modal_akhir'], 0, ',', '.'); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    
    <div class="form-actions" style="padding: 20px; border-top: 1px solid #eee; background-color: #fff;">
        <a href="<?php echo base_url('neracasaldo/perubahan_modal'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        <a href="<?php echo base_url('neracasaldo/cetak_perubahan_modal_pdf/' . $tgl_awal . '/' . $tgl_akhir); ?>" 
           class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>