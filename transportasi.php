<!DOCTYPE html>
<html>
<head>
    <title>Tiket Transportasi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://i.ibb.co/7tZykPL/transport-bg.jpg') no-repeat center center fixed;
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
            background: #4caf50;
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
    <h2>🚍 Pemesanan Tiket Transportasi</h2>
    <form method="post">
        Nama Penumpang: <br>
        <input type="text" name="nama" required><br>
        Transportasi: <br>
        <select name="jenis">
            <option>Kereta</option>
            <option>Pesawat</option>
            <option>Kapal</option>
            <option>Bus</option>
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

        if ($jenis == "Kereta") $harga = 100000;
        elseif ($jenis == "Pesawat") $harga = 500000;
        elseif ($jenis == "Kapal") $harga = 200000;
        else $harga = 80000;

        $total = $harga * $jumlah;

        $diskon = 0;
        if ($jumlah >= 3) $diskon = 0.15 * $total;

        $bayar = $total - $diskon;

        echo "<div class='struk'>";
        echo "<h3>🧾 Tiket Perjalanan</h3>";
        echo "Nama: $nama <br>";
        echo "Transportasi: $jenis <br>";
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
