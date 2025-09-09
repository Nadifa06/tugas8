<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $angka1 = $_POST['angka1'];
    $angka2 = $_POST['angka2'];
    $op = $_POST['operasi'];

    if ($op == "tambah") $hasil = $angka1 + $angka2;
    elseif ($op == "kurang") $hasil = $angka1 - $angka2;
    elseif ($op == "kali") $hasil = $angka1 * $angka2;
    elseif ($op == "bagi") {
        if ($angka2 != 0) $hasil = $angka1 / $angka2;
        else $hasil = "Error: Tidak bisa dibagi 0";
    } else {
        $hasil = "Operasi tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kalkulator Pink & Ungu</title>
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #ff9ec4, #a78bfa);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .kalkulator {
        background: #fff0f9;
        padding: 35px 25px;
        border-radius: 25px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        width: 360px;
        text-align: center;
        animation: fadeIn 0.6s ease-in-out;
    }
    @keyframes fadeIn {
        from {opacity: 0; transform: scale(0.9);}
        to {opacity: 1; transform: scale(1);}
    }
    .kalkulator h2 {
        color: #6d28d9;
        margin-bottom: 25px;
        font-size: 24px;
    }
    input, select {
        width: 90%;
        padding: 12px;
        margin: 8px 0;
        border: 2px solid #d946ef;
        border-radius: 12px;
        font-size: 16px;
        outline: none;
        transition: 0.2s;
    }
    input:focus, select:focus {
        border-color: #9333ea;
        box-shadow: 0 0 6px rgba(147, 51, 234, 0.5);
    }
    button {
        width: 95%;
        padding: 14px;
        margin-top: 12px;
        border: none;
        border-radius: 12px;
        background: linear-gradient(135deg, #ec4899, #7c3aed);
        color: white;
        font-size: 18px;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    button:hover {
        opacity: 0.9;
        transform: scale(1.05);
    }
    .hasil {
        margin-top: 20px;
        padding: 15px;
        border-radius: 12px;
        background: #fce7f3;
        font-size: 20px;
        font-weight: bold;
        color: #6d28d9;
        box-shadow: inset 0 2px 6px rgba(0,0,0,0.1);
    }
</style>
</head>
<body>
<div class="kalkulator">
    <h2>🌸 Kalkulator Pink & Ungu 💜</h2>
    <form method="post">
        <input type="number" name="angka1" placeholder="Masukkan Angka Pertama" value="<?= $_POST['angka1'] ?? '' ?>" required>
        <input type="number" name="angka2" placeholder="Masukkan Angka Kedua" value="<?= $_POST['angka2'] ?? '' ?>" required>
        <select name="operasi">
            <option value="tambah" <?= (($_POST['operasi'] ?? '')=='tambah'?'selected':'') ?>>Tambah (+)</option>
            <option value="kurang" <?= (($_POST['operasi'] ?? '')=='kurang'?'selected':'') ?>>Kurang (−)</option>
            <option value="kali"   <?= (($_POST['operasi'] ?? '')=='kali'?'selected':'') ?>>Kali (×)</option>
            <option value="bagi"   <?= (($_POST['operasi'] ?? '')=='bagi'?'selected':'') ?>>Bagi (÷)</option>
        </select>
        <button type="submit">Hitung</button>
    </form>
    <?php if(isset($hasil)) echo "<div class='hasil'>Hasil: $hasil</div>"; ?>
</div>
</body>
</html>
