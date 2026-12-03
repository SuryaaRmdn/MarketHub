<?php

return [
    // Komisi marketplace (persen dari subtotal tiap toko)
    'commission' => 10,

    // Metode pengiriman (tarif flat per toko)
    'shipping' => [
        'hemat'   => ['label' => 'Hemat (4-6 hari)',    'price' => 9000],
        'reguler' => ['label' => 'Reguler (2-4 hari)',  'price' => 15000],
        'express' => ['label' => 'Express (1-2 hari)',  'price' => 30000],
    ],
];
