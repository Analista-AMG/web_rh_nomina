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
        ],
    ],

];
