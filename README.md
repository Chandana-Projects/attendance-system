# 📚 Smart Attendance Management System

A web-based **Smart Attendance Management System** developed using **PHP, MySQL, HTML, CSS, JavaScript, and Bootstrap**. This project automates the process of recording and managing student attendance by providing dedicated dashboards for administrators and teachers. It offers real-time attendance calculation, attendance analytics, PDF report generation, and a responsive user interface.

---

# 📖 Project Description

The Smart Attendance Management System is designed to simplify attendance management in educational institutions. It replaces manual attendance registers with an automated web application that allows teachers to record subject-wise attendance and enables administrators to monitor attendance across all subjects.

The system automatically updates attendance records, calculates attendance percentages, identifies students with low or high attendance, and generates professional downloadable reports in PDF format.

---

# ✨ Features

## 👨‍💼 Admin Module

- Secure Admin Login
- Dashboard with Statistics
- Student Management
- Teacher Management
- Subject Management
- Student Report Generation
- View All Student Reports
- Low Attendance Monitoring
- High Attendance Monitoring
- Search Students
- Download Student Reports as PDF

---

## 👨‍🏫 Teacher Module

- Secure Teacher Login
- Subject-wise Dashboard
- Take Daily Attendance
- Subject-wise Student Reports
- Low Attendance List
- High Attendance List
- Search Students
- Download Reports as PDF
- Duplicate Attendance Prevention
- Attendance Validation Before Saving

---

## 📊 Attendance Features

- Real-Time Attendance Updates
- Automatic Attendance Percentage Calculation
- Automatic Total Classes Update
- Automatic Present Classes Update
- Subject-wise Attendance Summary
- Daily Attendance Records
- Attendance Analytics
- Professional Report Generation

---

# 🚀 Unique Features

- Role-Based Authentication
- Separate Admin & Teacher Dashboards
- Subject-wise Attendance Management
- Automatic Attendance Percentage Calculation
- Low Attendance Detection
- High Attendance Detection
- Attendance Validation Before Saving
- Duplicate Attendance Prevention
- Search and Filter Functionality
- Professional PDF Report Generation
- Responsive Bootstrap Interface
- Real-Time Attendance Analytics

---

# 🛠 Technologies Used

### Frontend

- HTML5
- CSS3
- Bootstrap 5
- JavaScript

### Backend

- PHP

### Database

- MySQL

### Development Tools

- Visual Studio Code
- XAMPP
- phpMyAdmin
- Git
- GitHub

---

# 📂 Project Structure

```
attendance-system/
│
├── admin/
│   ├── dashboard.php
│   ├── students.php
│   ├── teachers.php
│   ├── subjects.php
│   ├── student_report.php
│   ├── low.php
│   ├── high.php
│   └── ...
│
├── teacher/
│   ├── dashboard.php
│   ├── take_attendance.php
│   ├── report.php
│   ├── low_attendance.php
│   ├── high_attendance.php
│   └── ...
│
├── backend/
│   ├── config.php
│   ├── login.php
│   ├── logout.php
│   └── ...
│
├── frontend/
│   ├── css/
│   ├── js/
│   ├── images/
│   └── index.html
│
├── database/
│
└── README.md
```

---

# 🗄 Database Tables

- students
- teachers
- subjects
- attendance
- attendance_records
- student_attendance_summary

---

# 🔄 Project Workflow

## Teacher Workflow

1. Login to Teacher Dashboard
2. View Assigned Subject
3. Take Student Attendance
4. Save Attendance
5. Attendance Updates Automatically
6. View Student Reports
7. Download Report as PDF

---

## Admin Workflow

1. Login to Admin Dashboard
2. Manage Students
3. Manage Teachers
4. Manage Subjects
5. Monitor Attendance Statistics
6. View Low Attendance Students
7. View High Attendance Students
8. Generate Student Reports
9. Download Reports as PDF

---

