# CRUD met PDO (Excuse Generator)

## Author

Frederick Roegiers <frederick@rogerthat.be>


## Doelen
- PDO connectie (MySQL)
- CRUD: Create / Read / Update / Delete
- Prepared statements
- Basis validatie + escaping
- Logica (actions) apart van views
- Simpele interface + random excuse

## 1) Database opzetten

Zie les

## 2) Run 

Via ddev

## 3) Routes (querystring)

- `/?action=list`   → overzicht
- `/?action=create` → nieuw excuus
- `/?action=edit&id=1`
- `/?action=delete&id=1`
- `/?action=random` → random excuus
- `/?action=random&category=deadline` → random binnen categorie

## 4) Later uitbreiden

- `times_used` kolom (hoe vaak gebruikt) + increment in `random.php`
- `courses` tabel + link gebruik aan vak (usage log)
- Faker (via Composer) om seeds te genereren
