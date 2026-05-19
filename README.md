# TechZone — AI-Powered Electronics E-Commerce

A full-featured electronics store with AI-powered product recommendations using Google Gemini API.

## Features

- **Product catalog** with categories, search, and filtering
- **Shopping cart** and checkout flow
- **User authentication** — register, login, sessions
- **Wishlist** — save products for later
- **Order management** — place and track orders
- **Admin panel** — manage products, categories, users, and orders
- **AI Recommendations** — Gemini API powered assistant that suggests products based on user queries and purchase history

## Tech Stack

- **Backend:** PHP, PDO
- **Database:** MySQL
- **Frontend:** HTML, CSS, Bootstrap 5, JavaScript
- **AI:** Google Gemini API (`gemini-2.0-flash`)
- **Server:** Apache (XAMPP)

## Screenshots

> Admin Dashboard | Product Listing | AI Recommendations Page

## Setup

1. Clone the repo
2. Import `sql/techzone.sql` into MySQL
3. Update `includes/db.php` with your database credentials
4. Start Apache + MySQL via XAMPP
5. Open `http://localhost/techzone_backup`

## AI Recommendations

The AI feature uses Google Gemini to analyze the product inventory and user purchase history to deliver personalized product recommendations. Users can describe what they need in natural language and get instant suggestions.

Get a free Gemini API key at [aistudio.google.com](https://aistudio.google.com/apikey)

## License

MIT License — Nahid Husain 2026
