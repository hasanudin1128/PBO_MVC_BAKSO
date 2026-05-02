<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bakso Keren - Dashboard</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <div class="marquee-container">
            <h2>Daftar Menu Toko Bakso Mang Udin - BUKA SETIAP HARI JAM 08.00-19.00 </h2>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
            <a href="index.php?aksi=tambah" class="btn btn-add" style="margin-bottom: 0;">TAMBAH MENU</a>
            
            <form action="index.php" method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="keyword" placeholder="Cari nama menu..." value="<?php echo isset($_GET['keyword']) ? $_GET['keyword'] : ''; ?>" style="margin: 0; padding: 8px; width: 250px;">
                <button type="submit" style="padding: 8px 15px;">CARI</button>
                <?php if(isset($_GET['keyword']) && !empty($_GET['keyword'])): ?>
                    <a href="index.php" class="btn btn-add" style="margin-bottom: 0; line-height: normal; padding: 8px 15px;">RESET</a>
                <?php endif; ?>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>DAFTAR MENU</th>
                    <th>HARGA</th>
                    <th>STOK</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if ($data && $data->num_rows > 0) {
                    while ($row = $data->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . str_pad($no++, 3, "0", STR_PAD_LEFT) . "</td>";
                        echo "<td>" . strtoupper($row['nama_menu']) . "</td>";
                        echo "<td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>";
                        echo "<td>" . $row['stok'] . " unit</td>";
                        echo "<td>
                                <a href='index.php?aksi=edit&id=" . $row['id'] . "' class='btn btn-edit'>[EDIT]</a> 
                                <a href='index.php?aksi=hapus&id=" . $row['id'] . "' class='btn btn-delete' onclick='return confirm(\"Execute Delete Command?\")'>[DELETE]</a>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5' style='text-align:center;'>Data tidak ditemukan</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>