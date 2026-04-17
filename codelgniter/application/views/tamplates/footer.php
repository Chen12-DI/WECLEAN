<!-- FOOTER CONTENT -->
    <div class="footer" style="text-align: center; padding: 25px; color: #a0aec0; font-size: 13px; border-top: 1px solid #e2e8f0; margin-top: 40px;">
        <p>
            &copy; <?php echo date('Y'); ?> <strong>Sistem Akuntansi</strong>. 
            Dibuat dengan CodeIgniter.
        </p>
    </div>

</div> 
<style>
    
    .modal {
        display: none; 
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5); 
        backdrop-filter: blur(2px);
    }

   
    .modal-content {
        background-color: #fefefe;
        margin: 10% auto; 
        padding: 0;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        width: 50%; 
        max-width: 500px;
        animation: slideDown 0.3s ease-out;
    }

    @keyframes slideDown {
        from {transform: translateY(-20px); opacity: 0;}
        to {transform: translateY(0); opacity: 1;}
    }

    /* Header Modal */
    .modal-header {
        padding: 15px 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        border-radius: 10px 10px 0 0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 { margin: 0; font-size: 18px; color: #333; }

 
    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        font-weight: bold;
        color: #aaa;
        cursor: pointer;
    }
    .close-btn:hover { color: #000; }

   
    .modal-body { padding: 20px; }

  
    .form-actions {
        margin-top: 20px;
        text-align: right;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        margin-left: 10px;
        font-weight: 500;
    }

    .btn-secondary { background-color: #e2e8f0; color: #4a5568; }
    .btn-secondary:hover { background-color: #cbd5e0; }

    .btn-danger { background-color: #e53e3e; color: white; }
    .btn-danger:hover { background-color: #c53030; }
</style>


<div class="modal" id="addModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Form Data</h3>
            <button class="close-btn" id="closeModal">&times;</button>
        </div>
        <div class="modal-body">
            
            <p class="text-center text-gray-500">Form content goes here...</p>
        </div>
    </div>
</div>


<div class="modal" id="deleteModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Konfirmasi Hapus</h3>
            <button class="close-btn" id="closeDeleteModal">&times;</button>
        </div>
        <div class="modal-body">
            <div class="delete-confirmation">
                <p style="margin-bottom: 20px; font-size: 15px;">Apakah Anda yakin ingin menghapus data ini? Data yang dihapus tidak dapat dikembalikan.</p>
                
                <form id="deleteForm" method="POST">
                  
                    <input type="hidden" name="action" value="hapus">
                  
                    <input type="hidden" name="id_to_delete" id="deleteId">
                    
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="cancelDeleteBtn">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
  
    const addModal = document.getElementById('addModal');
    const deleteModal = document.getElementById('deleteModal');

    const closeModal = document.getElementById('closeModal');
    const closeDeleteModal = document.getElementById('closeDeleteModal');
    
  
    const cancelDeleteBtn = document.getElementById('cancelDeleteBtn');

 
    const closeModalFunc = () => {
        if(addModal) addModal.style.display = 'none';
        if(deleteModal) deleteModal.style.display = 'none';
    };

   
    if(closeModal) closeModal.addEventListener('click', closeModalFunc);
    if(closeDeleteModal) closeDeleteModal.addEventListener('click', closeModalFunc);
    if(cancelDeleteBtn) cancelDeleteBtn.addEventListener('click', closeModalFunc);

    
    window.onclick = function(event) {
        if (event.target == addModal || event.target == deleteModal) {
            closeModalFunc();
        }
    }

 
    function confirmDelete(id, baseUrl = '') {
        // Set ID ke input hidden
        const deleteInput = document.getElementById('deleteId');
        if(deleteInput) deleteInput.value = id;

        // Opsional: Update action URL form jika base_url disediakan
        // Contoh pemakaian: confirmDelete(5, '<?php echo base_url('users/hapus/'); ?>')
        if(baseUrl) {
            document.getElementById('deleteForm').action = baseUrl + id;
        }

        // Tampilkan Modal
        if(deleteModal) deleteModal.style.display = 'block';
    }
</script>

</body>
</html>

