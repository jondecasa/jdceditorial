<?php

/*
|--------------------------------------------------------------------------
| Datos de la editorial
|--------------------------------------------------------------------------
| Rellena los campos marcados con [ ] antes de publicar la web.
*/

return [
    'name' => 'JDCEditorial',
    'tagline' => 'Historias que se quedan contigo',
    'description' => 'Editorial independiente que crea y publica libros en papel y digital a través de Amazon.',

    'email' => env('EDITORIAL_EMAIL', 'contacto@jdceditorial.com'),
    'instagram' => env('EDITORIAL_INSTAGRAM', 'jdceditorial'),

    // Datos para el aviso legal (LSSI-CE) y la política de privacidad.
    'legal' => [
        'owner' => env('EDITORIAL_LEGAL_OWNER', '[Nombre y apellidos o razón social]'),
        'nif' => env('EDITORIAL_LEGAL_NIF', '[NIF/CIF]'),
        'address' => env('EDITORIAL_LEGAL_ADDRESS', '[Dirección postal]'),
        'domain' => env('EDITORIAL_DOMAIN', 'jdceditorial.com'),
    ],

    // Colores de marca (también definidos en public/css/app.css).
    'colors' => [
        ['name' => 'Tinta', 'hex' => '#14213D', 'use' => 'Color principal: logotipo, textos y fondos oscuros.'],
        ['name' => 'Papel', 'hex' => '#F7F1E5', 'use' => 'Fondo principal, cálido como una página.'],
        ['name' => 'Oro', 'hex' => '#C8963E', 'use' => 'Acento: plumilla, detalles y botones.'],
        ['name' => 'Lacre', 'hex' => '#7A2E3A', 'use' => 'Secundario: sagas, etiquetas y llamadas.'],
        ['name' => 'Grafito', 'hex' => '#3A3F4B', 'use' => 'Texto corrido sobre fondo claro.'],
    ],
];
