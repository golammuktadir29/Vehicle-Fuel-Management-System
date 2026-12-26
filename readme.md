# Vehicle Fuel Management System 📋

A comprehensive system for tracking vehicle fuel consumption, managing expenses, and monitoring maintenance schedules. This system provides valuable insights for vehicle owners to optimize fuel efficiency and reduce operational costs.

## 🌟 Key Features

- **Fuel Log Management**: Easily record fuel transactions with details like date, vehicle, fuel type, quantity, and cost.
- **Vehicle Management**: Maintain a detailed registry of all vehicles with specifications and current odometer readings.
- **Cost Tracking**: Monitor fuel expenses and filter them by date range.
- **Vehicle-Specific Analytics**: View fuel consumption trends and efficiency statistics for each vehicle.
- **Simple & Intuitive UI**: Clean, modern interface for effortless navigation and data entry.
- **Mobile Responsive**: Works seamlessly on desktop, tablet, and mobile devices.

## 🚀 Getting Started

### Prerequisites

- A web server environment (e.g., XAMPP, WAMP, or a LAMP stack).
- PHP (>= 5.6).
- MySQL database.

### Installation

1.  **Clone the repository** or download the project files.

2.  **Set up the Database**:
    - Open your MySQL client (e.g., phpMyAdmin).
    - Create a new database named `un1`.

3.  **Configure the Application**:
    - Navigate to the project root directory.
    - Update the database credentials if necessary:

    ```php
    $host = "localhost";      // Or your DB host
    $user = "root";           // Your database username
    $pass = "";               // Your database password
    $dbname = "un1"; // The database name you created
    ```

4.  **Run the Application**:
    - Place the project folder in your web server's root directory (e.g., `htdocs` for XAMPP).
    - Open your browser and navigate to the application URL:
    ```
    http://localhost/your-project-folder/index.php
    ```

## ⚙️ Configuration

The primary configuration file is `models/db.php`.

| Parameter   | Description                                                         |
| ----------- | ------------------------------------------------------------------- |
| `$host`     | Database server hostname or IP address.                             |
| `$user`     | Database username.                                                  |
| `$pass`     | Database password.                                                  |
| `$dbname`   | Name of the database to use.                                        |
| `$site_url` | Base URL of the application. Useful for relative path calculations. |

## 📂 Project Structure

```

Vehicle-Fuel-Management-System/
│
├── controllers/
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── CustomerController.php
│   ├── logout.php
│   └── StationManagerController.php
│
├── models/
│   ├── AccountModel.php
│   ├── ComplaintModel.php
│   ├── db.php
│   ├── EmergencyTicketModel.php
│   ├── FuelPurchaseModel.php
│   ├── FuelStockModel.php
│   ├── ManagerModel.php
│   └── TicketModel.php
│
├── public/
│   ├── css/
│   └── js/
│
├── views/
│   ├── admin.php
│   ├── customer.php
│   ├── login.php
│   ├── signup.php
│   └── station-manager.php
│
└── index.php


## 📝 License

This project is developed for educational purposes as part of a Web Technology course of American International University-Bangladesh(www.aiub.edu). All rights reserved.
```
