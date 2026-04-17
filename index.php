<?php 
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM barang");
$barang = mysqli_fetch_all($query, MYSQLI_ASSOC);

// var_dump($barang);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>crud data barang sederhana</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
</head>
<body>

    <div class="container mt-3">
        <div>
            <h1 class="text-center">Crud data barang sederhana</h1>
        </div>

        <br>

        <a href="" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">add barang</a>

        <br><br>
        <div class="card">
            <div class="card-header bg-primary">
                 Featured
            </div>
            <div class="card-body">
            <table class="table">
                <thead class="thead-dark">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nama barang</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Stok</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($barang as $b) :
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $b['nama_barang']; ?></td>
                        <td><?= $b['harga_barang']; ?></td>
                        <td><?= $b['stok']; ?></td>
                        <td>
                            <a href="" class="btn btn-primary" data-toggle="modal" data-target="#updateModal<?= $no; ?>">update</a>
                            <a href="delete_proses.php?id=<?=  $b['id']; ?>" onclick="return confirm('Anda yakin ingin hapus data?')" class="btn btn-danger">delete</a>
                        </td>
                    </tr>
        
        <!-- Modal -->
    <div class="modal fade" id="updateModal<?= $no; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="update_proses.php" method="post">
                <input type="hidden" name="id" value="<?= $b['id']; ?>">
                <div class="form-group">
                    <label for="">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" value="<?= $b['nama_barang']; ?>">
                </div>
                <div class="form-group">
                    <label for="">Harga</label>
                    <input type="text" name="harga_barang" class="form-control" value="<?= $b['harga_barang']; ?>">
                </div>
                <div class="form-group">
                    <label for="">Stok</label>
                    <input type="text" name="stok" class="form-control" value="<?= $b['stok']; ?>">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">submit</button>
                </div>
            </form>
        </div>
        
        </div>
    </div>
    </div>


                    <?php endforeach; ?>
                </tbody>
                </table>
            </div>
        </div>

    </div>
    

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <div class="modal-body">
            <form action="add_proses.php" method="post">
                <div class="form-group">
                    <label for="">Nama Barang</label>
                    <input type="text" name="nama_barang" class="form-control" placeholder="input nama barang">
                </div>
                <div class="form-group">
                    <label for="">Harga</label>
                    <input type="text" name="harga_barang" class="form-control" placeholder="input harga barang">
                </div>
                <div class="form-group">
                    <label for="">Stok</label>
                    <input type="number" name="stok" class="form-control" placeholder="input nama barang">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">submit</button>
                </div>
            </form>
        </div>
        
        </div>
    </div>
    </div>


    
</body>
</html>