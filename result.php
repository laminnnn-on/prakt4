<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Результат</title>
</head>
<body>

<h2>Результати опитування</h2>

<?php

function checkGenre($genre)
{
    // використання match
    return match($genre) {
        "action" => "Ви любите динамічні ігри!",
        "rpg" => "Вам подобаються сюжетні пригоди!",
        "horror" => "Ви любите гострі відчуття!",
        default => "Невідомий жанр"
    };
}

function checkHours($hours)
{
    // використання switch
    switch($hours)
    {
        case 1:
            return "Ви граєте дуже мало.";
            break;

        case 3:
            return "У вас помірний ігровий час.";
            break;

        case 5:
            return "Ви проводите багато часу в іграх.";
            break;

        default:
            return "Немає інформації.";
    }
}

function checkOnline($online)
{
    // використання if else
    if($online == "yes")
    {
        return "Ви любите онлайн ігри.";
    }
    else
    {
        return "Ви більше любите одиночні ігри.";
    }
}


// отримання даних через суперглобальний масив $_POST

$genre = $_POST["genre"];
$hours = (int)$_POST["hours"];

$online = $_POST["online"] ?? "no";


// виведення результатів

echo "<p>" . checkGenre($genre) . "</p>";

echo "<p>" . checkHours($hours) . "</p>";

echo "<p>" . checkOnline($online) . "</p>";

?>

</body>
</html>