<link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">

<div class="table-container">
    <div class="table-header" style="text-align: center; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <h2 style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 5px;">
            <?php echo $this->session->userdata('nama_perusahaan'); ?>
        </h2>
        <h3 style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 5px;">BUKU BESAR</h3>
        <p style="color: #95a5a6; font-size: 0.9rem;">
            Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
        </p>
    </div>

    <?php if (empty($laporan)): ?>
        <div style="padding: 15px 20px; background: #fef9e7; color: #f39c12; border-bottom: 1px solid #eee; text-align: center;">
            <strong>Perhatian:</strong> Tidak ada transaksi yang ditemukan pada periode tanggal ini.
        </div>
    <?php endif; ?>

    <div style="padding: 20px;">
        <?php 
        if (!empty($laporan)): 
            // -----------------------------------------------------------
            // LOGIKA PENGELOMPOKKAN DATA (Grouping per Akun)
            // -----------------------------------------------------------
            $grouped = [];
            foreach ($laporan as $row) {
                $grouped[$row->id_tipeakun]['nama'] = $row->nama_tipeakun;
                $grouped[$row->id_tipeakun]['data'][] = $row;
            }

            // LOOP SETIAP AKUN
            foreach ($grouped as $id_akun => $akun_data):
                $nama_akun = $akun_data['nama'];
                $transaksi = $akun_data['data'];
                $saldo = 0; // Reset saldo awal per akun
        ?>
            
            <div style="margin-bottom: 30px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background-color: #3498db; color: white;">
                            <th colspan="5" style="padding: 12px; text-align: left;">
                                <?php echo $id_akun . ' - ' . $nama_akun; ?>
                            </th>
                        </tr>
                        <tr style="background-color: #f8fafc; color: #555; border-bottom: 2px solid #eee;">
                            <th style="padding: 10px; text-align: left; width: 15%; font-size: 0.9rem;">Tanggal</th>
                            <th style="padding: 10px; text-align: left; font-size: 0.9rem;">Keterangan</th>
                            <th style="padding: 10px; text-align: right; width: 15%; font-size: 0.9rem;">Debit</th>
                            <th style="padding: 10px; text-align: right; width: 15%; font-size: 0.9rem;">Kredit</th>
                            <th style="padding: 10px; text-align: right; width: 15%; font-size: 0.9rem;">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                     

                        <?php foreach ($transaksi as $row): 
                            // Hitung Saldo Berjalan
                            $saldo = $saldo + $row->debit - $row->kredit;
                        ?>
                        <tr>
                            <td style="padding: 10px; border-bottom: 1px solid #eee; color: #555;">
                                <?php echo date('d-m-Y', strtotime($row->tanggal)); ?>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee; color: #555;">
                                <?php echo $row->keterangan; ?>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; color: #555;">
                                <?php echo ($row->debit != 0) ? number_format($row->debit, 0, ',', '.') : '-'; ?>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; color: #555;">
                                <?php echo ($row->kredit != 0) ? number_format($row->kredit, 0, ',', '.') : '-'; ?>
                            </td>
                            <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; font-weight: 500; color: #555;">
                                <?php echo number_format($saldo, 0, ',', '.'); ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    
                    <tfoot>
                        <tr style="background-color: #ecf0f1; font-weight: bold; color: #2c3e50;">
                            <td colspan="4" style="padding: 12px; text-align: right;">SALDO AKHIR</td>
                            <td style="padding: 12px; text-align: right; border-top: 2px solid #bdc3c7;">
                                Rp <?php echo number_format($saldo, 0, ',', '.'); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="form-actions" style="padding: 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 10px;">
        <a href="<?php echo base_url('bukubesar'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        
        <?php if (!empty($laporan)): ?>
            <a href="<?php echo base_url('bukubesar/cetak_pdf/' . $tgl_awal . '/' . $tgl_akhir . '/all'); ?>" 
               class="btn btn-danger" 
               target="_blank"> 
                <i class="fas fa-file-pdf"></i> Export ke PDF
            </a>
        <?php endif; ?>
    </div>
</div>