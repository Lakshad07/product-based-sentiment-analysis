# 🛍️ Product-Based Sentiment Analysis System

A full-stack web application that classifies product reviews as **Positive**, **Negative**, or **Neutral** using NLP. Built with PHP, Python (TextBlob), and MySQL — featuring fake review detection, aspect-based sentiment analysis, and an interactive admin dashboard.

> 📄 Academic Project | MCA Final Year | PSNA College of Engineering and Technology | June 2025

---

## 🔍 Overview

E-commerce platforms display hundreds of reviews but rarely help users *understand* them. This system bridges that gap by:

- Automatically scoring review sentiment using TextBlob NLP
- Flagging fake or spam reviews using heuristic detection
- Visualizing trends through interactive Chart.js dashboards
- Recommending products based on aggregated positive sentiment

---

## ✨ Features

| Feature | Description |
|---|---|
| 🔐 User Authentication | Secure login and registration for customers and admins |
| 💬 Review Submission | Users submit text reviews with star ratings |
| 🧠 Sentiment Classification | TextBlob classifies reviews as Positive / Negative / Neutral |
| 📊 Aspect-Based Analysis | Extracts sentiment for specific features (price, quality, delivery) |
| 🚫 Fake Review Detection | Heuristic-based flagging of suspicious or spam reviews |
| 📈 Admin Dashboard | Sentiment charts, user management, flagged review moderation |
| 🛒 Product Recommendations | Suggests top-rated products based on sentiment scores |
| 📥 Report Export | Download sentiment summaries (PDF / Excel) |

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap, Chart.js |
| Backend Logic | PHP |
| Sentiment Engine | Python 3.8 + TextBlob |
| Database | MySQL |
| PHP–Python Bridge | `shell_exec()` |
| Local Server | XAMPP / WAMP |
| Report Generation | TCPDF / PHPSpreadsheet |

---

## 📁 Project Structure

```
product-based-sentiment-analysis/
├── admin/                  # Admin dashboard (dashboard.php, orders, users, sentiment reports)
├── assets/                 # CSS, JS, images
├── inc/                    # Shared includes (db_connect.php, session checks)
├── login/                  # Login and registration pages
├── user/                   # Customer-facing pages (products, cart, recommendations)
├── sentiment.py            # Python TextBlob sentiment engine
├── sentiment_engine.php    # PHP wrapper — calls Python, keyword fallback logic
├── pbsa final.sql          # MySQL database schema and seed data
└── .gitignore
```

---

## ⚙️ Setup & Installation

### Prerequisites
- XAMPP or WAMP (Apache + MySQL + PHP)
- Python 3.8+
- TextBlob library

### 1. Clone the Repository

```bash
git clone https://github.com/swethad31/product-based-sentiment-analysis.git
```

### 2. Install Python Dependencies

```bash
pip install textblob
python -m textblob.download_corpora
```

### 3. Set Up the Database

1. Start XAMPP/WAMP and open `phpMyAdmin`
2. Create a new database named `pbsa`
3. Import `pbsa final.sql` into it

### 4. Configure Database Connection

Edit `inc/db_connect.php`:

```php
$conn = new mysqli("localhost", "root", "", "pbsa");
```

### 5. Run the Application

Place the project folder in your XAMPP `htdocs` directory and open:

```
http://localhost/product-based-sentiment-analysis/login/
```

---

## 🧠 How Sentiment Analysis Works

1. User submits a product review via the web form
2. PHP backend calls `sentiment.py` using `shell_exec()`
3. Python's TextBlob computes **polarity** (−1 to +1) and **subjectivity**
4. Result is returned as JSON → stored in the `sentiment` table
5. Admin dashboard reads stored scores and renders Chart.js visualizations

```python
# sentiment.py (simplified)
from textblob import TextBlob
blob = TextBlob(review_text)
polarity = blob.sentiment.polarity
# > 0 → Positive | < 0 → Negative | == 0 → Neutral
```

---

## 🗄️ Database Schema

| Table | Purpose |
|---|---|
| `users` | Customer registration and authentication |
| `admin` | Admin credentials |
| `products` | Product catalogue |
| `reviews` | Customer-submitted reviews with ratings |
| `sentiment` | Polarity and subjectivity scores per review |
| `fake_review_log` | Flagged/suspicious reviews with reason and date |

---

## 📸 Screenshots

| Module | Preview |
|---|---|
| Home Page | Product listings with sentiment-driven recommendations |
| Product Detail | Reviews, sentiment badges, and star ratings |
| Sentiment Dashboard | Pie chart and bar chart of sentiment distribution |
| Admin Panel | User management, order tracking, fake review moderation |

---

## 🧪 Testing

Tested using **unit testing**, **integration testing**, and **black-box testing**.

| Test Case | Input | Expected | Status |
|---|---|---|---|
| TC001 | Valid login credentials | Access granted | ✅ Pass |
| TC002 | "This product is fantastic" | Positive sentiment | ✅ Pass |
| TC003 | "Worst experience ever" | Negative sentiment | ✅ Pass |
| TC004 | Empty review submitted | Validation error shown | ✅ Pass |
| TC005 | Admin sentiment dashboard load | Accurate chart data | ✅ Pass |

---

## 🔮 Future Enhancements

- 🌐 Multilingual sentiment analysis via translation APIs
- 🎙️ Voice-to-text review submission
- 📱 Mobile apps for Android and iOS
- 🤖 Deep learning models (BERT) replacing TextBlob for better accuracy
- 😮 Emotion detection (anger, joy, surprise) beyond polarity

---

## 👩‍💻 Author

**Swetha D**
MCA — PSNA College of Engineering and Technology, Dindigul
Internship: Agathiyam Technologies, Coimbatore (Jan 2025 – Jun 2025)

[![LinkedIn](https://img.shields.io/badge/LinkedIn-Connect-blue?logo=linkedin)](https://www.linkedin.com/in/swetha-d-13294a207)
[![GitHub](https://img.shields.io/badge/GitHub-swethad31-black?logo=github)](https://github.com/swethad31)

---

## 📜 License

This project was developed for academic purposes under Anna University, Chennai.
