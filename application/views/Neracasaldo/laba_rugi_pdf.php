<!DOCTYPE html>
<html>
<head>
    <title><?php echo $judul; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-size: 14px; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        
        
        .company-name { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 0px; }
        
        .report-title { font-size: 16px; text-align: center; margin-bottom: 5px; }
        .report-period { font-size: 12px; text-align: center; margin-bottom: 20px; }
        .total-row { background-color: #ddd; font-weight: bold; }
        .laba-bersih-row { background-color: #a0d4e6; font-weight: bold; font-size: 1.1rem; }
    </style>
</head>
<body>

    <div class="company-name">
        <?php echo $nama_perusahaan; ?> </div>
    <div class="report-title">
        LAPORAN LABA RUGI </div>
    <div class="report-period">
        Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr class="total-row">
                    <th colspan="3">PENDAPATAN</th>
                </tr>
                <tr>
                    <th>No. Akun</th>
                    <th>Nama Akun</th>
                    <th class="text-end">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $pendapatan_list = array_filter($laba['list'], function($item) {
                    return $item->id_tipeakun >= 400 && $item->id_tipeakun < 500;
                });
                ?>
                <?php foreach ($pendapatan_list as $row): ?>
                <tr>
                    <td><?php echo $row->id_tipeakun; ?></td>
                    <td><?php echo $row->nama_tipeakun; ?></td>
                    <td class="text-end"><?php echo number_format($row->total_kredit - $row->total_debit, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
                
                <tr class="total-row">
                    <td colspan="2" class="text-end">TOTAL PENDAPATAN</td>
                    <td class="text-end"><?php echo number_format($laba['pendapatan'], 0, ',', '.'); ?></td>
                </tr>

                <tr style="height: 10px;"><td></td><td></td><td></td></tr>

                <tr class="total-row">
                    <th colspan="3">BEBAN-BEBAN</th>
                </tr>
                
                <?php 
                $beban_list = array_filter($laba['list'], function($item) {
                    return $item->id_tipeakun >= 500;
                });
                ?>
                <?php foreach ($beban_list as $row): ?>
                <tr>
                    <td><?php echo $row->id_tipeakun; ?></td>
                    <td><?php echo $row->nama_tipeakun; ?></td>
                    <td class="text-end"><?php echo number_format($row->total_debit - $row->total_kredit, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>

                <tr class="total-row">
                    <td colspan="2" class="text-end">TOTAL BEBAN</td>
                    <td class="text-end"><?php echo number_format($laba['beban'], 0, ',', '.'); ?></td>
                </tr>
            </tbody>
            
            <tfoot>
                <tr class="laba-bersih-row">
                    <th colspan="2" class="text-end">LABA BERSIH</th>
                    <th class="text-end"><?php echo number_format($laba['laba_bersih'], 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>
</body>
</html>