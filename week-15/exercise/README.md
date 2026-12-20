# INS3064 Week 15 Exercise 15

## Exercise overview

This exercise demonstrates jQuery UI components, AJAX product CRUD, PDO/MySQL, live search, and debouncing. It is separate from all Week 15 homework and prior assignments.

## Part A: Interactive jQuery UI

The `jquery_ui` page contains:

- A four-section accordion using `slideToggle()` and a single-open state
- Three jQuery tabs using `data-tab` and matching `data-panel` attributes
- A centered modal with close-button, overlay, and Escape-key behavior

## Part B: AJAX product list

The `ajax_app` page uses `$.ajax()` to list, add, and delete products. The PHP API uses PDO prepared statements and returns JSON.

## Part C: Live search

`search.php` searches product names using a PDO-prepared `LIKE` query. The frontend debounce waits 300 milliseconds after typing stops, then updates the table and matching count.

## File structure

```text
week-15/exercise/
├── jquery_ui/
│   ├── index.html
│   └── style.css
├── ajax_app/
│   ├── index.html
│   ├── api.php
│   ├── config.php
│   ├── search.php
│   └── style.css
├── sql.sql
└── README.md
```

## Requirements

- XAMPP with Apache and MySQL
- PHP 8 with PDO MySQL support
- A modern browser
- Internet access for the jQuery 3.7.1 jsDelivr CDN

## Database setup

1. Start Apache and MySQL.
2. Open `http://localhost/phpmyadmin`.
3. Import `sql.sql`.
4. This creates the separate database `exercise15_db`.
5. The script creates `products` and inserts four sample products only once per name.

## Running the exercises

Open:

- `http://localhost/INS3064/week-15/exercise/jquery_ui/index.html`
- `http://localhost/INS3064/week-15/exercise/ajax_app/index.html`

API endpoints:

- `http://localhost/INS3064/week-15/exercise/ajax_app/api.php?action=list`
- `http://localhost/INS3064/week-15/exercise/ajax_app/search.php?q=mouse`

## Testing instructions

### Part A

1. Open the jQuery UI page.
2. Open each accordion section and confirm only one remains open.
3. Click Overview, Features, and Contact.
4. Open the modal and close it by button, overlay, and Escape.
5. Check the browser console for JavaScript errors.

### Part B

1. Open the AJAX product page.
2. Confirm four sample products load.
3. Add a product and verify the table refreshes.
4. Delete a product after confirmation and verify the table refreshes.
5. Submit invalid name, price, or stock values and verify validation.
6. Open Network and verify JSON requests.

### Part C

1. Enter a product name quickly.
2. Confirm no request is sent for each keystroke and the search runs after 300 ms.
3. Confirm “Searching...” appears while loading.
4. Confirm matching text appears inside `<mark>` tags.
5. Search for no matches and confirm “No products found.”
6. Clear the input and confirm all products return.

## PHP syntax testing

Run with XAMPP PHP:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

## Exercise 15 demo video

**Exercise 15 demo video URL: [Add your Exercise 15 demo video URL here]**
