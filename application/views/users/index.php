


    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">

<div class="table-container">
    <div class="table-header">
        <h2>Manajemen User</h2>
        <div class="table-actions">
            
            <!-- 1. PROTEKSI TOMBOL TAMBAH (Hanya Owner) -->
            <?php if ($this->session->userdata('role_id') == 1) : ?>
            <a href="<?php echo base_url('users/tambah'); ?>" class="add-btn" title="Tambah User Baru">
                <i class="fas fa-plus"></i> 
            </a>
            <?php endif; ?>

        </div>
    </div>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Lengkap</th>
                <th>Username (Login)</th>
                <th>Jabatan</th> <!-- Tambahan Kolom Biar Jelas -->
                <th style="text-align: center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($list_user)): ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada user lain di perusahaan ini.</td>
                </tr>
            <?php else: ?>
                <?php $no = 1; foreach ($list_user as $user): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td>
                        <?php echo $user->nama_lengkap; ?>
                        <!-- Tanda kecil jika ini akun sendiri -->
                        <?php if($user->id_user == $this->session->userdata('id_user')): ?>
                            <small style="color: green; font-weight: bold;">(Anda)</small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $user->username; ?></td>
                    
                    <!-- Tampilkan Badge Role -->
                    <td>
                        <?php if($user->role_id == 1): ?>
                            <span style="background: #27ae60; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8em;">Owner</span>
                        <?php else: ?>
                            <span style="background: #7f8c8d; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8em;">Staff</span>
                        <?php endif; ?>
                    </td>
                    
                    <td class="action-buttons" style="text-align: center;">
                        
                        <!-- 2. PROTEKSI TOMBOL EDIT -->
                        <?php 
                        // Logika: Owner boleh edit siapa aja, Staff cuma boleh edit diri sendiri
                        $is_owner = $this->session->userdata('role_id') == 1;
                        $is_me    = $this->session->userdata('id_user') == $user->id_user;
                        
                        if ($is_owner || $is_me) : 
                        ?>
                        <a href="<?php echo base_url('users/edit/' . $user->id_user); ?>" class="action-btn edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <?php endif; ?>
                        
                        <!-- 3. PROTEKSI TOMBOL HAPUS -->
                        <?php 
                        // Logika: Hanya Owner yang bisa hapus, DAN Target bukan Owner
                        if ($is_owner && $user->role_id != 1): 
                        ?>
                        <a href="<?php echo base_url('users/hapus/' . $user->id_user); ?>" 
                           class="action-btn delete" 
                           title="Hapus"
                           onclick="return confirm('Yakin ingin menghapus user <?php echo $user->username; ?>?');">
                            <i class="fas fa-trash"></i>
                        </a>
                        <?php endif; ?>
                        
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>