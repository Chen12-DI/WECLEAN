<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Berhasil</title>
</head>
<body>
    <h1>✅ Pesanan Berhasil Dibuat!</h1>
    
    <?php if ($this->session->flashdata('success')): ?>
        <p style="color: green; font-size: 1.2em;"><?php echo $this->session->flashdata('success'); ?></p>
    <?php endif; ?>

    <p>Terima kasih. Tim kami akan segera menghubungi Anda melalui WhatsApp untuk mengkonfirmasi penjemputan.</p>
    
    <a href="<?php echo base_url('orders'); ?>">Buat Pesanan Lain</a>

</body>
</html>