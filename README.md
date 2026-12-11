# Dziennik elektroniczny – PHP 8.x i MariaDB

## Uruchomienie na Windows (XAMPP)
1. Zainstaluj XAMPP z PHP 8.x i MariaDB. Włącz Apache i MySQL w panelu XAMPP (moduł MySQL w typowych wersjach XAMPP uruchamia MariaDB).
2. Rozpakuj katalog `dziennik` do `C:\xampp\htdocs`.
3. Otwórz http://localhost/phpmyadmin, zakładkę Import, wybierz `database.sql` i wykonaj import. Skrypt tworzy bazę `dziennik`, tabele i dane testowe. Importuj do nowej bazy; ponowny import do istniejącej bazy nie jest przewidziany.
4. W razie potrzeby zmień DB_HOST, DB_PORT, DB_USER, DB_PASS i APP_URL w `config.php`. W PHP musi być dostępne rozszerzenie pdo_mysql.
5. Otwórz http://localhost/dziennik/.

## Konta demonstracyjne
Wszystkie mają hasło `Test1234!`.
- admin@example.com – administrator
- teacher@example.com – nauczyciel
- student@example.com – uczeń Jan Kowalski
- maria@example.com – uczennica Maria Zielińska

## Aktywacja pocztowa
Domyślnie DEMO_MAIL=true. Po rejestracji wiadomość .eml jest zapisywana w katalogu `dziennik-mail` w katalogu tymczasowym PHP (sys_get_temp_dir()). Na Windows może to być C:\Windows\Temp lub katalog Temp użytkownika uruchamiającego Apache. Możesz ustawić MAIL_DIR na istniejący lub możliwy do utworzenia katalog poza htdocs, np. C:/xampp/dziennik-mail. Otwórz najnowszy plik .eml, skopiuj link i wklej do przeglądarki. Konto zacznie działać. Nie udostępniaj katalogu pocztowego przez WWW.
Aby wysyłać prawdziwe wiadomości, ustaw DEMO_MAIL=false, MAIL_FROM na adres nadawcy, APP_URL na dostępny dla odbiorcy adres oraz skonfiguruj transport poczty dla PHP mail() (np. lokalny SMTP z odpowiednim mechanizmem przekazywania poczty). Samo ustawienie false nie konfiguruje poczty. Tryb demonstracyjny nie jest rzeczywistą wysyłką e-mail.

## Etapy nauki i obrony
1. database.sql – tabele users, grades, grade_history, klucze i dane testowe.
2. config.php i common.php – konfiguracja, PDO, funkcje pomocnicze, sesje, uprawnienia, CSRF, walidacja, HTML.
3. index.php, register.php, activate.php, logout.php – obsługa kont.
4. admin.php, user_view.php, user_edit.php, user_delete.php – CRUD.
5. teacher.php i grade_edit.php – lista ocen, dodawanie i edycja, transakcja historii.
6. student.php i history.php – odczyt ocen, średnia i ograniczenie do własnego konta.
7. style.css – wygląd aplikacji.

## Scenariusze testów ręcznych
- Administrator: zaloguj się, dodaj ucznia, wyświetl szczegóły, zmień nazwisko, usuń nowe konto. Spróbuj usunąć własne konto (odmowa).
- Nauczyciel: wystaw Janowi ocenę 3 z matematyki, zmień ją na 5, sprawdź historię (3 → 5).
- Administrator: wejdź w Zarządzaj ocenami i wystaw ocenę.
- Uczeń Jan: sprawdź ocenę i historię zmiany. Zaloguj się jako Maria i upewnij się, że nie widać ocen Jana.
- Uczeń: otwórz admin.php i grade_edit.php bezpośrednio – oczekiwany HTTP 403.
- Rejestracja: niepoprawne nazwisko lub hasło, powtórzony e-mail – oczekiwany komunikat walidacyjny. Zarejestruj poprawne konto, spróbuj zalogować się przed aktywacją, użyj linku, zaloguj się ponownie. Ponowne użycie linku powinno być odrzucone.
- SQL Injection: wpisz w polu logowania tekst `' OR 1=1 -- ` – brak zalogowania.
- Wylogowanie: po wylogowaniu otwórz chroniony panel – przekierowanie na logowanie.

## Założenia i ograniczenia
Projekt edukacyjny: wszyscy nauczyciele mogą przeglądać i modyfikować wszystkie oceny, brak osobnych klas i tabeli przedmiotów. Uczniowie widzą wyłącznie własne dane. Usunięcie ucznia usuwa jego oceny i historię; usunięcie nauczyciela pozostawia oceny i nazwisko w historii. Administrator może aktywować konta ręcznie. Brak mechanizmu ponownej wysyłki i wygaśnięcia tokenu, limitowania logowania oraz funkcji odzyskiwania hasła. Nie wystawiaj aplikacji publicznie bez dodatkowych zabezpieczeń i zmiany kont demonstracyjnych.

## Weryfikacja
Wszystkie pliki PHP przeszły `php -l` w PHP 8.4.24. Środowisko tworzenia nie posiada MariaDB ani pdo_mysql, dlatego testy integracyjne i rzeczywista dostawa e-mail wymagają wykonania lokalnie według powyższych scenariuszy.
