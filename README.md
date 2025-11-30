# 🎬 Online Movie Ticket Booking System  
**ITEC 4450 Final Project — PHP + MySQL**

This project is a simplified online movie ticket booking system with two types of users:

- **Normal Users (Customers)**
  - Register / Login  
  - View available movies & showtimes  
  - Book tickets (with seat-capacity checking)  
  - View their bookings  
  - Cancel their bookings  

- **Admin Users (Employees)**
  - Manage movies (view, add, remove)  
  - Manage showtimes (view, add, remove)  
  - Manage theaters (view, add)  
  - View all tickets/bookings across the system  

Built using **PHP**, **MySQL**, and **W3.CSS**.

---

## 📁 Project Structure

project/
│
├── index.php
├── styles.css
│
├── auth/
│ ├── register.php
│ ├── login.php
│ ├── logout.php
│ └── reset-password.php
│
├── user/
│ ├── bookTicket.php
│ ├── viewTicket.php
│ └── cancelTicket.php
│
├── admin/
│ ├── viewMovie.php
│ ├── addMovie.php
│ ├── removeMovie.php
│ ├── viewShowtimes.php
│ ├── addShowtime.php
│ ├── removeShowtime.php
│ ├── viewTheater.php
│ └── addTheater.php
│
├── mainMenu.php
├── config.php
└── (images)


---

## 🗄 Database Model

### **1. users**

| Column        | Type                         | Notes                      |
|---------------|------------------------------|----------------------------|
| user_id (PK)  | INT                          | Auto increment             |
| username      | VARCHAR(...)                 | Unique                     |
| password      | VARCHAR(...)                 | Hashed (bcrypt)            |
| name          | VARCHAR(...)                 | Display name               |
| role          | ENUM('customer','admin')     | User role                  |

---

### **2. movies**

| Column      | Type                          |
|-------------|-------------------------------|
| movie_id PK | INT                            |
| title       | VARCHAR(...)                   |
| genre       | VARCHAR(...)                   |
| rating      | VARCHAR(...)                   |
| status      | ENUM('now_showing','coming_soon') |

---

### **3. theaters**

| Column        | Type          |
|---------------|---------------|
| theater_id PK | INT           |
| name          | VARCHAR(...)  |
| total_seats   | INT           |

---

### **4. showtimes**

| Column        | Type            |
|---------------|------------------|
| showtime_id PK| INT             |
| movie_id FK   | INT             |
| theater_id FK | INT             |
| start_time    | DATETIME        |
| ticket_price  | DECIMAL(8,2)    |

---

### **5. bookings**

| Column         | Type            |
|----------------|------------------|
| booking_id PK  | INT              |
| user_id FK     | INT              |
| showtime_id FK | INT              |
| tickets        | INT              |
| total_price    | DECIMAL(8,2)     |
| booked_at      | DATETIME         |

---

## 🎥 User Flow (Customer)

### **1. Registration & Login**
Users create an account with:
- Username  
- Password (hashed)  
- Display name  
- Role selection (customer or employee)  
  - Employees must enter the verification code: **`ggcITEC4450`**

---

### **2. View Movies & Showtimes**
On `index.php`, users can view:
- Movies currently showing  
- All available showtimes  
- Theater info  
- Ticket price  

---

### **3. Ticket Booking**
Users choose:
- Showtime  
- Number of tickets  

The system performs **seat validation**:
1. Retrieve theater's total seats  
2. Count how many seats are already booked  
3. Ensure:  

If not, booking is rejected.

---

### **4. View & Cancel Bookings**
Users can:
- View all bookings in `viewTicket.php`
- Cancel a booking in `cancelTicket.php`  
(deletes booking record)

---

## 🛠 Admin Flow (Employee)

Admins get access to management pages.

### **Movie Management**
- `viewMovie.php` – View all movies  
- `addMovie.php` – Add new movie  
- `removeMovie.php` – Delete movie (only if no showtimes)

---

### **Showtime Management**
- `viewShowtimes.php` – List all showtimes  
- `addShowtime.php` – Add new showtime  
- `removeShowtime.php` – Delete showtime (only if no bookings)

---

### **Theater Management**
- `viewTheater.php` – View theaters  
- `addTheater.php` – Add a new theater  

---

