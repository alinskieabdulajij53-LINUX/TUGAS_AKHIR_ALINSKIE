<?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    </div>
  </main>
<?php else: ?>
  </div>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script>
  // Semua <table class="datatable"> otomatis: urut kolom, cari, pilih jumlah baris, paginasi (bahasa Indonesia)
  $(function () {
    $('table.datatable').DataTable({
      order: [[0, 'asc']],
      pageLength: 10,
      columnDefs: [{ targets: 'no-sort', orderable: false }],
      language: {
        lengthMenu: 'Tampilkan _MENU_ data per halaman',
        search: 'Cari:',
        info: 'Menampilkan halaman _PAGE_ dari _PAGES_',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ data)',
        zeroRecords: 'Data tidak ditemukan',
        emptyTable: 'Belum ada data',
        paginate: { previous: 'Sebelumnya', next: 'Selanjutnya' }
      }
    });
  });
</script>
</body>
</html>
