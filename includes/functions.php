<?php
// Validamos se la respuesta del usuario es correcta
function validate_answer(string $question_id, string $user_answer, array $correct_answers): bool {
    // Comprobamos con isset() que la pregunta exista en el array de respuestas correctas
    if (!isset($correct_answers[$question_id])) {
        return false;
    }

    // Comparamos la respuesta del usuario con la correcta de forma estricta
    return $correct_answers[$question_id] === $user_answer;
}

// obtenemos la clave de la pregunta
function get_current_question_key(array $questions, int $index): ?string {
    $keys = array_keys($questions);

    // Comprobamos con isset() si existe una pregunta en ese índice; si no, devolvemos null
    return isset($keys[$index]) ? $keys[$index] : null;
}

// Función para calcular el porcentaje de puntuación final
function calculate_percentage(int $score, int $total): float {
    // Evitamos división por cero si no hubiera preguntas
    if ($total === 0) {
        return 0.0;
    }

    return round(($score / $total) * 100, 1);
}