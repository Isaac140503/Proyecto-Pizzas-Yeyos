<?php

/*
|--------------------------------------------------------------------------
| Configuracion de Yeyo's Pizza
|--------------------------------------------------------------------------
| Cambia estos valores desde el .env (SHOP_*) o directamente aqui.
*/

return [
    'name' => env('SHOP_NAME', "Yeyo's Pizza"),
    'tagline' => env('SHOP_TAGLINE', 'Masa fresca e ingredientes de calidad.'),
    'phone' => env('SHOP_PHONE', '433 880 9461 - 433 114 0975'),
    // Solo digitos con lada de pais, ej. 5210000000000. Si lo dejas vacio, no se muestra el boton.
    'whatsapp' => env('SHOP_WHATSAPP'),
    'address' => env('SHOP_ADDRESS', 'Calle Bracho 480, Sombrerete, Zacatecas a un lado de funerarias Manolo'),
    'hours' => env('SHOP_HOURS', 'Jueves a domingo, 12:00 pm a 10:00 pm'),

    'currency' => env('SHOP_CURRENCY', 'mxn'),
    'delivery_fee' => (float) env('SHOP_DELIVERY_FEE', 30),
    'timezone' => env('APP_TIMEZONE', 'UTC'),

    // Pago con tarjeta (Stripe Checkout). Sin clave, solo se ofrece pago en efectivo.
    'stripe_secret' => env('STRIPE_SECRET'),

    // Usuario administrador que crea el seeder
    'admin_email' => env('ADMIN_EMAIL', 'admin@yeyospizza.test'),
    'admin_password' => env('ADMIN_PASSWORD', '1234'),

    'categories' => [
        'pizzas' => 'Pizzas',
        'entradas' => 'Entradas',
        'bebidas' => 'Bebidas',

    ],

    'category_icons' => [
        'pizzas' => '🍕',
        'entradas' => '🥖',
        'bebidas' => '🥤',

    ],

    'sizes' => [
        'chica' => 'Chica',
        'mediana' => 'Mediana',
        'grande' => 'Grande',
    ],

    'order_statuses' => [
        'nuevo' => 'Nuevo',
        'preparando' => 'Preparando',
        'en_camino' => 'En camino',
        'listo' => 'Listo para recoger',
        'entregado' => 'Entregado',
        'cancelado' => 'Cancelado',
    ],

    'payment_statuses' => [
        'pendiente' => 'Pendiente',
        'pagado' => 'Pagado',
        'fallido' => 'Fallido',
    ],

    'payment_methods' => [
        'efectivo' => 'Efectivo',
        'tarjeta' => 'Tarjeta en línea',
    ],

    'delivery_types' => [
        'domicilio' => 'A domicilio',
        'recoger' => 'Recoger en sucursal',
    ],
];
