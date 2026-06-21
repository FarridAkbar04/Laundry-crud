<?= view('components/header') ?>
<?= view('components/sidebar') ?>

<main id="main" class="main">
    <div class="pagetitle">
        <h1><?= $title ?></h1>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Daftar Jenis Layanan</h5>
                
                <!-- Tombol Tambah memicu Modal Bootstrap -->
                <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle"></i> Tambah Layanan Baru
                </button>

                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Layanan</th>
                            <th>Harga / Kg</th>
                            <th>Estimasi Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($layanan as $row) : ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= esc($row['nama_layanan']) ?></td>
                            <td>Rp <?= number_format($row['harga_per_kg'], 0, ',', '.') ?></td>
                            <td><?= esc($row['estimasi_waktu']) ?></td>
                            <td>
                                <!-- Tombol Edit memicu Modal Edit Spesifik ID -->
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id'] ?>">
                                    <i class="bi bi-pencil"></i> Edit
                                </button>
                                <a href="/layanan/hapus/<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="bi bi-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>

                        <!-- MODAL EDIT DATA -->
                        <div class="modal fade" id="modalEdit<?= $row['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="/layanan/ubah/<?= $row['id'] ?>" method="post">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Layanan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Layanan</label>
                                                <input type="text" name="nama_layanan" class="form-control" value="<?= esc($row['nama_layanan']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Harga / Kg</label>
                                                <input type="number" name="harga_per_kg" class="form-control" value="<?= esc($row['harga_per_kg']) ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Estimasi Waktu</label>
                                                <input type="text" name="estimasi_waktu" class="form-control" value="<?= esc($row['estimasi_waktu']) ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<!-- MODAL TAMBAH DATA -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/layanan/simpan" method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Layanan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Layanan</label>
                        <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci Kering Setrika" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga / Kg</label>
                        <input type="number" name="harga_per_kg" class="form-control" placeholder="7000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estimasi Waktu</label>
                        <input type="text" name="estimasi_waktu" class="form-control" placeholder="2 Hari" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= view('components/footer') ?>