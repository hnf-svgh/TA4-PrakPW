<?php
include 'config.php';
check_login();

$name = $phone = $email = "";
$name_err = $phone_err = $email_err = "";
$success_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    if (empty(trim($_POST["name"]))) {
        $name_err = "Mohon masukkan nama.";
    } else {
        $name = trim($_POST["name"]);
    }

  
    if (empty(trim($_POST["phone"]))) {
        $phone_err = "Mohon masukkan nomor telepon.";
    } elseif (!preg_match('/^[0-9]+$/', trim($_POST["phone"]))) {
        $phone_err = "Nomor telepon hanya boleh berisi angka.";
    } else {
        $phone = trim($_POST["phone"]);
    }

    
    if (!empty(trim($_POST["email"])) && !filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $email_err = "Format email tidak valid.";
    } else {
        $email = trim($_POST["email"]);
    }
    
    if (empty($name_err) && empty($phone_err) && empty($email_err)) {
        $new_contact = [
            'id' => $_SESSION['next_id']++, 
            'name' => $name,
            'phone' => $phone,
            'email' => $email
        ];
        
        $_SESSION['contacts'][] = $new_contact;
        
        header("location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Kontak</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        .container {
            margin-top: 30px;
        }
        .action-links a {
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="mb-4">Tambah Kontak Baru</h2>
        <p><a href="dashboard.php" class="btn btn-secondary btn-sm">Kembali ke Daftar Kontak</a></p>
        
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="mb-3">
                <label for="name" class="form-label">Nama:</label>
                <input type="text" id="name" name="name" class="form-control <?php echo (!empty($name_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($name); ?>">
                <div class="invalid-feedback">
                    <?php echo $name_err; ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Telepon:</label>
                <input type="text" id="phone" name="phone" class="form-control <?php echo (!empty($phone_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($phone); ?>">
                <div class="invalid-feedback">
                    <?php echo $phone_err; ?>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="text" id="email" name="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($email); ?>">
                <div class="invalid-feedback">
                    <?php echo $email_err; ?>
                </div>
            </div>
            <button type="submit" class="btn btn-success">Simpan Kontak</button>
        </form>
    </div>
</body>
</html>