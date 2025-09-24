<?php
class GajiKaryawan {
    public $nama;
    public $golongan;
    public $total_jam_lembur;
    public $gaji_pokok;
    public $total_gaji;

    // Data gaji pokok per golongan
    private $data_gaji = [
        "Ib" => 1250000, "Ic" => 1300000, "Id" => 1350000,
        "IIa" => 2000000, "IIb" => 2100000, "IIc" => 2200000, "IId" => 2300000,
        "IIIa" => 2400000, "IIIb" => 2500000, "IIIc" => 2600000, "IIId" => 2700000,
        "IVa" => 2800000, "IVb" => 2900000, "IVc" => 3000000, "IVd" => 3100000
    ];

    // Constructor untuk inisialisasi properti
    public function __construct($nama, $golongan, $total_jam_lembur) {
        $this->nama = $nama;
        $this->golongan = $golongan;
        $this->total_jam_lembur = $total_jam_lembur;
        $this->hitungGaji();
    }

    // Destructor
    public function __destruct() {
        echo "Objek untuk karyawan {$this->nama} telah dihancurkan.\n";
    }

    // Setter
    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function setGolongan($golongan) {
        $this->golongan = $golongan;
    }

    public function setTotalJamLembur($total_jam_lembur) {
        $this->total_jam_lembur = $total_jam_lembur;
    }

    // Getter
    public function getNama() {
        return $this->nama;
    }

    public function getGolongan() {
        return $this->golongan;
    }

    public function getTotalJamLembur() {
        return $this->total_jam_lembur;
    }
    
    // Method untuk mendapatkan gaji pokok berdasarkan golongan
    public function getGajiPokok() {
        return $this->data_gaji[$this->golongan] ?? 0;
    }

    // Method untuk menghitung total gaji
    private function hitungGaji() {
        $this->gaji_pokok = $this->getGajiPokok();
        $gaji_lembur = $this->total_jam_lembur * 15000;
        $this->total_gaji = $this->gaji_pokok + $gaji_lembur;
    }
    
    // Method untuk menampilkan informasi dalam format tabel
    public function getInfo() {
        return sprintf(
            "| %-15s | %-10s | %-15d | %-15s |",
            $this->nama, 
            $this->golongan, 
            $this->total_jam_lembur, 
            number_format($this->total_gaji, 2, ',', '.')
        );
    }
}

// Inisialisasi array untuk menyimpan objek
$karyawan = [];

// Data karyawan sesuai dengan tabel pada gambar
$karyawan[] = new GajiKaryawan("Winny", "IIb", 30);
$karyawan[] = new GajiKaryawan("Steady", "IIIc", 32);
$karyawan[] = new GajiKaryawan("Alfred", "IVb", 30);
$karyawan[] = new GajiKaryawan("Ferdinand", "IIIc", 40);

// Menampilkan header tabel
echo "=================================================================\n";
echo "| Nama Karyawan   | Golongan   | Total Jam Lembur | Total Gaji      |\n";
echo "=================================================================\n";

// Menggunakan perulangan untuk menampilkan data setiap karyawan
foreach ($karyawan as $item) {
    echo $item->getInfo() . "\n";
}

echo "=================================================================\n";

?>