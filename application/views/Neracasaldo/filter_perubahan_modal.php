    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Perubahan Modal</h6>
    </div>

    <div class="card-body">

        <form action="<?php echo base_url('neracasaldo/cetak_perubahan_modal'); ?>" method="post">

            <div class="form-group">
                <label for="tgl_awal">Tanggal Awal</label>
                <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" value="<?php echo date('Y-m-01'); ?>" required>
            </div>

            <div class="form-group">
                <label for="tgl_akhir">Tanggal Akhir</label>
                <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" value="<?php echo date('Y-m-t'); ?>" required>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-eye"></i> Tampilkan
                </button>
            </div>

        </form>

    </div> 
</div>