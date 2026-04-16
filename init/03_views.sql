-- Handy views for quick analysis

-- Immediate joiners willing to relocate
CREATE OR REPLACE VIEW v_immediate_joiners AS
SELECT id, full_name, email, phone_number,
       years_experience, current_location,
       current_ctc_lpa, expected_ctc_lpa, notice_period_days
FROM   candidates
WHERE  willing_to_relocate = TRUE
  AND  notice_period_days  = 0
ORDER  BY years_experience DESC;

-- Candidates sorted by hike percentage (expected vs current)
CREATE OR REPLACE VIEW v_hike_analysis AS
SELECT id, full_name,
       current_ctc_lpa,
       expected_ctc_lpa,
       ROUND(((expected_ctc_lpa - current_ctc_lpa) / NULLIF(current_ctc_lpa, 0)) * 100, 1) AS hike_pct,
       years_experience,
       notice_period_days,
       willing_to_relocate
FROM   candidates
ORDER  BY hike_pct DESC NULLS LAST;

-- Short-listed: Bangalore/Bengaluru based, <= 30 days notice, willing to relocate
CREATE OR REPLACE VIEW v_shortlisted AS
SELECT id, full_name, email, phone_number,
       years_experience, current_ctc_lpa, expected_ctc_lpa,
       notice_period_days, linkedin_url
FROM   candidates
WHERE  willing_to_relocate = TRUE
  AND  notice_period_days  <= 30
  AND  (LOWER(current_location) LIKE '%bengal%'
     OR LOWER(current_location) LIKE '%bangal%')
ORDER  BY years_experience DESC, expected_ctc_lpa;
