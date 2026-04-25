<?php
// Подключаемся к базе данных
// localhost - наш компьютер, root - имя пользователя, пустой пароль, registration_db - имя базы
$conn = new mysqli("localhost", "root", "", "registration_db");

// Если не подключились — показываем ошибку
if ($conn->connect_error) {
    die("Ошибка: " . $conn->connect_error);
}

// Берём данные из формы (из index.html)
$login = $_POST['login'];       // То, что написали в поле "Логин"
$age = $_POST['age'];           // То, что написали в поле "Возраст"
$password = $_POST['password']; // То, что написали в поле "Пароль"

// Проверяем возраст
if ($age >= 18) {
    // ВСЁ ХОРОШО: возраст подходит
    
    // Шифруем пароль (чтобы в базе не хранить в открытом виде)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Команда для базы данных: добавить новую запись
    $sql = "INSERT INTO users (login, age, password) VALUES ('$login', '$age', '$hashed_password')";
    
    // Отправляем команду в базу
    if ($conn->query($sql) === TRUE) {
        echo "✅ Поздравляем! Вы зарегистрированы!";
    } else {
        echo "❌ Ошибка: " . $conn->error;
    }
} else {
    // ВОЗРАСТ НЕ ПОДХОДИТ
    echo "❌ Вам нет 18 лет. Регистрация запрещена.";
}

// Закрываем соединение с базой
$conn->close();
?>