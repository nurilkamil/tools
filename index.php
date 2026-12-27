<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sistem Pengaduan Masyarakat') ?> - Aspirasi Desa KP.Permata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #eef4fc;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #0b2242 0%, #13386b 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            z-index: 1030;
        }

        .hero-section {
            color: #ffffff;
            border-radius: 0px;
            box-shadow: 0;
        }

        .card-custom {
            border: none;
            border-radius: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-custom:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08) !important;
        }

        .table-custom th {
            background-color: #111827;
            color: #ffffff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            padding: 14px 12px;
        }

        .img-preview {
            border-radius: 8px;
            object-fit: cover;
            width: 60px;
            height: 60px;
        }

        .news-card-modern {
            border: none;
            border-radius: 18px;
            overflow: hidden;
            background: #ffffff;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .news-card-modern:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12) !important;
        }

        .news-thumb-wrapper {
            position: relative;
            height: 155px;
            overflow: hidden;
        }

        .news-thumb-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .news-card-modern:hover .news-thumb-wrapper img {
            transform: scale(1.06);
        }

        .news-badge-float {
            position: absolute;
            top: 12px;
            left: 12px;
            backdrop-filter: blur(6px);
            background: rgba(255, 255, 255, 0.92);
            font-weight: 600;
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 50px;
        }
    </style>
</head>

<body>

    <!-- Navbar Sticky-Top-->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top shadow-sm py-3">
        <div class="container-fluid px-3 px-lg-5">
            <a class="navbar-brand fw-bold fs-5 text-white" href="<?= base_url('pengaduan') ?>">
                <i class="fa-solid fa-bullhorn text-info me-2"></i>Aspirasi Desa KP.Permata
            </a>

            <div class="d-flex align-items-center gap-3">
                <span class="text-white-50 small d-none d-sm-inline">
                    Halo, <strong class="text-white"><?= esc(session()->get('nama') ?? 'Administrator Desa') ?></strong>
                </span>
                <a href="<?= base_url('logout') ?>"
                    class="btn btn-danger btn-sm px-3 fw-semibold rounded-3"
                    onclick="return confirm('Yakin ingin keluar dari sistem?')">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <!-- Konten Utama Halaman Pengaduan -->
    <div class="container-fluid px-0">

        <!-- Hero Banner Foto Desa + Overlay Biru -->
        <div class="hero-section py-5 px-3 px-lg-4" style="background: linear-gradient(135deg, rgba(22, 82, 184, 0.88) 0%, rgba(43, 125, 233, 0.82) 100%), url('<?= base_url('images/desa_sumsel.jpg') ?>') center/cover no-repeat;">
            <div class="row align-items-center mx-0">
                <div class="col-md-8 px-0">
                    <h1 class="fw-bold mb-2">Layanan Pengaduan Warga</h1>
                    <p class="mb-0 opacity-90 fs-5">Sampaikan laporan permasalahan di lingkungan Anda secara cepat, transparan, dan terintegrasi.</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0 px-0">
                    <a href="<?= base_url('pengaduan/tambah') ?>" class="btn btn-light btn-lg fw-bold shadow-sm text-primary px-4">
                        <i class="fa-solid fa-plus-circle me-1"></i> Buat Laporan Baru
                    </a>
                </div>
            </div>
        </div>


        <!-- Tabel Data Utama -->
        <div class="card table-section-full shadow-sm">
            <div class="card-header bg-white py-3 px-3 px-lg-4 border-bottom">
                <h5 class="mb-0 fw-bold text-secondary">
                    <i class="fa-solid fa-list me-2"></i>Daftar Laporan Masuk
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-custom">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th class="text-center" style="width: 90px;">Bukti</th>
                                <th>Pelapor & NIK</th>
                                <th>Kategori</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th style="width: 240px;">Tanggapan Desa</th>
                                <th class="text-center" style="width: 130px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pengaduan)) : ?>
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="fa-solid fa-inbox fs-2 mb-2 d-block"></i> Belum ada laporan pengaduan.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1;
                                foreach ($pengaduan as $row) : ?>
                                    <tr>
                                        <td class="text-center fw-bold text-muted"><?= $no++ ?></td>
                                        <td class="text-center">
                                            <?php if (!empty($row['foto_bukti'])) : ?>
                                                <img src="<?= base_url('uploads/' . $row['foto_bukti']) ?>" class="img-preview shadow-sm" alt="Bukti">
                                            <?php else : ?>
                                                <span class="badge bg-light text-secondary border">No Image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark"><?= esc($row['nama_pelapor']) ?></div>
                                            <small class="text-muted"><i class="fa-solid fa-id-card me-1"></i><?= esc($row['nik']) ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-primary border border-primary-subtle">
                                                <?= esc($row['kategori_pengaduan']) ?>
                                            </span>
                                        </td>
                                        <td><small class="text-muted"><i class="fa-regular fa-calendar me-1"></i><?= date('d/m/Y', strtotime($row['tanggal_pengaduan'])) ?></small></td>
                                        <td>
                                            <?php if ($row['status'] == 'Pending') : ?>
                                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="fa-solid fa-clock me-1"></i>Pending</span>
                                            <?php elseif ($row['status'] == 'Proses') : ?>
                                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill"><i class="fa-solid fa-spinner me-1"></i>Proses</span>
                                            <?php else : ?>
                                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fa-solid fa-check me-1"></i>Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                        <!-- Kolom Tanggapan Desa -->
                                        <td>
                                            <?php if (!empty($row['tanggapan'])) : ?>
                                                <div class="small text-dark bg-light border rounded-3 p-2">
                                                    <i class="fa-solid fa-reply text-primary me-1"></i><?= esc($row['tanggapan']) ?>
                                                </div>
                                            <?php else : ?>
                                                <span class="text-muted small fst-italic">Belum ada tanggapan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <a href="<?= base_url('pengaduan/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-warning me-1" title="Edit/Tanggapi">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <a href="<?= base_url('pengaduan/hapus/' . $row['id']) ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus laporan ini?')" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>

                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <footer class="mt-5 py-4 text-white" style="background: linear-gradient(135deg, #1652b8 0%, #2b7de9 100%);">
        <div class="container-fluid px-lg-5 text-center">
            <p class="mb-1 fw-semibold">
                &copy; <?= date('Y') ?> Sistem Pengaduan Masyarakat Desa KP. Permata
            </p>
            <small class="text-white-50">
                Layanan Aspirasi & Pengaduan Online Warga
            </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>