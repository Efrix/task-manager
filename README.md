#  Task Manager — Professional MVC Architecture

Task Manager is a web-based to-do list application built using **native PHP**, **modern JavaScript (ES6+)**, and a **lightweight MVC (Model–View–Controller) architecture**.

The main goal of this project is to demonstrate **clean code**, **proper project structure**, and **separation of concerns**, going beyond basic CRUD functionality.

The UI styling follows the **BEM (Block Element Modifier)** methodology, and data persistence is handled through a **MySQL** database using **PDO** for secure access.

---

##  Key Features

- **Full CRUD Functionality**
  - Create new tasks
  - Retrieve and list all tasks
  - View full task details
  - Update existing tasks
  - Delete tasks

- **MVC Architecture**
  - Clear separation between:
    - **Model:** Database interaction and data logic (PHP)
    - **View:** DOM rendering and UI updates (HTML + JS)
    - **Controller:** Event handling and application logic (JavaScript)

- **Modern JavaScript**
  - ES6+ syntax
  - Modular structure using `import / export`
  - Asynchronous operations with `fetch` and `async/await`

- **Responsive Design**
  - Fully usable on mobile, tablet, and desktop devices

- **Security**
  - PDO prepared statements to prevent SQL Injection
  - Controlled API responses using HTTP methods and JSON

---

##  Tech Stack

- **Frontend**
  - HTML5
  - CSS3 (BEM methodology)
  - JavaScript (ES6 Modules)

- **Backend**
  - PHP 8.x
  - Lightweight REST-style API

- **Database**
  - MySQL

- **Tools**
  - XAMPP (Apache + MySQL)
  - PDO for database connection
  - Git & GitHub for version control

---

##  Project Structure

```text
GESTION-TAREAS/
├── database/
│   └── setup.sql               # Database schema and initial setup
│
├── src/
│   ├── api/                    # MODEL (Backend)
│   │   ├── config.php          # PDO database configuration
│   │   └── task.php            # REST API (GET, POST, PUT, DELETE)
│   │
│   ├── scripts/                # CONTROLLER & VIEW (Frontend)
│   │   ├── services/           # API communication (fetch logic)
│   │   ├── ui/                 # DOM rendering and modal management
│   │   ├── utils/              # Helper functions
│   │   └── app.js              # Application entry point
│   │
│   └── styles/
│       └── styles.css          # BEM-based CSS styling
│
└── index.html                  # Main application view
```
## Installation & Usage

Clone the repository:

git clone https://github.com/Efrix/task-manager.git

- Move the project into XAMPP’s htdocs directory.

- Start Apache and MySQL from the XAMPP control panel.

- Set up the database:

- Open phpMyAdmin

- Create a database (e.g. task_manager)

- Import database/setup.sql

- Open the application in your browser:

http://localhost/task-manager

## Technical Decisions

Native PHP was chosen to demonstrate backend fundamentals without relying on frameworks.

A lightweight MVC structure keeps the project organized while remaining simple and readable.

BEM ensures scalable and maintainable CSS.

XAMPP provides a practical local development environment commonly used in academic and personal projects.

## Project Purpose

This project is part of my personal portfolio and aims to demonstrate:

- Understanding of software architecture concepts

- Frontend and backend integration

- Clean, modular, and maintainable code

- Ability to build functional applications without frameworks