# 📈 Attendance Calculation

The system automatically updates:

- Total Classes
- Present Classes
- Attendance Percentage

### Formula

```
Attendance Percentage = (Present Classes / Total Classes) × 100
```

The system performs all calculations automatically whenever attendance is recorded.

---

# 🔐 Security Features

- Session-Based Authentication
- Role-Based Access Control
- Duplicate Attendance Prevention
- Attendance Validation
- Protected Admin and Teacher Modules

---

# 📸 Screenshots

<img width="1085" height="531" alt="image" src="https://github.com/user-attachments/assets/c0e53766-cfd9-4597-be3f-1250fa95f7ba" />
<img width="1115" height="507" alt="image" src="https://github.com/user-attachments/assets/4b859ffb-8ac1-4b4d-9c66-e45152a29a10" />
<img width="1112" height="507" alt="image" src="https://github.com/user-attachments/assets/dc8f490d-2a5f-4b50-b0d3-6f8dae931a86" />
<img width="1036" height="562" alt="image" src="https://github.com/user-attachments/assets/77ebaf09-c5a2-4665-8c69-9bf68f675bab" />
<img width="1140" height="602" alt="image" src="https://github.com/user-attachments/assets/652fe851-3d86-48f6-9a60-5b30ffdf771b" />
<img width="1117" height="552" alt="image" src="https://github.com/user-attachments/assets/042e4bba-5bb6-43a8-882c-6c1a99c452b5" />
<img width="787" height="391" alt="image" src="https://github.com/user-attachments/assets/56297f76-358e-456d-a568-cf2bae411f98" />
<img width="906" height="450" alt="image" src="https://github.com/user-attachments/assets/81606343-8f0e-428c-80ad-5acf26123877" />
<img width="917" height="471" alt="image" src="https://github.com/user-attachments/assets/462721f3-4803-4cb7-823b-e4bffadf7ff5" />
<img width="1081" height="617" alt="image" src="https://github.com/user-attachments/assets/ea0acd1c-74a6-4088-8284-68bcb203ec6f" />











---

# ⚙ Installation

## Clone Repository

```bash
git clone https://github.com/Chandana-Projects/attendance-system.git
```

---

## Move Project

Copy the folder into:

```
C:\xampp\htdocs\
```

---

## Start XAMPP

Start:

- Apache
- MySQL

---

## Import Database

1. Open phpMyAdmin
2. Create a new database
3. Import the SQL file

---

## Run Project

Open your browser and visit:

```
http://localhost/attendance-system
```

---

# 🔮 Future Enhancements

- Face Recognition Attendance
- QR Code Attendance
- Parent Login
- Email Notifications
- SMS Alerts
- Mobile Application
- Cloud Deployment
- AI-Based Attendance Prediction
- Data Visualization Dashboard

---

# 👩‍💻 Developer

## Chandana S

### Role

**Full Stack Developer**

### Responsibilities

- Designed and developed the complete web application.
- Developed responsive frontend using HTML, CSS, Bootstrap, and JavaScript.
- Built backend functionalities using PHP and MySQL.
- Designed and managed the database.
- Implemented role-based authentication.
- Developed attendance management modules.
- Built automatic attendance calculation logic.
- Generated downloadable PDF reports.
- Implemented attendance analytics and validation.
- Integrated search and filtering functionality.

---

# 💻 Skills Demonstrated

- PHP Development
- MySQL Database Design
- Frontend Development
- Backend Development
- CRUD Operations
- Session Management
- Authentication
- Responsive Web Design
- Database Management
- PDF Generation
- Version Control using Git & GitHub

---

# 📧 Contact

**Developer:** Chandana S

**Email:** chandanachandanas480@gmail.com

**GitHub:** https://github.com/Chandana-Projects

---

# ⭐ Support

If you found this project useful, please consider giving it a ⭐ on GitHub.

---

# 📄 License

This project was developed for educational and academic purposes.
