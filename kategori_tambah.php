<div class="container-fluid">

    <h1 class="h3 mb-2 text-gray-800">Tambah kategori</h1>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST">
                    <?php
                    if (isset($_POST['submit'])) {
                        $kategori = ($_POST['kategori']);
                        $cek=mysqli_query($koneksi, "SELECT * FROM kategori WHERE nama_kategori='$kategori'");
                        $chek=mysqli_num_rows($cek);
                       if ($cek2 > 0) {
                        echo "Data yang dimasukan sama, masukan data baru";
                          } else {
                            $query = mysqli_query($koneksi, "INSERT INTO kategori (nama_kategori) VALUES ('$kategori')");
                            if ($query) {
                                echo "<script>alert('Tambah Data berhasil ');</script>";
                            } else {
                                echo "<script>alert('Tambah Data gagal');</script>";
                            }
                       }
                    }
                <div class="row">
                    <div class="col-col-md-4">
                        <div class="col-col-md-4">nama kategori</div>
                        <div class="col-col-md-8">
                            <input type="text" name="kategori" class="form-control" required>
                        </div>
                    </div>

                    <div class="d- flex align-item-center justify-content-betweeen mt-4 mb-0">
                        <div class="col-col-md-4">

                            <a href="kategori.php" class="btn btn-secondary">Kembali</a>
                        </div>
                        <div class="col-col-md-4">
                            <div class="col-col-md-8">
                                <button type="submit" class="btn btn-primary" name="submit" value="submit">Simpan</button>
                                <button type="reset" class="btn btn-secondary">Reset</button>
                                <a href="?page=kategori" class="btn btn-secondary">Kembali</a>
                            </div>

                        </div>
                    </div>
                </div>
            </form>