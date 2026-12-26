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
    -   Open your MySQL client (e.g., phpMyAdmin).
    -   Create a new database named `fuel_management`.
    -   Import the `fuel_management.sql` file located in the project root.
    ```bash
    CREATE DATABASE IF NOT EXISTS fuel_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
    USE fuel_management;
    SOURCE /path/to/your/fuel_management.sql;
    ```

3.  **Configure the Application**:
    -   Navigate to the project root directory.
    -   Open the `includes/config.php` file.
    -   Update the database credentials if necessary:
    ```php
    $host = "localhost";      // Or your DB host
    $user = "root";           // Your database username
    $pass = "";               // Your database password
    $dbname = "fuel_management"; // The database name you created
    ```

4.  **Run the Application**:
    -   Place the project folder in your web server's root directory (e.g., `htdocs` for XAMPP).
    -   Open your browser and navigate to the application URL:
    ```
    http://localhost/your-project-folder/index.php
    ```

## ⚙️ Configuration

The primary configuration file is `includes/config.php`.

| Parameter | Description |
|-----------|-------------|
| `$host` | Database server hostname or IP address. |
| `$user` | Database username. |
| `$pass` | Database password. |
| `$dbname` | Name of the database to use. |
| `$site_url` | Base URL of the application. Useful for relative path calculations. |

## 🛠️ Usage

### Adding a Vehicle
1.  Navigate to **Vehicles** tab.
2.  Click **Add Vehicle**.
3.  Fill in the details (Make, Model, Year, License Plate, etc.).
4.  Click **Save Vehicle**.

### Logging Fuel
1.  Navigate to the **Dashboard**.
2.  Click **Add Fuel Entry**.
3.  Select the vehicle, date, fuel type, quantity, and price.
4.  Click **Save Fuel Entry**.

### Viewing Reports
1.  Go to the **Reports** tab.
2.  Select a date range.
3.  View the generated summary and charts showing your fuel consumption and costs.

## 📂 Project Structure

```
fuel-management/
├── admin/                     # Admin-specific pages
├── includes/                  # Core PHP components
│   ├── config.php             # Database configuration
│   ├── db_connection.php      # Database connection handler
│   └── functions.php          # Helper functions
├── css/                       # CSS stylesheets
│   ├── style.css              # Main styles
│   └── responsive.css         # Responsive design
├── js/                        # JavaScript files
├── assets/                    # Static assets (images, etc.)
├── index.php                  # Dashboard (Home)
├── vehicles.php               # Vehicles management
├── fuel_entry.php             # Fuel logging
├── reports.php                # Analytics and reports
└── fuel_management.sql        # Database schema
```

## 📝 License

This project is developed for educational purposes as part of a Web Technology course. All rights reserved.
