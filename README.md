# Candidates DB – Docker Setup

PostgreSQL + Adminer, fully containerised. No external DB touched.

---

## Quick start

```bash
docker compose up -d
```

Wait ~10 seconds for Postgres to initialise, then open:

| Service  | URL                   | Credentials    |
|----------|-----------------------|----------------|
| Adminer  | http://localhost:8080 | See below      |
| Postgres | localhost:5432        | admin / secret |

### Adminer login
| Field    | Value      |
|----------|------------|
| System   | PostgreSQL |
| Server   | db         |
| Username | admin      |
| Password | secret     |
| Database | candidates |

---

## SQL Operations – Line by Line

---

### 1. View ALL candidates

```sql
SELECT *
FROM candidates
ORDER BY submitted_at;
```

- `SELECT *`              → fetch every column
- `FROM candidates`       → from the candidates table
- `ORDER BY submitted_at` → sorted by the time they applied (oldest first)

---

### 2. Count total applicants

```sql
SELECT COUNT(*) AS total_applicants
FROM candidates;
```

- `COUNT(*)`              → counts every row in the table
- `AS total_applicants`   → gives the result column a readable label

---

### 3. Immediate joiners willing to relocate

```sql
SELECT full_name, email, phone_number,
       years_experience, current_ctc_lpa, expected_ctc_lpa
FROM candidates
WHERE notice_period_days = 0
  AND willing_to_relocate = TRUE;
```

- `SELECT full_name, email ...` → only pick the columns we care about
- `WHERE notice_period_days = 0` → only candidates who can join immediately
- `AND willing_to_relocate = TRUE` → and are willing to move to Bangalore

---

### 4. Filter candidates by experience band

```sql
SELECT full_name, years_experience, current_location,
       current_ctc_lpa, expected_ctc_lpa, notice_period_days
FROM candidates
WHERE years_experience BETWEEN 3 AND 5
ORDER BY years_experience DESC;
```

- `BETWEEN 3 AND 5`       → includes both 3 and 5 years (inclusive range)
- `ORDER BY years_experience DESC` → most experienced shown first

---

### 5. Candidates within a budget (expected CTC ≤ 15 LPA)

```sql
SELECT full_name, years_experience,
       current_ctc_lpa, expected_ctc_lpa, notice_period_days
FROM candidates
WHERE expected_ctc_lpa <= 15
ORDER BY expected_ctc_lpa;
```

- `expected_ctc_lpa <= 15` → only candidates asking 15 LPA or less
- `ORDER BY expected_ctc_lpa` → cheapest first, helps compare budgets

---

### 6. Hike percentage each candidate is asking

```sql
SELECT full_name,
       current_ctc_lpa,
       expected_ctc_lpa,
       ROUND(
         ((expected_ctc_lpa - current_ctc_lpa) / NULLIF(current_ctc_lpa, 0)) * 100
       , 1) AS hike_pct
FROM candidates
ORDER BY hike_pct DESC NULLS LAST;
```

- `expected_ctc_lpa - current_ctc_lpa` → difference in CTC
- `/ NULLIF(current_ctc_lpa, 0)`       → divide by current CTC (NULLIF avoids divide-by-zero error)
- `* 100`                               → convert to percentage
- `ROUND(..., 1)`                       → round to 1 decimal place
- `NULLS LAST`                          → candidates with missing CTC shown at the bottom

Or use the ready-made view:
```sql
SELECT * FROM v_hike_analysis;
```

---

### 7. Shortlisted candidates (Bangalore-based, ≤ 30 days notice, willing to relocate)

```sql
SELECT full_name, email, phone_number,
       years_experience, current_ctc_lpa, expected_ctc_lpa,
       notice_period_days, linkedin_url
FROM candidates
WHERE willing_to_relocate = TRUE
  AND notice_period_days <= 30
  AND (LOWER(current_location) LIKE '%bengal%'
    OR LOWER(current_location) LIKE '%bangal%')
ORDER BY years_experience DESC, expected_ctc_lpa;
```

- `LOWER(current_location)` → converts location to lowercase so search is case-insensitive
- `LIKE '%bengal%'`         → matches Bengaluru, Bangalore, bengalore, etc.
- `OR LIKE '%bangal%'`      → also catches alternate spellings like Bangaluru
- `ORDER BY years_experience DESC, expected_ctc_lpa` → most experienced first, then by CTC

Or use the ready-made view:
```sql
SELECT * FROM v_shortlisted;
```

---

### 8. Candidates NOT willing to relocate

```sql
SELECT full_name, current_location, email, phone_number
FROM candidates
WHERE willing_to_relocate = FALSE;
```

- `willing_to_relocate = FALSE` → filters only those who said No to relocation

---

### 9. Summary statistics

```sql
SELECT
  COUNT(*)                         AS total_applicants,
  ROUND(AVG(years_experience), 1)  AS avg_experience_years,
  ROUND(AVG(current_ctc_lpa), 2)   AS avg_current_ctc_lpa,
  ROUND(AVG(expected_ctc_lpa), 2)  AS avg_expected_ctc_lpa,
  MIN(notice_period_days)          AS min_notice_days,
  MAX(notice_period_days)          AS max_notice_days
FROM candidates;
```

- `COUNT(*)`   → total number of applicants
- `AVG(...)`   → average value across all rows
- `ROUND(,1)`  → rounds to 1 decimal place
- `MIN / MAX`  → lowest and highest notice period

---

### 10. Search candidate by name

```sql
SELECT *
FROM candidates
WHERE LOWER(full_name) LIKE '%riya%';
```

- `LOWER(full_name)`  → makes search case-insensitive
- `LIKE '%riya%'`     → matches any name containing "riya" anywhere

---

## Ready-made Views

These are pre-built queries saved as views — just run them directly:

| View                  | What it shows                                          |
|-----------------------|--------------------------------------------------------|
| `v_immediate_joiners` | Notice = 0, willing to relocate, sorted by experience |
| `v_hike_analysis`     | All candidates with hike % calculated                  |
| `v_shortlisted`       | Bangalore-based, ≤30 days notice, willing to relocate  |

```sql
SELECT * FROM v_immediate_joiners;
SELECT * FROM v_hike_analysis;
SELECT * FROM v_shortlisted;
```

---

## Stop / Clean up

```bash
# Stop containers (data is saved in Docker volume)
docker compose down

# Stop AND delete all data permanently
docker compose down -v
```

---

## Data Notes
- All CTC values are normalised to **LPA** (source values > 1000 were in absolute rupees, divided by 100000).
- Sangeetha Narreddy's `current_ctc_lpa` is NULL — the form had a phone number in that field.
- Thummala Saiprasanna and Mohinidev Pujari had no valid LinkedIn URL; stored as NULL.
