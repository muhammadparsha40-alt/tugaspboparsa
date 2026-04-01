<?php
require_once 'Pembayaran.php';
require_once 'Cetak.php';

class COD extends Pembayaran implements Cetak {
    public function prosesPembayaran() {
        if ($this->validasi()) {
            return "Metode COD: Silakan siapkan uang tunai saat kurir datang.";
        }
        return "Jumlah tidak valid";
    }

    public function cetakStruk() {
        return "Struk COD: Rp " . number_format($this->jumlah);
    }
}
?>