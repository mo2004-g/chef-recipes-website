# 🍳 Chef Recipes Website — Laravel Full Stack Project

A **modern website** built with **Laravel Blade** for a **famous chef** to share his unique recipes with the world.  
The project includes a **dashboard for the chef**, a **user-friendly recipe viewer**, and **login/logout and favourites** features.

---

## 🚀 Project Overview

This project allows:
- 👨‍🍳 The **chef** (admin) to add, edit, and delete recipes.
- 👥 **Users** to browse recipes, view ingredients & steps, and watch videos.
- ❤️ Add recipes to favourites.
- 🔑 Secure login & logout system.

---

## 🧩 Features

### 🧑‍🍳 For Admin (Chef)
- Add, edit, and delete recipes easily.
- Upload recipe images and videos.
- Manage favourites.

### 🍽️ For Users
- Browse all recipes in a clean, responsive design.
- View recipe details (ingredients, steps, YouTube video).
- Add or remove favourites.
- Login and logout with session handling.

---

## ⚙️ Technologies Used

| Category | Tech |
|-----------|------|
| Backend | PHP (Laravel 10) |
| Frontend | Blade, HTML5, CSS3 |
| Styling | Custom CSS + Modern Color Palette |
| Database | MySQL |
| Auth | Laravel Authentication (Session-based) |
| Version Control | Git & GitHub |

---

## 🧑‍💻 Installation & Setup

```bash
# 1️⃣ Clone the repository
git clone https://github.com/USERNAME/chef-recipes-website.git
cd chef-recipes-website

# 2️⃣ Install dependencies
composer install
npm install

# 3️⃣ Copy environment file
cp .env.example .env
php artisan key:generate

# 4️⃣ Configure your database in .env

# 5️⃣ Run migrations
php artisan migrate

# 6️⃣ Start the local server
php artisan serve
