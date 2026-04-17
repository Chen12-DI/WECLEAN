<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title><?php echo $judul; ?></title>

   
    <link href="<?php echo base_url('assets2/vendor/fontawesome-free/css/all.min.css'); ?>" rel="stylesheet" type="text/css">
    
    <style>
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body { 
            min-height: 100vh; 
            background: linear-gradient(135deg, #3498db, #2980b9); /* Biru */
            display: flex; align-items: center; justify-content: center; padding: 20px; 
        }
        
        .login-container { width: 100%; max-width: 450px; }
        
        .login-card { 
            background: white; border-radius: 15px; padding: 40px; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1); 
            transition: transform 0.3s, box-shadow 0.3s; 
        }
        .login-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15); }
        
        .logo { text-align: center; margin-bottom: 30px; }
        .logo-icon { 
            width: 80px; height: 80px; 
            background: linear-gradient(135deg, #3498db, #2980b9); 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            margin: 0 auto 15px; color: white; font-size: 2rem; 
        }
        .logo h1 { color: #2c3e50; font-size: 1.8rem; font-weight: 700; }
        .logo p { color: #7f8c8d; font-size: 0.9rem; margin-top: 5px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #2c3e50; font-weight: 500; font-size: 0.95rem; }
        
        .input-group { position: relative; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #7f8c8d; z-index: 10; }
        
        .input-group input { 
            width: 100%; padding: 12px 15px 12px 45px; 
            border: 2px solid #e9ecef; border-radius: 8px; font-size: 1rem; transition: all 0.3s; 
        }
        .input-group input:focus { border-color: #3498db; outline: none; box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2); }

        .btn-success { 
            width: 100%; padding: 14px; border: none; border-radius: 8px; cursor: pointer; 
            font-weight: 600; font-size: 1rem; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;
            background: linear-gradient(135deg, #3498db, #2980b9); color: white; box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3); 
        }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4); }
        
        .btn-secondary { 
            width: 100%; padding: 14px; border: 2px solid #e9ecef; border-radius: 8px; cursor: pointer; 
            font-weight: 600; font-size: 1rem; transition: all 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none;
            background: #f8f9fa; color: #495057; margin-top: 10px; 
        }
        .btn-secondary:hover { background: #e9ecef; }
        
        .divider { text-align: center; margin: 25px 0; position: relative; color: #7f8c8d; font-size: 0.9rem; }
        .divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #e9ecef; }
        .divider span { background: white; padding: 0 15px; position: relative; }

        .text-danger { color: #e74c3c; font-size: 0.85rem; margin-top: 5px; display: block; }
        
        .footer { text-align: center; margin-top: 30px; color: rgba(255, 255, 255, 0.8); font-size: 0.85rem; }


        .alert-box {
            padding: 15px; border-radius: 8px; margin-bottom: 20px;
            font-size: 0.9rem; font-weight: 500; display: flex; align-items: center; gap: 12px;
            animation: fadeInDown 0.5s ease-out;
        }
        .alert-danger { background-color: #fee2e2; color: #991b1b; border: 1px solid #f87171; }
        .alert-success { background-color: #dcfce7; color: #166534; border: 1px solid #4ade80; }
        .alert-box i { font-size: 1.2rem; }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-card">
            <!-- Logo -->
            <div class="logo">
                <div class="logo-icon">
                    <i class="fas fa-user"></i>
                </div>
                <h1>Selamat Datang!</h1>
                <p>Silahkan login untuk melanjutkan</p>
            </div>

          
            <?php if ($this->session->flashdata('message')): ?>
                <div class="alert-box alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div><?php echo $this->session->flashdata('message'); ?></div>
                </div>
            <?php endif; ?>

           
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert-box alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div><?php echo $this->session->flashdata('error'); ?></div>
                </div>
            <?php endif; ?>


            <form class="user" method="post" action="<?php echo base_url('auth/aksi_login'); ?>">
                
                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i> 
                        <input type="text" 
                               id="username" 
                               name="username" 
                               placeholder="Masukkan Username Anda..." 
                               value="<?php echo set_value('username'); ?>" 
                               required>
                    </div>
                    <?php echo form_error('username', '<small class="text-danger pl-3">', '</small>'); ?>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               placeholder="Password" 
                               required>
                    </div>
                    <?php echo form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>
                </div>

                <button type="submit" class="btn-success">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

            </form>

            <div class="divider">
                <span>Atau</span>
            </div>

            <a href="<?php echo base_url('auth/register'); ?>" class="btn-secondary">
                Buat Akun Baru
            </a>
        </div>
        
    
    </div>


    <script type="text/javascript">
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };
    </script>

</body>
</html>