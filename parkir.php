<!DOCTYPE html>
<html>
<head>
    <title>Parkir Kendaraan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://i.ibb.co/fCsGxW3/parking-bg.jpg') no-repeat center center fixed;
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
            background: #2196f3;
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
    <h2>🅿️ Parkir Kendaraan</h2>
    <form method="post">
        Plat Nomor: <br>
        <input type="text" name="plat" required><br>
        Jenis Kendaraan: <br>
        <select name="jenis">
            <option>Motor</option>
            <option>Mobil</option>
            <option>Bus</option>
        </select><br>
        Lama Parkir (jam): <br>
        <input type="number" name="jam" required><br>
        <button type="submit">Hitung Parkir</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $plat = $_POST['plat'];
        $jenis = $_POST['jenis'];
        $jam = $_POST['jam'];

        if ($jenis == "Motor") $tarif = 2000;
        elseif ($jenis == "Mobil") $tarif = 5000;
        else $tarif = 10000;

        $total = $tarif * $jam;

        $diskon = 0;
        if ($jam > 10) $diskon = 0.10 * $total;

        $bayar = $total - $diskon;

        echo "<div class='struk'>";
        echo "<h3>🧾 Karcis Parkir</h3>";
        echo "Plat Nomor: $plat <br>";
        echo "Jenis Kendaraan: $jenis <br>";
        echo "Lama Parkir: $jam jam<br>";
        echo "Tarif per Jam: Rp " . number_format($tarif,0,',','.') . "<br>";
        echo "Total Biaya: Rp " . number_format($total,0,',','.') . "<br>";
        echo "Diskon: Rp " . number_format($diskon,0,',','.') . "<br>";
        echo "<b>Total Bayar: Rp " . number_format($bayar,0,',','.') . "</b><br>";
        echo "</div>";
    }
    ?>
</div>
</body>
</html>
