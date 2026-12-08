# StudyTrack: Student Task and Deadline Tracker

A web-based application that helps students organize assignments, projects, quizzes, and examinations, so they never miss a deadline.

---

## 1. Product Requirements

### Overview
StudyTrack improves students' time management, productivity, and organization by giving them one place to track school tasks and deadlines.

### Target Users
Junior High School, Senior High School, and college students who manage multiple academic activities.

### Problems Solved
- Forgetting deadlines
- Difficulty organizing tasks
- Poor time management

### Key Features
- Register, log in, and log out
- Add, edit, and delete tasks
- Set due dates and categories (Assignment, Project, Quiz, Examination, Others)
- Assign priority levels: High, Medium, Low
- Track progress with statuses: Pending, In Progress, Completed
- Dashboard with task totals, progress bar, and upcoming deadlines
- Calendar view of due dates
- Notifications for overdue tasks and deadlines within 3 days
- Profile page to update account details and change password
- Responsive layout for desktop, tablet, and mobile

---

## 2. Tech Stack

| Component | Technology |
|---|---|
| Front End | HTML, CSS, JavaScript |
| Back End | PHP |
| Database | MySQL (MariaDB) |
| Code Editor | Visual Studio Code |
| Development Environment | Laragon (XAMPP also works) |
| Version Control | Git and GitHub |

---

## 3. Project Structure

```
student-task-tracker/
│
├── index.php            Entry point (redirects to login or dashboard)
├── login.php            Student login
├── register.php         Student registration
├── logout.php           Ends the session
├── dashboard.php        Task summary and upcoming deadlines
│
├── assets/
│   ├── css/style.css    Styling
│   ├── js/script.js     Sidebar menu and task modal
│   └── images/
│
├── pages/
│   ├── tasks.php            Add, edit, delete, filter tasks
│   ├── calendar.php         Monthly calendar of deadlines
│   ├── notifications.php    Overdue and upcoming reminders
│   └── profile.php          Account settings
│
├── includes/
│   ├── db_connect.php   Database connection and helper functions
│   ├── header.php       Page header
│   ├── sidebar.php      Navigation sidebar
│   └── footer.php       Page footer and scripts
│
├── actions/
│   ├── add_task.php
│   ├── edit_task.php
│   ├── delete_task.php
│   └── update_status.php
│
└── database/
    └── student_tracker.sql   Creates the database and tables
```

---

## 4. Database Schema

The database has two tables with a one-to-many relationship: one student can have many tasks, and each task belongs to one student.

### `users`

| Field | Type | Description |
|---|---|---|
| user_id | INT (PK) | Unique user ID |
| full_name | VARCHAR(100) | Student's full name |
| email | VARCHAR(100) | Student's email (unique) |
| password | VARCHAR(255) | Hashed password |
| created_at | TIMESTAMP | Account creation date |

### `tasks`

| Field | Type | Description |
|---|---|---|
| task_id | INT (PK) | Unique task ID |
| user_id | INT (FK) | Task owner |
| task_title | VARCHAR(150) | Name of the task |
| description | TEXT | Task details |
| category | VARCHAR(50) | Assignment, Project, Quiz, Examination, or Others |
| due_date | DATE | Task deadline |
| priority | ENUM | High, Medium, or Low |
| status | ENUM | Pending, In Progress, or Completed |
| created_at | TIMESTAMP | Task creation date |

### Entity Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ TASKS : creates
    USERS {
        int user_id PK
        varchar full_name
        varchar email
        varchar password
        timestamp created_at
    }
    TASKS {
        int task_id PK
        int user_id FK
        varchar task_title
        text description
        varchar category
        date due_date
        enum priority
        enum status
        timestamp created_at
    }
```

---

## 5. User Flow

```mermaid
flowchart TD
    A[Open Website] --> B[Login / Register]
    B --> C[Dashboard]
    C --> D{Navigation Menu}
    D --> E[My Tasks: add, edit, delete]
    D --> F[Calendar: view due dates]
    D --> G[Notifications: check reminders]
    D --> H[Profile: manage account]
    E --> I[Update Task Progress]
    F --> I
    G --> I
    H --> I
    I --> J[Log Out]
```

---

## 6. Styling Guidelines

| Element | Guideline |
|---|---|
| Color palette | Soft blue, white, and light gray, with green, yellow, and red for status and priority |
| Typography | Inter, with Arial as fallback |
| Layout | Dashboard with cards, tables, and clearly separated sections |
| Navigation | Sidebar: Dashboard, My Tasks, Calendar, Notifications, Profile |
| Buttons | Consistent, slightly rounded corners |
| Icons | Simple inline icons for navigation |
| Responsiveness | Adjusts to desktop, tablet, and mobile |

**Colors:** Blue `#2563EB`, White `#FFFFFF`, Light Gray `#F3F4F6`, Green `#16A34A`, Yellow `#EAB308`

**Priority colors:** High = Red, Medium = Yellow, Low = Green

**Status colors:** Pending = Gray, In Progress = Blue, Completed = Green

---

## 7. Setup Guide (Laragon)

### Requirements
- [Laragon](https://laragon.org) (includes Apache, PHP, and MySQL)
- A web browser
- Git (optional)

### Installation
1. Clone or download this repository into `C:\laragon\www\`:
   ```
   git clone https://github.com/beaD8/student-task-tracker.git
   ```
2. Open Laragon and click **Start All**.
3. Click **Database** to open HeidiSQL and connect (user `root`, no password).
4. Go to **File → Run SQL file...** and choose `database/student_tracker.sql`.
5. Open `http://localhost/student-task-tracker/` in your browser.
6. Click **Create an account**, then log in.

### Configuration
Settings are in `includes/db_connect.php`:
- `BASE_URL`: the project's URL path. It must match the folder name. Use `'/'` if you open the site as `http://student-task-tracker.test`.
- Database login: the default is host `localhost`, user `root`, empty password, database `student_tracker`.

### Using XAMPP instead
Place the folder in `C:\xampp\htdocs\`, start Apache and MySQL, and import the SQL file through phpMyAdmin.

---

## 8. Security Notes
- Passwords are hashed with `password_hash()`.
- All database queries use prepared statements.
- Forms are protected with CSRF tokens.
- Every task query checks the logged-in user's ID, so students can only access their own tasks.
- Output is escaped to prevent XSS.

---

## Author
Beatryz Dagamac