<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $judul ?></title> 
    

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
   
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

   <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <a href="<?= base_url('web_cus') ?>" class="flex items-center gap-2 text-2xl font-bold text-blue-900">
                        <i class="fas fa-tshirt text-blue-600"></i>
                        <span>WeClean<span class="text-blue-600">Laundry</span></span>
                    </a>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <div class="flex gap-6">
                        <a href="<?= base_url('web_cus') ?>" class="text-gray-600 hover:text-blue-600 font-medium transition">Beranda</a>
                        <a href="<?= base_url('web_cus/tentang') ?>" class="text-gray-600 hover:text-blue-600 font-medium transition">Tentang Kami</a>
                        <a href="<?= base_url('web_cus/layanan') ?>" class="text-gray-600 hover:text-blue-600 font-medium transition">Layanan & Harga</a>
                        <a href="<?= base_url('web_cus/cek_status') ?>" class="text-gray-600 hover:text-blue-600 font-medium transition">Cek Resi</a>
                    </div>
                    
                    <div class="flex items-center gap-4">
                        <a href="<?= base_url('web_cus/pesan') ?>" class="bg-blue-600 text-white px-5 py-2.5 rounded-full font-semibold hover:bg-blue-700 transition shadow-md whitespace-nowrap">
                            Pesan Sekarang
                        </a>

                        <div class="border-l border-gray-300 pl-4 ml-2">
                             <a href="<?= base_url('auth/login') ?>"  class="bg-blue-600 text-white px-5 py-2.5 rounded-full font-semibold hover:bg-blue-700 transition shadow-md whitespace-nowrap" title="Login Admin">
                           Login Admin <i class="fas fa-user-cog ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>