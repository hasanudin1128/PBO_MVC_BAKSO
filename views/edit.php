<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Menu - Bakso Keren</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2 style="color: var(--accent-color);">EDIT MENU: <?php echo $data_bakso['id']; ?></h2>
        <div class="card-form">
            <form action="index.php?aksi=update" method="POST">
                <input type="hidden" name="id" value="<?php echo $data_bakso['id']; ?>">
                
                <label>DAFTAR MENU</label>
                <input type="text" name="nama_menu" value="<?php echo $data_bakso['nama_menu']; ?>" required>
                
                <label>HARGA</label>
                <input type="number" name="harga" value="<?php echo $data_bakso['harga']; ?>" required>
                
                <label>STOK</label>
                <input type="number" name="stok" value="<?php echo $data_bakso['stok']; ?>" required>
                
                <button type="submit">TAMBAH</button>
                <a href="index.php" style="color: gray; margin-left:15px; text-decoration:none;">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>