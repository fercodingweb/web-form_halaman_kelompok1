<?php
$errors = [];
$success_message = "";
$nama = "";
$identitas = "";
$email = "";
$kategori = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST['nama'] ?? '');
    $identitas = trim($_POST['identitas'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $kategori = $_POST['kategori'] ?? '';

    if (empty($nama)) {
        $errors['nama'] = "Nama Lengkap wajib diisi.";
    }

    if (empty($identitas)) {
        $errors['identitas'] = "Nomor Identitas wajib diisi.";
    } elseif (!ctype_digit($identitas)) {
        $errors['identitas'] = "Nomor Identitas hanya boleh berisi angka.";
    }

    if (empty($email)) {
        $errors['email'] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid (contoh: user@domain.com).";
    }

    if (empty($password)) {
        $errors['password'] = "Password wajib diisi.";
    } elseif (strlen($password) < 8) {
        $errors['password'] = "Password minimal harus 8 karakter.";
    }

    if (empty($kategori)) {
        $errors['kategori'] = "Silakan pilih kategori keanggotaan.";
    }

    if (empty($errors)) {
        $success_message = "Registrasi Berhasil! Data Anggota Perpustakaan telah disimpan.";
        $nama = "";
        $identitas = "";
        $email = "";
        $password = "";
        $kategori = "";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Registrasi Anggota Perpustakaan Digital</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-library">
        <div class="container-lg">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fas fa-book me-2"></i>
                <span>Perpustakaan Digital</span>
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="library-bg min-vh-100 py-5">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <!-- Library Card Header -->
                    <div class="library-header mb-4 text-center text-white">
                        <div class="icon-circle">
                            <i class="fas fa-address-card"></i>
                        </div>
                        <h1 class="mt-3">Daftar Anggota Perpustakaan</h1>
                        <p class="lead">Bergabunglah dengan komunitas pembaca kami</p>
                    </div>

                    <!-- Form Card -->
                    <div class="card library-card shadow-lg">
                        <div class="card-body p-3">
                            <?php if (!empty($success_message)): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>Sukses!</strong> <?php echo $success_message; ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form action="" method="POST" class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="nama" class="form-label">
                                        <i class="fas fa-user me-2"></i>Nama Lengkap
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg <?php echo isset($errors['nama']) ? 'is-invalid' : ''; ?>"
                                        id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>"
                                        placeholder="Masukkan nama lengkap Anda" autocomplete="off">
                                    <?php if (isset($errors['nama'])): ?>
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i><?php echo $errors['nama']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="identitas" class="form-label">
                                        <i class="fas fa-id-card me-2"></i>Nomor Identitas (KTM/KTP)
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control form-control-lg <?php echo isset($errors['identitas']) ? 'is-invalid' : ''; ?>"
                                        id="identitas" name="identitas" value="<?php echo htmlspecialchars($identitas); ?>"
                                        placeholder="Contoh: 1234567890" autocomplete="off">
                                    <?php if (isset($errors['identitas'])): ?>
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i><?php echo $errors['identitas']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Email Resmi
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="email" class="form-control form-control-lg <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                        id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"
                                        placeholder="Contoh: nama@email.com" autocomplete="off">
                                    <?php if (isset($errors['email'])): ?>
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i><?php echo $errors['email']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-2"></i>Password Keamanan
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" class="form-control form-control-lg <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>"
                                        id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password">
                                    <?php if (isset($errors['password'])): ?>
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i><?php echo $errors['password']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="mb-3">
                                    <label for="kategori" class="form-label">
                                        <i class="fas fa-list me-2"></i>Kategori Keanggotaan
                                        <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select form-select-lg <?php echo isset($errors['kategori']) ? 'is-invalid' : ''; ?>"
                                        id="kategori" name="kategori">
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Mahasiswa" <?php if ($kategori == 'Mahasiswa') echo 'selected'; ?>>
                                            <i class="fas fa-graduation-cap me-2"></i>Mahasiswa
                                        </option>
                                        <option value="Dosen" <?php if ($kategori == 'Dosen') echo 'selected'; ?>>
                                            <i class="fas fa-chalkboard-user me-2"></i>Dosen
                                        </option>
                                        <option value="Umum" <?php if ($kategori == 'Umum') echo 'selected'; ?>>
                                            <i class="fas fa-users me-2"></i>Umum
                                        </option>
                                    </select>
                                    <?php if (isset($errors['kategori'])): ?>
                                        <div class="invalid-feedback d-block">
                                            <i class="fas fa-exclamation-circle me-1"></i><?php echo $errors['kategori']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="button-group pt-3">
                                    <button type="submit" class="btn btn-library btn-modern">
                                        <i class="fas fa-check"></i>
                                        <span>Daftar</span>
                                    </button>
                                    <button type="button" class="btn btn-outline-modern btn-modern" onclick="window.location.href=window.location.href;">
                                        <i class="fas fa-redo"></i>
                                        <span>Reset</span>
                                    </button>
                                </div>

                                <div class="text-center mt-4 text-muted">
                                    <small>
                                        <i class="fas fa-info-circle me-1"></i>
                                        Semua field bertanda * wajib diisi
                                    </small>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Footer Info -->
                    <div class="text-center mt-4 text-white">
                        <p class="small">
                            <i class="fas fa-shield-alt me-2"></i>Data Anda dijaga dengan aman dan terjamin
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>

</html>