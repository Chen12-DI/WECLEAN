    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="table-container">
    <div class="table-header">
        <h2>Data Jurnal Umum</h2>
        <div class="table-actions">
            <a href="<?php echo base_url('jurnalumum/tambah'); ?>" class="add-btn">
                <i class="fas fa-plus"></i>
            </a>
        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>ID Akun</th>
                <th>Nama Akun</th>
                <th>Keterangan</th>
                <th style="text-align: right;">Debit</th>
                <th style="text-align: right;">Kredit</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($list_jurnal)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data jurnal.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($list_jurnal as $j): ?>
                <tr>
                    <td><?php echo date('d-m-Y', strtotime($j->tanggal)); ?></td>
                    <td><?php echo $j->id_tipeakun; ?></td>
                    <td><?php echo $j->nama_tipeakun; ?></td>
                    <td><?php echo $j->keterangan; ?></td>
                    
                    <td class="debit" style="text-align: right;">
                        <?php echo ($j->debit > 0) ? 'Rp ' . number_format($j->debit, 0, ',', '.') : '-'; ?>
                    </td>
                    
                    <td class="kredit" style="text-align: right;">
                        <?php echo ($j->kredit > 0) ? 'Rp ' . number_format($j->kredit, 0, ',', '.') : '-'; ?>
                    </td>
                    
                    <td class="action-buttons">
                        <a href="<?php echo base_url('jurnalumum/edit/' . $j->id_jurnal); ?>" class="action-btn edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        
                        <a href="<?php echo base_url('jurnalumum/hapus/' . $j->id_jurnal); ?>" 
                           class="action-btn delete" 
                           onclick="return confirm('Yakin ingin menghapus data ini?');">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>