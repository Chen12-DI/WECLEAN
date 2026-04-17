    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="modal-content" style="display: block; animation: none; max-width: 700px; margin: auto;">
    <div class="modal-header">
        <h3>Tambah Jurnal Umum (Double Entry)</h3>
    </div>

    <div class="modal-body">

        <?php 
       
        echo validation_errors('<div class="alert alert-danger" role="alert" style="margin-bottom: 20px;">', '</div>'); 
        ?>

        <?php echo form_open('jurnalumum/aksi_tambah'); ?>

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" 
                       value="<?php echo set_value('tanggal', date('Y-m-d')); ?>" required>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan (Uraian Transaksi)</label>
                <textarea id="keterangan" name="keterangan" rows="3" required><?php echo set_value('keterangan'); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label for="akun_debit">Akun Sisi DEBIT</label>
                    <select id="akun_debit" name="akun_debit" required>
                        <option value="">-- Pilih Akun Debit --</option>
                        <?php foreach ($list_akun as $akun): ?>
                            <option value="<?php echo $akun->id_tipeakun; ?>" <?php echo set_select('akun_debit', $akun->id_tipeakun); ?>>
                                <?php echo $akun->id_tipeakun; ?> - <?php echo $akun->nama_tipeakun; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group" style="flex: 1;">
                    <label for="akun_kredit">Akun Sisi KREDIT</label>
                    <select id="akun_kredit" name="akun_kredit" required>
                        <option value="">-- Pilih Akun Kredit --</option>
                        <?php foreach ($list_akun as $akun): ?>
                            <option value="<?php echo $akun->id_tipeakun; ?>" <?php echo set_select('akun_kredit', $akun->id_tipeakun); ?>>
                                <?php echo $akun->id_tipeakun; ?> - <?php echo $akun->nama_tipeakun; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="nominal">Nominal (Jumlah)</label>
                <input type="number" id="nominal" name="nominal" 
                       value="<?php echo set_value('nominal', 0); ?>" placeholder="Masukkan jumlah..." required>
            </div>
            
            <div class="form-actions">
                <a href="<?php echo base_url('jurnalumum'); ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Jurnal</button>
            </div>

        <?php echo form_close(); ?>
        
    </div>
</div>