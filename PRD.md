This Product Requirements Document (PRD) outlines the requirements for a simple URL Shortener application built using the Laravel, React, and Inertia.js stack.

---

# Product Requirements Document (PRD)

## 1. Introduction

### 1.1 Project Name
**Simple URL Shortener** (Codename: ShortLink Inertia)

### 1.2 Document Version
1.0

### 1.3 Date
October 15, 2025

### 1.4 Project Goal
To create a fast, simple, and modern full-stack URL shortening service using Laravel (for backend logic and API), React (for the user interface), and Inertia.js (to bridge the two without needing a separate API layer).

### 1.5 Target Audience
*   **Public User:** Anyone needing a quick, anonymous way to shorten a long URL.
*   **Administrator:** A single user responsible for managing and monitoring all created short links.

## 2. Goals and Objectives

| Category | Goal/Objective | Success Metrics |
| :--- | :--- | :--- |
| **UX** | Provide a clean, single-page interface for URL shortening. | 95% of users successfully shorten a URL on their first attempt. |
| **Functionality** | Ensure all generated short links redirect instantly and reliably. | 99.9% uptime for the redirection service. |
| **Performance** | The core shortening and retrieval mechanism must be fast. | Page load (for the shortening form) < 500ms. Shortlink redirection time < 100ms. |
| **Admin** | Provide a secure, consolidated view of all shortened URLs and their activity. | Admin can view all links and total clicks within 3 clicks of logging in. |

## 3. Product Scope & Features

The application will have two main interfaces: the **Public Homepage** (no login required) and the **Admin Dashboard** (login required).

### 3.1 Public Features (Unauthenticated)

| Feature ID | Feature Name | Description |
| :--- | :--- | :--- |
| **PF-1** | **URL Shortening** | A main input field on the homepage for users to paste a long URL and generate a short link. |
| **PF-2** | **Duplicate URL Check** | If a user inputs a URL that has already been shortened, the system must recognize it and return the *existing* short link instead of creating a new one. |
| **PF-3** | **Short Link Redirection** | When a user navigates to a short link (e.g., `[domain]/XYZ123`), they are instantly redirected to the original long URL. |
| **PF-4** | **Result Display** | After a successful shortening, the new short URL is displayed prominently with a "Copy to Clipboard" button. |
| **PF-5** | **Input Validation** | The long URL must be a valid, well-formed URL (e.g., starts with `http://` or `https://`). |

### 3.2 Administrator Features (Authenticated)

| Feature ID | Feature Name | Description |
| :--- | :--- | :--- |
| **AF-1** | **Admin Login** | A secure, dedicated login page for a single Administrator user. |
| **AF-2** | **Admin Dashboard** | The main page after login, providing a high-level overview (e.g., total links, total clicks). |
| **AF-3** | **View All Links** | A sortable and paginated table listing **all** shortened URLs. |
| **AF-4** | **Link Details & Basic Analytics** | For each link, the Admin can see: the original long URL, the short code, the date created, and the total number of times it has been clicked (count). |
| **AF-5** | **Delete Link** | The Admin can delete a short link, which will permanently break the redirection. |

## 4. User Stories and Acceptance Criteria

### 4.1 Public User Stories

| User Story | Acceptance Criteria |
| :--- | :--- |
| **US-1: Shorten URL** | Given I am on the homepage, when I enter a valid long URL and click 'Shorten', then I see the newly generated short link. |
| **US-2: Duplicate Check** | Given a URL has already been shortened, when I enter the *same* URL again, then the system returns the previously generated short link and does **not** create a new entry. |
| **US-3: Redirection** | Given I have a short link, when I navigate to it in my browser, then I am immediately redirected to the original long URL. |
| **US-4: Copy Link** | Given a short link is displayed, when I click the 'Copy' button, then the short link is copied to my clipboard. |
| **US-5: Invalid URL** | Given I enter an invalid input (e.g., "hello world" or an incomplete URL), when I click 'Shorten', then I see a validation error message. |

### 4.2 Administrator User Stories

| User Story | Acceptance Criteria |
| :--- | :--- |
| **AS-1: Login** | Given I am on the Admin Login page, when I enter the correct credentials and click 'Login', then I am redirected to the Admin Dashboard. |
| **AS-2: View All Links** | Given I am logged in, when I navigate to the 'All Links' view, then I see a paginated list of all short codes, their corresponding long URLs, and the total click count for each. |
| **AS-3: Delete Link** | Given I am viewing the list of links, when I click the 'Delete' button for a specific short link, then the link is removed from the database, and navigating to the short link results in a 404 error. |

## 5. Technical Requirements & Architecture

### 5.1 Technology Stack
*   **Backend:** Laravel (PHP Framework)
*   **Frontend:** React (JavaScript Library)
*   **Integration:** Inertia.js (The "glue" that allows Laravel to render React components without a separate API)
*   **Database:** MySQL/PostgreSQL (or SQLite for development)
*   **Redirection Type:** HTTP 301 (Permanent Redirect) is preferred for SEO and browser caching, though 302 (Temporary) is an alternative option.

### 5.2 Database Schema (URLs Table)
A single main table will store the mapping from the short code to the long URL and track clicks.

| Field Name | Data Type | Description | Constraints |
| :--- | :--- | :--- | :--- |
| `id` | BigInt (Primary Key) | Auto-incrementing ID. | N/A |
| `short_code` | Varchar (6-8 characters) | The unique, generated string for the short URL. | **Unique** |
| `long_url` | Text | The original, full-length URL. | **Unique** |
| `clicks` | Integer | A counter for how many times the short link has been clicked. | Default 0 |
| `created_at` | Timestamp | Timestamp of creation. | N/A |

### 5.3 URL Short Code Generation Logic
*   **Method:** A dedicated service/utility class in Laravel will be responsible for generating the unique short code.
*   **Encoding:** Use a base-62 encoding (0-9, a-z, A-Z) of the primary key ID for a short and varied alphanumeric code. This ensures codes are unique and sequential.
*   **Collision Handling:** Since the code is based on the unique database ID, there is no chance of collision for new URLs. The **PF-2 Duplicate URL Check** must be implemented as a database lookup (`WHERE long_url = ?`) **before** creating a new record.

### 5.4 Redirection Logic
*   A dedicated Laravel route (e.g., `Route::get('/{short_code}', ...)` ) will handle all redirection requests.
*   The controller must perform the following:
    1.  Look up the `short_code` in the database.
    2.  If found, increment the `clicks` counter for that record.
    3.  Redirect to the `long_url` using an appropriate HTTP status code (e.g., `301` or `302`).
    4.  If not found, return a 404 Not Found response.

### 5.5 Admin Authentication
*   Utilize Laravel's built-in authentication scaffolding (e.g., Laravel Breeze/Jetstream) for a secure, dedicated Admin user.
*   A single `User` model/table will be used for the Admin.

## 6. Design & UX

*   **Public Page:** Minimalist design, focused entirely on a single-step input and output process.
*   **Technology:** Use a modern CSS framework (e.g., Tailwind CSS, included with many Laravel starter kits) for responsive, clean styling.
*   **Admin Interface:** Simple tabular data presentation with clear sorting, pagination, and a prominent 'Delete' button for each row.