<!DOCTYPE html>
<html>
<head>
    <title>Form Pemesanan Laundry</title>
</head>
<body>

    <h1>Buat Pesanan Baru</h1>

    <?php if ($this->session->flashdata('error')): ?>
        <p style="color: red;"><?php echo $this->session->flashdata('error'); ?></p>
    <?php endif; ?>

    <form action="<?php echo base_url('orders/create'); ?>" method="POST">
        
        <label for="full_name">Nama Lengkap</label><br>
        <input type="text" id="full_name" name="full_name" required><br><br>

        <label for="whatsapp_number">Nomor WhatsApp</label><br>
        <input type="text" id="whatsapp_number" name="whatsapp_number" required><br><br>

        <label for="address">Alamat Penjemputan</label><br>
        <textarea id="address" name="address" required></textarea><br><br>
        
        <label for="service_type">Jenis Layanan</label><br>
        <select id="service_type" name="service_type" required>
            <option value="">-- Pilih Layanan --</option>
            <option value="Cuci Kering Setrika">Cuci Kering Setrika</option>
            <option value="Cuci Kering Lipat">Cuci Kering Lipat</option>
            <option value="Hanya Setrika">Hanya Setrika</option>
        </select><br><br>

        <label for="estimated_weight">Estimasi Berat (KG) *Opsional</label><br>
        <input type="number" id="estimated_weight" name="estimated_weight" step="0.1"><br><br>

        <button type="submit">Kirim Pesanan (Jemput Sekarang)</button>
    </form>

</body>
</html>