    <link rel="stylesheet" href="<?php echo base_url('assets/style.css'); ?>">
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Filter Neraca Saldo</h6>
    </div>
    <div class="card-body">
        
        <div id="validationAlert" class="alert alert-danger alert-dismissible fade show" role="alert" style="display: none;">
            <strong> Peringatan!</strong> Tanggal Awal tidak boleh melebihi Tanggal Akhir. Silakan periksa kembali.
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        
        <form action="<?php echo base_url('neracasaldo/cetak'); ?>" method="post" id="filterForm">
            
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="tgl_awal">Tanggal Awal (Dari Tanggal)</label>
                        <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" value="<?php echo date('Y-m-01'); ?>" required>
                    </div>
                </div>
                
                <div class="col-md-5">
                    <div class="form-group">
                        <label for="tgl_akhir">Tanggal Akhir (Per Tanggal)</label>
                        <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" value="<?php echo date('Y-m-t'); ?>" required>
                    </div>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <div class="form-group" style="width: 100%;">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-eye"></i> Tampilkan 
                        </button>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    document.getElementById('filterForm').addEventListener('submit', function(event) {
        
        const tglAwalInput = document.getElementById('tgl_awal');
        const tglAkhirInput = document.getElementById('tgl_akhir');
        const alertBox = document.getElementById('validationAlert');

        
        const tglAwal = tglAwalInput.value;
        const tglAkhir = tglAkhirInput.value;


        if (tglAwal > tglAkhir) {
        
            event.preventDefault(); 
            

            alertBox.style.display = 'block'; 
            

            tglAwalInput.focus();
            
            
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 5000);
            
        } else {
            
            alertBox.style.display = 'none';
        }
    });
</script>