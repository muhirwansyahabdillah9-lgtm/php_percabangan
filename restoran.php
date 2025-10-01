<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Makanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://i.ibb.co/c6FgPdm/restaurant-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 20px;
        }
        .container {
            width: 450px;
            margin: auto;
            background: rgba(0,0,0,0.7);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 0 15px #000;
        }
        h2 {margin-bottom: 10px;}
        input, select {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: none;
        }
        button {
            padding: 10px 20px;
            background: #ff9800;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .struk {
            margin-top: 20px;
            text-align: left;
            background: #222;
            padding: 15px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🍲 Pemesanan Makanan Restoran</h2>
    <form method="post">
        Nama Pelanggan: <br>
        <input type="text" name="nama" required><br>
        Menu Makanan: <br>
        <select name="menu">
            <option>Nasi Goreng</option>
            <option>Mie Ayam</option>
            <option>Soto</option>
            <option>Bakso</option>
        </select><br>
        Jumlah Porsi: <br>
        <input type="number" name="jumlah" required><br>
        <button type="submit">Pesan Makanan</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = $_POST['nama'];
        $menu = $_POST['menu'];
        $jumlah = $_POST['jumlah'];

        if ($menu == "Nasi Goreng") $harga = 20000;
        elseif ($menu == "Mie Ayam") $harga = 15000;
        elseif ($menu == "Soto") $harga = 18000;
        else $harga = 12000;

        $total = $harga * $jumlah;

        $diskon = 0;
        if ($jumlah >= 10) $diskon = 0.25 * $total;
        elseif ($jumlah >= 5) $diskon = 0.15 * $total;

        $bayar = $total - $diskon;

        echo "<div class='struk'>";
        echo "<h3>🧾 Nota Pembelian</h3>";
        echo "Nama: $nama <br>";
        echo "Menu: $menu <br>";
        echo "Jumlah Porsi: $jumlah <br>";
        echo "Harga Satuan: Rp " . number_format($harga,0,',','.') . "<br>";
        echo "Total Harga: Rp " . number_format($total,0,',','.') . "<br>";
        echo "Diskon: Rp " . number_format($diskon,0,',','.') . "<br>";
        echo "<b>Total Bayar: Rp " . number_format($bayar,0,',','.') . "</b><br>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>
