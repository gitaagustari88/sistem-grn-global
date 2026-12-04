<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div>

    <!-- HEADER HALAMAN -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h2 class="page-title">Inbox &amp; Riwayat GRN</h2>
            <p class="page-subtitle">Daftar Goods Receipt Note yang diserahkan.</p>
        </div>

        <div>
            <a href="<?= base_url('grn/form') ?>" class="btn btn-primary d-inline-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Input GRN</span>
            </a>
        </div>
    </div>

    <!-- PESAN SUKSES -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4 py-2 px-3" role="alert">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 15px;"></i>
            <div class="small">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
                style="position: static; padding: 8px; margin-left: auto; flex-shrink: 0;"
            ></button>
        </div>
    <?php endif; ?>

    <!-- PESAN ERROR -->
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4 py-2 px-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 15px;"></i>
            <div class="small">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"
                style="position: static; padding: 8px; margin-left: auto; flex-shrink: 0;"
            ></button>
        </div>
    <?php endif; ?>

    <!-- FORM PENCARIAN -->
    <div class="card mb-4">
        <div class="card-body p-3">
            <form method="get" action="<?= base_url('grn') ?>">
                <div class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <select name="field" class="form-select">
                            <option value="nama_supplier" <?= ($field ?? '') === 'nama_supplier' ? 'selected' : '' ?>>
                                Nama Supplier
                            </option>
                            <option value="no_surat" <?= ($field ?? '') === 'no_surat' ? 'selected' : '' ?>>
                                No. Surat Jalan
                            </option>
                            <option value="no_po" <?= ($field ?? '') === 'no_po' ? 'selected' : '' ?>>
                                No. PO
                            </option>
                            <option value="no_grn" <?= ($field ?? '') === 'no_grn' ? 'selected' : '' ?>>
                                No. GRN
                            </option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <input
                            type="text"
                            name="keyword"
                            class="form-control"
                            placeholder="Ketik kata kunci pencarian..."
                            value="<?= esc($keyword ?? '') ?>"
                        >
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Cari
                        </button>
                    </div>

                    <div class="col-md-1">
                        <a href="<?= base_url('grn') ?>" class="btn btn-light border w-100" title="Reset">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA GRN -->
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">Nama Supplier</th>
                        <th>No. Surat Jalan</th>
                        <th>No. PO</th>
                        <th>No. GRN</th>
                        <th>Tanggal Serah</th>
                        <th>File Surat Jalan</th>
                        <th>File GRN</th>
                        <th>Berita Acara</th>
                        <th>Status</th>
                        <th class="text-center">Alasan Penolakan</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($surat)): ?>
                        <?php foreach ($surat as $row): ?>
                            <?php
                                $status = strtolower(trim($row['status'] ?? ''));
                                $isDiterima = in_array($status, ['diterima', 'received', 'confirmed']);
                                $isDitolak = in_array($status, ['ditolak', 'rejected']);
                                $alasan = $row['alasan_penolakan'] ?? $row['alasan'] ?? '';

                                // File Surat
                                $fileSurat = $row['file_surat'] ?? '';
                                $hasFileSurat = !empty($fileSurat);
                                $extSurat = $hasFileSurat ? strtolower(pathinfo($fileSurat, PATHINFO_EXTENSION)) : '';
                                $isImageSurat = in_array($extSurat, ['jpg', 'jpeg', 'png']);
                                $fileSuratUrl = $hasFileSurat ? base_url('uploads/surat/' . $fileSurat) : '#';

                                // File GRN
                                $fileGrn = $row['file_grn'] ?? '';
                                $hasFileGrn = !empty($fileGrn);
                                $extGrn = $hasFileGrn ? strtolower(pathinfo($fileGrn, PATHINFO_EXTENSION)) : '';
                                $isImageGrn = in_array($extGrn, ['jpg', 'jpeg', 'png']);
                                $fileGrnUrl = $hasFileGrn ? base_url('uploads/grn/' . $fileGrn) : '#';

                                // Berita Acara
                                $beritaAcara = $row['berita_acara'] ?? '';
                                $hasBeritaAcara = !empty($beritaAcara);
                                $extBerita = $hasBeritaAcara ? strtolower(pathinfo($beritaAcara, PATHINFO_EXTENSION)) : '';
                                $isImageBerita = in_array($extBerita, ['jpg', 'jpeg', 'png']);
                                $beritaAcaraUrl = $hasBeritaAcara ? base_url('uploads/berita_acara/' . $beritaAcara) : '#';
                            ?>

                            <tr>
                                <!-- Nama Supplier -->
                                <td class="ps-3 fw-medium">
                                    <?= esc($row['nama_supplier'] ?? '-') ?>
                                </td>

                                <!-- No Surat -->
                                <td class="fw-medium">
                                    <?= esc($row['no_surat'] ?? '-') ?>
                                </td>

                                <!-- No PO -->
                                <td>
                                    <?= esc($row['no_po'] ?? '-') ?>
                                </td>

                                <!-- No GRN -->
                                <td>
                                    <?= esc($row['no_grn'] ?? '-') ?>
                                </td>

                                <!-- Tanggal Serah (Teks saja, tanpa ikon) -->
                                <td class="text-nowrap">
                                    <?= !empty($row['tanggal_serah']) ? date('d/m/Y', strtotime($row['tanggal_serah'])) : '-' ?>
                                </td>

                                <!-- File Surat -->
                                <td>
                                    <?php if ($hasFileSurat): ?>
                                        <?php if ($isImageSurat): ?>
                                            <a
                                                href="javascript:void(0)"
                                                class="preview-trigger text-decoration-none"
                                                data-bs-toggle="modal"
                                                data-bs-target="#imagePreviewModal"
                                                data-img-src="<?= $fileSuratUrl ?>"
                                                data-img-title="Surat Jalan: <?= esc($row['no_surat']) ?>"
                                            >
                                                <img
                                                    src="<?= $fileSuratUrl ?>"
                                                    alt="Foto Surat"
                                                    class="rounded border"
                                                    style="width: 40px; height: 40px; object-fit: cover;"
                                                >
                                            </a>
                                        <?php elseif ($extSurat === 'pdf'): ?>
                                            <a href="<?= $fileSuratUrl ?>" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2">
                                                PDF
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- File GRN -->
                                <td>
                                    <?php if ($hasFileGrn): ?>
                                        <?php if ($isImageGrn): ?>
                                            <a
                                                href="javascript:void(0)"
                                                class="preview-trigger text-decoration-none"
                                                data-bs-toggle="modal"
                                                data-bs-target="#imagePreviewModal"
                                                data-img-src="<?= $fileGrnUrl ?>"
                                                data-img-title="GRN: <?= esc($row['no_grn']) ?>"
                                            >
                                                <img
                                                    src="<?= $fileGrnUrl ?>"
                                                    alt="File GRN"
                                                    class="rounded border"
                                                    style="width: 40px; height: 40px; object-fit: cover;"
                                                >
                                            </a>
                                        <?php elseif ($extGrn === 'pdf'): ?>
                                            <a href="<?= $fileGrnUrl ?>" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2">
                                                PDF
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Berita Acara -->
                                <td>
                                    <?php if ($hasBeritaAcara): ?>
                                        <?php if ($isImageBerita): ?>
                                            <a
                                                href="javascript:void(0)"
                                                class="preview-trigger text-decoration-none"
                                                data-bs-toggle="modal"
                                                data-bs-target="#imagePreviewModal"
                                                data-img-src="<?= $beritaAcaraUrl ?>"
                                                data-img-title="Berita Acara: <?= esc($row['no_grn']) ?>"
                                            >
                                                <img
                                                    src="<?= $beritaAcaraUrl ?>"
                                                    alt="Berita Acara"
                                                    class="rounded border"
                                                    style="width: 40px; height: 40px; object-fit: cover;"
                                                >
                                            </a>
                                        <?php elseif ($extBerita === 'pdf'): ?>
                                            <a href="<?= $beritaAcaraUrl ?>" target="_blank" class="btn btn-sm btn-outline-danger py-1 px-2">
                                                PDF
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Status (Badge teks saja, tanpa ikon) -->
                                <td>
                                    <?php if ($status === 'diserahkan'): ?>
                                        <span class="badge-status badge-status-pending">
                                            Diserahkan
                                        </span>
                                    <?php elseif ($isDiterima): ?>
                                        <span class="badge-status badge-status-received">
                                            Diterima
                                        </span>
                                    <?php elseif ($isDitolak): ?>
                                        <span class="badge-status badge-status-rejected">
                                            Ditolak
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-status">
                                            <?= esc(ucfirst($row['status'] ?? '-')) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Alasan Penolakan (Teks saja) -->
                                <td class="text-center">
                                    <?php if ($isDitolak): ?>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger py-1 px-2 btn-lihat-alasan"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalLihatAlasan"
                                            data-no-grn="<?= esc($row['no_grn']) ?>"
                                            data-supplier="<?= esc($row['nama_supplier']) ?>"
                                            data-no-surat="<?= esc($row['no_surat']) ?>"
                                            data-alasan="<?= esc($alasan ?: 'Tidak ada catatan alasan penolakan dari Accounting.') ?>"
                                            data-edit-url="<?= base_url('grn/edit?id=' . $row['id']) ?>"
                                            title="Lihat Alasan Penolakan"
                                        >
                                            Lihat Alasan
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                </td>

                                <!-- Aksi (Hanya Edit yang boleh berikon) -->
                                <td class="text-center">
                                    <?php if ($isDiterima): ?>
                                        <span class="text-muted small">Terkunci</span>
                                    <?php elseif ($isDitolak): ?>
                                        <a href="<?= base_url('grn/edit?id=' . $row['id']) ?>" class="btn btn-sm btn-danger py-1 px-2">
                                            <i class="bi bi-pencil-square me-1"></i> Edit &amp; Kirim
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= base_url('grn/edit?id=' . $row['id']) ?>" class="btn btn-sm btn-outline-primary py-1 px-2">
                                            <i class="bi bi-pencil me-1"></i> Edit
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-5">
                                Belum ada data GRN yang terdaftar.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ═══════════════════════════════════════════
     MODAL PREVIEW FILE DOKUMEN
