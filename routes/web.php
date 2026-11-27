<?php

// Setiap modul memakai file rute sendiri agar tidak terjadi konflik Git.
// Tambahkan satu baris require untuk modul Anda di bawah ini.
// Modul lain sebaiknya memakai nama rute: login, register, orders.create.

require __DIR__ . '/catalog.php';   // 5.1.2 informasi produk & stok
