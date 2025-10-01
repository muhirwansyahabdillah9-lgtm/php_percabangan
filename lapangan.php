<!DOCTYPE html>
<html>
<head>
    <title>Sewa Lapangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: url('https://i.ibb.co/q5KXCKy/sport-bg.jpg') no-repeat center center fixed;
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
            background: #ff5722;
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
    <h2>🏀 Sewa Lapangan Olahraga</h2>
    <form method="post">
        Nama Penyewa: <br>
        <input type="text" name="nama" required><br>
        Jenis Lapangan: <br>
        <select name="lapangan">
            <option>Futsal</option>
            <option>Basket</option>
            <option>Badminton</option>
        </select><br>
        Lama Sewa (jam): <br>
        <input type="number" name="jam" required><br>
        <button type="submit">Sewa Lapangan</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $nama = $_POST['nama'];
        $lapangan = $_POST['lapangan'];
        $jam = $_POST['jam'];

        if ($lapangan == "Futsal") $tarif = 100000;
        elseif ($lapangan == "Basket") $tarif = 80000;
        else $tarif = 50000;

        $total = $tarif * $jam;

        $diskon = 0;
        if ($jam >= 5) $diskon = 0.20 * $total;
        elseif ($jam >= 3) $diskon = 0.10 * $total;

        $bayar = $total - $diskon;

        echo "<div class='struk'>";
        echo "<h3>🧾 Nota Sewa Lapangan</h3>";
        echo "Nama Penyewa: $nama <br>";
        echo "Lapangan: $lapangan <br>";
        echo "Lama Sewa: $jam jam<br>";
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
