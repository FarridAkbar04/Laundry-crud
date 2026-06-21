<?= view('components/header') ?>
<?= view('components/sidebar') ?>

<main id="main" class="main">

  <div class="pagetitle">
    <h1>Dashboard</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= base_url('/') ?>">Home</a></li>
        <li class="breadcrumb-item active">Dashboard</li>
      </ol>
    </nav>
  </div><section class="section dashboard">
    <div class="row">
      <div class="col-lg-12">
        <div class="card info-card sales-card">
          <div class="card-body pt-4">
            <div class="d-flex align-items-center">
              <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" style="width: 64px; height: 64px; font-size: 32px;">
                <i class="bi bi-shop"></i>
              </div>
              <div class="ps-4">
                <span class="text-primary small pt-1 fw-bold">Selamat Datang | Admin</span>
                <h3 class="fw-bold mt-1 text-dark">Sistem Informasi Laundry Mandiri</h3>
                <p class="text-muted mb-0">Silakan gunakan menu navigasi di sebelah kiri untuk mengelola data master jenis layanan laundry Anda secara real-time.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main><?= view('components/footer') ?>