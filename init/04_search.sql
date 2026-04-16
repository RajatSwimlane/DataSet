-- Search function: find candidates by name, email, phone, or location
-- Usage: SELECT * FROM search_candidates('Mohini');
--        SELECT * FROM search_candidates('Bangalore');
--        SELECT * FROM search_candidates('9617');

CREATE OR REPLACE FUNCTION search_candidates(query TEXT)
RETURNS TABLE (
    id                  INT,
    full_name           VARCHAR,
    phone_number        VARCHAR,
    email               VARCHAR,
    years_experience    NUMERIC,
    current_location    VARCHAR,
    current_ctc_lpa     NUMERIC,
    expected_ctc_lpa    NUMERIC,
    willing_to_relocate BOOLEAN,
    notice_period_days  INT,
    linkedin_url        TEXT
)
LANGUAGE sql STABLE AS $$
    SELECT id, full_name, phone_number, email,
           years_experience, current_location,
           current_ctc_lpa, expected_ctc_lpa,
           willing_to_relocate, notice_period_days,
           linkedin_url
    FROM   candidates
    WHERE  full_name        ILIKE '%' || query || '%'
       OR  email            ILIKE '%' || query || '%'
       OR  phone_number     ILIKE '%' || query || '%'
       OR  current_location ILIKE '%' || query || '%'
    ORDER  BY full_name;
$$;
