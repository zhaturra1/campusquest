<?php
return [
    'levels' => [1 => 0, 2 => 250, 3 => 500, 4 => 750, 5 => 1000, 6 => 1300, 7 => 1500, 8 => 1800, 9 => 2200, 10 => 2700] + array_combine(range(11, 31), range(3200, 13200, 500)),
    'scopes' => ['kampus' => 1, 'nasional' => 2, 'internasional' => 3],
    'ranks'  => ['peserta' => 1, 'finalis' => 1.5, 'juara' => 2],
];