# 📚 BookZone - Library Management System

A web-based library management system built with PHP and MySQL that allows users to add, search, display, and remove books from a virtual library.

## ✨ Features

- **Add Books**: Add new books with ISBN, title, author, publisher, publication year, description, and cover image
- **Search Books**: Search for books by title or author
- **Display Books**: View all books in the library with their details
- **Remove Books**: Delete books from the library using ISBN
- **Upload Cover Images**: Support for book cover image uploads

## 🛠️ Technologies Used

- **Frontend**: HTML5, CSS3, JavaScript
- **Backend**: PHP
- **Database**: MySQL (MariaDB)
- **Server**: Apache (XAMPP/LAMPP)

## 📋 Prerequisites

- XAMPP/LAMPP or similar PHP development environment
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web browser

## 🚀 Installation & Setup

1. **Clone the repository**
```bash
   git clone https://github.com/Dipita237/bookzone.git
```

2. **Move to htdocs folder**
```bash
   cp -r bookzone /opt/lampp/htdocs/
```

3. **Create the database**
   - Open phpMyAdmin (http://localhost/phpmyadmin)
   - Create a new database named `ict108`
   - Import the `ouvrage.sql` file

4. **Configure database connection**
   - Database credentials are in PHP files (enregistrement.php, afficher.php, etc.)
   - Default settings:
     - Host: localhost
     - Username: root
     - Password: (empty)
     - Database: ict108

5. **Start Apache and MySQL**
```bash
   sudo /opt/lampp/lampp start
```

6. **Access the application**
   - Open your browser and go to: `http://localhost/bookzone`

## 📁 Project Structure
```
bookzone/
├── index.html          # Homepage
├── ajouter.php         # Add book page
├── afficher.php        # Display all books
├── recherche.php       # Search books
├── retirer.php         # Remove book page
├── enregistrement.php  # Process book addition
├── suppression.php     # Process book deletion
├── form.js             # Form validation
├── style.css           # Main stylesheet
├── style1.css - style4.css  # Additional styles
├── ouvrage.sql         # Database schema
└── uploads/            # Book cover images
```

## 🎯 Usage

1. **Adding a Book**: Click "Ajouter un ouvrage" and fill in the book details
2. **Viewing Books**: Click "Afficher les ouvrages" to see all books
3. **Searching**: Use the search form to find books by title or author
4. **Removing**: Enter the ISBN of the book you want to remove

## 🔒 Security Notes

- This is a learning project and should NOT be used in production without security improvements
- Add input validation and sanitization
- Use prepared statements (partially implemented)
- Implement user authentication
- Add CSRF protection

## 🚧 Future Improvements

- [ ] User authentication system
- [ ] Book borrowing/return feature
- [ ] Better search filters
- [ ] Responsive design improvements
- [ ] PDF export functionality
- [ ] Email notifications

## 📝 License

This project is open source and available for educational purposes.

## 👨‍💻 Author

Dipita237 - Software Engineering Student

## 🤝 Contributing

Feel free to fork this project and submit pull requests!
