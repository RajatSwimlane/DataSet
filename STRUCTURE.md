# Project File Structure

```
Data_docker/
│
├── docker-compose.yml        ← Defines all 3 containers (DB, Adminer, Search App)
│
├── README.md                 ← All SQL operations explained line by line
│
├── STRUCTURE.md              ← This file — explains every file in the project
│
├── init/                     ← SQL files auto-loaded when DB starts for the first time
│   ├── 01_schema.sql         ← Creates the candidates table with all columns
│   ├── 02_seed.sql           ← Inserts all 35 candidate rows (your form data)
│   ├── 03_views.sql          ← Pre-built views: shortlisted, hike analysis, immediate joiners
│   └── 04_search.sql         ← search_candidates() function (search without %)
│
└── app/                      ← Search web app running at http://localhost:8081
    ├── Dockerfile            ← Builds PHP image with PostgreSQL support
    ├── index.php             ← Search page (type name → get results)
    └── dashboard.php         ← Data observability page (stats + full data view)
```

---

## What each container does

| Container           | Port | Purpose                          |
|---------------------|------|----------------------------------|
| candidates_db       | 5432 | PostgreSQL — stores all the data |
| candidates_adminer  | 8080 | Adminer — DB admin UI            |
| candidates_search   | 8081 | Custom search + dashboard app    |

---

## What each SQL file does

### 01_schema.sql
Creates the `candidates` table with these columns:

| Column              | Type         | Description                        |
|---------------------|--------------|------------------------------------|
| id                  | SERIAL       | Auto-incremented unique ID         |
| submitted_at        | TIMESTAMP    | When the form was submitted        |
| full_name           | VARCHAR(200) | Candidate's full name              |
| phone_number        | VARCHAR(30)  | Mobile number                      |
| email               | VARCHAR(200) | Email address                      |
| years_experience    | NUMERIC(4,1) | Experience in years (e.g. 3.5)     |
| current_location    | VARCHAR(100) | Current city                       |
| current_ctc_lpa     | NUMERIC      | Current salary in LPA              |
| expected_ctc_lpa    | NUMERIC      | Expected salary in LPA             |
| linkedin_url        | TEXT         | LinkedIn profile link              |
| resume_url          | TEXT         | Google Drive resume link           |
| willing_to_relocate | BOOLEAN      | TRUE = Yes, FALSE = No             |
| notice_period_days  | INTEGER      | Days of notice (0 = immediate)     |

### 02_seed.sql
- Inserts all 35 candidates from the Google Form response
- All CTC values normalised to LPA (values > 1000 were in rupees, divided by 100000)

### 03_views.sql
| View                | What it returns                                     |
|---------------------|-----------------------------------------------------|
| v_immediate_joiners | notice = 0, willing to relocate                     |
| v_hike_analysis     | All candidates with hike % calculated               |
| v_shortlisted       | Bangalore-based, ≤30 days notice, willing to relocate |

### 04_search.sql
- Creates `search_candidates('text')` function
- Searches across: name, email, phone, location
- No `%` wildcards needed

---

## App Pages

| URL                              | Page         | Description                        |
|----------------------------------|--------------|------------------------------------|
| http://localhost:8081            | Search       | Search candidates by name/city/phone |
| http://localhost:8081/dashboard.php | Dashboard | Stats + full data observability    |
| http://localhost:8080            | Adminer      | Raw DB access for SQL queries      |
