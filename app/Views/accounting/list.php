<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div>

    <!-- HEADER HALAMAN -->
    <div class="mb-4">
        <h2 class="page-title">Inbox GRN</h2>
        <p class="page-subtitle">Daftar Goods Receipt Note (GRN) yang perlu diverifikasi.</p>
    </div>

    <!-- TAMPILAN INFORMASI SUPPLIER TANGGUNG JAWAB ACCOUNTING -->
<?php if (session()->get('role') === 'accounting'): ?>
    <?php if (!empty($assignedSuppliers)): ?>
        <div class="card mb-4">
            <div class="card-body p-3">
                <div class="d-flex align-items-center gap-2">
                    <span class="small fw-bold text-dark flex-shrink-0">
                        Daftar Supplier Anda (<?= count($assignedSuppliers) ?>):
                    </span>

                    <div class="d-flex align-items-center gap-2 overflow-hidden">
                        <span class="small text-muted text-truncate">
                            <?= esc(implode(', ', array_column($assignedSuppliers, 'nama_supp'))) ?>
                        </span>

                        <button type="button"
                            class="btn btn-link btn-sm p-0 text-decoration-none flex-shrink-0"
                            data-bs-toggle="modal"
                            data-bs-target="#modalDaftarSupplier">
                            Selengkapnya
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- POP-UP DAFTAR SUPPLIER -->
        <div class="modal fade" id="modalDaftarSupplier" tabindex="-1"
            aria-labelledby="modalDaftarSupplierLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header">
                        <h5 class="modal-title fw-semibold" id="modalDaftarSupplierLabel">
                            Daftar Supplier Anda
                        </h5>
                        <button type="button" class="btn-close"
                            data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            Total <?= count($assignedSuppliers) ?> supplier yang menjadi tanggung jawab Anda.
                        </p>

                        <div class="list-group">
                            <?php foreach ($assignedSuppliers as $index => $supplier): ?>
                                <div class="list-group-item">
                                    <span class="text-muted me-2"><?= $index + 1 ?>.</span>
                                    <?= esc($supplier['nama_supp']) ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    <?php elseif (!empty($hasNoSuppliers)): ?>
        <div class="alert alert-warning d-flex align-items-center gap-2 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
            <div>
                <strong>Perhatisan:</strong> Anda belum memiliki supplier.
            </div>
        </div>
    <?php endif; ?>
<?php endif; ?>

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
            <form method="get" action="<?= base_url('accounting') ?>">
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
                            <option value="status" <?= ($field ?? '') === 'status' ? 'selected' : '' ?>>
                                Status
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
                        <a href="<?= base_url('accounting') ?>" class="btn btn-light border w-100" title="Reset">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL DATA GRN ACCOUNTING -->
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
                        <th class="text-center">Status</th>
                        <th class="text-center">Alasan Penolakan</th>
                        <th class="text-center" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($surat)): ?>
                        <?php foreach ($surat as $row): ?>
                            <?php
                                $status = strtolower(trim($row['status'] ?? ''));
                                $isDiterima = ($status === 'diterima');
                                $isDitolak = ($status === 'ditolak');
                                $isMenunggu = ($status === 'diserahkan');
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
                                                    alt="Surat Jalan"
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
                                <td class="text-center">
                                    <?php if ($isMenunggu): ?>
                                        <span class="badge-status badge-status-pending">
                                            Menunggu Verifikasi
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
                                            <?= esc(ucfirst($status ?: '-')) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Alasan Penolakan (Teks saja) -->
<!-- Aksi -->
<td class="text-center">
    <?php if ($isMenunggu): ?>
        <div class="d-flex justify-content-center gap-1">

            <!-- Tombol Terima -->
            <button
                type="button"
                class="btn btn-sm btn-success py-1 px-2 btn-trigger-terima"
                data-bs-toggle="modal"
                data-bs-target="#modalTerimaGrn"
                data-id="<?= esc($row['id']) ?>"
                data-no-grn="<?= esc($row['no_grn']) ?>"
                data-supplier="<?= esc($row['nama_supplier']) ?>"
                data-no-surat="<?= esc($row['no_surat']) ?>"
            >
                Terima
            </button>

            <!-- Tombol Tolak -->
            <button
                type="button"
                class="btn btn-sm btn-outline-danger py-1 px-2 btn-trigger-tolak"
                data-bs-toggle="modal"
                data-bs-target="#modalTolakGrn"
                data-id="<?= esc($row['id']) ?>"
                data-no-grn="<?= esc($row['no_grn']) ?>"
                data-supplier="<?= esc($row['nama_supplier']) ?>"
                data-no-surat="<?= esc($row['no_surat']) ?>"
            >
                Tolak
            </button>

        </div>
    <?php elseif ($isDiterima): ?>
        <span class="badge-status badge-status-received">
            Sudah Diterima
        </span>
    <?php elseif ($isDitolak): ?>
        <div class="d-flex align-items-center justify-content-center gap-1">
            <span class="badge-status badge-status-rejected">
                Sudah Ditolak
            </span>
            <button
                type="button"
                class="btn btn-sm btn-outline-secondary py-1 px-2 btn-trigger-tolak"
                data-bs-toggle="modal"
                data-bs-target="#modalTolakGrn"
                data-id="<?= esc($row['id']) ?>"
                data-no-grn="<?= esc($row['no_grn']) ?>"
                data-supplier="<?= esc($row['nama_supplier']) ?>"
                data-no-surat="<?= esc($row['no_surat']) ?>"
                data-alasan="<?= esc($alasan) ?>"
                title="Ubah Alasan Penolakan"
            >
                <i class="bi bi-pencil-square"></i>
            </button>
        </div>
    <?php else: ?>
        <span class="text-muted small">-</span>
    <?php endif; ?>
