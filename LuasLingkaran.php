<?php

class LuasLingkaran {
    public const phi = 3.14;
    public int $jari;
    
    public function __construct($isijari = 1) {
        $this->jari = $isijari;
    }

    public function tampil($nama = 'ban') {
        $rumus = self::phi * $this->jari * $this->jari;
        echo "Lingkaran {$nama} hasilnya adalah: {$rumus}<br>";
    }

    public static function testing() {
        echo "ini dari static";
    }
}

$lingkaran = new LuasLingkaran();
$lingkaran->tampil('roda');

LuasLingkaran::testing();

?>
