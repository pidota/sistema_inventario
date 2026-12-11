<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Configuración de Vida Útil de Productos
    |--------------------------------------------------------------------------
    |
    | Aquí puedes configurar los parámetros relacionados con la vida útil
    | de los productos en el sistema de inventario.
    |
    */

    'dias_aviso_vencimiento' => env('VIDA_UTIL_DIAS_AVISO', 30),
    
    'dias_critico_vencimiento' => env('VIDA_UTIL_DIAS_CRITICO', 7),

    // Ventana en días para considerar "por vencer" en la vista/reportes unificados.
    'dias_por_vencer_reporte' => env('VIDA_UTIL_DIAS_POR_VENCER_REPORTE', 365),
    
    'auto_marcar_vencidos' => env('VIDA_UTIL_AUTO_MARCAR', true),
    
    'notificar_proximos_vencer' => env('VIDA_UTIL_NOTIFICAR', true),
    
    'generar_reportes_automaticos' => env('VIDA_UTIL_REPORTES_AUTO', false),
    
    'horario_revision' => env('VIDA_UTIL_HORARIO_REVISION', '09:00'),
    
    'dias_revision_semanal' => [
        'lunes', 'miercoles', 'viernes'
    ],
    
    'estados_vencimiento' => [
        'buen_estado' => [
            'dias_minimo' => 31,
            'color' => 'success',
            'icono' => 'check-circle'
        ],
        'por_vencer' => [
            'dias_minimo' => 1,
            'dias_maximo' => 30,
            'color' => 'warning',
            'icono' => 'clock'
        ],
        'critico' => [
            'dias_maximo' => 7,
            'color' => 'danger',
            'icono' => 'exclamation-triangle'
        ],
        'vencido' => [
            'dias_maximo' => 0,
            'color' => 'danger',
            'icono' => 'times-circle'
        ]
    ],
    
    'alertas' => [
        'mostrar_en_dashboard' => true,
        'mostrar_en_navegacion' => true,
        'sonido_notificacion' => false
    ]
];









