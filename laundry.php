<!DOCTYPE html>
<html>
<head>
    <title>🧺 Layanan Laundry</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://i.ibb.co/Rb0kVVn/laundry-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 30px;
        }
        .container {
            width: 500px;
            margin: auto;
            background: rgba(0,0,0,0.75);
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 0 20px #000;
        }
        h2 {
            margin-bottom: 15px;
            color: #00e5ff;
        }
        label {
            font-weight: bold;
            float: left;
            margin-left: 5%;
        }
        input, select {
            width: 90%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border-radius: 8px;
            border: none;
            outline: none;
        }
        button {
            padding: 12px 25px;
            background: #00c853;
            font-size: 16px;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #009624;
        }
        .struk {
            margin-top: 25px;
            text-align: left;
            background: #1c1c1c;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 12px #333;
        }
        .struk h3 {
            text-align: center;
            color: #ffea00;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>🧺 Layanan Laundry</h2>
    <form method="post">
        <label>Nama Pelanggan:</label><br>
        <input type="text" name="nama" required><br>

        <label>Jenis Layanan:</label><br>
        <select name="jenis">
            <option value="kiloan">Laundry Kiloan (Rp 7.000/kg)</option>
            <option value="express">Laundry Express (Rp 10.000/kg)</option>
            <option value="satuan">Laundry Satuan (Rp 5.000/pcs)</option>
        </select><br>

        <label>Jumlah (kg/pcs):</label><br>
        <input type="number" name="jumlah" required><br>

        <button type="submit">Proses Laundry</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = $_POST['nama'];
        $jenis = $_POST['jenis'];
        $jumlah = $_POST['jumlah'];

        // Harga berdasarkan jenis layanan
        if ($jenis == "kiloan") {
            $harga = 7000;
            $nama_layanan = "Laundry Kiloan";
        } elseif ($jenis == "express") {
            $harga = 10000;
            $nama_layanan = "Laundry Express";
        } else {
            $harga = 5000;
            $nama_layanan = "Laundry Satuan";
        }

        $total = $harga * $jumlah;

        // Diskon
        $diskon = 0;
        if ($jenis != "satuan") { // diskon hanya untuk kiloan & express
            if ($jumlah >= 10) $diskon = 0.20 * $total;
            elseif ($jumlah >= 5) $diskon = 0.10 * $total;
        }

        $bayar = $total - $diskon;

        echo "<div class='struk'>";
        echo "<h3>🧾 Struk Laundry</h3>";
        echo "Nama Pelanggan: <b>$nama</b><br>";
        echo "Jenis Layanan: <b>$nama_layanan</b><br>";
        echo "Jumlah: <b>$jumlah</b><br>";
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
