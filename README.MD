# WooCommerce API Demo

**Demo integracji WooCommerce z zewnętrznym REST API** (Fakestore API).  
Projekt pokazuje wtyczkę WordPress z funkcjami zbliżonymi do realnej integracji CRM → WooCommerce.

---

## Funkcje wtyczki

1. **Pobieranie produktów z API**  
   - Pobiera produkty z Fakestore API.  
   - Tworzy produkty typu *simple* w WooCommerce z ceną, opisem i tytułem.

2. **Weryfikacja klienta**  
   - Sprawdza, czy klient istnieje w WooCommerce po adresie email.  
   - Wyświetla informację o istnieniu klienta.

3. **Tworzenie zamówienia demo**  
   - Tworzy zamówienie WooCommerce dla istniejącego klienta.  
   - Dodaje produkty pobrane z API.  
   - Oblicza sumę zamówienia i zapisuje je w WooCommerce.  
   - Wysyła dane zamówienia do zewnętrznego API (demo Fakestore API).

4. **Obsługa JWT (przykład)**  
   - Pokazuje autoryzację przy pobieraniu danych z API.

---

## Instalacja

1. Pobierz repozytorium w archiwum zip z https://github.com/kamilszwaradzki/woocommerce-integration-with-api-demo
2. W kokpicie, na podstronie Plugins/Wtyczki, kliknij 'Add Plugin/Dodaj nową’
3. Przejdź do obszaru 'Upload Plugin/Prześlij’
4. Wybierz plik `woocommerce-integration-with-api-demo-main.zip` ze swojego komputera
5. Kliknij 'Install now/Instaluj teraz’
6. Włącz wtyczkę w kokpicie na stronie zarządzania wtyczkami
7. W menu admina pojawi się nowa sekcja **API Demo**.

---

## Użycie

1. **Pobieranie produktów:**  
   - Panel admina → API Demo → Pobierz produkty.  
   - Produkty zostaną dodane do WooCommerce.

2. **Weryfikacja klienta:**  
   - Panel admina → Weryfikacja klienta.  
   - Wprowadź email klienta i kliknij „Sprawdź klienta”.

3. **Tworzenie zamówienia:**  
   - Panel admina → Tworzenie zamówienia.  
   - Wprowadź email klienta i kliknij „Utwórz zamówienie”.  
   - Zamówienie zostanie utworzone w WooCommerce i wysłane do API demo.

---

## Technologie

- WordPress + WooCommerce  
- PHP, HTML, CSS, JavaScript  
- REST API, JWT  
- Git (kontrola wersji)

---

## Cel projektu

Celem wtyczki jest pokazanie umiejętności:
- Tworzenia i modyfikacji wtyczek WordPress/WooCommerce  
- Integracji z zewnętrznymi API (GET/POST, JWT)  
- Obsługi logiki zakupowej i zamówień  
- Tworzenia stabilnych i samodzielnych rozwiązań  

---

## Screenshoty / Demo

1. Menu admina z sekcjami: **Pobierz produkty**, **Weryfikacja klienta**, **Tworzenie zamówienia**  
2. Lista produktów WooCommerce po pobraniu z API  
3. Przykładowe zamówienie w WooCommerce  

![api-demo-flow](api-demo-flow.gif)

---

## Licencja

MIT License
