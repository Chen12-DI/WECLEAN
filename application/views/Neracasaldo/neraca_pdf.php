<!DOCTYPE html>
<html>
<head>
    <title><?php echo $judul; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .company-name { font-size: 18px; font-weight: bold; text-align: center; }
        .report-title { font-size: 16px; text-align: center; margin-bottom: 20px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        td { padding: 5px; border: 1px solid #ddd; }
        .text-end { text-align: right; }
        .bold { font-weight: bold; }
        .bg-gray { background-color: #f2f2f2; }
        
        .column { float: left; width: 48%; }
        .row:after { content: ""; display: table; clear: both; }
    </style>
</head>
<body>
    <div class="company-name"><?php echo $nama_perusahaan; ?></div>
    <div class="report-title">LAPORAN NERACA</div>
    
    <div style="text-align: center; margin-bottom: 20px; font-size: 12px;">
        Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
    </div>
    <div class="row">
        <div class="column" style="margin-right: 2%;">
            <table>
                <thead><tr><th colspan="2" class="bg-gray">ASET</th></tr></thead>
                <tbody>
                    <?php 
                    $total_aset = 0;
                    foreach ($semua_akun['list'] as $row) {
                        if (substr($row->id_tipeakun, 0, 1) == '1') { 
                            $saldo = $row->debit_ns - $row->kredit_ns;
                            $total_aset += $saldo;
                            echo '<tr><td>'.$row->nama_tipeakun.'</td><td class="text-end">'.number_format($saldo,0,',','.').'</td></tr>';
                        } 
                    } 
                    ?>
                </tbody>
                <tfoot>
                    <tr><td class="bold bg-gray">TOTAL ASET</td><td class="text-end bold bg-gray"><?php echo number_format($total_aset,0,',','.'); ?></td></tr>
                </tfoot>
            </table>
        </div>

        <div class="column">
            <table>
                <thead><tr><th colspan="2" class="bg-gray">KEWAJIBAN & EKUITAS</th></tr></thead>
                <tbody>
                    <tr><td colspan="2" class="bold">Kewajiban</td></tr>
                    <?php 
                    $total_kewajiban = 0;
                    foreach ($semua_akun['list'] as $row) {
                        if (substr($row->id_tipeakun, 0, 1) == '2') { 
                            $saldo = $row->kredit_ns - $row->debit_ns;
                            $total_kewajiban += $saldo;
                            echo '<tr><td style="padding-left:10px;">'.$row->nama_tipeakun.'</td><td class="text-end">'.number_format($saldo,0,',','.').'</td></tr>';
                        } 
                    } 
                    ?>
                    <tr><td class="bold">Total Kewajiban</td><td class="text-end bold"><?php echo number_format($total_kewajiban,0,',','.'); ?></td></tr>

                    <tr><td colspan="2" class="bold" style="padding-top:10px;">Ekuitas</td></tr>
                    <tr><td style="padding-left:10px;">Modal Akhir</td><td class="text-end"><?php echo number_format($modal_akhir,0,',','.'); ?></td></tr>
                    <tr><td class="bold">Total Ekuitas</td><td class="text-end bold"><?php echo number_format($modal_akhir,0,',','.'); ?></td></tr>
                </tbody>
                <tfoot>
                    <tr><td class="bold bg-gray">TOTAL KEWAJIBAN & EKUITAS</td><td class="text-end bold bg-gray"><?php echo number_format($total_kewajiban + $modal_akhir,0,',','.'); ?></td></tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>