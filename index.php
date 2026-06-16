<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dekoder systemów liczbowych</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>Dekoder systemów liczbowych</h1>

    <form method="GET">

        <input type="text" name="number" placeholder="Wpisz liczbę"
               value="<?php echo $_GET['number'] ?? '' ?>">

        <!-- SYSTEM WEJŚCIOWY -->
        <div class="select">
            <label>System wejściowy:</label>
            <select name="from">
                <option value="2">Binarny</option>
                <option value="10">Dziesiętny</option>
                <option value="16">Szesnastkowy</option>
            </select>
        </div>

        <!-- SYSTEM DOCZELOWY -->
        <div class="select">
            <label>System docelowy:</label>
            <select name="to">
                <option value="2">Binarny</option>
                <option value="10">Dziesiętny</option>
                <option value="16">Szesnastkowy</option>
            </select>
        </div>

        <button type="submit">Przelicz</button>
    </form>

    <hr>
	
	<?php
if (isset($_GET['number'])) {

    $number = strtoupper(trim($_GET['number']));
    $from = $_GET['from'];
    $to = $_GET['to'];

    // 🔒 Limit długości
    if (strlen($number) > 32) {
        echo "<p class='error'>Błąd: liczba za długa!</p>";
        exit;
    }

    // 🔒 Walidacja znaków
    $patterns = [
        2 => '/^[01]+$/',
        10 => '/^[0-9]+$/',
        16 => '/^[0-9A-F]+$/'
    ];

    if (!preg_match($patterns[$from], $number)) {
        echo "<p class='error'>Błąd: niedozwolone znaki!</p>";
        exit;
    }

    // 🔁 Konwersja do dziesiętnego
    $decimal = intval($number, $from);

    // 🔁 Konwersja do docelowego
    switch ($to) {
        case 2:
            $result = decbin($decimal);
            break;
        case 10:
            $result = $decimal;
            break;
        case 16:
            $result = strtoupper(dechex($decimal));
            break;
    }

    echo "<h2>Wynik: $result</h2>";

    // 💡 Tip dydaktyczny
    if ($from == 2) {
        echo "<p>Tip: Każda pozycja to potęga liczby 2 (1, 2, 4, 8...)</p>";
    } elseif ($from == 16) {
        echo "<p>Tip: A=10, B=11, ..., F=15</p>";
    }
}
?>