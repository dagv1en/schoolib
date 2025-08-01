# eloCRM - Система управления клиентами

![Пример интерфейса](img/preview.png)

Веб-приложение для автоматизации бизнес-процессов, управления клиентами и анализа данных.  
**Стек:** HTML, CSS, JavaScript, PHP, MySQL.

---

## 🚀 Быстрый старт

### Что нужно для запуска:
- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP).
- Браузер с поддержкой JavaScript.

---

## 📂 Установка и настройка

1. **Установите XAMPP**  
   - Скачайте и установите XAMPP, включив модули:
     - Apache
     - MySQL
     - PHP

2. **Скопируйте файлы проекта**  
   - Поместите папку проекта в:  
     `C:\xampp\htdocs\PeerLearning` (или другой путь по вашему выбору).

3. **Настройте базу данных**  
   - Запустите XAMPP → стартуйте Apache и MySQL.
   - Откройте phpMyAdmin: http://localhost/phpmyadmin.
   - Создайте новую БД: `peerlearning`.
   - Дамп бд импортируешь из папки (дамп бд).

4. **Проверьте настройки в коде**  
   - В `submit.php` укажите данные для подключения к MySQL:
     ```php
     $servername = "localhost";
     $username = "root"; /
     $password = ""; 
     $dbname = "peerlearning";
     ```

---
