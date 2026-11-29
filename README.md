# 🚀 WooCRM Connect
### CRM System Integration with WooCommerce

WooCRM Connect is a web-based Customer Relationship Management (CRM) application integrated with a WooCommerce online store. It helps manage customer information, orders and communication activities through a centralized dashboard.

The project also integrates **Google Gemini AI** to analyse customer messages, identify customer sentiment and intent, assign priority levels and generate suggested replies.

---

## ✨ Key Features

### 1. Dashboard
- Overview of total customers and orders.
- Revenue and communication statistics.
- Recent customer and order activities.
- Quick navigation to CRM modules.

### 2. Customer Management
- Add new customers.
- Edit existing customer details.
- Delete customer records.
- Search customers by name or email.
- Identify manually added and WooCommerce-imported customers.

### 3. Order Management
- View WooCommerce-imported orders.
- Search orders and customer names.
- Filter orders by status.
- Update order status within the CRM.

### 4. WooCommerce Integration
- Connect CRM with a WooCommerce store using its REST API.
- Import customer information.
- Import order details.
- Match imported customers using email addresses.
- Manual synchronisation.

### 5. Communication Management
- Record customer interactions.
- Communication categories: Email, Phone, WhatsApp and Note.
- Maintain communication history.
- Filter records by customer and communication type.

### 6. 🤖 AI Customer Insight Assistant

Integrated with Google Gemini AI.

AI capabilities:
- Customer sentiment analysis.
- Customer intent detection.
- Priority classification (Low, Medium, High).
- Automatic customer message summarisation.
- AI-generated professional reply suggestions.
- Copy suggested replies.

### 7. WooCommerce Store Preview
- View the connected online store within the CRM.
- Access the shop through the Store Preview module.

---

## 🛠️ Technology Stack

| Category | Technologies |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP |
| Database | MySQL |
| Local Server | XAMPP |
| E-commerce Platform | WordPress, WooCommerce |
| API Integration | WooCommerce REST API |
| AI Integration | Google Gemini API |
| Development Environment | Visual Studio Code |

---

## 📂 Project Structure

```text
WooCRM-Connect/
│
├── api/
│   ├── sync.php
│   └── analyze.php
│
├── assets/
│   ├── css/
│   └── js/
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── config/
│   └── Private configuration files
│
├── index.php
├── customers.php
├── orders.php
├── communications.php
├── settings.php
├── store.php
├── database.sql
├── README.md
└── .gitignore
```

---

## ⚙️ Installation and Setup

### Prerequisites

Install the following:

- XAMPP
- PHP
- MySQL
- WordPress
- WooCommerce
- Visual Studio Code
- Git

Ensure the PHP cURL extension is enabled.

### Step 1: Clone the Repository

```bash
git clone https://github.com/Shreyahungund25/WooCRM-Connect-.git
```

### Step 2: Setup the Project

Place the project inside your XAMPP `htdocs` directory.

Example:

```text
C:\xampp_new\htdocs\WooCRM
```

### Step 3: Start XAMPP

Open XAMPP Control Panel and start:

- Apache
- MySQL

### Step 4: Database Configuration

1. Open phpMyAdmin.
2. Create the database `woocrm_db`.
3. Import the provided `database.sql` file.
4. Configure your database connection in `config/database.php`.

### Step 5: WooCommerce API Configuration

1. Open your WordPress admin dashboard.
2. Navigate to WooCommerce → Settings → Advanced → REST API.
3. Generate REST API credentials with the required permissions.
4. Configure the store URL, Consumer Key and Consumer Secret in `config/woocommerce.php`.

### Step 6: Gemini AI Configuration

1. Generate an API key through Google AI Studio.
2. Configure the Gemini API key and model in `config/gemini.php`.
3. Ensure the PHP cURL extension is enabled.

**Important:** The private configuration files are excluded from this public repository. Create and configure them locally before running the application. Never upload API keys or database passwords.

### Step 7: Run the Application

Open your browser:

```text
http://localhost/WooCRM/
```

---

## 🔄 WooCommerce Integration Workflow

1. Configure WooCommerce REST API credentials.
2. Establish the connection with the online store.
3. Trigger manual synchronisation.
4. Retrieve customer and order information.
5. Store imported information in the CRM MySQL database.
6. Display the synchronised information in the CRM dashboard and modules.

---

## 🤖 AI Customer Insight Workflow

1. Enter a customer message in the Communication module.
2. Click **Analyse with AI**.
3. The message is sent to the PHP AI endpoint.
4. Google Gemini analyses the customer communication.
5. The CRM displays sentiment, intent, priority and summary.
6. Gemini generates a suggested professional reply.
7. The user can copy and review the suggested reply.

---

## ⚠️ Current Scope and Limitations

- WooCommerce synchronisation is manual and one-way, from WooCommerce to CRM.
- The current sync implementation retrieves up to 100 customers and 100 orders per request.
- Pagination and automatic webhook synchronisation are not implemented.
- Order status changes in the CRM are local and are not pushed back to WooCommerce.
- Communication records are logged; actual email and WhatsApp messages are not sent.
- AI-generated analysis is displayed but is not stored as separate database fields.
- AI-generated replies require user review and are not automatically sent.
- The current application is a local MVP and does not include production-grade authentication, CSRF protection or deployment hardening.

---

## 🔮 Future Enhancements

- Two-way WooCommerce synchronisation.
- Automatic synchronisation using webhooks.
- Advanced customer analytics and reporting.
- Persistent AI-generated customer insights.
- Email and WhatsApp API integration.
- User authentication and role-based access.
- Improved security and cloud deployment.

---

## 🎯 Project Objective

The objective of WooCRM Connect is to demonstrate how CRM functionality, e-commerce integration and generative AI can work together to improve customer information management and customer communication workflows.

---

## 👩‍💻 Developer

**Shreya Hungund**

Project: WooCRM Connect  
Domain: Web Development | CRM | API Integration | Artificial Intelligence

---

⭐ If you find this project interesting, feel free to explore the repository!