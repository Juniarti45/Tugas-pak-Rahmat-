<!-- tugas1_ratarata.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Menghitung Rata-Rata Nilai Siswa</title>
</head>
<body>
    <h2>Tugas 1 - Menghitung Rata-Rata Nilai Siswa</h2>
    <form method="post">
        <table border="1" cellpadding="5">
            <tr><th>Nilai Ujian</th><th>Input</th></tr>
            <?php
            for ($i=1; $i<=5; $i++) {
                echo "<tr><td>Nilai ke-$i</td><td><input type='number' name='nilai[]' required></td></tr>";
            }
            ?>
        </table><br>
        <input type="submit" name="hitung" value="Hitung Rata-Rata">
    </form>

    <?php
    if (isset($_POST['hitung'])) {
        $nilai = $_POST['nilai'];
        $total = 0;
        foreach ($nilai as $n) {
            $total += $n;
        }
        $rata = $total / count($nilai);
        $status = ($rata >= 75) ? "Lulus" : "Tidak Lulus";
        echo "<h3>Hasil:</h3>";
        echo "Rata-rata: $rata<br>";
        echo "Keterangan: $status";
    }
    ?>
</body>
</html>
