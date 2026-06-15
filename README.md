# Room Management Practice Project

This is a PHP + MySQL practical exam style project.

## Features

- Public room listing page
- Admin login using sessions
- Protected dashboard
- Add room
- Edit room
- Delete room
- Room image upload
- Thumbnail generation using GD if GD is enabled
- Prepared statements
- `htmlspecialchars()` helper for safer output
- Includes folder structure

## Login

Email: `admin@room.com`

Password: `admin123`

## Setup in XAMPP

1. Copy the folder `RoomManagement_Practice` into:

```text
C:/xampp/htdocs/
```

2. Open phpMyAdmin.

3. Import this SQL file:

```text
database/room_management.sql
```

4. Run the project:

```text
http://localhost/RoomManagement_Practice/
```

5. Login:

```text
http://localhost/RoomManagement_Practice/login.php
```

## Main Backend Pattern

- `includes/db.php` connects PHP to MySQL.
- `includes/auth.php` protects admin pages.
- `includes/functions.php` contains helper functions.
- `admin.php` shows all rooms using `SELECT` and `foreach`.
- `add_room.php` uses `INSERT`.
- `edit_room.php` uses `SELECT` one row and `UPDATE`.
- `delete_room.php` uses `DELETE`.
- `index.php` is public read-only display.

## Practice Task

After running the project, try changing it by yourself:

1. Add a new column `floor` to the rooms table.
2. Add a floor input in `add_room.php`.
3. Show floor in `admin.php`.
4. Update floor in `edit_room.php`.
5. Show floor in `index.php`.

That is exactly how practical exam changes usually work.
