<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Práctica #27 - Erik Ortiz</title>
    <style>
        :root { --p: #2c3e50; --s: #3498db; --bg: #f4f7f6; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg); margin: 0; color: #333; }
        header { background: var(--p); color: white; padding: 1.5rem; text-align: center; box-shadow: 0 2px 10px rgba(0,0,0,0.2); }
        nav { background: #fff; padding: 10px; display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; border-bottom: 2px solid #ddd; }
        nav a { text-decoration: none; color: var(--p); padding: 8px 15px; border: 1px solid #ccc; border-radius: 5px; font-weight: 500; transition: 0.3s; }
        nav a:hover { background: var(--s); color: white; border-color: var(--s); }
        .container { max-width: 900px; margin: 30px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .result-box { margin-top: 20px; padding: 15px; background: #d4edda; border-left: 6px solid #28a745; border-radius: 4px; font-size: 1.1rem; }
        form { display: flex; flex-direction: column; gap: 15px; max-width: 350px; }
        input, select { padding: 10px; border: 1px solid #ddd; border-radius: 5px; outline: none; }
        .btn { background: var(--s); color: white; border: none; padding: 12px; cursor: pointer; border-radius: 5px; font-weight: bold; }
        .btn:hover { background: #2980b9; }
        /* Estilos para las tablas de multiplicar */
        .grid-tables { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 15px; margin-top: 20px; }
        table { border-collapse: collapse; width: 100%; background: #fff; font-size: 0.9rem; border: 1px solid #eee; }
        th { background: #eee; padding: 5px; }
        td { padding: 5px; border: 1px solid #f4f4f4; text-align: center; }
    </style>
</head>
<body>

<header>
    <h1>Ejercicio #27: Introducción a PHP</h1>
    <p>Migración de Lógica de Cliente (JS) a Servidor (PHP)</p>
</header>

<nav>
    <a href="?p=inicio">🏠 Inicio</a>
    <a href="?p=21">P21: Aritmética</a>
    <a href="?p=22">P22: Edades</a>
    <a href="?p=23">P23: Login</a>
    <a href="?p=24">P24: Conversor</a>
    <a href="?p=25">P25: Días</a>
    <a href="?p=26">P26: Tablas</a>
</nav>

<div class="container">
    <?php
    // Capturamos la página seleccionada mediante la URL (GET)
    $page = isset($_GET['p']) ? $_GET['p'] : 'inicio';

    switch ($page) {
        case '21':
            echo "<h2>Práctica 21: Operaciones Aritméticas</h2>";
            ?>
            <form method="POST">
                <input type="number" name="n1" placeholder="Primer número" required step="any">
                <input type="number" name="n2" placeholder="Segundo número" required step="any">
                <select name="op">
                    <option value="suma">Sumar</option>
                    <option value="resta">Restar</option>
                    <option value="multi">Multiplicar</option>
                    <option value="div">Dividir</option>
                </select>
                <button class="btn">Calcular en Servidor</button>
            </form>
            <?php
            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['op'])) {
                $n1 = $_POST['n1']; $n2 = $_POST['n2']; $op = $_POST['op'];
                if ($op == 'suma') $r = $n1 + $n2;
                elseif ($op == 'resta') $r = $n1 - $n2;
                elseif ($op == 'multi') $r = $n1 * $n2;
                elseif ($op == 'div') $r = ($n2 != 0) ? $n1 / $n2 : "Error: División por cero";
                echo "<div class='result-box'>Resultado de la $op: <strong>$r</strong></div>";
            }
            break;

        case '22':
            echo "<h2>Práctica 22: Mayoría de Edad</h2>";
            ?>
            <form method="POST">
                <input type="number" name="edad" placeholder="Ingresa tu edad" required>
                <button class="btn">Verificar</button>
            </form>
            <?php
            if (isset($_POST['edad'])) {
                $msg = ($_POST['edad'] >= 18) ? "Usted es MAYOR de edad" : "Usted es MENOR de edad";
                echo "<div class='result-box'>$msg</div>";
            }
            break;

        case '23':
            echo "<h2>Práctica 23: Login Básico</h2>";
            ?>
            <form method="POST">
                <input type="text" name="user" placeholder="Usuario" required>
                <input type="password" name="pass" placeholder="Contraseña" required>
                <button class="btn">Acceder</button>
            </form>
            <?php
            if (isset($_POST['user'])) {
                $msg = ($_POST['user'] == "admin" && $_POST['pass'] == "1234") ? "✅ Bienvenido al sistema" : "❌ Credenciales incorrectas";
                echo "<div class='result-box'>$msg</div>";
            }
            break;

        case '24':
            echo "<h2>Práctica 24: Conversor Celsius a Fahrenheit</h2>";
            ?>
            <form method="POST">
                <input type="number" name="c" placeholder="Grados Celsius" required>
                <button class="btn">Convertir</button>
            </form>
            <?php
            if (isset($_POST['c'])) {
                $f = ($_POST['c'] * 1.8) + 32;
                echo "<div class='result-box'>{$_POST['c']}°C equivale a <strong>$f °F</strong></div>";
            }
            break;

        case '25':
            echo "<h2>Práctica 25: Días de la Semana</h2>";
            ?>
            <form method="POST">
                <input type="number" name="d" placeholder="Número del 1 al 7" min="1" max="7" required>
                <button class="btn">Consultar Día</button>
            </form>
            <?php
            if (isset($_POST['d'])) {
                $dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"];
                echo "<div class='result-box'>El día correspondiente es: <strong>" . $dias[$_POST['d']-1] . "</strong></div>";
            }
            break;

        case '26':
            echo "<h2>Práctica 26: Tablas de Multiplicar Dinámicas</h2>";
            ?>
            <form method="POST">
                <input type="number" name="num" placeholder="¿Cuántas tablas?" min="1" required>
                <button class="btn">Generar Tablas en PHP</button>
            </form>
            <?php
            if (isset($_POST['num'])) {
                echo "<div class='grid-tables'>";
                for ($i = 1; $i <= $_POST['num']; $i++) {
                    echo "<table>";
                    echo "<tr><th colspan='2'>Tabla del $i</th></tr>";
                    for ($j = 1; $j <= 10; $j++) {
                        echo "<tr><td>$i x $j</td><td><strong>" . ($i * $j) . "</strong></td></tr>";
                    }
                    echo "</table>";
                }
                echo "</div>";
            }
            break;

        default:
            echo "<h2>Bienvenido, Erik</h2>";
            echo "<p>Esta es la Práctica 27. Toda la lógica de control de flujo y operaciones que antes hacías en JavaScript ahora se procesa mediante <strong>PHP</strong> en el servidor local de XAMPP.</p>";
            echo "<p>Selecciona una práctica arriba para probarla.</p>";
            break;
    }
    ?>
</div>

</body>
</html>