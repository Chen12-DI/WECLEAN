<!DOCTYPE html>
<html>
<head>
    <title><?php echo $judul; ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .table-container { width: 100%; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .bg-danger { background-color: #dc3545; color: white; }
        
        /* Fitur 1: Nama Perusahaan */
        .company-name { font-size: 18px; font-weight: bold; text-align: center; margin-bottom: 0px; }
        /* Fitur 2: Judul Laporan */
        .report-title { font-size: 14px; text-align: center; margin-bottom: 5px; }
        .report-period { font-size: 12px; text-align: center; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="company-name">
        <?php echo $nama_perusahaan; ?> </div>
    <div class="report-title">
        LAPORAN NERACA SALDO </div>
    <div class="report-period">
        Periode: <?php echo date('d-m-Y', strtotime($tgl_awal)); ?> s/d <?php echo date('d-m-Y', strtotime($tgl_akhir)); ?>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>No. Akun</th>
                    <th>Nama Akun</th>
                    <th class="text-center">D/K</th>
                    <th class="text-end">Debit</th>
                    <th class="text-end">Kredit</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($saldo['list'] as $row): ?>
                <tr>
                    <td><?php echo $row->id_tipeakun; ?></td>
                    <td><?php echo $row->nama_tipeakun; ?></td>
                    <td class="text-center"><?php echo $row->saldo_normal; ?></td>
                    <td class="text-end"><?php echo number_format($row->debit_ns, 0, ',', '.'); ?></td>
                    <td class="text-end"><?php echo number_format($row->kredit_ns, 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-end">TOTAL NERACA SALDO</th>
                    <th class="text-end">
                        <?php echo number_format($saldo['total_debit'], 0, ',', '.'); ?>
                    </th>
                    <th class="text-end">
                        <?php echo number_format($saldo['total_kredit'], 0, ',', '.'); ?>
                    </th>
                </tr>
                <?php if ($saldo['total_debit'] != $saldo['total_kredit']): ?>
                    <tr>
                        <th colspan="5" class="text-center bg-danger">
                            NERACA SALDO TIDAK SEIMBANG!
                        </th>
                    </tr>
                <?php endif; ?>
            </tfoot>
        </table>
    </div>
</body>
</html>