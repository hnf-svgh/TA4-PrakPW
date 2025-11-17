<?php

include 'config.php';
check_login();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$contact_key = -1; // Index array kontak
$current_contact = null;

foreach ($_SESSION['contacts'] as $key => $contact) {
    if ($contact['id'] === $id) {
        $current_contact = $contact;
        $contact_key = $key;
        break;
    }
}

if ($current_contact === null) {
    die("Kontak tidak ditemukan!");
}

$name = $current_contact['name'];
$phone = $current_contact['phone'];
$email = $current_contact['email'];
$name_err = $phone_err = $email_err = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($name_err) && empty($phone_err) && empty($email_err)) {
        // Update data di sesi
        $_SESSION['contacts'][$contact_key]['name'] = trim($_POST['name']);
        $_SESSION['contacts'][$contact_key]['phone'] = trim($_POST['phone']);
        $_SESSION['contacts'][$contact_key]['email'] = trim($_POST['email']);

        header("location: dashboard.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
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