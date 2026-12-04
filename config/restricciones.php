<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Documentos ocultos por usuario
    |--------------------------------------------------------------------------
    |
    | user_id => [numeros de documento que ese usuario NO puede ver].
    | Aplica sin importar el rol (incluido Recursos Humanos).
    | Ver App\Models\Scopes\DocumentosOcultosScope.
    |
    */

    'documentos_ocultos' => [
        41 => [
            '70499535',
            '72783772',
            '48306419',
            '45975230',
            '72260933',
            '47411371',
            '47358542',
            '72837813', // TORRES SANCHEZ JULLISSA MILAGROS
            '08128800', // HUAMAN AQUINO GIOVANNA CONCEPCION
            '44734513', // USCO LOLANDES CARLA RENNE
            '72783777', // VALERIO HUAMAN STEPHANNIE GIANELLA
            '76221884', // VASQUEZ ARIAS OSCAR AYMAR PAULINO
        ],
    ],

];
