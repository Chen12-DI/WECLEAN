    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
    <div class="modal-content" style="display: block; animation: none; max-width: 700px; margin: auto;">

    <div class="modal-header">
        <h3>Edit Entri Jurnal</h3>
    </div>

    <div class="modal-body">

        <?php 
       
        echo validation_errors('<div class="alert alert-danger" role="alert" style="margin-bottom: 20px;">', '</div>'); 
        ?>

        <?php echo form_open('jurnalumum/aksi_update'); ?>

            <input type="hidden" name="id_jurnal" value="<?php echo $jurnal->id_jurnal; ?>">

            <div class="form-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" 
                       value="<?php echo set_value('tanggal', $jurnal->tanggal); ?>" required>
            </div>

            <div class="form-group">
                <label for="id_tipeakun">Akun</label>
                <select id="id_tipeakun" name="id_tipeakun" required>
                    <option value="">-- Pilih Akun --</option>
                    <?php foreach ($list_akun as $akun): ?>
                        <?php 
                        
                        $selected = ($akun->id_tipeakun == $jurnal->id_tipeakun) ? 'selected' : '';
                        ?>
                        <option value="<?php echo $akun->id_tipeakun; ?>" <?php echo $selected; ?>>
                            <?php echo $akun->nama_tipeakun; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3" required><?php echo set_value('keterangan', $jurnal->keterangan); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="debit">Debit</label>
                    <input type="number" id="debit" name="debit" 
                           value="<?php echo set_value('debit', $jurnal->debit); ?>">
                </div>
                
                <div class="form-group">
                    <label for="kredit">Kredit</label>
                    <input type="number" id="kredit" name="kredit" 
                           value="<?php echo set_value('kredit', $jurnal->kredit); ?>">
                </div>
            </div>

            <div class="form-actions">
                <a href="<?php echo base_url('jurnalumum'); ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>

        <?php echo form_close(); ?>
        
    </div>
</div>