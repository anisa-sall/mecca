<?php
include '../koneksi.php';

// Ambil parameter pagination
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Query untuk data customer
$query = mysqli_query($conn, "SELECT * FROM transaksi join kasir on transaksi.idkasir=kasir.idkasir join customer on transaksi.idcustomer=customer.idcustomer join kendaraan on transaksi.nopolisi=kendaraan.nopolisi LIMIT $start, $limit");

// Query untuk total data
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi");
$data_total = mysqli_fetch_assoc($query_total);
$total_pages = ceil($data_total['total'] / $limit);
?>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th style="width: 10%" class="text-center">ID</th>
        <th style="width: 14%">Nama Kasir</th>
        <th style="width: 14%">Nama Customer</th>
        <th style="width: 14%">No.Polisi</th>
        <th style="width: 14%">Tanggal Transaksi</th>
        <th style="width: 12%">DP</th>
        <th style="width: 12%">Total</th>
        <th style="width: 10%" class="text-center">Aksi</th>
        <th style="width: 10%" class="text-center">Keterangan</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($data = mysqli_fetch_array($query)): ?>
      <tr>
        <td class="text-center">
          <span class="badge bg-primary rounded-3"><?php echo htmlspecialchars($data['idtransaksi']); ?></span>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['namakasir']); ?></span>
          </div>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['namacustomer']); ?></span>
            <small class="text-muted">Member sejak 2023</small>
          </div>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['nopolisi']); ?></span>
          </div>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['tanggaltransaksi']); ?></span>
          </div>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['dp']); ?></span>
          </div>
        </td>
        <td>
          <div class="d-flex flex-column">
            <span class="fw-semibold"><?php echo htmlspecialchars($data['total']); ?></span>
          </div>
        </td>
        <td class="text-center">
          <div class="d-flex justify-content-center gap-1">
            <a href="javascript:void(0)" class="btn btn-sm btn-outline-warning px-2 btn-edit" 
                data-id="<?php echo $data['idtransaksi']; ?>"
                data-namakasir="<?php echo htmlspecialchars($data['idkasir']); ?>"
                data-namacustomer="<?php echo htmlspecialchars($data['idcustomer']); ?>"
                data-nopolisi="<?php echo htmlspecialchars($data['nopolisi']); ?>"
                data-tanggaltransaksi="<?php echo htmlspecialchars($data['tanggaltransaksi']); ?>"              
                data-dp="<?php echo htmlspecialchars($data['dp']); ?>"
                data-total="<?php echo htmlspecialchars($data['total']); ?>">
                <i class="ti ti-edit fs-4"></i>
                
            </a>
            <a href="transaksihapus.php?idtransaksi=<?php echo $data['idtransaksi']; ?>" 
               onclick="return confirm('Yakin hapus data ini?')"
               class="btn btn-sm btn-outline-danger px-2" title="Hapus">
              <i class="ti ti-trash fs-4"></i>
              
            </a>
            </div>
        </td>



        <td class="text-center">
          <div class="d-flex justify-content-center gap-1">
            <a href="detaillihat.php?idtransaksi=<?php echo $data['idtransaksi']; ?>" 
               data-id="<?php echo $data['idtransaksi']; ?>"
                data-namakasir="<?php echo htmlspecialchars($data['namakasir']); ?>"
                data-namacustomer="<?php echo htmlspecialchars($data['namacustomer']); ?>"
                data-nopolisi="<?php echo htmlspecialchars($data['nopolisi']); ?>"
                data-tanggaltransaksi="<?php echo htmlspecialchars($data['tanggaltransaksi']); ?>"              
                data-dp="<?php echo htmlspecialchars($data['dp']); ?>"
                data-total="<?php echo htmlspecialchars($data['total']); ?>">
              <i class="ti ti-file-description fs-4"></i>
            </a>

            <a href="transaksicetak.php?idtransaksi=<?php echo $data['idtransaksi']; ?>" 
               
              <i class="ti ti-printer fs-4"></i>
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
          <a class="page-link" href="javascript:void(0)" onclick="loadTransaksiTable(<?php echo $page - 1; ?>)" title="Sebelumnya">
            <i class="ti ti-chevron-left"></i>
          </a>
        </li>
      <?php endif; ?>
      
      <?php for ($i = max(1, $page - 1); $i <= min($total_pages, $page + 1); $i++): ?>
        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
          <a class="page-link" href="javascript:void(0)" onclick="loadTransaksiTable(<?php echo $i; ?>)"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
      
      <?php if ($page < $total_pages): ?>
        <li class="page-item"> 
          <a class="page-link" href="javascript:void(0)" onclick="loadTransaksiTable(<?php echo $page + 1; ?>)" title="Selanjutnya">
            <i class="ti ti-chevron-right"></i>
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</div>