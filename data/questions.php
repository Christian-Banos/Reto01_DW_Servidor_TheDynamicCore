<?php
// Definimos las preguntas del quiz y sus opciones
$questions = [
    'q1' => [
        'question' => '¿En qué lado se ejecuta el código PHP?',
        'options' => [
            'a' => 'En el servidor',
            'b' => 'En el navegador del cliente',
            'c' => 'En la base de datos directamente'
        ]
    ],
    'q2' => [
        'question' => '¿Qué superglobal se recomienda usar para enviar las respuestas de un formulario por seguridad?',
        'options' => [
            'a' => '$_GET',
            'b' => '$_POST',
            'c' => '$_SERVER'
        ]
    ],
    'q3' => [
        'question' => '¿Qué función es obligatorio llamar al inicio de un script para trabajar con sesiones en PHP?',
        'options' => [
            'a' => 'start_session()',
            'b' => 'init_session()',
            'c' => 'session_start()'
        ]
    ],
    'q4' => [
        'question' => '¿Qué función se utiliza para comprobar si una variable está definida y evitar Warnings o Notices?',
        'options' => [
            'a' => 'isset()',
            'b' => 'is_defined()',
            'c' => 'check_var()'
        ]
    ]
];

// Array asociativo
$correct_answers = [
    'q1' => 'a',
    'q2' => 'b',
    'q3' => 'c',
    'q4' => 'a'
];