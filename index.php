<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Penghitung Usia</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- bootstrap css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
     <!-- sweetsAlert2 -->
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
     <!-- flatpickr css -->
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <div class="container">
        <h1 class=" mt-5 text-center">Website Penghitung Usia</h1>
        <h4 class="text-center">Hitung Usia Kamu Sekarang.</h4>

        <div class="card text-center bg-secondary rounded mt-3">
            <div class="card-body">
                
                <form method="POST" class="py-3">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="year" class="form-label pt-2">Tahun Lahir</label>
                            </div>
                        </div>
                        <div class="col-md-8 mb-md-0 mb-3">
                            <div class="form-group">
                                <input type="number" min="1900" max="<?= date('Y') ?>" name="tahun-lahir" required class="form-control" placeholder="masukan tahun lahir anda!" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-success w-100" name="submit">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
            <!-- Copyright Website Penghitung Usia by Sandi Alfian -->
            <footer class="footer-transparent text-center py-3 mt-3">
                    <div class="container">
                        <p class="mb-1 small">&copy;Copyright Website Penghitung Usia by Sandi Alfian</p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="#" target="_blank" class="footer-link"><i class="bi bi-facebook"></i> Facebook</a>
                        <a href="#" target="_blank" class="footer-link"><i class="bi bi-instagram"></i> Instagram</a>
                        <a href="#" target="_blank" class="footer-link"><i class="bi bi-tiktok"></i> TikTok</a>
                        <a href="#" target="_blank" class="footer-link"><i class="bi bi-youtube"></i> YouTube</a>
                        </div>
                    </div>
                </footer>
        </div>
    </div>

    <!-- proses -->
    <?php
    if(isset($_POST['submit'])) {
        $tahu_lahir = (int) $_POST['tahun-lahir'];
        $tahun_sekarang = (int) date('Y');

        if($tahu_lahir > $tahun_sekarang) {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Tahun lahir tidak boleh lebih besar dari tahun sekarang!',
                    });
                 </script>";
        } else {
            $usia = $tahun_sekarang - $tahu_lahir;
            echo "<script>
                    Swal.fire({
                        title: 'Usia kamu adalah $usia tahun.',
                        icon: 'info',
                        draggable: true
                    });
                 </script>";
        }
    } 
    ?>


    <!-- bootstrap js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <!-- library flatpickr js -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- my js -->
    <script src="assets/js/script.js"></script>
</body>
</html>