<?php
require_once 'Tiket.php';

class TiketReguler extends Tiket {
    private $tipeAudio;
    private $lokasiBaris;

    public function __construct($id, $film, $jadwal, $kursi, $harga, $audio, $baris) {
        parent::__construct($id, $film, $jadwal, $kursi, $harga);
        $this->tipeAudio = $audio;
        $this->lokasiBaris = $baris;
    }

    public function hitungTotalHarga() {
        return $this->harga_dasar_tiket * $this->jumlah_kursi;
    }

    public function tampilkanInfoFasilitas() {
        return "Audio: {$this->tipeAudio}, Baris: {$this->lokasiBaris}";
    }
}