<link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">

<div class="table-container">
    <div class="table-header" style="text-align: center; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <h2 style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 5px;">
            <?php echo $this->session->userdata('nama_perusahaan'); ?>
        </h2>
        <h3 style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 5px;">LAPORAN LABA RUGI</h3>
        <p style="color: #95a5a6; font-size: 0.9rem;">
            Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
        </p>
    </div>
    
    <div style="padding: 20px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #3498db; color: white;">
                    <th colspan="3" style="padding: 10px; text-align: left;">PENDAPATAN</th>
                </tr>
                <tr style="background-color: #f8fafc; color: #495057;">
                    <th style="padding: 10px; text-align: left; width: 15%;">No. Akun</th>
                    <th style="padding: 10px; text-align: left;">Nama Akun</th>
                    <th style="padding: 10px; text-align: right; width: 25%;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $pendapatan_list = array_filter($laba['list'], function($item) {
                    return $item->id_tipeakun >= 400 && $item->id_tipeakun < 500;
                });
                
                if (empty($pendapatan_list)) {
                    echo '<tr><td colspan="3" style="text-align:center; padding:15px; color:#999;">Tidak ada data pendapatan</td></tr>';
                }

                foreach ($pendapatan_list as $row): 
                ?>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; color: #555;">
                        <?php echo $row->id_tipeakun; ?>
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; color: #555;">
                        <?php echo $row->nama_tipeakun; ?>
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right; ; font-weight: 500;">
                        Rp <?php echo number_format($row->total_kredit - $row->total_debit, 0, ',', '.'); ?>
                    </td>
                </tr>
                <?php endforeach; ?>

                <tr style="background-color: #fdfdfd; font-weight: bold; color: #2c3e50;">
                    <td colspan="2" style="padding: 12px; text-align: right;">TOTAL PENDAPATAN</td>
                    <td style="padding: 12px; text-align: right; border-top: 1px solid #ddd;">
                        Rp <?php echo number_format($laba['pendapatan'], 0, ',', '.'); ?>
                    </td>
                </tr>
                
                <tr><td colspan="3" style="height: 20px;"></td></tr>
            </tbody>

            <thead>
                <tr style="background-color: #3498db; color: white;">
                    <th colspan="3" style="padding: 10px; text-align: left;">BEBAN - BEBAN</th>
                </tr>
                <tr style="background-color: #f8fafc; color: #495057;">
                    <th style="padding: 10px; text-align: left;">No. Akun</th>
                    <th style="padding: 10px; text-align: left;">Nama Akun</th>
                    <th style="padding: 10px; text-align: right;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $beban_list = array_filter($laba['list'], function($item) {
                    return $item->id_tipeakun >= 500;
                });

                if (empty($beban_list)) {
                    echo '<tr><td colspan="3" style="text-align:center; padding:15px; color:#999;">Tidak ada data beban</td></tr>';
                }

                foreach ($beban_list as $row): 
                ?>
                <tr>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; color: #555;">
                        <?php echo $row->id_tipeakun; ?>
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; color: #555;">
                        <?php echo $row->nama_tipeakun; ?>
                    </td>
                    <td style="padding: 8px; border-bottom: 1px solid #eee; text-align: right;  font-weight: 500;">
                        Rp <?php echo number_format($row->total_debit - $row->total_kredit, 0, ',', '.'); ?>
                    </td>
                </tr>
                <?php endforeach; ?>

                <tr style="background-color: #fdfdfd; font-weight: bold; color: #2c3e50;">
                    <td colspan="2" style="padding: 12px; text-align: right;">TOTAL BEBAN</td>
                    <td style="padding: 12px; text-align: right; border-top: 1px solid #ddd;">
                        Rp <?php echo number_format($laba['beban'], 0, ',', '.'); ?>
                    </td>
                </tr>
                
                <tr><td colspan="3" style="height: 20px;"></td></tr>
            </tbody>

            <tfoot>
                <tr style="background-color: #ecf0f1; font-weight: bold; color: #2c3e50; font-size: 1.1rem;">
                    <td colspan="2" style="padding: 15px; text-align: right;">LABA / (RUGI) BERSIH</td>
                    <td style="padding: 15px; text-align: right; border-top: 2px solid #bdc3c7; color: <?php echo ($laba['laba_bersih'] >= 0) ? '' : ''; ?>;">
                        Rp <?php echo number_format($laba['laba_bersih'], 0, ',', '.'); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="form-actions" style="padding: 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 10px;">
        <a href="<?php echo base_url('neracasaldo/laba_rugi'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        
        <a href="<?php echo base_url('neracasaldo/cetak_laba_rugi_pdf/' . $tgl_awal . '/' . $tgl_akhir); ?>" 
           class="btn btn-danger" 
           target="_blank"> 
            <i class="fas fa-file-pdf"></i> Export ke PDF
        </a>
    </div>
</div>