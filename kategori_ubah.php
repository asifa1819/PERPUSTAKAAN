    <div class="container-fluid">

        <h1 class="h3 mb-2 text-gray-800">Ubah Kategori</h1>
        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="POST">
                        <?php
                        $id = $_GET['id'];
                        if (isset($_POST['submit'])) {
                            $kategori = ($_POST['submit']) {
                            $kategori = strtolower($_POST['kategori']);
                            $cek=mysqli_query($koneksi, "SELECT * FROM kategori WHERE LOWER(kategori)'$kategori'");
                            $check=mysqli_num_rows($cek);
                            if ($check >0){
                                echo "Data yang dimasukan sudah ada" ;
                            }else {
                                $query = mysqli_query($koneksi, "select * from kategori WHERE LOWER(kategori) ='$kategori' " );
                                if ($query) {
                                    echo "<script>alert('Ubah Data berhasil ');</script>";
                                } else {
                                    echo "<script>alert('Ubah Data gagal');</script>";
                            }
                            }
                                
                           }
                        
                        ?>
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
                                     </form>
                            </div>
                        </div>
                    </div>
               