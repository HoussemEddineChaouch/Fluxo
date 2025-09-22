# 📋 Fluxo Task Manager

[![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?logo=php&logoColor=white)](https://www.php.net/)  
[![MySQL](https://img.shields.io/badge/MySQL-8%2B-4479A1?logo=mysql&logoColor=white)](https://www.mysql.com/)  
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?logo=bootstrap&logoColor=white)](https://getbootstrap.com/)  
[![Chart.js](https://img.shields.io/badge/Chart.js-4-FF6384?logo=chartdotjs&logoColor=white)](https://www.chartjs.org/)  
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A simple and efficient **Task Management System** built with **PHP, MySQL, Bootstrap 5, Chart.js, and Vanilla JS**.  
Fluxo helps teams **create, assign, and track tasks** with role-based dashboards for **Admins** and **Employees**.

---

## 🚀 Features

- **Role-based dashboards**
- **Admin Dashboard** → Manage users, assign tasks, view analytics
- **Employee Dashboard** → View assigned tasks, track progress
- **Interactive Charts** with **Chart.js**
- Task distribution by status
- Upcoming deadlines
- Performance tracking
- **Task Management**
- Add, edit, assign, and delete tasks
- Filter tasks (Today / This Week / Overdue / All)
- Status badges (Pending, In Progress, Completed, Overdue)
- Responsive UI built with **Bootstrap 5**
- Fast, lightweight, **vanilla JS interactivity** (sidebar toggle, modals, charts)

---

## 🛠️ Tech Stack

- **Frontend**:

  - Bootstrap 5
  - Google Fonts (Poppins)
  - Material Symbols (Google Icons)
  - Chart.js (interactive charts)
  - Vanilla JS (sidebar toggling, filters, modals, chart rendering)

- **Backend**:
  - PHP 8+ with PDO
  - MySQL 8+ / MariaDB

---

## 📂 Project Structure & Setup

```bash
# Project structure
fluxo/
├── config/
│   └── db.php            # Database connection
├── controllers/
│   ├── Task/             # Task CRUD controllers
│   └── User/             # User management controllers
├── public/
│   ├── img/              # Logos & assets
│   ├── css/              # Styles
│   └── js/               # Scripts
├── views/
│   ├── employee/         # Employee dashboard
│   └── admin/            # Admin dashboard
├── index.php             # Landing page
└── login.php             # Authentication
```

## ⚙️ Installation

1. **Clone the repository**

   ```bash
   git clone https://github.com/yourusername/fluxo-task-manager.git
   cd fluxo-task-manager

   ```

1. **Set up the database**

- Create a new MySQL database (e.g., fluxo_db).
- Import the SQL schema:

```bash
mysql -u root -p fluxo_db < database.SQL
```

- Update your database credentials in:

```bash
config/db.php
```

3. **Start a local PHP server**

```bash
php -S localhost:8000
```

3. **Access the app**
   Open your browser and go to:

```bash
http://localhost:8000/fluxo/login
```

## 🖼️ Screenshots

## 📌 TODO (Future Enhancements)

- Real-time notifications (WebSockets or AJAX long polling)
- Task statistics & reports (charts)
- Dark mode toggle
- Mobile-first layout improvements

## 🤝 Contributing

We welcome contributions from anyone! Whether it's fixing bugs, improving features, or enhancing documentation, your help is appreciated.

### How to Contribute

1. **Fork the repository**  
   Click the "Fork" button at the top-right of this repository to create your copy.

2. **Clone your fork**
   ```bash
   git clone https://github.com/yourusername/fluxo-task-manager.git
   cd fluxo-task-manager
   ```
3. **Create a new branch**

```bash
git checkout -b feature/your-feature-name
```

4. **Make your changes**

- Write clean, modular code.
- Add comments where necessary.
- Update documentation if needed.

5. **Commit your changes**

```bash
git add .
git commit -m "Add a meaningful commit message"
```

6. **Push to your fork**

```bash
git push origin feature/your-feature-name
```

7. **Open a Pull Request**
   Go to the original repository and create a pull request with a clear description of your changes.

### Guidelines

- Follow the existing code style.
- Ensure no sensitive data (like database passwords) is committed.
- Make sure the app runs locally before submitting a PR.
  Thank you for helping make Fluxo Task Manager even better! 🚀

## Feedback

If you have any feedback, please reach out to me at chaouch.eddinehoussem@gmail.com

## 📄 License

MIT License © 2025 — Chaouch Houssem Eddine
