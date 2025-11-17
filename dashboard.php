<?php

include 'config.php';
check_login(); 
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
        <h2 class="mb-4">Daftar Kontak</h2>
        
        <div class="mb-3 action-links">
            <a href="add_contact.php" class="btn btn-primary">➕ Tambah Kontak Baru</a>
            <a href="logout.php" class="btn btn-danger">🚪 Logout</a>
        </div>
        
        <?php if (empty($_SESSION['contacts'])): ?>
            <div class="alert alert-info" role="alert">
                Belum ada kontak yang tersimpan.
            </div>
        <?php else: ?>
        
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr><th>Nama</th><th>Telepon</th><th>Email</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['contacts'] as $contact): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($contact['name']); ?></td>
                        <td><?php echo htmlspecialchars($contact['phone']); ?></td>
                        <td><?php echo htmlspecialchars($contact['email']); ?></td>
                        <td>
                            <a href="edit_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="delete_contact.php?id=<?php echo $contact['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?');">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>