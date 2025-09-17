<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="main.css">
    <title>Регистрация</title>
</head>
<body>
    <main class="auth">
    <h1 class="auth__title">
        Регитстрация
    </h1>
    <form action="auth.php" method="post" class="auth__form">
        <label for="name" class="auth__name">
            Имя
            <input type="text" name="name" id="" class="auth__name-input">
        </label>
        <label for="surname" class="auth__surname">
            Фамилия
            <input type="text" name="surname" id="" class="auth__surname-input">
        </label>
        <label for="email" class="auth__email">
            Почта
            <input type="email" name="email" id="" class="auth__email-input">
        </label>
        <label for="pass" class="auth__password">
            Пароль
            <input type="password" name="pass" id="" class="auth__password-input">
        </label>
        
        <button type="submit" class="auth__btn auth__btn-reg">Зарегистрировать</button>
        <button type="submit" class="auth__btn auth__btn-cancel">Отмена</button>
    </form>
    </main>
</body>
</html>