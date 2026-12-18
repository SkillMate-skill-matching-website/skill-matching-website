# SkillMate — Skill Exchange Platform

SkillMate is a skill-exchange platform designed to connect people who want to learn new skills with people who can teach them.

The platform focuses on **peer-to-peer learning**, allowing users to list the skills they want to learn and the skills they can teach. Based on these preferences, SkillMate identifies compatible users and enables connections between them.

## ✨ Features

### Implemented
- **User Registration & Login:** APIs for user registration and authentication.
- **Learning Skills:** Add, retrieve and delete skills that a user wants to learn.
- **Teaching Skills:** Add, retrieve and delete skills that a user can teach.
- **Skill Matching:** Find users who teach skills that another user wants to learn.
- **User Connections:** Create and retrieve connections between compatible users.
- **Input Validation:** Handle invalid user IDs, invalid skill IDs, duplicate skills, duplicate connections and self-connection attempts.
- **Duplicate Prevention:** Prevent duplicate user-skill records through database constraints.

### Under Development
- User search and discovery.
- Skill-exchange requests (sending, accepting and rejecting requests).
- Exchange session management.
- Feedback and rating system.
- Advanced multi-user skill-exchange chains.
- Frontend integration with the backend APIs.
- Complete application integration testing.

## 🛠️ Tech Stack

| Technology | Purpose |
|---|---|
| HTML | Web page structure |
| CSS | Styling |
| JavaScript | Client-side interactions and API requests |
| PHP | Backend development and API handling |
| MySQL | Database management |

## ⚙️ Getting Started

### Prerequisites

- XAMPP (Apache and MySQL)
- PHP
- MySQL
- A web browser
- Code editor (VS Code recommended)

### Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/SkillMate-skill-matching-website/skill-matching-website.git
   ```

2. Move the project folder into your XAMPP `htdocs` directory.

3. Start Apache and MySQL from the XAMPP Control Panel.

4. Create the SkillMate database in phpMyAdmin.

5. Import the project's database schema, when available.

6. Configure the database connection in `config/db.php` with your local MySQL credentials.

7. Open the project in your browser:

   ```text
   http://localhost/skill-matching-website/
   ```

## 🧪 Testing

The backend APIs have been tested for:

- User registration and login.
- Adding and retrieving learning skills.
- Adding and retrieving teaching skills.
- Matching users based on complementary skills.
- Creating and retrieving user connections.
- Rejecting invalid user and skill IDs.
- Preventing duplicate skills and connections.
- Rejecting self-connections.

## 🚀 Project Status

SkillMate is currently under development.

The core backend and database operations have been implemented and tested. Additional modules and frontend integration are planned to complete the overall skill-exchange experience.

## 🎯 Vision

To make learning more collaborative by creating a community where everyone has something to teach and something to learn.

---

**SkillMate — Learn Together. Grow Together.**
