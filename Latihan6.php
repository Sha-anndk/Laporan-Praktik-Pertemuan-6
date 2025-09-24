<?php

class Belanja {
    public $nama_barang;
    public $harga;
    public $jumlah;
    public $total;
    public function __destruct() {
        echo "Destructor : Data Belanja '$this->nama_barang' dihapus. \n";
    }
    public function __construct($nama_barang, $harga, $jumlah){
        $this->nama_barang = $nama_barang;
        $this->harga = $harga;
        $this->jumlah = $jumlah;
        $this->total = $harga * $jumlah;
        echo "constructor : Data Belanja '$this->nama_barang' dibuat. \n";
    }
    public function getInfo() {
        return $this->nama_barang . " (" . $this->jumlah . ") = " . $this->total;
    }
}
echo "Masukan jumlah barang yang dibeli: ";
$jumlah = (int)trim(fgets(STDIN));

$barang = [];
$totalbelanja = 0;

for ($i=1; $i<=$jumlah; $i++){
    echo "\nBarang ke-$i\n";
    echo "Nama barang : "; $nama = trim(fgets(STDIN));
    echo "harga satuan : "; $harga = (int)trim(fgets(STDIN));
    echo "Jumlah : "; $jumlah = (int)trim(fgets(STDIN));

    $mie = new Belanja($nama, $harga, $jumlah);
    $totalbelanja += $mie->total;
}

echo "---------------Daftar Belanja---------------\n";


foreach ($barang as $item){
    echo $item->getInfo() . "\n";

}
echo "--------------------------------------------";
echo "Total Belanja Adalah : " . $totalbelanja . "\n";

?>