<?php
// Query menghitung jumlah article
$sql_article = "SELECT COUNT(*) AS total FROM article";
$res_article = $conn->query($sql_article);
$jumlah_article = ($res_article && $row = $res_article->fetch_assoc()) ? (int)$row['total'] : 0;

// Query menghitung jumlah gallery (aman meski tabel gallery baru dibuat)
$jumlah_gallery = 0;
$cek_tabel_gallery = $conn->query("SHOW TABLES LIKE 'gallery'");
if ($cek_tabel_gallery && $cek_tabel_gallery->num_rows > 0) {
    $sql_gallery = "SELECT COUNT(*) AS total FROM gallery";
    $res_gallery = $conn->query($sql_gallery);
    if ($res_gallery && $row_g = $res_gallery->fetch_assoc()) {
        $jumlah_gallery = (int)$row_g['total'];
    }
}
?>

<div class="row g-4 justify-content-center pt-3">
    <!-- Card Article -->
    <div class="col-12 col-sm-6 col-md-4">
        <a href="admin.php?page=article" class="text-decoration-none">
            <div class="card h-100 rounded-0" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); transition: transform 0.2s ease;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <p class="small text-uppercase mb-1" style="letter-spacing: 2px; color: var(--text-muted);">Content</p>
                        <h5 class="card-title fw-bold mb-0"><i class="bi bi-newspaper me-2"></i>Article</h5>
                    </div>
                    <span class="badge rounded-0 fs-4 px-3 py-2" style="background-color: var(--btn-bg, #111111); color: var(--btn-text, #ffffff);">
                        <?= $jumlah_article ?>
                    </span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card Gallery -->
    <div class="col-12 col-sm-6 col-md-4">
        <a href="admin.php?page=gallery" class="text-decoration-none">
            <div class="card h-100 rounded-0" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); transition: transform 0.2s ease;">
                <div class="card-body d-flex justify-content-between align-items-center p-4">
                    <div>
                        <p class="small text-uppercase mb-1" style="letter-spacing: 2px; color: var(--text-muted);">Visuals</p>
                        <h5 class="card-title fw-bold mb-0"><i class="bi bi-images me-2"></i>Gallery</h5>
                    </div>
                    <span class="badge rounded-0 fs-4 px-3 py-2" style="background-color: var(--btn-bg, #111111); color: var(--btn-text, #ffffff);">
                        <?= $jumlah_gallery ?>
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>