<div class="container">
    <!-- Button trigger modal tambah data gallery -->
    <button
        type="button"
        class="btn mb-3"
        data-bs-toggle="modal"
        data-bs-target="#modalTambahGallery"
        style="background-color: var(--btn-bg, #111111); color: var(--btn-text, #ffffff); border: 1px solid var(--btn-bg, #111111); border-radius: 0; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px; padding: 9px 18px;"
    >
        <i class="bi bi-plus-lg me-1"></i> Tambah Gallery
    </button>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover align-middle" style="color: var(--text-body); border-color: var(--border-color);">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-50">Judul &amp; Info</th>
                        <th class="w-25">Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM gallery ORDER BY tanggal DESC";
                    $hasil = $conn->query($sql);

                    $no = 1;
                    while ($row = $hasil->fetch_assoc()) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <strong><?= htmlspecialchars($row["judul"], ENT_QUOTES) ?></strong>
                                <br><small style="color: var(--text-muted);">pada : <?= htmlspecialchars($row["tanggal"], ENT_QUOTES) ?></small>
                                <br><small style="color: var(--text-muted);">oleh : <?= htmlspecialchars($row["username"], ENT_QUOTES) ?></small>
                            </td>
                            <td>
                                <?php
                                if ($row["gambar"] != '') {
                                    if (file_exists('image/' . $row["gambar"])) {
                                        echo '<img src="image/' . htmlspecialchars($row["gambar"], ENT_QUOTES) . '" class="img-fluid" alt="Gambar Gallery" style="max-height: 120px; object-fit: cover;">';
                                    }
                                }
                                ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="#" title="edit" class="badge rounded-0 text-bg-success text-decoration-none p-2" data-bs-toggle="modal" data-bs-target="#modalEditGallery<?= $row["id"] ?>"><i class="bi bi-pencil"></i></a>
                                <a href="#" title="delete" class="badge rounded-0 text-bg-danger text-decoration-none p-2" data-bs-toggle="modal" data-bs-target="#modalHapusGallery<?= $row["id"] ?>"><i class="bi bi-x-circle"></i></a>
                            </td>

                            <!-- Awal Modal Edit Gallery -->
                            <div class="modal fade" id="modalEditGallery<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="editGalleryLabel<?= $row["id"] ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); border-radius: 0;">
                                        <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                                            <h1 class="modal-title fs-5" id="editGalleryLabel<?= $row["id"] ?>">Edit Gallery</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="post" action="" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="judul_gallery<?= $row["id"] ?>" class="form-label">Judul</label>
                                                    <input type="hidden" name="id" value="<?= $row["id"] ?>">
                                                    <input type="text" class="form-control rounded-0" id="judul_gallery<?= $row["id"] ?>" name="judul" placeholder="Tuliskan Judul Foto" value="<?= htmlspecialchars($row["judul"], ENT_QUOTES) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="gambar_gallery<?= $row["id"] ?>" class="form-label">Ganti Gambar</label>
                                                    <input type="file" class="form-control rounded-0" id="gambar_gallery<?= $row["id"] ?>" name="gambar">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Gambar Lama</label>
                                                    <?php
                                                    if ($row["gambar"] != '') {
                                                        if (file_exists('image/' . $row["gambar"])) {
                                                            echo '<br><img src="image/' . htmlspecialchars($row["gambar"], ENT_QUOTES) . '" class="img-fluid" alt="Gambar Gallery Lama" style="max-height: 150px; object-fit: cover;">';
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
                            <!-- Akhir Modal Edit Gallery -->

                            <!-- Awal Modal Hapus Gallery -->
                            <div class="modal fade" id="modalHapusGallery<?= $row["id"] ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="hapusGalleryLabel<?= $row["id"] ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); border-radius: 0;">
                                        <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                                            <h1 class="modal-title fs-5" id="hapusGalleryLabel<?= $row["id"] ?>">Konfirmasi Hapus Gallery</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="post" action="" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Yakin akan menghapus foto "<strong><?= htmlspecialchars($row["judul"], ENT_QUOTES) ?></strong>"?</label>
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
                            <!-- Akhir Modal Hapus Gallery -->
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Gallery -->
    <div class="modal fade" id="modalTambahGallery" tabindex="-1" aria-labelledby="modalTambahGalleryLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); border-radius: 0;">
                <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                    <h5 class="modal-title fw-bold" id="modalTambahGalleryLabel">Tambah Gallery</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul_gallery_baru" class="form-label small fw-bold">Judul</label>
                            <input type="text" class="form-control rounded-0" id="judul_gallery_baru" name="judul" placeholder="Tuliskan Judul Foto" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar_gallery_baru" class="form-label small fw-bold">Gambar</label>
                            <input type="file" class="form-control rounded-0" id="gambar_gallery_baru" name="gambar" accept="image/*" required>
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
</div>

<?php
if (!function_exists('upload_foto')) {
    include "upload_foto.php";
}

// jika tombol simpan diklik (tambah atau edit gallery)
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'] ?? 'admin';
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'] ?? ''; 

    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);

        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=gallery';
            </script>";
            die;
        }
    }

    if (isset($_POST['id']) && $_POST['id'] != '') {
        $id = $_POST['id'];

        if ($nama_gambar == '') {
            $gambar = $_POST['gambar_lama'];
        } else {
            if (!empty($_POST['gambar_lama'])) {
                $gambar_lama = basename($_POST['gambar_lama']);
                if (file_exists("image/" . $gambar_lama)) {
                    unlink("image/" . $gambar_lama);
                }
            }
        }

        $stmt = $conn->prepare("UPDATE gallery
                                SET judul = ?, gambar = ?, tanggal = ?, username = ?
                                WHERE id = ?");
        $stmt->bind_param("ssssi", $judul, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO gallery (judul,gambar,tanggal,username)
                                VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $judul, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=gallery';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=gallery';
        </script>";
    }

    $stmt->close();
}

// jika tombol hapus diklik
if (isset($_POST['hapus'])) {
    $id = $_POST['id'];
    $gambar = $_POST['gambar'];

    if ($gambar != '') {
        $gambar = basename($gambar);
        if (file_exists("image/" . $gambar)) {
            unlink("image/" . $gambar);
        }
    }

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=gallery';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=gallery';
        </script>";
    }

    $stmt->close();
}
?>