<?php

class Mahasiswa {
    private $nim;
    private $nama;
    private $prodi;

    // Method untuk set data
    public function setData($nim, $nama, $prodi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
    }

    // Method untuk ambil data
    public function getData() {
        return [
            'nim' => $this->nim,
            'nama' => $this->nama,
            'prodi' => $this->prodi
        ];
    }

    // Method untuk menampilkan data
    public function tampilData() {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Prodi: " . $this->prodi . "<br><br>";
    }
}

?>