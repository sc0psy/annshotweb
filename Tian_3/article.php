<div class="container">
    <div class="row mb-3 align-items-center g-2">
        <div class="col-md-6">
            <!-- Button trigger modal tambah data -->
            <button
                type="button"
                class="btn"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah"
                style="background-color: var(--btn-bg, #111111); color: var(--btn-text, #ffffff); border: 1px solid var(--btn-bg, #111111); border-radius: 0; font-size: 0.8rem; font-weight: 700; letter-spacing: 1px; padding: 9px 18px;"
            >
                <i class="bi bi-plus-lg me-1"></i> Tambah Article
            </button>
        </div>

        <div class="col-md-6">
            <div class="input-group">
                <input
                    type="text"
                    id="search"
                    class="form-control rounded-0"
                    placeholder="Ketikkan minimal 3 karakter untuk pencarian.."
                    aria-label="Ketikkan minimal 3 karakter untuk pencarian.."
                >
                <span class="input-group-text rounded-0" style="background-color: var(--bg-card, #ffffff); color: var(--text-body, #222222); border-color: var(--border-color, #dee2e6);">
                    <i class="bi bi-search"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="table-responsive">
            <table class="table table-hover align-middle" style="color: var(--text-body); border-color: var(--border-color);">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th class="w-25">Judul</th>
                        <th class="w-50">Isi</th>
                        <th class="w-25">Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="result">
                    
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Tambah Article -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content" style="background-color: var(--bg-card); color: var(--text-body); border: 1px solid var(--border-color); border-radius: 0;">
                <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                    <h5 class="modal-title fw-bold" id="modalTambahLabel">Tambah Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="judul" class="form-label small fw-bold">Judul</label>
                            <input type="text" class="form-control rounded-0" id="judul" name="judul" placeholder="Tuliskan Judul Artikel" required>
                        </div>
                        <div class="mb-3">
                            <label for="isi" class="form-label small fw-bold">Isi</label>
                            <textarea class="form-control rounded-0" id="isi" name="isi" rows="4" placeholder="Tuliskan Isi Artikel" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label small fw-bold">Gambar</label>
                            <input type="file" class="form-control rounded-0" id="gambar" name="gambar" accept="image/*">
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


<script>
    function loadData(keyword = '') {
        $.ajax({
            url: "article_search.php",
            type: "POST",
            data: {
                keyword: keyword
            },
            success: function(data) {
                $("#result").html(data);
            }
        });
    }

    // panggil fungsi pada saat awal load halaman article
    loadData();

    // event pencarian
    $("#search").on("keyup", function() {
        let keyword = $(this).val();
        if (keyword.length >= 3 || keyword.length === 0) {
            loadData(keyword);
        }
    });
</script>

<?php
include_once "upload_foto.php";

// jika tombol simpan diklik (tambah atau edit)
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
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
                document.location='admin.php?page=article';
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

        $stmt = $conn->prepare("UPDATE article
                                SET judul = ?, isi = ?, gambar = ?, tanggal = ?, username = ?
                                WHERE id = ?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
        $simpan = $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul,isi,gambar,tanggal,username)
                                VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
        $simpan = $stmt->execute();
    }

    if ($simpan) {
        echo "<script>
            alert('Simpan data sukses');
            document.location='admin.php?page=article';
        </script>";
    } else {
        echo "<script>
            alert('Simpan data gagal');
            document.location='admin.php?page=article';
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

    $stmt = $conn->prepare("DELETE FROM article WHERE id = ?");
    $stmt->bind_param("i", $id);
    $hapus = $stmt->execute();

    if ($hapus) {
        echo "<script>
            alert('Hapus data sukses');
            document.location='admin.php?page=article';
        </script>";
    } else {
        echo "<script>
            alert('Hapus data gagal');
            document.location='admin.php?page=article';
        </script>";
    }

    $stmt->close();
}
?>