</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-5">
                                <?php if (!empty($hasNoSuppliers)): ?>
                                    Belum ada supplier yang ditugaskan ke akun Anda.
                                <?php else: ?>
                                    Belum ada data GRN yang masuk.
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL KONFIRMASI TERIMA GRN -->
<div class="modal fade" id="modalTerimaGrn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="<?= base_url('accounting/terima') ?>" method="post" id="formTerimaGrn">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="terimaId">

                <div class="modal-header">
                    <h5 class="modal-title text-success">
                        Konfirmasi Penerimaan GRN
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">

                    <p class="text-muted mb-4">
                        Apakah Anda yakin ingin menerima dokumen GRN berikut?
                    </p>

                    <div class="mb-3">
                        <div class="small text-muted">Nomor Surat Jalan:</div>
                        <div class="fw-bold" id="terimaNoSurat">-</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Nomor GRN:</div>
                        <div class="fw-bold" id="terimaNoGrn">-</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Supplier:</div>
                        <div class="fw-bold" id="terimaSupplier">-</div>
                    </div>

                    <div class="alert alert-success small mb-0">
                        Setelah diterima, status dokumen tidak dapat diubah kembali.
                        Pastikan seluruh informasi dan dokumen telah diperiksa dengan benar.
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        Ya, Terima
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     MODAL TOLAK GRN (INPUT ALASAN)
════════════════════════════════════════════ -->
<div class="modal fade" id="modalTolakGrn" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="<?= base_url('accounting/tolak') ?>" method="post" id="formTolakGrn">
                <?= csrf_field() ?>
                <input type="hidden" name="id" id="tolakId">

                <div class="modal-header">
                    <h5 class="modal-title text-danger">Konfirmasi Penolakan Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <div class="small text-muted">Nomor Surat Jalan:</div>
                        <div class="fw-bold" id="tolakNoSurat">-</div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted">Nomor GRN:</div>
                        <div class="fw-bold" id="tolakNoGrn">-</div>
                    </div>
                    <div class="mb-3">
                        <div class="small text-muted">Supplier:</div>
                        <div class="fw-bold" id="tolakSupplier">-</div>
                    </div>
                    <div class="mb-2">
                        <label for="alasan_penolakan" class="form-label text-danger">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea
                            class="form-control"
                            id="alasan_penolakan"
                            name="alasan"
                            rows="4"
                            placeholder="Tuliskan alasan penolakan secara jelas agar dapat diperbaiki oleh Admin..."
                            required
                        ></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        Konfirmasi Tolak GRN
                    </button>
                </div>
            </form>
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
                <h5 class="modal-title text-danger">Catatan Penolakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <div class="small text-muted">Nomor Surat Jalan:</div>
                    <div class="fw-bold" id="modalLihatNoSurat">-</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted">Nomor GRN:</div>
                    <div class="fw-bold" id="modalLihatNoGrn">-</div>
                </div>
                <div class="mb-3">
                    <div class="small text-muted">Supplier:</div>
                    <div class="fw-bold" id="modalLihatSupplier">-</div>
                </div>
                <div class="mb-2">
                    <label class="form-label text-danger">Alasan Penolakan:</label>
                    <div class="p-3 bg-light rounded border text-dark" id="modalLihatAlasanText" style="white-space: pre-wrap; font-size: 0.9rem;">
                        -
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════
     MODAL PREVIEW DOKUMEN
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

    // Tolak GRN
    document.querySelectorAll('.btn-trigger-tolak').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var id = this.getAttribute('data-id');
            var noGrn = this.getAttribute('data-no-grn');
            var supplier = this.getAttribute('data-supplier');
            var noSurat = this.getAttribute('data-no-surat');
            var alasan = this.getAttribute('data-alasan') || '';

            document.getElementById('tolakId').value = id;
            document.getElementById('tolakNoGrn').textContent = noGrn || '-';
            document.getElementById('tolakSupplier').textContent = supplier || '-';
            document.getElementById('tolakNoSurat').textContent = noSurat || '-';
            document.getElementById('alasan_penolakan').value = alasan;
        });
    });

    // Lihat Alasan
    document.querySelectorAll('.btn-lihat-alasan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var noGrn = this.getAttribute('data-no-grn');
            var supplier = this.getAttribute('data-supplier');
            var noSurat = this.getAttribute('data-no-surat');
            var alasan = this.getAttribute('data-alasan');

            document.getElementById('modalLihatNoGrn').textContent = noGrn || '-';
            document.getElementById('modalLihatSupplier').textContent = supplier || '-';
            document.getElementById('modalLihatNoSurat').textContent = noSurat || '-';
            document.getElementById('modalLihatAlasanText').textContent = alasan || '-';
        });
    });

        // Konfirmasi Terima GRN
        document.querySelectorAll('.btn-trigger-terima').forEach(function (btn) {
        btn.addEventListener('click', function () {
        var id = this.getAttribute('data-id');
        var noGrn = this.getAttribute('data-no-grn');
        var supplier = this.getAttribute('data-supplier');
        var noSurat = this.getAttribute('data-no-surat');

        document.getElementById('terimaId').value = id;
        document.getElementById('terimaNoGrn').textContent = noGrn || '-';
        document.getElementById('terimaSupplier').textContent = supplier || '-';
        document.getElementById('terimaNoSurat').textContent = noSurat || '-';
    });
});
});
</script>
<?= $this->endSection() ?>
