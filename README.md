# 🎬 Movie Mania - Premium Cinema Booking System

**Movie Mania** is a modern, feature-rich cinema booking web application built with PHP and MySQL. It offers a seamless experience for users to browse movies, book tickets, and manage their reservations, while providing administrators with powerful tools to manage the cinema ecosystem.

![Movie Mania Dashboard](Images/logo.png)

## ✨ Key Features

### 🚀 For Users
*   **Real-time Weather Integration**: dynamic dashboard showing current weather at the cinema location (via OpenWeatherMap API).
*   **Smart Movie Search**: Integration with **TMDB API** for up-to-date movie details, posters, and trailers.
*   **Interactive Seat Selection**: Visual seat map to choose your perfect spot.
*   **Digital E-Tickets**: Generate downloadable tickets with unique **QR Codes** for easy scanning at entry.
*   **Instant Confirmations**: Automated Email notifications upon successful booking (via EmailJS).
*   **User Dashboard**: Track booking history and view past e-tickets.

### 🛠 For Administrators
*   **Movie Management**: Auto-fill movie details using TMDB search—no manual data entry needed!
*   **Theatre & Showtime Management**: Easily schedule movies and manage hall availability.
*   **User Management**: Oversee registered users and bookings.

## 🛠️ Tech Stack

*   **Frontend**: HTML5, CSS3 (Glassmorphism UI), JavaScript, jQuery
*   **Backend**: PHP (Vanilla)
*   **Database**: MySQL
*   **APIs & Libraries**:
    *   [The Movie Database (TMDB) API](https://www.themoviedb.org/) - Movie metadata
    *   [OpenWeatherMap API](https://openweathermap.org/) - Live weather updates
    *   [EmailJS](https://www.emailjs.com/) - Transactional emails
    *   [QRCode.js](https://davidshimjs.github.io/qrcodejs/) - Client-side QR code generation

## 📦 Installation & Setup

1.  **Clone the repository**
    ```bash
    git clone https://github.com/ericshiwo/movie-mania.git
    ```

2.  **Set up the Database**
    *   Import `umskalmoviemaniadb.sql` into your MySQL database (e.g., via phpMyAdmin).
    *   Configure database credentials in `includes/db.php`.

3.  **Configure APIs**
    *   **TMDB**: Add your API key in `includes/tmdb.php`.
    *   **OpenWeather**: Add your API key in `includes/weather.php`.
    *   **EmailJS**: Configure your template IDs in `js/emailjs-config.js`.

4.  **Run the Application**
    *   Host the project folder in your local server (e.g., XAMPP `htdocs`).
    *   Visit `http://localhost/Movie-Mania` in your browser.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is licensed under the MIT License.
