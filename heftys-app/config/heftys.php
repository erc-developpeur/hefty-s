<?php

// Données fixes du restaurant : pas besoin d'une table pour 3 adresses.
return [

    'phone' => '01 23 45 67 89',

    'email' => 'contact@heftys.test',

    // Créneaux proposés au moment de la commande
    'pickup_slots' => [
        '11:30', '12:00', '12:30', '13:00', '13:30',
        '18:30', '19:00', '19:30', '20:00', '20:30', '21:00', '21:30',
    ],

    'delivery_fee' => 290, // en centimes

    'restaurants' => [
        [
            'name' => 'Hefty\'s République',
            'address' => '12 rue du Faubourg du Temple, 75011 Paris',
            'hours' => 'Lun – Dim : 11h30 – 23h00',
        ],
        [
            'name' => 'Hefty\'s Bastille',
            'address' => '4 rue de la Roquette, 75011 Paris',
            'hours' => 'Lun – Sam : 11h30 – 00h00',
        ],
        [
            'name' => 'Hefty\'s La Défense',
            'address' => '15 place de la Défense, 92400 Courbevoie',
            'hours' => 'Lun – Ven : 11h00 – 22h00',
        ],
    ],

    'reviews' => [
        ['source' => 'Trustpilot', 'logo' => 'brands/trustpilot.png', 'rating' => '4.7', 'count' => '+3 000 avis'],
        ['source' => 'Tripadvisor', 'logo' => 'brands/tripadvisor.png', 'rating' => '4.4', 'count' => '+2 000 avis'],
        ['source' => 'TheFork', 'logo' => 'brands/thefork.png', 'rating' => '4.9', 'count' => '+3 500 avis'],
        ['source' => 'Pages Jaunes', 'logo' => 'brands/pagesjaunes.png', 'rating' => '5.0', 'count' => '+2 200 avis'],
    ],

];
