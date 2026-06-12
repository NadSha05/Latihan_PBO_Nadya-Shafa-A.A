<?php
require_once 'Tiket.php';

class TiketVelvet extends Tiket {
    private $bantalSelimutPack;
    private $layananButler;

    public function __construct($id, $film, $jadwal, $kursi, $harga, $pack, $butler) {
        parent::__construct($id, $film, $jadwal, $kursi, $harga);
        $this->bantalSelimutPack = $pack;
        $this->layananButler = $butler;
    }

    public function hitungTotalHarga() {
        return ($this->harga_dasar_tiket * $this->jumlah_kursi) + 50000;
    }

    public function tampilkanInfoFasilitas() {
        return "Paket: " . ($this->bantalSelimutPack ? "Ya" : "Tidak") . ", Butler: " . ($this->layananButler ? "Ya" : "Tidak");
    }
}