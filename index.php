<?php

session_start();

// datos
require_once 'data/questions.php';
require_once 'includes/functions.php';

// 1. gestión de reinicio
if (isset($_POST['restart'])) {
    // Limpiamos únicamente los datos del progreso del quiz en la sesión
    $_SESSION['score'] = 0;
    $_SESSION['current_question'] = 0;
    // Recargamos la página para evitar reenvío de formulario 
    header('Location: index.php');
    exit;
}

// 2. GESTIÓN DE LOGIN Y COOKIE
if (isset($_POST['login']) && !empty(trim($_POST['username']))) {
    // Limpiamos espacios y evitamos XSS 
    $username = trim($_POST['username']);

    // Guardamos el nombre en una cookie válida durante 24 horas 
    setcookie('quiz_user', $username, time() + 86400, '/');

    // También actualizamos $_COOKIE en la petición actual para usarlo inmediatamente
    $_COOKIE['quiz_user'] = $username;

    // Inicializamos la sesión del quiz al iniciar
    $_SESSION['score'] = 0;
    $_SESSION['current_question'] = 0;

    header('Location: index.php');
    exit;
}

// 3. INICIALIZACIÓN SEGURA DE VARIABLES DE SESIÓN (evita Notices/Warnings)
if (!isset($_SESSION['score'])) {
    $_SESSION['score'] = 0;
}
if (!isset($_SESSION['current_question'])) {
    $_SESSION['current_question'] = 0;
}

// 4. PROCESAMIENTO DE RESPUESTA DEL QUIZ POR POST 
if (isset($_POST['submit_answer']) && isset($_POST['question_id']) && isset($_POST['answer'])) {
    $q_id = $_POST['question_id'];
    $user_answer = $_POST['answer'];

    // Validamos la respuesta en el servidor usando nuestra función
    if (validate_answer($q_id, $user_answer, $correct_answers)) {
        $_SESSION['score']++;
    }

    // Avanzamos a la siguiente pregunta
    $_SESSION['current_question']++;

    header('Location: index.php');
    exit;
}

// 5. DETERMINAMOS EL ESTADO ACTUAL PARA LA VISTA
$saved_user = isset($_COOKIE['quiz_user']) ? htmlspecialchars($_COOKIE['quiz_user']) : null;
$total_questions = count($questions);
$current_index = $_SESSION['current_question'];
$current_key = get_current_question_key($questions, $current_index);
$quiz_finished = ($current_index >= $total_questions);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reto 1 - The Dynamic Core Quiz</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="container">
        <header>
            <h1>The Dynamic Core</h1>
            <?php if ($saved_user): ?>
                <p class="welcome">Welcome back, <strong><?php echo $saved_user; ?></strong>!</p>
            <?php endif; ?>
        </header>

        <?php if (!$saved_user): ?>
            <!-- VISTA 1: LOGIN BÁSICO -->
            <section class="card">
                <h2>Iniciar Sesión</h2>
                <p>Introduce tu nombre para comenzar el cuestionario. Te recordaremos durante 24 horas.</p>
                <form method="POST" action="index.php">
                    <label for="username">Tu nombre:</label>
                    <input type="text" id="username" name="username" placeholder="Ej: Christian" required>
                    <button type="submit" name="login" class="btn">Comenzar Quiz</button>
                </form>
            </section>

        <?php elseif ($quiz_finished): ?>
            <!-- VISTA 3: RESULTADOS FINALES -->
            <?php $percentage = calculate_percentage($_SESSION['score'], $total_questions); ?>
            <section class="card results">
                <h2>¡Quiz completado!</h2>
                <p>Has acertado <strong><?php echo $_SESSION['score']; ?></strong> de <strong><?php echo $total_questions; ?></strong> preguntas.</p>
                <p class="score-badge"><?php echo $percentage; ?>%</p>
                <form method="POST" action="index.php">
                    <button type="submit" name="restart" class="btn">Volver a intentar</button>
                </form>
            </section>

        <?php else: ?>
            <!-- VISTA 2: PREGUNTA ACTUAL -->
            <?php $current_q = $questions[$current_key]; ?>
            <section class="card">
                <div class="progress">
                    Pregunta <?php echo ($current_index + 1); ?> de <?php echo $total_questions; ?>
                    | Puntuación actual: <?php echo $_SESSION['score']; ?>
                </div>
                <h2><?php echo htmlspecialchars($current_q['question']); ?></h2>
                <form method="POST" action="index.php">
                    <input type="hidden" name="question_id" value="<?php echo $current_key; ?>">
                    <div class="options">
                        <?php foreach ($current_q['options'] as $letter => $text): ?>
                            <label class="option-item">
                                <input type="radio" name="answer" value="<?php echo $letter; ?>" required>
                                <span><strong><?php echo strtoupper($letter); ?></strong> <?php echo htmlspecialchars($text); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" name="submit_answer" class="btn">Siguiente pregunta</button>
                </form>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>