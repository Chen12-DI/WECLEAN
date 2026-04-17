<?php
// Start of ultra-safe PHP view file

$html_content = '
<style>
    .widget-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    .widget {
        background-color: #ffffff;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border: 1px solid #e9ecef;
        overflow: hidden; 
    }
    .widget-header {
        padding: 12px 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
    .widget-title {
        font-size: 0.9rem; 
        font-weight: 700;
        color: #495057;
        text-transform: uppercase;
        margin: 0;
    }
    .widget-body {
        padding: 20px;
    }
    .stat-widget .stat-content {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .stat-widget .stat-value {
        font-size: 1.7rem;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    .stat-widget .stat-desc {
        font-size: 0.9rem;
        color: #7f8c8d;
    }
    .stat-widget .stat-icon {
        font-size: 2rem;
        color: #3498db;
        opacity: 0.8;
    }
    .widget-table {
        padding: 0; 
    }
    .widget-table table {
        width: 100%;
        border-collapse: collapse;
    }
    .widget-table th {
        text-align: left;
        font-size: 0.8rem;
        color: #6c757d;
        padding: 12px 20px;
        border-bottom: 2px solid #dee2e6;
        text-transform: uppercase;
        background-color: #f8f9fa;
    }
    .widget-table td {
        padding: 12px 20px;
        border-bottom: 1px solid #f1f3f5;
        font-size: 0.9rem;
        color: #333;
    }
    .widget-table tr:last-child td {
        border-bottom: none;
    }
    .badge-aksi { 
        padding: 4px 8px; 
        border-radius: 4px; 
        color: white; 
        font-size: 0.7rem; 
        font-weight: 600; 
        text-transform: uppercase;
    }
    .bg-tambah { background-color: #28a745; }
    .bg-update { background-color: #ffc107; color: #333; }
    .bg-hapus { background-color: #dc3545; }
    .bg-secondary { background-color: #6c757d; } 
    .text-small { font-size: 0.85rem; color: #666; }
    .date-small { font-size: 0.8rem; color: #999; }
</style>

<div class="widget-row">
    
    <div class="widget stat-widget">
        <div class="widget-header">
            <h3 class="widget-title">Kas Saat Ini</h3>
        </div>
        <div class="widget-body">
            <div class="stat-content">
                <div>
                    <div class="stat-value">Rp ' . number_format($total_kas, 0, ',', '.') . '</div>
                    <div class="stat-desc">Total Saldo Kas & Bank</div>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="widget stat-widget">
        <div class="widget-header">
            <h3 class="widget-title">Pendapatan (Tahun Ini)</h3>
        </div>
        <div class="widget-body">
            <div class="stat-content">
                <div>
                    <div class="stat-value">Rp ' . number_format($pendapatan_tahun_ini, 0, ',', '.') . '</div>
                    <div class="stat-desc">Akumulasi ' . date('Y') . '</div>
                </div>
                <div class="stat-icon" style="color: #27ae60;">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="widget stat-widget">
        <div class="widget-header">
            <h3 class="widget-title">Beban (Tahun Ini)</h3>
        </div>
        <div class="widget-body">
            <div class="stat-content">
                <div>
                    <div class="stat-value">Rp ' . number_format($beban_tahun_ini, 0, ',', '.') . '</div>
                    <div class="stat-desc">Akumulasi ' . date('Y') . '</div>
                </div>
                <div class="stat-icon" style="color: #e74c3c;">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="widget stat-widget">
        <div class="widget-header">
            <h3 class="widget-title">Laba Bersih (Tahun Ini)</h3>
        </div>
        <div class="widget-body">
            <div class="stat-content">
                <div>
                    <div class="stat-value">Rp ' . number_format($laba_tahun_ini, 0, ',', '.') . '</div>
                    <div class="stat-desc">Pendapatan - Beban</div>
                </div>
                <div class="stat-icon" style="color: #f39c12;">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

</div> 
<div class="widget widget-table">
    <div class="widget-header">
        <h3 class="widget-title">Aktivitas Terakhir</h3>
    </div>
    <div class="widget-body">
        <table>
            <thead>
                <tr>
                    <th width="20%">Waktu</th>
                    <th width="10%" style="text-align: center;">Aksi</th>
                    <th width="50%">Keterangan</th>
                    <th width="20%">Oleh</th>
                </tr>
            </thead>
            <tbody>
';

if (empty($riwayat_aktivitas)) {
    $html_content .= '
        <tr>
            <td colspan="4" style="text-align: center; padding: 30px; color: #999;">
                <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 10px; display:block;"></i>
                Belum ada aktivitas tercatat.
            </td>
        </tr>
    ';
} else {
    foreach ($riwayat_aktivitas as $log) {
        
        // --- LOGIKA AKSI YANG SUDAH DIPERBAIKI (TETAP DI DALAM PHP) ---
        $badge_class = 'bg-secondary';
        $aksi_raw = strtoupper($log->aksi);
        $aksi_display = $aksi_raw;

        if (in_array($aksi_raw, ['TAMBAH', 'INPUT', 'ADD'])) {
            $badge_class = 'bg-tambah';
            $aksi_display = 'TAMBAH';
        } elseif (in_array($aksi_raw, ['UPDATE', 'EDIT', 'UBAH'])) {
            $badge_class = 'bg-update';
            $aksi_display = 'UPDATE';
        } elseif (in_array($aksi_raw, ['HAPUS', 'DELETE'])) {
            $badge_class = 'bg-hapus';
            $aksi_display = 'HAPUS';
        } elseif (empty($aksi_raw) || in_array($aksi_raw, ['SYSTEM', 'PAYMENT'])) {
            if (strpos($log->user_pelaku, 'System') !== FALSE || strpos($log->user_pelaku, 'Gateway') !== FALSE || $aksi_raw == 'SYSTEM' || $aksi_raw == 'PAYMENT') {
                $badge_class = 'bg-tambah';
                $aksi_display = 'TAMBAH';
            } else {
                $badge_class = 'bg-secondary';
                if (empty($aksi_display)) $aksi_display = '-';
            }
        } else {
            $badge_class = 'bg-secondary';
            if (empty($aksi_display)) $aksi_display = '-';
        }
        // --- AKHIR LOGIKA AKSI ---

        $html_content .= '
            <tr>
                <td class="date-small">
                    <i class="far fa-clock"></i> 
                    ' . date('d M Y H:i', strtotime($log->tanggal_jam)) . '
                </td>
                <td style="text-align: center;">
                    <span class="badge-aksi ' . $badge_class . '">' . $aksi_display . '</span>
                </td>
                <td class="text-small">
                    ' . $log->keterangan . '
                </td>
                <td class="text-small" style="font-weight:bold;">
                    <i class="fas fa-user-circle"></i> ' . $log->user_pelaku . '
                </td>
            </tr>
        ';
    }
}

$html_content .= '
            </tbody>
        </table>
    </div>
</div>
';

echo $html_content;

?>