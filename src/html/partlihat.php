<?php
include '../koneksi.php';

// Ambil parameter pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Query untuk data part
$query = mysqli_query($conn, "SELECT * FROM part LIMIT $start, $limit");

// Query untuk total data
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM part");
$data_total = mysqli_fetch_assoc($query_total);
$total_pages = ceil($data_total['total'] / $limit);
?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th style="width: 25%" class="text-center">Nomor Part</th>
        <th style="width: 25%">Nama Part</th>
        <th style="width: 25%">Harga Satuan</th>
        <th style="width: 25%" class="text-center">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($data = mysqli_fetch_array($query)): ?>
      <tr>
        <td class="text-center">
          <span class="badge bg-primary rounded-3"><?php echo htmlspecialchars($data['partsnumber']); ?></span>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['namaparts']); ?></span>
          </div>
        </td>
        <td><?php echo htmlspecialchars($data['hargasatuan']); ?></td>
        </td>
        <td class="text-center">
          <div class="d-flex justify-content-center gap-1">
            <a href="javascript:void(0)" class="btn btn-sm btn-outline-warning px-2 btn-edit" 
                data-partsnumber="<?php echo $data['partsnumber']; ?>"
                data-nama="<?php echo htmlspecialchars($data['namaparts']); ?>"
                data-hargasatuan="<?php echo htmlspecialchars($data['hargasatuan']); ?>"
                >
                <i class="ti ti-edit fs-4"></i>
            </a>
            <a href="parthapus.php?partsnumber=<?php echo $data['partsnumber']; ?>" 
               onclick="return confirm('Yakin hapus data ini?')"
               class="btn btn-sm btn-outline-danger px-2" title="Hapus">
              <i class="ti ti-trash fs-4"></i>
            </a>
          </div>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-between align-items-center mt-3">
  <div class="text-muted small">
    Menampilkan halaman <?php echo $page; ?> dari <?php echo $total_pages; ?>
  </div>
  <nav>
    <ul class="pagination pagination-sm mb-0">
      <?php if ($page > 1): ?>
        <li class="page-item">
          <a class="page-link" href="javascript:void(0)" onclick="loadPartTable(<?php echo $page - 1; ?>)" title="Sebelumnya">
            <i class="ti ti-chevron-left"></i>
          </a>
        </li>
      <?php endif; ?>
      
      <?php for ($i = max(1, $page - 1); $i <= min($total_pages, $page + 1); $i++): ?>
        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
          <a class="page-link" href="javascript:void(0)" onclick="loadPartTable(<?php echo $i; ?>)"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
      
      <?php if ($page < $total_pages): ?>
        <li class="page-item"> 
          <a class="page-link" href="javascript:void(0)" onclick="loadPartTable(<?php echo $page + 1; ?>)" title="Selanjutnya">
            <i class="ti ti-chevron-right"></i>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>