<?php
header('Content-Type: text/html; charset=UTF-8');

$db_user = 'u82362';
$db_pass = '8237381';   
$db_name = 'u82362';

try {
    $pdo = new PDO("mysql:host=localhost;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Получаем хеш из БД
    $stmt = $pdo->prepare("SELECT password_hash FROM admin WHERE login = ?");
    $stmt->execute(['admin']);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    $hash_from_db = $row['password_hash'];
    $password = 'admin123';
    
    echo "<h2>Отладка авторизации</h2>";
    echo "<p>PHP версия: " . PHP_VERSION . "</p>";
    echo "<p>Хеш из БД: <code>" . htmlspecialchars($hash_from_db) . "</code></p>";
    echo "<p>Длина хеша: " . strlen($hash_from_db) . "</p>";
    echo "<p>Ожидаемая длина: 60</p>";
    
    // Проверяем символы хеша
    echo "<h3>Проверка символов хеша:</h3>";
    echo "<p>Первые 7 символов: <code>" . htmlspecialchars(substr($hash_from_db, 0, 7)) . "</code></p>";
    echo "<p>Начинается с \$2y\$10\$: " . (strpos($hash_from_db, '$2y$10$') === 0 ? 'ДА' : 'НЕТ') . "</p>";
    
    // Проверяем password_verify
    $result = password_verify($password, $hash_from_db);
    echo "<p>password_verify('admin123', hash_from_db) = <b>" . ($result ? 'TRUE' : 'FALSE') . "</b></p>";
    
    // Проверяем с хешем напрямую (без БД)
    $direct_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
    $result2 = password_verify($password, $direct_hash);
    echo "<p>password_verify('admin123', direct_hash) = <b>" . ($result2 ? 'TRUE' : 'FALSE') . "</b></p>";
    
    // Сравниваем хеши побайтно
    echo "<h3>Побайтовое сравнение:</h3>";
    if ($hash_from_db === $direct_hash) {
        echo "<p style='color:green'>Хеши ИДЕНТИЧНЫ</p>";
    } else {
        echo "<p style='color:red'>Хеши РАЗЛИЧАЮТСЯ</p>";
        for ($i = 0; $i < min(strlen($hash_from_db), strlen($direct_hash)); $i++) {
            if ($hash_from_db[$i] !== $direct_hash[$i]) {
                echo "<p>Первое различие на позиции $i: БД='" . ord($hash_from_db[$i]) . "' vs Ожид='" . ord($direct_hash[$i]) . "'</p>";
                break;
            }
        }
    }
    
    // Генерируем новый хеш и проверяем
    echo "<h3>Генерация нового хеша:</h3>";
    $new_hash = password_hash($password, PASSWORD_DEFAULT);
    echo "<p>Новый хеш: <code>" . htmlspecialchars($new_hash) . "</code></p>";
    $result3 = password_verify($password, $new_hash);
    echo "<p>password_verify('admin123', new_hash) = <b>" . ($result3 ? 'TRUE' : 'FALSE') . "</b></p>";
    
    // Предлагаем SQL для обновления
    echo "<h3>SQL для исправления:</h3>";
    echo "<pre>UPDATE admin SET password_hash = '" . $new_hash . "' WHERE login = 'admin';</pre>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>Ошибка: " . $e->getMessage() . "</p>";
}
?>