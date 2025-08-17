# RESULT PORTAL

![Result Portal Banner](images/RESULTS%20GVPT.jpg)

A modern, responsive web application for managing student results, classes, subjects, and notices. Built with PHP, HTML, CSS, and JavaScript, this portal streamlines result management for educational institutions.

---

## 🚀 Features

- **Admin Dashboard**: Manage students, classes, subjects, results, and notices.
- **Student Result Search**: Students can easily find and view their results.
- **Class & Subject Management**: Create, edit, and manage classes and subjects.
- **Notice Board**: Publish and manage important notices for students.
- **Secure Authentication**: Admin login and password management.
- **Responsive Design**: Works seamlessly on desktop and mobile devices.

---

## 📁 Project Structure

```
├── add-notice.php
├── add-result.php
├── add-students.php
├── add-subjectcombination.php
├── admin-login.php
├── ...
├── css/
├── fonts/
├── images/
├── includes/
├── js/
├── sass/
└── srms.sql
```

---

## 🛠️ Technologies Used

- **PHP** (Backend)
- **MySQL** (Database)
- **HTML5 & CSS3** (Frontend)
- **JavaScript** (Charts, UI Interactions)
- **Bootstrap** (UI Framework)
- **Font Awesome** (Icons)

---

## ⚡ Quick Start

1. **Clone the repository**
   ```powershell
   git clone <your-repo-url>
   ```
2. **Import the database**
   - Use `srms.sql` to set up the database in MySQL.
3. **Configure XAMPP**
   - Place the project folder in `htdocs`.
   - Start Apache and MySQL from XAMPP Control Panel.
4. **Update Database Credentials**
   - Edit `includes/config.php` with your MySQL username and password.
5. **Access the Portal**
   - Open `http://localhost/result_portal` in your browser.

---

## 📸 Screenshots

| Dashboard | Result Search |
|-----------|--------------|
| ![](images/result_temp.jpg) | ![](images/RESULTS%20GVPT.jpg) |

---

## 📚 Documentation

- **Database Schema**: See `srms.sql` for table structure.
- **Code Structure**: PHP files for backend logic, `includes/` for reusable components, `css/` and `js/` for assets.

---

## 💡 Customization

- Update styles in `css/main.css` or `sass/main.scss`.
- Add new features by creating additional PHP modules.
- Modify UI components using Bootstrap and Font Awesome.

---

## 🤝 Contributing

Pull requests are welcome! For major changes, please open an issue first to discuss what you would like to change.

---

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

---

## 🙏 Acknowledgements

- Bootstrap
- Font Awesome
- jQuery
- XAMPP

---

> **Made with ❤️ for educational institutions.**
