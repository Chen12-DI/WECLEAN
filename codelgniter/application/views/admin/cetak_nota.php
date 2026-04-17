<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Laundry #<?= $p->id ?></title>
    <style>
         body {
            font-family: 'Courier New', Courier, monospace; 
            margin: 0;
            padding: 10px;
            font-size: 10px; 
            color: #000;
            max-width: 80mm; 
        }

        .header {
            text-align: center;
            margin-bottom: 5px;
        }
        .header h3 {
            margin: 0;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 9px;
        }
        .separator-dotted {
            border-top: 1px dashed #333;
            margin: 5px 0;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
            font-size: 10px;
        }
        .data-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .data-table .label {
            width: 40%;
            text-align: left;
        }
        .data-table .value {
            width: 60%;
            text-align: right;
            font-weight: bold;
            word-wrap: break-word;
        }
        
        .detail-header td {
            font-weight: bold;
            border-bottom: 1px solid #eee;
            padding-bottom: 3px !important;
        }
        .detail-item td {
            padding-top: 5px;
            font-size: 10px;
        }
        .rincian-harga {
            font-size: 9px;
            color: #555;
            font-style: italic;
        }

        .total-area {
            margin-top: 5px;
        }
        .total-area .total-bayar-value {
            font-size: 16px;
            font-weight: bold;
            color: #000;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 9px;
        }
        .disclaimer {
            color: #555;
            font-style: italic;
            font-size: 8px;
            margin-top: 5px;
        }

        @media print {
            .no-print { display: none; }
        }
        .btn-back {
            display: block;
            margin-top: 20px;
            text-align: center;
            text-decoration: none;
            background: #eee;
            padding: 5px;
            color: #333;
            font-size: 10px;
            border-radius: 3px;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h3>WECLEAN LAUNDRY</h3>
        <p>Jl. Mawar No. 10, Jakarta Selatan</p>
        <p>Telp/WA: 0812-3456-7890</p>
    </div>

    <div class="separator-dotted"></div>

    <table class="data-table">
        <tr>
            <td class="label">No. Nota</td>
            <td class="value">#<?= $p->id ?></td>
        </tr>
        <tr>
            <td class="label">Tanggal Masuk</td>
            <td class="value"><?= date('d/m/y H:i', strtotime($p->tanggal_pesan)) ?></td>
        </tr>
        <tr>
            <td class="label">Pelanggan</td>
            <td class="value"><?= strtoupper($p->nama_pelanggan) ?></td>
        </tr>
        <tr>
            <td class="label">No. HP</td>
            <td class="value"><?= $p->no_hp ?></td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="value"><?= strtoupper($p->status) ?></td> 
        </tr>
    </table>

    <div class="separator-dotted"></div>

    <table class="data-table">
        <tr class="detail-header">
            <td class="label" style="width: 50%;">LAYANAN</td>
            <td class="value" style="width: 50%;">TOTAL</td>
        </tr>
        
        <tr class="detail-item">
            <td class="label">
                <?= $p->jenis_layanan ?>
                <br>
                
                <span class="rincian-harga">
                    <?php 
                        $berat = $p->berat_kg > 0 ? $p->berat_kg : 0;
                        $total = $p->total_bayar > 0 ? $p->total_bayar : 0;                       
                        $harga_satuan = ($berat > 0) ? ($total / $berat) : 0;
                    ?>

                    <?php if($berat > 0): ?>
                        <?= $berat ?> Kg x Rp <?= number_format($harga_satuan, 0, ',', '.') ?>
                    <?php else: ?>
                        (Menunggu Timbang)
                    <?php endif; ?>
                </span>
            </td>
            <td class="value">
                Rp <?= number_format($total, 0, ',', '.') ?>
            </td>
        </tr>
    </table>
    
    <div class="separator-dotted"></div>

    <div class="total-area">
        <table class="data-table">
            <tr>
                <td class="label" style="padding-top: 5px; font-size: 12px;">** TOTAL BAYAR **</td>
                <td class="value total-bayar-value" style="padding-top: 5px;">
                    Rp <?= number_format($total, 0, ',', '.') ?>
                </td>
            </tr>
        </table>
    </div>
    
    <?php if(!empty($p->alamat)): ?>
    <div class="separator-dotted"></div>
    <div class="catatan">
        <p style="margin: 0; font-weight: bold;">Alamat Antar:</p>
        <p style="margin: 0 0 10px 0; font-size: 9px;"><?= $p->alamat ?></p>
    </div>
    <?php endif; ?>
    
    <div class="footer">
        <p class="disclaimer">Struk ini sah sebagai bukti order dan pengambilan.</p>
        <p class="disclaimer">Komplain diterima maksimal 24 jam setelah pengambilan.</p>
        <br>
        <p>** TERIMA KASIH **</p>
    </div>

    <div class="no-print">
        <a href="<?= base_url('web_admin') ?>" class="btn-back">&laquo; Kembali ke Dashboard</a>
    </div>

</body>
</html>