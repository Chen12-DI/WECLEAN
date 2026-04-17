<link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">

<div class="table-container">
    <div class="table-header" style="text-align: center; border-bottom: 2px solid #eee; padding-bottom: 15px;">
        <h2 style="font-size: 1.5rem; color: #2c3e50; margin-bottom: 5px;">
            <?php echo $this->session->userdata('nama_perusahaan'); ?>
        </h2>
        <h3 style="font-size: 1.2rem; color: #7f8c8d; margin-bottom: 5px;">NERACA SALDO</h3>
        <p style="color: #95a5a6; font-size: 0.9rem;">
            Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
        </p>
    </div>

    <?php if ($saldo['total_debit'] == 0 && $saldo['total_kredit'] == 0): ?>
        <div style="margin: 20px; padding: 15px; background: #fef9e7; color: #f39c12; border: 1px solid #fde199; border-radius: 5px; text-align: center;">
            <i class="fas fa-exclamation-circle"></i> <strong>Perhatian:</strong> Tidak ada transaksi yang ditemukan pada periode tanggal ini.
        </div>
    <?php endif; ?>

    <div style="padding: 20px;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #3498db; color: white;">
                    <th style="padding: 12px; text-align: left; width: 15%;">No. Akun</th>
                    <th style="padding: 12px; text-align: left;">Nama Akun</th>
                    <th style="padding: 12px; text-align: center; width: 10%;">D/K</th>
                    <th style="padding: 12px; text-align: right; width: 20%;">Debit</th>
                    <th style="padding: 12px; text-align: right; width: 20%;">Kredit</th>
                </tr>
            </thead>
            <tbody>
                <tr><td colspan="5" style="height: 10px;"></td></tr>
                
                <?php if (empty($saldo['list'])): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 30px; color: #95a5a6; font-style: italic;">
                            Data Saldo tidak ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($saldo['list'] as $row): ?>
                    <tr>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; color: #555;">
                            <?php echo $row->id_tipeakun; ?>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; color: #555;">
                            <?php echo $row->nama_tipeakun; ?>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: center; color: #7f8c8d;">
                            <?php echo $row->saldo_normal; ?>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; font-weight: 500; color: #2c3e50;">
                            <?php echo ($row->debit_ns != 0) ? number_format($row->debit_ns, 0, ',', '.') : '-'; ?>
                        </td>
                        <td style="padding: 10px; border-bottom: 1px solid #eee; text-align: right; font-weight: 500; color: #2c3e50;">
                            <?php echo ($row->kredit_ns != 0) ? number_format($row->kredit_ns, 0, ',', '.') : '-'; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <tr><td colspan="5" style="height: 20px;"></td></tr>
            </tbody>
            <tfoot>
                <tr style="background-color: #ecf0f1; font-weight: bold; color: #2c3e50; font-size: 1.05rem;">
                    <td colspan="3" style="padding: 15px; text-align: right;">TOTAL NERACA SALDO</td>
                    <td style="padding: 15px; text-align: right; border-top: 2px solid #bdc3c7;">
                        Rp <?php echo number_format($saldo['total_debit'], 0, ',', '.'); ?>
                    </td>
                    <td style="padding: 15px; text-align: right; border-top: 2px solid #bdc3c7;">
                        Rp <?php echo number_format($saldo['total_kredit'], 0, ',', '.'); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <?php if ($saldo['total_debit'] != $saldo['total_kredit']): ?>
        <div style="margin: 0 20px 20px; padding: 15px; background-color: #ffeaea; border: 1px solid #ffcdd2; color: #c0392b; text-align: center; border-radius: 5px; font-weight: bold;">
            <i class="fas fa-exclamation-triangle"></i> NERACA SALDO TIDAK SEIMBANG! <br>
            <span style="font-weight: normal; font-size: 0.9rem;">Selisih: Rp <?php echo number_format(abs($saldo['total_debit'] - $saldo['total_kredit']), 0, ',', '.'); ?></span>
        </div>
    <?php endif; ?>

    <div class="form-actions" style="padding: 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; gap: 10px;">
        <a href="<?php echo base_url('neracasaldo'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
        
        <?php if ($saldo['total_debit'] != 0 || $saldo['total_kredit'] != 0): ?>
        <a href="<?php echo base_url('neracasaldo/cetak_pdf/' . $tgl_awal . '/' . $tgl_akhir); ?>" 
           class="btn btn-danger" 
           target="_blank"> 
            <i class="fas fa-file-pdf"></i> Export ke PDF
        </a>
        <?php endif; ?>
    </div>
</div>