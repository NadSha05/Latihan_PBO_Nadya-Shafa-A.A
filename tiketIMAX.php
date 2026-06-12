<?php
require_once 'Tiket.php';

class TiketImax extends Tiket {
    private $kacamata3dId;
    private $efekGerakFitur;

    public function __construct($id, $film, $jadwal, $kursi, $harga, $id3d, $efek) {
        parent::__construct($id, $film, $jadwal, $kursi, $harga);
        $this->kacamata3dId = $id3d;
        $this->efekGerakFitur = $efek;
    }

    public function hitungTotalHarga() {
        return ($this->harga_dasar_tiket * $this->jumlah_kursi) + 25000;
    }

    public function tampilkanInfoFasilitas() {
        return "ID Kacamata: {$this->kacamata3dId}, Efek: {$this->efekGerakFitur}";
    }
}