<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Menu - Bakso Keren</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <h2 style="color: var(--accent-color);">- TAMBAH MENU - </h2>
        <div class="card-form">
            <form action="index.php?aksi=simpan" method="POST">
                <label>NAMA MENU</label>
                <input type="text" name="nama_menu" placeholder="Bakso ....." required>
                
                <label>HARGA (IDR/RUPIAH)</label>
                <input type="number" name="harga" placeholder="00000" required>
                
                <label>STOK BAKSO</label>
                <input type="number" name="stok" placeholder="0" required>
                
                <button type="submit">SIMPAN TAMBAHAN MENU</button>
                <a href="index.php" style="color: gray; margin-left:15px; text-decoration:none;">BATAL</a>
            </form>
        </div>
    </div>
</body>
</html>