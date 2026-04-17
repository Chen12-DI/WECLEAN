    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="modal-content" style="display: block; animation: none; max-width: 700px; margin: auto;">
    <div class="modal-header">
        <h3>Tambah User Baru</h3>
    </div>

    <div class="modal-body">
        <?php echo validation_errors('<div class="notification error" style="display:block; position:relative; margin-bottom:15px;">', '</div>'); ?>
        
        <form action="<?php echo base_url('users/aksi_tambah'); ?>" method="post">
            
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" 
                       value="<?php echo set_value('nama_lengkap'); ?>" required>
            </div>

            <div class="form-group">
                <label for="username">Username (untuk Login)</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo set_value('username'); ?>" required>
            </div>
            
            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label for="password">Password (Min. 6 karakter)</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="password_confirm">Ulangi Password</label>
                    <input type="password" id="password_confirm" name="password_confirm" required>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?php echo base_url('users'); ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan User</button>
            </div>
        </form>
    </div>
</div>