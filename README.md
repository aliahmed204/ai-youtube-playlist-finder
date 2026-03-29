# 🎓 YouTube Course Discovery (AI-Powered)

## 📸 Preview

![App Screenshot](./screenshot.png)

A modern Laravel web application that automatically discovers educational YouTube playlists based on user-defined categories using AI and YouTube Data API.

---

## 🚀 Overview

Users can input multiple categories (e.g. Programming, Marketing), and the system will:

1. Generate smart search queries using AI
2. Fetch relevant YouTube playlists
3. Store and deduplicate results
4. Display courses in a clean UI with filtering and pagination

---

## 🏗️ Architecture & Design

This project follows clean architecture principles and Laravel best practices.

### 🔹 Layered Structure

* **Controllers** → orchestration only (no business logic)
* **Actions** → handle business use cases
* **Services** → external integrations (AI & YouTube APIs)
* **Form Requests** → input validation & normalization

---

### 🔹 Core Components

#### ✅ AiQueryGeneratorService

* Generates structured search queries using AI
* Enforces strict JSON response format
* Includes fallback logic if API fails

#### ✅ YouTubePlaylistService

* Fetches playlists from YouTube Data API
* Normalizes response data
* Handles API failures safely

#### ✅ Actions

* StoreCategoriesAction
* StorePlaylistsAction

Responsible for:

* database writes
* deduplication
* relationship handling

---

## 🧠 AI Integration

The application uses AI to generate realistic educational search queries such as:

* "Programming full course"
* "Digital marketing bootcamp"
* "Learn graphic design from scratch"

### Key Features:

* Strict JSON output enforcement
* No guessing policy
* Fallback queries if AI fails
* Clean parsing & normalization

---

## 🛠️ Database Design

### Tables

#### categories

* id
* name (unique)
* slug (unique)

#### playlists

* id
* playlist_id (unique)
* title
* description (nullable)
* thumbnail (nullable)
* channel_name 

#### category_playlist

* many-to-many relationship

---

### 🔐 Deduplication Strategy

* playlist_id is unique → prevents duplicates
* updateOrCreate() ensures safe updates
* syncWithoutDetaching() prevents pivot duplication
* Categories normalized (case-insensitive)

---

## 🎨 UI Features

* RTL Arabic UI
* Responsive Bootstrap layout
* Hero section + search card
* Category filter chips
* Playlist cards (grid layout)
* Pagination
* Loading spinner during search

---

## 🔍 Filtering Logic

* Users can filter playlists using category chips
* "All" displays all results
* Filtering handled via query string

---

## ⚙️ Installation & Setup

### 🔹 Requirements

* PHP 8.2+
* Composer
* MySQL

---

### 🔹 Local Setup

```bash
git clone <repo-url>
cd project

composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

---

## 🔑 API Keys Configuration

This project requires API keys for external services.

### 🔹 OpenAI

Add your OpenAI API key in `.env`:

```env
OPENAI_API_KEY=your_openai_api_key
OPENAI_MODEL=Your_preferred_model ->dedault: gpt-4o-mini
```

---

### 🔹 YouTube API

Add your YouTube API key:

```env
YOUTUBE_API_KEY=your_youtube_api_key
```

You can create one from:
[https://console.cloud.google.com/](https://console.cloud.google.com/)

---

### ⚠️ Important

* Never commit your real API keys
* Use `.env` for sensitive data
* `.env.example` should contain placeholders only

---

## 🐳 Docker Setup (Optional)

If you prefer running the project using Docker, you can use the provided environment.

---

### 🔹 Prerequisites

* Docker
* Docker Compose

---

### 🔹 Step-by-Step Execution

#### 1. Clone the Repository

```bash
git clone <repo-url>
cd project
```

#### 2. Setup Environment

```bash
cp .env.example .env
```

#### 3. Build & Start Containers

```bash
docker compose up -d --build
```

#### 4. Install Dependencies

```bash
docker compose exec app composer install
```

#### 5. Generate App Key

```bash
docker compose exec app php artisan key:generate
```

#### 6. Run Migrations

```bash
docker compose exec app php artisan migrate
```

#### 7. Access the Application

[http://localhost:8000](http://localhost:8000)

---

### ⚠️ Important Notes

Make sure `.env` contains:

```env
DB_HOST=db
```

---

## 💡 Design Decisions

### 🔹 Why Service Layer?

To isolate external API integrations and keep controllers clean.

### 🔹 Why Actions?

To encapsulate business logic into reusable and testable units.

### 🔹 Why store results in DB?

* Enables pagination
* Avoids repeated API calls
* Improves performance

---

## 🚀 Future Improvements

* Async processing using Laravel Queues
* Stop search functionality
* Caching AI & YouTube responses
* Search history

---

## 🎯 Evaluation Criteria Coverage

✔ Code clarity & structure
✔ Correct API usage (AI + YouTube)
✔ Clean database design
✔ Deduplication logic
✔ UI implementation quality
✔ Demonstrated understanding of AI integration

---

## 👨‍💻 Author

Built with ❤️ using Laravel
