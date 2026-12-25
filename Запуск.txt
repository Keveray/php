1. Поместить папку MyTravelNotes в каталог localhost локального PHP-сервера.
2. Запустить PHP с расширением mysqli и MySQL. Параметры из задания:
   localhost, root без пароля; далее admin с паролем admin.
3. Последовательно открыть в браузере:
   http://localhost/MyTravelNotes/create_db.php
   http://localhost/MyTravelNotes/create_user.php
   http://localhost/MyTravelNotes/create_tbl.php
4. В phpMyAdmin выбрать MySiteDB и импортировать database.sql один раз.
   Файл содержит таблицы authors и comments, связи и начальные записи.
5. Открыть http://localhost/MyTravelNotes/default.php.

hello.php и examples.php содержат упражнения первой работы.
inform.php - статическая страница из работы 1.
email.php использует mail() и локальный почтовый перехватчик Open Server
или Denwer. Адрес получателя: admin@localhost.
Вывод писем: OpenServer/userdata/temp/email либо WebServers/tmp/!sendmail.
