# Servora — Local Service Marketplace

<p align="center">
  <strong>Your Everyday Tasks, Handled by Experts.</strong>
</p>

<p align="center">
  Servora connects customers with local service professionals. Customers can discover services, book appointments, and manage bookings, while providers manage their businesses and service requests.
</p>

<p align="center">
  <a href="https://servora-production-4c609487.up.railway.app/"><strong>Visit the Live Website</strong></a>
  ·
  <a href="https://github.com/RANANUJ/Servora">GitHub Repository</a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/Railway-Hosting-0B0D0E?style=for-the-badge&logo=railway&logoColor=white" alt="Railway">
  <img src="https://img.shields.io/badge/TiDB_Cloud-Database-00A4CC?style=for-the-badge" alt="TiDB Cloud">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
  <img src="https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black" alt="JavaScript">
</p>

---

## Live Deployment

Servora is deployed and publicly accessible.

| Component | Service |
|---|---|
| Live website | https://servora-production-4c609487.up.railway.app/ |
| Application hosting | Railway |
| Production database | TiDB Cloud |
| Source code | GitHub |

**Deployment architecture:**

- Railway hosts and runs the PHP application.
- TiDB Cloud hosts the production database.
- The PHP application connects to TiDB Cloud using its configured database connection.
- GitHub stores the application source code.

Do not commit database passwords, API keys, private connection strings, or other secrets to this repository. Store production credentials securely in Railway environment variables.

## About Servora

Servora is a local service marketplace designed to make finding and booking professional services easier.

Customers can explore service categories, view service details, book services, track booking progress, and submit reviews after completed work.

Service providers can apply to join the marketplace, create business profiles after approval, publish services, manage booking requests, and build their reputation through customer feedback.

The administration panel supports marketplace operations such as provider application review, category and service management, bookings, reviews, and contact enquiries.

## Key Features

### Customer Panel

- Customer registration and secure login.
- Browse service categories and available services.
- View service details, pricing, and provider information.
- Book services with appointment and address details.
- View and manage bookings.
- Track booking status.
- Submit ratings and written reviews for completed bookings.
- Manage profile information and service address.
- Receive account and booking notifications.

### Service Provider Panel

- Apply to become a service provider.
- Submit business details for administrator review.
- Manage a provider profile after approval.
- Create, edit, and manage service listings.
- Add service descriptions, pricing, and images.
- Receive and review customer booking requests.
- Accept or reject booking requests.
- Update booking progress and completion status.
- View customer reviews and ratings.

### Admin Panel

- Review provider applications and record approval or rejection decisions.
- Manage service categories and subcategories.
- Manage service listings.
- Monitor customer bookings.
- Review marketplace feedback.
- Manage contact messages.
- Monitor marketplace activity and notifications.

## Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.x | Backend application logic |
| TiDB Cloud | Hosted production database |
| MySQL-compatible SQL | Relational database operations |
| PDO | Database connectivity and prepared statements |
| HTML5 and CSS3 | Page structure and styling |
| Bootstrap 5 | Responsive interface components |
| JavaScript and jQuery | Frontend interactions |
| AJAX | Asynchronous browser requests |
| Railway | Production application hosting |
| Apache / XAMPP | Local development environment |
| Git and GitHub | Source control and repository hosting |

## Application Architecture

Servora uses a PHP Model-View-Controller (MVC) structure.

```text
Browser Request
      |
      v
public/index.php
      |
      v
Application Bootstrap
      |
      v
Router and Routes
      |
      v
Controller
      |
      v
Model
      |
      v
PDO Database Connection
      |
      v
TiDB Cloud (Production)
      |
      v
Controller
      |
      v
View
      |
      v
Browser Response
```

### MVC Responsibilities

- **Controllers:** Handle requests, validate input, apply application rules, and coordinate models and views.
- **Models:** Handle database operations and application data.
- **Views:** Render pages and user interfaces.
- **Core:** Provides shared functionality such as routing, bootstrapping, sessions, and CSRF protection.
- **Routes:** Map application URLs to controller actions.

## Main Project Structure

```text
servora/
├── app/
│   ├── config/
│   ├── controllers/
│   ├── core/
│   ├── middleware/
│   ├── models/
│   └── views/
├── public/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   ├── uploads/
│   ├── .htaccess
│   └── index.php
├── routes/
│   └── web.php
└── README.md
```

