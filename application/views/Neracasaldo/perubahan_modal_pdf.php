<!DOCTYPE html>
<html>
<head>
    <title><?php echo $judul; ?></title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            font-size: 12px; 
        }
        .company-name { 
            font-size: 18px; 
            font-weight: bold; 
            text-align: center; 
            margin-bottom: 5px; 
            text-transform: uppercase;
        }
        .report-title { 
            font-size: 16px; 
            text-align: center; 
            margin-bottom: 5px; 
            font-weight: bold;
        }
        .report-period { 
            font-size: 12px; 
            text-align: center; 
            margin-bottom: 20px; 
        }
        
      
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        td { 
            padding: 8px; 
            border: 1px solid #ddd; 
        }
        
        
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .bg-gray { background-color: #f2f2f2; }
        .text-green { color: green; }
        .text-red { color: red; }
    </style>
</head>
<body>

    <div class="company-name"><?php echo $nama_perusahaan; ?></div>
    <div class="report-title">LAPORAN PERUBAHAN MODAL</div>
    <div class="report-period">
        Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
    </div>

    <table>
        <tbody>
            <tr>
                <td class="bold bg-gray">Modal Awal</td>
                <td class="text-end bold bg-gray">
                    Rp <?php echo number_format($modal['modal_awal'], 0, ',', '.'); ?>
                </td>
            </tr>

            <tr>
                <td>Setoran Modal (Investasi)</td>
                <td class="text-end text-green">
                    <?php echo number_format($modal['setoran_modal'], 0, ',', '.'); ?>
                </td>
            </tr>

            <tr>
                <td>Laba Bersih (Penambahan)</td>
                <td class="text-end text-green">
                    <?php echo number_format($modal['laba_bersih'], 0, ',', '.'); ?>
                </td>
            </tr>

            <tr>
                <td>Prive (Pengurangan)</td>
                <td class="text-end text-red" style="border-bottom: 1px solid #000;">
                    (<?php echo number_format($modal['prive'], 0, ',', '.'); ?>)
                </td>
            </tr>

            <tr>
                <td class="bold">Kenaikan / Penurunan Modal Bersih</td>
                <td class="text-end bold">
                    <?php 
                    $kenaikan = $modal['setoran_modal'] + $modal['laba_bersih'] - $modal['prive'];
                    echo number_format($kenaikan, 0, ',', '.'); 
                    ?>
                </td>
            </tr>

            <tr>
                <td class="bold bg-gray">MODAL AKHIR</td>
                <td class="text-end bold bg-gray" style="border-bottom: 3px double #000;">
                    Rp <?php echo number_format($modal['modal_akhir'], 0, ',', '.'); ?>
                </td>
            </tr>
        </tbody>
    </table>

</body>
</html>