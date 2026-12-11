# Dziennik elektroniczny – PHP 8.x i MariaDB

## Uruchomienie na Windows
1. Zainstaluj PHP 8.x z włączonym rozszerzeniem pdo_mysql oraz MariaDB.
2. Zaimportuj `database.sql` (np. w HeidiSQL: Plik → Wczytaj plik SQL → F9). Skrypt tworzy bazę `dziennik`, tabele i dane testowe. Importuj do nowej bazy; ponowny import do istniejącej bazy nie jest przewidziany.
3. W razie potrzeby zmień DB_HOST, DB_PORT, DB_USER i DB_PASS w `config.php`.
4. W folderze projektu uruchom `php -S localhost:8080` i otwórz http://localhost:8080/.

## Konta demonstracyjne
Wszystkie mają hasło `Test1234!`.
- admin@example.com – administrator
- teacher@example.com – nauczyciel
- student@example.com – uczeń Jan Kowalski
- maria@example.com – uczennica Maria Zielińska

## Etapy nauki i obrony
1. database.sql – tabele users, grades, grade_history, klucze i dane testowe.
2. config.php i common.php – konfiguracja, PDO, funkcje pomocnicze, sesje, uprawnienia, CSRF, walidacja, HTML.
3. index.php, register.php, logout.php – obsługa kont.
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
- Rejestracja: za krótkie hasło lub powtórzony e-mail – oczekiwany komunikat walidacyjny. Zarejestruj poprawne konto i od razu się zaloguj.
- Wylogowanie: po wylogowaniu otwórz chroniony panel – przekierowanie na logowanie.

## Założenia i ograniczenia
Projekt edukacyjny: wszyscy nauczyciele mogą przeglądać i modyfikować wszystkie oceny, brak osobnych klas i tabeli przedmiotów. Uczniowie widzą wyłącznie własne dane. Usunięcie ucznia usuwa jego oceny i historię; usunięcie nauczyciela pozostawia oceny i nazwisko w historii. Konta zarejestrowane przez formularz są aktywne od razu; administrator może je dezaktywować. Zapytania SQL są budowane przez wklejanie danych do tekstu zapytania, bez zabezpieczenia przed SQL Injection – aplikacja jest przeznaczona wyłącznie do uruchamiania lokalnie. Brak limitowania logowania oraz funkcji odzyskiwania hasła.
