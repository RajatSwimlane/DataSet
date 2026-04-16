-- Candidate applications table
CREATE TABLE IF NOT EXISTS candidates (
    id                  SERIAL PRIMARY KEY,
    submitted_at        TIMESTAMP NOT NULL,
    full_name               (200) NOT NULL,
    phone_number        VARCHAR(30),
    email               VARCHAR(200),
    years_experience    NUMERIC(4,1),
    current_location    VARCHAR(100),
    current_ctc_lpa     NUMERIC(10,2),    -- normalised to LPA
    expected_ctc_lpa    NUMERIC(10,2),    -- normalised to LPA
    linkedin_url        TEXT,
    resume_url          TEXT,
    willing_to_relocate BOOLEAN,
    notice_period_days  INTEGER
);
