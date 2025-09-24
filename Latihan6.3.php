<?php

class KonversiSuhu {
    public $celcius;

    function __construct($celcius) {
        $this->celcius = $celcius;
    }

    function reamur() {
        return (4/5) * $this->celcius;
    }

    function fahrenheit() {
        return (9/5) * $this->celcius + 32;
    }

    function kelvin() {
        return $this->celcius + 273.15;
    }

    function tampilkanKonversi() {
        echo "suhu dalam celcius = " . $this->celcius . " derajat<br>";
        echo "suhu dalam reamur = " . $this->reamur() . " derajat<br>";
        echo "suhu dalam fahrenheit = " . $this->fahrenheit() . " derajat<br>";
        echo "suhu dalam kelvin = " . $this->kelvin() . " derajat<br>";
    }
}

// Mengambil nilai suhu dari URL menggunakan $_GET
if (isset($_GET['suhu'])) {
    $suhu = $_GET['suhu'];
    $konversi = new KonversiSuhu($suhu);
    $konversi->tampilkanKonversi();
} else {
    echo "Masukkan suhu melalui URL, contoh: http://localhost/namafile.php?suhu=36";
}

?>