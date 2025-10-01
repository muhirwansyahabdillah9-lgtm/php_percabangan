<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket Bioskop</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://i.ibb.co/FzRzVzn/cinema-bg.jpg') no-repeat center center fixed;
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
            background: #e91e63;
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
    <h2>🎟️ Pemesanan Tiket Bioskop</h2>
    <form method="post">
        Nama Pembeli: <br>
        <input type="text" name="nama" required><br>
        Jenis Film: <br>
        <select name="jenis">
            <option>2D</option>
            <option>3D</option>
            <option>IMAX</option>
        </select><br>
        Jumlah Tiket: <br>
        <input type="number" name="jumlah" required><br>
        <button type="submit">Pesan Tiket</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];
        $jumlah = $_POST['jumlah'];

        // Harga film
        if ($jenis == "2D") $harga = 40000;
        elseif ($jenis == "3D") $harga = 60000;
        else $harga = 100000;

        $total = $harga * $jumlah;

        // Diskon
        $diskon = 0;
        if ($jumlah >= 5) $diskon = 0.20 * $total;
        elseif ($jumlah >= 3) $diskon = 0.10 * $total;

        $bayar = $total - $diskon;

        echo "<div class='struk'>";
        echo "<h3>🧾 Struk Pemesanan</h3>";
        echo "Nama: $nama <br>";
        echo "Jenis Film: $jenis <br>";
        echo "Jumlah Tiket: $jumlah <br>";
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
