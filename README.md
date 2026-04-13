# isoftro - Sales Funnel System

iSoftro is a comprehensive sales funnel and affiliate management system built with PHP, MySQL, and Tailwind CSS. It is designed to help businesses manage leads, track sales, and reward affiliates through a multi-level marketing (MLM) structure.

## Features

- **User Authentication**: Secure login and registration system.
- **Dashboard**: Real-time overview of sales, commissions, and network growth.
- **Sales Funnel Management**: Track leads through various stages of the sales process.
- **Commission System**: Automated commission calculations based on network hierarchy.
- **Referral System**: Track direct and indirect referrals.
- **Profile Management**: Users can update their personal information and profile picture.
- **Responsive Design**: Built with Tailwind CSS for a seamless experience across devices.

## Prerequisites

- **PHP** (7.4 or higher)
- **MySQL** (or MariaDB)
- **Web Server** (Apache or Nginx)
- **Composer** (for dependency management)

## Installation

1.  **Clone the repository** (or download the source code).

2.  **Install Dependencies**:
    Navigate to the project directory and run:
    ```bash
    composer install
    ```

3.  **Database Setup**:
    - Create a MySQL database.
    - Import the SQL schema provided in the `sql/` directory (if available).
    - Update the database connection details in `config/database.php` (or relevant config file) to match your environment.

4.  **Configure Environment**:
    - Copy `.env.example` to `.env` (if available).
    - Configure your database credentials and other settings in the `.env` file.

5.  **Run the Application**:
    - Ensure your web server is configured to serve the project files.
    - Access the application through your browser (e.g., `http://localhost/sls`).

## Usage

- **Login**: Use the credentials created during registration or provided by the admin.
- **Dashboard**: Provides an overview of your sales funnel and network.
- **Referrals**: Track your direct and indirect referrals.
- **Profile**: Update your account settings.

## Technology Stack

- **Frontend**: HTML, CSS, JavaScript
- **Styling**: Tailwind CSS
- **Backend**: PHP
- **Database**: MySQL
- **Server**: Apache (configured in the project)

## License

[MIT License](LICENSE)
