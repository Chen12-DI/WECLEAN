    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="modal-content" style="display: block; animation: none; max-width: 700px; margin: auto;">
    <div class="modal-header">
        <h3>Edit User: <?php echo $user->username; ?></h3>
    </div>

    <div class="modal-body">
        <?php echo validation_errors('<div class="notification error" style="display:block; position:relative; margin-bottom:15px;">', '</div>'); ?>
        
        <form action="<?php echo base_url('users/aksi_update'); ?>" method="post">
            
            <input type="hidden" name="id_user" value="<?php echo $user->id_user; ?>">

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" 
                       value="<?php echo set_value('nama_lengkap', $user->nama_lengkap); ?>" required>
            </div>

            <div class="form-group">
                <label for="username">Username (untuk Login)</label>
                <input type="text" id="username" name="username" 
                       value="<?php echo set_value('username', $user->username); ?>" required>
            </div>
            
            <hr>
            <p style="color: #7f8c8d; font-size: 0.9rem;">Kosongkan password jika tidak ingin mengubahnya.</p>
            
            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label for="password">Password Baru</label>
                    <input type="password" id="password" name="password" placeholder="(Opsional)">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="password_confirm">Ulangi Password Baru</label>
                    <input type="password" id="password_confirm" name="password_confirm" placeholder="(Opsional)">
                </div>
            </div>

            <div class="form-actions">
                <a href="<?php echo base_url('users'); ?>" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update User</button>
            </div>
        </form>
    </div>
</div>