This is the main application layout. Additional files and folders may exist in the repository.

## Database Overview

The production database is hosted on TiDB Cloud. TiDB is compatible with the MySQL protocol and supports the relational database operations used by Servora.

Main application tables include:

| Table | Responsibility |
|---|---|
| `users` | Customer, provider, and administrator accounts |
| `provider_profiles` | Provider business profiles and application information |
| `categories` | Main service categories and subcategories |
| `services` | Provider service listings |
| `bookings` | Customer service bookings |
| `reviews` | Customer ratings and feedback |
| `notifications` | User notifications |
| `contact_messages` | Website contact enquiries |

The database may contain additional supporting tables, including location data.

## Run Servora Locally

The production website is hosted on Railway and uses TiDB Cloud. For local development, use a PHP environment such as XAMPP.

### Prerequisites

- PHP 8.x
- MySQL or a compatible local database
- Apache or XAMPP
- Git
- Visual Studio Code (recommended)

### 1. Clone the repository

```bash
git clone https://github.com/RANANUJ/Servora.git
cd Servora
```

### 2. Place the project in XAMPP

On Windows, the project can be placed at:

```text
C:\xampp\htdocs\servora
```

### 3. Start local services

Open the XAMPP Control Panel and start Apache and MySQL.

### 4. Create a local database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a local database named:

```text
servora_db
```

Import the project's database schema or a database backup if one is available. Do not use production credentials in your local configuration.

### 5. Configure the local database connection

Review the database configuration used by the application and set it to your local database.

Typical XAMPP settings:

| Setting | Local value |
|---|---|
| Host | `localhost` |
| Database | `servora_db` |
| Username | `root` |
| Password | Blank by default in a standard XAMPP installation |

Use the actual configuration structure expected by the current project.

### 6. Configure the local application URL

For the standard XAMPP project location:

```text
http://localhost/servora/public
```

Set the application's local URL configuration accordingly.

### 7. Open the website

Visit:

http://localhost/servora/public

## Production Deployment

Servora uses two separate hosted services:

**1. Railway — Application Hosting**

Railway runs the PHP application using the connected GitHub repository.

**2. TiDB Cloud — Production Database**

TiDB Cloud stores the production application data and provides MySQL-compatible database connectivity.

The application connects to TiDB Cloud through its configured database connection.

When code changes are pushed to the connected deployment branch, Railway can build and deploy the updated application according to the service's deployment settings.

Production credentials must be stored securely in Railway environment variables or other secure deployment configuration.

## Security Practices

The application is developed with attention to secure backend operations.

Important practices include:

- PDO prepared statements for database queries.
- Password hashing for account passwords.
- Session-based authentication.
- CSRF protection for protected form submissions.
- Server-side input validation.
- Role-based access restrictions.
- Provider ownership checks for booking operations.
- File upload validation.
- Output escaping to reduce cross-site scripting risks.
- Keeping production credentials out of source control.

Security should continue to be reviewed and tested as the application evolves.

## User Interface and Design

Servora uses a consistent visual identity across its public pages and customer, provider, and admin panels.

The design palette includes:

| Colour | Hex Code |
|---|---|
| Safety Red | `#D21216` |
| Deep Navy | `#0E1A30` |
| Soft Coral | `#EF988F` |
| Clean White | `#FFFFFF` |
| Warm Background | `#F4F2EE` |

The interface uses DM Sans typography, responsive layouts, consistent navigation, and reusable components.

## Possible Future Enhancements

Potential areas for future development include:

- Online payment gateway integration.
- Provider earnings and transaction reports.
- Improved location-based service discovery.
- More real-time customer and provider updates.
- Booking reminders and scheduled notifications.
- Advanced provider analytics.
- Further performance and database query optimization.
- Expanded customer support workflows.

These are possible future improvements, not a claim that every item is currently implemented.

## Contributing

Suggestions and contributions are welcome.

1. Fork the repository.
2. Create a feature branch.
3. Make and test your changes.
4. Submit a pull request with a clear description.

## Project Links

- **Live website:** https://servora-production-4c609487.up.railway.app/
- **GitHub repository:** https://github.com/RANANUJ/Servora

<p align="center">
  <strong>Servora — Your Everyday Tasks, Handled by Experts.</strong>
  <br>
  Connecting customers with local service professionals.
</p>