════════════════════════════════════════════ -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="previewModalTitle">Preview Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center p-3">
                <img src="" id="previewModalImage" class="img-fluid rounded border" alt="Preview Dokumen" style="max-height: 75vh; object-fit: contain;">
            </div>
            <div class="modal-footer">
                <a href="#" id="previewDownloadBtn" class="btn btn-primary" target="_blank">
                    Buka Ukuran Penuh
                </a>
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     MODAL LIHAT ALASAN PENOLAKAN
════════════════════════════════════════════ -->
<div class="modal fade" id="modalLihatAlasan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Catatan Penolakan Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <div class="small text-muted">Nomor Surat Jalan:</div>
                    <div class="fw-bold" id="modalAlasanNoSurat">-</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted">Nomor GRN:</div>
                    <div class="fw-bold" id="modalAlasanNoGrn">-</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted">Supplier:</div>
                    <div class="fw-bold" id="modalAlasanSupplier">-</div>
                </div>
                <div class="mb-2">
                    <label class="form-label text-danger">Alasan Penolakan dari Accounting:</label>
                    <div class="p-3 bg-light rounded border text-dark" id="modalAlasanText" style="white-space: pre-wrap; font-size: 0.9rem;">
                        -
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" id="btnModalEditDirect" class="btn btn-primary">
                    <i class="bi bi-pencil-square me-1"></i> Perbaiki Dokumen
                </a>
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Preview Gambar
    document.querySelectorAll('.preview-trigger').forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var imgSrc = this.getAttribute('data-img-src');
            var imgTitle = this.getAttribute('data-img-title') || 'Preview Dokumen';
            var previewImg = document.getElementById('previewModalImage');
            var previewTitle = document.getElementById('previewModalTitle');
            var downloadBtn = document.getElementById('previewDownloadBtn');

            if (previewImg && previewTitle && downloadBtn) {
                previewImg.src = imgSrc;
                previewTitle.textContent = imgTitle;
                downloadBtn.href = imgSrc;
            }
        });
    });

    // Lihat Alasan Penolakan
    document.querySelectorAll('.btn-lihat-alasan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var noGrn = this.getAttribute('data-no-grn');
            var supplier = this.getAttribute('data-supplier');
            var noSurat = this.getAttribute('data-no-surat');
            var alasan = this.getAttribute('data-alasan');
            var editUrl = this.getAttribute('data-edit-url');

            document.getElementById('modalAlasanNoGrn').textContent = noGrn || '-';
            document.getElementById('modalAlasanSupplier').textContent = supplier || '-';
            document.getElementById('modalAlasanNoSurat').textContent = noSurat || '-';
            document.getElementById('modalAlasanText').textContent = alasan || '-';
            document.getElementById('btnModalEditDirect').href = editUrl || '#';
        });
    });
});
</script>
<?= $this->endSection() ?>
