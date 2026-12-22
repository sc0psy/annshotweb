<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';

$sql = "SELECT * FROM article 
        WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ? 
        ORDER BY tanggal DESC";

$stmt = $conn->prepare($sql);
$search = "%" . $keyword . "%";
$stmt->bind_param("ssss", $search, $search, $search, $search);
$stmt->execute();

$hasil = $stmt->get_result();

$no = 1;
if ($hasil->num_rows == 0) {
    echo '<tr><td colspan="5" class="text-center py-4">Belum ada data article.</td></tr>';
}
while ($row = $hasil->fetch_assoc()) {
    $judul_aman = htmlspecialchars($row["judul"], ENT_QUOTES);
    $tanggal_aman = htmlspecialchars($row["tanggal"], ENT_QUOTES);
    $username_aman = htmlspecialchars($row["username"], ENT_QUOTES);
    $isi_aman = nl2br(htmlspecialchars($row["isi"], ENT_QUOTES));

    if ($keyword !== '') {
        $highlight_kw = htmlspecialchars($keyword, ENT_QUOTES);
        $ganti_dengan = '<span class="bg-danger-subtle">' . $highlight_kw . '</span>';

        if (function_exists('str_ireplace')) {
            $judul = str_ireplace($keyword, $ganti_dengan, $judul_aman);
            $tanggal = str_ireplace($keyword, $ganti_dengan, $tanggal_aman);
            $username = str_ireplace($keyword, $ganti_dengan, $username_aman);
            $isi = str_ireplace($keyword, $ganti_dengan, $isi_aman);
        } else {
            // Alternatif jika PHP < 8 (case-sensitive)
            $judul = str_replace($keyword, $ganti_dengan, $judul_aman);
            $tanggal = str_replace($keyword, $ganti_dengan, $tanggal_aman);
            $username = str_replace($keyword, $ganti_dengan, $username_aman);
            $isi = str_replace($keyword, $ganti_dengan, $isi_aman);
        }
    } else {
        $judul = $judul_aman;
        $tanggal = $tanggal_aman;
        $username = $username_aman;
        $isi = $isi_aman;
    }
?>
    <tr>
        <td><?= $no++ ?></td>
        <td>
            <strong><?= $judul ?></strong>
            <br><small style="color: var(--text-muted);">pada : <?= $tanggal ?></small>
            <br><small style="color: var(--text-muted);">oleh : <?= $username ?></small>
        </td>
        <td><?= $isi ?></td>
        <td>
            <?php
            if ($row["gambar"] != '') {
                if (file_exists('image/' . $row["gambar"])) {
                    echo '<img src="image/' . htmlspecialchars($row["gambar"], ENT_QUOTES) . '" class="img-fluid" alt="Gambar Artikel" style="max-height: 120px; object-fit: cover;">';
                }
            }
            ?>
        </td>
        <td class="text-nowrap">
            <a href="#" title="edit" class="badge rounded-0 text-bg-success text-decoration-none p-2" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
            <a href="#" title="delete" class="badge rounded-0 text-bg-danger text-decoration-none p-2" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>
        </td>

        <!-- Awal Modal Edit -->
        <div class="modal fade" id="modalEdit<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel<?= $row["id"] ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); border-radius: 0;">
                    <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel<?= $row["id"] ?>">Edit Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="judul<?= $row["id"] ?>" class="form-label">Judul</label>
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="text" class="form-control rounded-0" id="judul<?= $row["id"] ?>" name="judul" placeholder="Tuliskan Judul Artikel" value="<?= htmlspecialchars($row["judul"], ENT_QUOTES) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="isi<?= $row["id"] ?>" class="form-label">Isi</label>
                                <textarea class="form-control rounded-0" id="isi<?= $row["id"] ?>" placeholder="Tuliskan Isi Artikel" name="isi" rows="4" required><?= htmlspecialchars($row["isi"], ENT_QUOTES) ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="gambar<?= $row["id"] ?>" class="form-label">Ganti Gambar</label>
                                <input type="file" class="form-control rounded-0" id="gambar<?= $row["id"] ?>" name="gambar">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Gambar Lama</label>
                                <?php
                                if ($row["gambar"] != '') {
                                    if (file_exists('image/' . $row["gambar"])) {
                                        echo '<br><img src="image/' . htmlspecialchars($row["gambar"], ENT_QUOTES) . '" class="img-fluid" alt="Gambar Artikel" style="max-height: 150px; object-fit: cover;">';
                                    }
                                }
                                ?>
                                <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES) ?>">
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                            <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">Close</button>
                            <input type="submit" value="simpan" name="simpan" class="btn btn-dark rounded-0">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Edit -->

        <!-- Awal Modal Hapus -->
        <div class="modal fade" id="modalHapus<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropHapusLabel<?= $row["id"] ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); border-radius: 0;">
                    <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                        <h1 class="modal-title fs-5" id="staticBackdropHapusLabel<?= $row["id"] ?>">Konfirmasi Hapus Article</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="post" action="" enctype="multipart/form-data">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Yakin akan menghapus artikel "<strong><?= htmlspecialchars($row["judul"], ENT_QUOTES) ?></strong>"?</label>
                                <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                <input type="hidden" name="gambar" value="<?= htmlspecialchars($row["gambar"], ENT_QUOTES) ?>">
                            </div>
                        </div>
                        <div class="modal-footer" style="border-top: 1px solid var(--border-color);">
                            <button type="button" class="btn btn-secondary rounded-0" data-bs-dismiss="modal">batal</button>
                            <input type="submit" value="hapus" name="hapus" class="btn btn-danger rounded-0">
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- Akhir Modal Hapus -->
    </tr>
<?php
}
?>