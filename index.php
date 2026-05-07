<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Опитування</title>
</head>
<body>

<h2>Опитування про ваші вподобання</h2>

<form action="result.php" method="post">

    <p>1. Який жанр ігор вам подобається?</p>

    <input type="radio" name="genre" value="action" required>
    Action <br>

    <input type="radio" name="genre" value="rpg">
    RPG <br>

    <input type="radio" name="genre" value="horror">
    Horror <br><br>


    <p>2. Скільки годин ви граєте на день?</p>

    <select name="hours">
        <option value="1">Менше 1 години</option>
        <option value="3">1-3 години</option>
        <option value="5">Більше 5 годин</option>
    </select>

    <br><br>

    <p>3. Ви любите онлайн ігри?</p>

    <input type="checkbox" name="online" value="yes">
    Так

    <br><br>

    <input type="submit" value="Відправити">

</form>

</body>
</html>