<?php
// === LOGIKA PHP ASLI KAMU (TIDAK BERUBAH) ===
require_once 'TransferBank.php';
require_once 'Ewallet.php';
require_once 'QRIS.php';
require_once 'COD.php';
require_once 'VirtualAccount.php';

$hasil = null;

if (isset($_POST['submit'])) {
    $jumlah = $_POST['jumlah'];
    $metode = $_POST['metode'];

    switch ($metode) {
        case "transfer": $bayar = new TransferBank($jumlah); break;
        case "ewallet":  $bayar = new Ewallet($jumlah); break;
        case "qris":     $bayar = new QRIS($jumlah); break;
        case "cod":      $bayar = new COD($jumlah); break;
        case "va":       $bayar = new VirtualAccount($jumlah); break;
        default:         $bayar = null;
    }

    if ($bayar) {
        // Mengambil detail perhitungan (Diskon & Pajak) dari class Pembayaran
        $hasil = [
            'deskripsi' => $bayar->prosesPembayaran(),
            'struk' => $bayar->cetakStruk(),
            'diskon' => $bayar->diskon(),
            'pajak' => $bayar->pajak(),
            'total' => $bayar->totalBayar()
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kedai Pembayaran Upin & Ipin</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Sniglet&display=swap" rel="stylesheet">
    
    <style>
        /* === PALET WARNA UPIN IPIN === */
        :root {
            --upin-yellow: #FFD700; /* Kuning Kunyit Kaos Upin */
            --ipin-blue: #00BFFF;   /* Biru Langit Kaos Ipin */
            --kampung-green: #4CAF50; /* Hijau Daun Kampung */
            --text-brown: #8B4513;   /* Cokelat Tanah untuk Teks */
            --white: #ffffff;
        }

        body {
            font-family: 'Sniglet', cursive; /* Font kartun yang ramah */
            background-color: #f0fdf4; /* Hijau sangat muda lembut */
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI4MCIgaGVpZ2h0PSI4MCIgdmlld0JveD0iMCAwIDgwIDgwIj48ZyBmaWxsPSIjYTRlMGE4IiBmaWxsLW9wYWNpdHk9IjAuMSI+PHBhdGggZD0iTTAgMGg4MHY4MEgwVjB6bTQwIDQwSDB2NDBoNDBWMDB6bTQwIDBIODBWMDBIMDBWMDB6TTAgNDBoNDB2NDBIMFY0MHoiLz48L2c+PC9zdmc+'); /* Pola kotak-kotak tipis ala sarung */
            color: var(--text-brown);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .kedai-container {
            background: var(--white);
            padding: 30px;
            border-radius: 30px; /* Sudut sangat membulat ala kartun */
            box-shadow: 0 15px 0 rgba(76, 175, 80, 0.2); /* Bayangan tebal di bawah */
            width: 100%;
            max-width: 420px;
            border: 8px solid var(--kampung-green); /* Bingkai hijau tebal */
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi Rambut Sehelai Upin di pojok */
        .kedai-container::after {
            content: 'U';
            position: absolute;
            top: -20px;
            right: -20px;
            font-family: 'Fredoka One', cursive;
            font-size: 100px;
            color: rgba(255, 215, 0, 0.1);
            transform: rotate(15deg);
        }

        h2 {
            font-family: 'Fredoka One', cursive; /* Font judul tebal */
            text-align: center;
            color: var(--kampung-green);
            margin-bottom: 5px;
            font-size: 2.2rem;
            text-shadow: 3px 3px 0 rgba(0,0,0,0.1);
        }
        
        .sub-header {
            text-align: center;
            color: var(--text-brown);
            margin-bottom: 25px;
            font-style: italic;
            font-size: 0.9rem;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: var(--text-brown);
        }

        input, select {
            width: 100%;
            padding: 15px;
            border: 3px solid #e0e0e0;
            border-radius: 15px;
            box-sizing: border-box;
            font-family: 'Sniglet', cursive;
            font-size: 1rem;
            background-color: #f9f9f9;
            transition: border-color 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--upin-yellow); /* Fokus kuning Upin */
        }

        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--upin-yellow) 0%, #fbc02d 100%); /* Gradasi kuning */
            color: var(--text-brown);
            border: none;
            border-radius: 15px;
            font-family: 'Fredoka One', cursive;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 5px 0 #e6af00; /* Efek tombol timbul */
            transition: all 0.2s;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(2px);
            box-shadow: 0 3px 0 #e6af00;
        }
        
        button:active {
            transform: translateY(5px);
            box-shadow: 0 0px 0 #e6af00;
        }

        /* === GAYA STRUK PEMBAYARAN === */
        .result-container {
            margin-top: 25px;
            padding: 20px;
            background-color: #fffde7; /* Kuning sangat muda */
            border: 3px dashed var(--ipin-blue); /* Garis putus-putus biru Ipin */
            border-radius: 20px;
            position: relative;
        }

        .status-badge {
            background: var(--ipin-blue); /* Bagian status pakai biru Ipin */
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            font-family: 'Fredoka One', cursive;
            font-size: 0.9rem;
            position: absolute;
            top: -15px;
            left: 20px;
            box-shadow: 3px 3px 0 rgba(0,0,0,0.1);
        }

        .receipt-content {
            margin-top: 15px;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            border-bottom: 1px solid rgba(139, 69, 19, 0.1);
            padding-bottom: 5px;
        }

        .total-row {
            font-family: 'Fredoka One', cursive;
            color: var(--kampung-green);
            font-size: 1.3rem;
            margin-top: 15px;
            border-top: 3px solid var(--kampung-green);
            border-bottom: none;
            padding-top: 10px;
        }

        .diskon { color: #d32f2f; font-weight: bold; }
        .pajak { color: var(--text-brown); }

        .motto {
            text-align: center;
            font-size: 1.2rem;
            color: var(--kampung-green);
            font-family: 'Fredoka One', cursive;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="kedai-container">
    <h2>Kedai Mail</h2>
    <div class="sub-header">"Dua seringgit! Dua seringgit! Eh, pembayaran!"</div>
    
    <form method="POST">
        <div class="form-group">
            <label>Berapa Ringgit? (Masukkan Rupiah)</label>
            <input type="number" name="jumlah" placeholder="Contoh: 100000" required>
        </div>

        <div class="form-group">
            <label>Macam Mana Mau Bayar?</label>
            <select name="metode">
                <option value="transfer">Transfer Bank (Kak Ros)</option>
                <option value="ewallet">E-Wallet (Atok Dalang)</option>
                <option value="qris">QRIS (Cikgu Jasmine)</option>
                <option value="cod">COD (Abang Salleh)</option>
                <option value="va">Virtual Account (Uncle Muthu)</option>
            </select>
        </div>

        <button type="submit" name="submit">Bayar! Betul Betul Betul!</button>
    </form>

    <?php if ($hasil): ?>
    <div class="result-container">
        <div class="status-badge">Selesai! Berjaya!</div>
        <div class="receipt-content">
            <p style="font-weight: bold; text-align: center; margin-bottom: 15px;">
                <?php echo $hasil['deskripsi']; ?>
            </p>
            
            <div class="receipt-row">
                <span>Harga Asal:</span>
                <span>Rp <?php echo number_format($_POST['jumlah'], 0, ',', '.'); ?></span>
            </div>
            
            <div class="receipt-row diskon">
                <span>Potongan (10%):</span>
                <span>- Rp <?php echo number_format($hasil['diskon'], 0, ',', '.'); ?></span>
            </div>
            
            <div class="receipt-row pajak">
                <span>Cukai (11%):</span>
                <span>+ Rp <?php echo number_format($hasil['pajak'], 0, ',', '.'); ?></span>
            </div>

            <div class="receipt-row total-row">
                <span>Total Bayar:</span>
                <span>Rp <?php echo number_format($hasil['total'], 0, ',', '.'); ?></span>
            </div>
            
            <p style="font-size: 0.8rem; margin-top: 15px; color: #888; text-align: center; font-style: italic;">
                *Nota Mail: <?php echo $hasil['struk']; ?>
            </p>
        </div>
    </div>
    <div class="motto">Betul! Betul! Betul!</div>
    <?php endif; ?>
</div>

</body>
</html>