<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?></title>
    
    <link href="<?php echo base_url('assets2/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    
    <style>
       
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body { 
            min-height: 100vh; 
            background: linear-gradient(135deg, #3498db, #2980b9); 
            display: flex; align-items: center; justify-content: center; padding: 20px; 
        }
        
     
        .register-container { width: 100%; max-width: 600px; } 
        
        .register-card { 
            background: white; border-radius: 15px; 
            padding: 30px 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); 
        }

       
        .logo { text-align: center; margin-bottom: 20px; }
        .logo-icon { 
            width: 60px; height: 60px; 
            background: linear-gradient(135deg,#3498db, #2980b9); 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            margin: 0 auto 10px; color: white; font-size: 1.5rem; 
        }
        .logo h1 { color: #2c3e50; font-size: 1.5rem; font-weight: 700; }
        .logo p { color: #7f8c8d; font-size: 0.85rem; margin-top: 2px; }
        
        /* Jarak antar form dikurangi */
        .form-group { margin-bottom: 15px; } 
        .form-group label { display: block; margin-bottom: 5px; color: #2c3e50; font-weight: 600; font-size: 0.9rem; }
        
        .input-group { position: relative; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #7f8c8d; z-index: 10; font-size: 0.9rem; }
        
        .input-group input { 
            width: 100%; padding: 10px 15px 10px 40px;
            border: 2px solid #e9ecef; border-radius: 8px; font-size: 0.95rem; transition: all 0.3s; 
        }
        .input-group input:focus { border-color: #27ae60; outline: none; box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.1); }
        
   
        .form-row { display: flex; gap: 15px; }
        .form-col { flex: 1; } 
        
     
        @media (max-width: 576px) {
            .form-row { flex-direction: column; gap: 0; }
        }

        .btn-success { 
            width: 100%; padding: 12px; border: none; border-radius: 8px; cursor: pointer; 
            font-weight: 600; font-size: 1rem; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;
            background: linear-gradient(135deg,#3498db, #2980b9); color: white; box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3); 
        }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4); }
        
        .btn-secondary { 
            width: 100%; padding: 12px; border: 2px solid #e9ecef; border-radius: 8px; cursor: pointer; 
            font-weight: 600; font-size: 0.95rem; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;
            background: #f8f9fa; color: #495057; margin-top: 10px; 
        }
        .btn-secondary:hover { background: #e9ecef; }
        
        .divider { text-align: center; margin: 15px 0; position: relative; color: #7f8c8d; font-size: 0.85rem; }
        .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e9ecef; }
        .divider span { background: white; padding: 0 15px; position: relative; }

        .alert-danger { background: #fde8e8; color: #e74c3c; padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; font-size: 0.85rem; border: 1px solid #e74c3c;}
        
        .footer { text-align: center; margin-top: 20px; color: rgba(255, 255, 255, 0.8); font-size: 0.8rem; }
    </style>
</head>

<body>

    <div class="register-container">
        <div class="register-card">
            
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Daftar Akun</h1>
                <p>Buat akun perusahaan baru</p>
            </div>

            <?php echo validation_errors('<div class="alert-danger">', '</div>'); ?>
            
            <form class="user" method="post" action="<?php echo base_url('auth/aksi_register'); ?>">
                
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Nama Perusahaan</label>
                            <div class="input-group">
                                <i class="fas fa-building"></i>
                                <input type="text" name="nama_perusahaan" placeholder="Cth: IT Laundry" value="<?php echo set_value('nama_perusahaan'); ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <div class="input-group">
                                <i class="fas fa-user-tie"></i>
                                <input type="text" name="nama_lengkap" placeholder="Nama Admin" value="<?php echo set_value('nama_lengkap'); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Username Login</label>
                    <div class="input-group">
                        <i class="fas fa-id-card"></i>
                        <input type="text" name="username" placeholder="Buat Username..." value="<?php echo set_value('username'); ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Password</label>
                            <div class="input-group">
                                <i class="fas fa-lock"></i>
                                <input type="password" name="password" placeholder="Password" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Ulangi Password</label>
                            <div class="input-group">
                                <i class="fas fa-key"></i>
                                <input type="password" name="password_confirm" placeholder="Konfirmasi" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn-success">
                    <i class="fas fa-paper-plane"></i> Daftar
                </button>

            </form>

            <div class="divider">
                <span>Atau</span>
            </div>

            <a href="<?php echo base_url('auth/login'); ?>" class="btn-secondary">
                Sudah punya akun? Login!
            </a>
        </div>

        
    </div>

</body>
</html>