<?php
// Fungsi Utama Kriptografi XOR
function xor_cipher($text, $key)
{
    $outText = '';
    for ($i = 0; $i < strlen($text); $i++) {
        // Melakukan operasi XOR antara karakter pesan dan karakter kunci (looping kunci)
        $outText .= $text[$i] ^ $key[$i % strlen($key)];
    }
    return $outText;
}

$hasil = "";
$pesan = "";
$key = "";
$aksi = "";

// Proses saat tombol diklik
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pesan = $_POST['pesan'];
    $key = $_POST['key'];
    $aksi = $_POST['aksi'];

    if ($aksi == "enkripsi") {
        // ENKRIPSI: Plaintext -> XOR -> Hex
        $xor = xor_cipher($pesan, $key);
        $hasil = bin2hex($xor);
    } else {
        // DEKRIPSI: Hex -> Bin -> XOR -> Plaintext
        if (ctype_xdigit($pesan)) {
            $bin = hex2bin($pesan);
            $hasil = xor_cipher($bin, $key);
        } else {
            $hasil = "Kesalahan: Input bukan format Hexadecimal yang valid!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Aplikasi Kriptografi XOR</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        /* Kotak Utama (Container) */
        .main-container {
            background-color: #ffffff;
            width: 500px;
            padding: 30px;
            border: 1px solid #d1d9e6;
            /* Border Luar */
            border-radius: 12px;
            /* Sudut Membulat */
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            /* Efek Bayangan */
        }

        h1 {
            font-size: 22px;
            color: #333;
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            border-bottom: 2px solid #f0f8ff;
            padding-bottom: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            color: #555;
            font-size: 14px;
        }

        input[type="text"],
        select {
            width: 100%;
            /* Menyesuaikan lebar kotak */
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: #f0f8ff;
            box-sizing: border-box;
            /* Agar padding tidak merusak lebar */
            font-size: 14px;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #1a73e8;
            box-shadow: 0 0 5px rgba(26, 115, 232, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #1a73e8;
            color: white;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #1557b0;
        }

        hr {
            border: 0;
            border-top: 1px solid #eee;
            margin: 25px 0;
        }

        .hasil-container {
            background-color: #fafafa;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #eee;
        }

        .hasil-box {
            font-size: 18px;
            font-family: 'Courier New', Courier, monospace;
            /* Font kode agar rapi */
            color: #d32f2f;
            /* Warna kontras untuk hasil */
            word-wrap: break-word;
            /* Agar teks panjang tidak keluar kotak */
            margin-top: 10px;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>

<body>

    <div class="main-container">
        <h1>Aplikasi Enkripsi & Dekripsi XOR</h1>

        <form method="post">
            <div class="form-group">
                <label>Masukkan Pesan (Teks Asli / Cipher):</label>
                <input type="text" name="pesan" value="<?php echo htmlspecialchars($pesan); ?>" required placeholder="Contoh: Rahasia Negara X">
            </div>

            <div class="form-group">
                <label>Kata Kunci (Key):</label>
                <input type="text" name="key" value="<?php echo htmlspecialchars($key); ?>" required placeholder="Masukkan kunci...">
            </div>

            <div class="form-group">
                <label>Pilih Aksi:</label>
                <select name="aksi">
                    <option value="enkripsi" <?php if ($aksi == "enkripsi") echo "selected"; ?>>Enkripsi (Plain -> Cipher)</option>
                    <option value="dekripsi" <?php if ($aksi == "dekripsi") echo "selected"; ?>>Dekripsi (Cipher -> Plain)</option>
                </select>
            </div>

            <button type="submit">Proses Kriptografi</button>
        </form>

        <?php if ($hasil !== ""): ?>
            <hr>
            <div class="hasil-container">
                <label>Hasil Proses:</label>
                <div class="hasil-box">
                    <?php echo htmlspecialchars($hasil); ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>

</html>