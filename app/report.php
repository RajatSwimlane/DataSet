<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <title>Project Report – Candidates DB</title>
  <style>
    @media print {
      .no-print { display: none !important; }
      .page-break { page-break-before: always; }
      body { padding: 0; margin: 0; }
      pre { white-space: pre-wrap; word-break: break-word; }
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #fff; color: #1a1a2e; line-height: 1.7; }

    /* ── Print Button ── */
    .print-bar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 999;
      background: #4361ee; padding: 10px 24px;
      display: flex; align-items: center; justify-content: space-between;
    }
    .print-bar span { color: white; font-size: 14px; font-weight: 600; }
    .print-btn {
      background: white; color: #4361ee; border: none;
      padding: 8px 24px; border-radius: 6px;
      font-size: 14px; font-weight: 700; cursor: pointer;
    }
    .print-btn:hover { background: #eef1ff; }

    /* ── Cover Page ── */
    .cover {
      min-height: 100vh; display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      background: linear-gradient(135deg, #1a1a2e 0%, #4361ee 100%);
      color: white; text-align: center; padding: 60px 40px;
    }
    .cover h1 { font-size: 36px; margin-bottom: 12px; letter-spacing: 1px; }
    .cover .tagline { font-size: 16px; opacity: 0.85; margin-bottom: 40px; max-width: 500px; }
    .cover-grid { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; margin-bottom: 40px; }
    .cover-card { background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2); border-radius: 10px; padding: 16px 24px; min-width: 130px; }
    .cover-card .num { font-size: 28px; font-weight: 700; }
    .cover-card .lbl { font-size: 11px; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.5px; margin-top: 2px; }
    .cover-meta { font-size: 13px; opacity: 0.7; margin-top: 20px; }

    /* ── Content ── */
    .content { max-width: 960px; margin: 0 auto; padding: 60px 40px; }

    /* Section */
    .section { margin-bottom: 48px; }
    .section-header {
      display: flex; align-items: center; gap: 12px;
      margin-bottom: 20px; padding-bottom: 10px;
      border-bottom: 3px solid #4361ee;
    }
    .section-num {
      background: #4361ee; color: white;
      width: 34px; height: 34px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 15px; font-weight: 700; flex-shrink: 0;
    }
    .section-title { font-size: 22px; font-weight: 700; color: #1a1a2e; }

    /* Subsection */
    h3 { font-size: 16px; color: #3a0ca3; margin: 24px 0 10px; font-weight: 700; }
    h4 { font-size: 14px; color: #4361ee; margin: 16px 0 8px; font-weight: 700; }

    p { margin-bottom: 12px; font-size: 14px; color: #333; }

    /* Code blocks */
    .code-block {
      background: #1e1e2e; color: #cdd6f4;
      border-radius: 10px; padding: 18px 20px;
      margin: 12px 0 20px; overflow-x: auto;
    }
    .code-block pre { font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.6; white-space: pre-wrap; word-break: break-word; }
    .code-comment { color: #6c7086; }
    .code-keyword { color: #89b4fa; font-weight: bold; }
    .code-string  { color: #a6e3a1; }
    .code-label   { background: #4361ee; color: white; font-size: 11px; padding: 2px 10px; border-radius: 4px 4px 0 0; display: inline-block; margin-bottom: -2px; font-family: 'Segoe UI', sans-serif; font-weight: 600; }

    /* Explanation list */
    .explain { margin: 10px 0 20px; }
    .explain-row {
      display: flex; gap: 10px; align-items: flex-start;
      padding: 8px 14px; margin-bottom: 4px;
      background: #f8f9ff; border-left: 3px solid #4361ee;
      border-radius: 0 6px 6px 0;
    }
    .explain-code { font-family: 'Courier New', monospace; font-size: 12px; color: #4361ee; font-weight: 700; min-width: 240px; flex-shrink: 0; }
    .explain-text { font-size: 13px; color: #444; }

    /* Tables */
    table { width: 100%; border-collapse: collapse; margin: 12px 0 20px; font-size: 13px; }
    th { background: #4361ee; color: white; padding: 10px 12px; text-align: left; font-weight: 600; }
    td { padding: 9px 12px; border-bottom: 1px solid #eee; color: #333; }
    tr:nth-child(even) td { background: #f8f9ff; }
    tr:last-child td { border-bottom: none; }

    /* Info boxes */
    .info-box {
      border-left: 4px solid #4361ee; background: #eef1ff;
      padding: 14px 18px; border-radius: 0 8px 8px 0; margin: 12px 0 20px;
      font-size: 13px; color: #333;
    }
    .warn-box {
      border-left: 4px solid #f59e0b; background: #fffbeb;
      padding: 14px 18px; border-radius: 0 8px 8px 0; margin: 12px 0 20px;
      font-size: 13px; color: #333;
    }

    /* File header */
    .file-header {
      display: flex; align-items: center; gap: 10px;
      background: #1a1a2e; color: white;
      padding: 10px 18px; border-radius: 8px 8px 0 0; margin-top: 20px;
    }
    .file-icon { font-size: 18px; }
    .file-name { font-family: 'Courier New', monospace; font-size: 14px; font-weight: 700; }
    .file-desc { font-size: 12px; opacity: 0.7; margin-left: auto; }
    .file-body { background: #1e1e2e; padding: 16px 20px; border-radius: 0 0 8px 8px; margin-bottom: 20px; }
    .file-body pre { font-family: 'Courier New', monospace; font-size: 12px; color: #cdd6f4; line-height: 1.6; white-space: pre-wrap; word-break: break-word; }

    /* Architecture diagram */
    .arch {
      background: #1a1a2e; color: #cdd6f4;
      border-radius: 10px; padding: 24px; font-family: 'Courier New', monospace;
      font-size: 13px; line-height: 1.8; margin: 12px 0 20px;
    }

    /* Flow steps */
    .flow { display: flex; flex-direction: column; gap: 0; margin: 12px 0 20px; }
    .flow-step { display: flex; align-items: center; gap: 12px; }
    .flow-box { background: #4361ee; color: white; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; min-width: 220px; text-align: center; }
    .flow-arrow { color: #4361ee; font-size: 22px; text-align: center; margin: 2px 0 2px 108px; }

    .badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; margin: 2px; }
    .badge-blue  { background:#dbeafe; color:#1d4ed8; }
    .badge-green { background:#d4edda; color:#155724; }
    .badge-red   { background:#f8d7da; color:#721c24; }
  </style>
</head>
<body>

<!-- Print Bar -->
<div class="print-bar no-print">
  <span>Candidates DB — Project Report</span>
  <button class="print-btn" onclick="window.print()">⬇ Save as PDF (Ctrl+P → Save as PDF)</button>
</div>

<!-- ════════════════════════════════════ COVER PAGE ════════════════════════════════════ -->
<div class="cover" style="margin-top:44px;">
  <h1>Candidates DB</h1>
  <p class="tagline">A complete recruitment data system built with Docker, PostgreSQL, PHP and Adminer</p>

  <div class="cover-grid">
    <div class="cover-card"><div class="num">35</div><div class="lbl">Candidates</div></div>
    <div class="cover-card"><div class="num">3</div><div class="lbl">Containers</div></div>
    <div class="cover-card"><div class="num">4</div><div class="lbl">Web Pages</div></div>
    <div class="cover-card"><div class="num">9</div><div class="lbl">Files</div></div>
    <div class="cover-card"><div class="num">3</div><div class="lbl">SQL Views</div></div>
  </div>

  <table style="color:white;border:none;max-width:480px;background:rgba(255,255,255,0.1);border-radius:10px;overflow:hidden;">
    <tr><th style="background:rgba(255,255,255,0.15);">URL</th><th style="background:rgba(255,255,255,0.15);">Page</th></tr>
    <tr><td>localhost:8081</td><td>Search Portal</td></tr>
    <tr><td>localhost:8081/filter.php</td><td>Smart Filter</td></tr>
    <tr><td>localhost:8081/builder.php</td><td>Query Builder</td></tr>
    <tr><td>localhost:8081/dashboard.php</td><td>Dashboard</td></tr>
    <tr><td>localhost:8080</td><td>Adminer (Admin)</td></tr>
  </table>

  <p class="cover-meta">Generated on <?= date('d M Y') ?> · Data from Google Form · Rajat Kumar</p>
</div>

<!-- ════════════════════════════════════ CONTENT ════════════════════════════════════ -->
<div class="content">

<!-- ── SECTION 1: What is Docker ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">1</div>
    <div class="section-title">What is Docker?</div>
  </div>

  <p>Docker is a tool that packages your application and everything it needs (database, web server, libraries) into isolated <strong>containers</strong>. Instead of installing software directly on your PC, Docker runs each service in its own container.</p>

  <div class="info-box">
    <strong>Simple analogy:</strong> Think of Docker containers like tiffin boxes. Each box contains exactly what it needs. You can carry the boxes anywhere and they work the same — on your PC, your colleague's PC, or a cloud server.
  </div>

  <h3>Without Docker vs With Docker</h3>
  <table>
    <tr><th>Without Docker</th><th>With Docker</th></tr>
    <tr><td>Install PostgreSQL manually</td><td>One command: docker compose up -d</td></tr>
    <tr><td>Install PHP manually</td><td>Everything runs in containers</td></tr>
    <tr><td>Works on YOUR PC only</td><td>Works on ANY PC anywhere</td></tr>
    <tr><td>Format PC = lose everything</td><td>Data saved in Docker Volume</td></tr>
    <tr><td>Version conflicts possible</td><td>Completely isolated</td></tr>
  </table>

  <h3>Our 3 Containers</h3>
  <table>
    <tr><th>Container</th><th>Port</th><th>Purpose</th><th>Image Used</th></tr>
    <tr><td>candidates_db</td><td>5432</td><td>PostgreSQL — stores all candidate data</td><td>postgres:16-alpine</td></tr>
    <tr><td>candidates_adminer</td><td>8080</td><td>Adminer — developer UI to manage DB</td><td>adminer:latest</td></tr>
    <tr><td>candidates_search</td><td>8081</td><td>PHP web app — search, filter, dashboard</td><td>php:8.2-apache</td></tr>
  </table>
</div>

<!-- ── SECTION 2: What is Adminer ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">2</div>
    <div class="section-title">What is Adminer?</div>
  </div>

  <p>Adminer is a <strong>database management tool</strong> that runs in your browser. It gives you a visual interface to see, edit, query and manage your PostgreSQL database without writing SQL manually.</p>

  <table>
    <tr><th>Feature</th><th>What you can do</th></tr>
    <tr><td>Select data</td><td>Browse all rows in any table visually</td></tr>
    <tr><td>SQL command</td><td>Write and run any SQL query</td></tr>
    <tr><td>New item</td><td>Insert a new row manually</td></tr>
    <tr><td>Edit</td><td>Click any row to edit it</td></tr>
    <tr><td>Delete</td><td>Remove rows from the table</td></tr>
    <tr><td>Export</td><td>Download data as CSV or SQL</td></tr>
    <tr><td>Show structure</td><td>See all columns and their data types</td></tr>
    <tr><td>Import</td><td>Upload SQL files to run</td></tr>
  </table>

  <div class="warn-box">
    <strong>Important:</strong> Adminer is a developer/admin tool only. It runs at <strong>localhost:8080</strong>. Your HR team should use <strong>localhost:8081</strong> (the custom app we built) — not Adminer.
  </div>

  <h3>Adminer Login Details</h3>
  <table>
    <tr><th>Field</th><th>Value</th></tr>
    <tr><td>System</td><td>PostgreSQL</td></tr>
    <tr><td>Server</td><td>db</td></tr>
    <tr><td>Username</td><td>admin</td></tr>
    <tr><td>Password</td><td>secret</td></tr>
    <tr><td>Database</td><td>candidates</td></tr>
  </table>
</div>

<!-- ── SECTION 3: README.md ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">3</div>
    <div class="section-title">README.md — Project Documentation</div>
  </div>

  <p>The README.md file is the main documentation for the project. It explains how to start the system, all SQL operations line by line, and data notes.</p>

  <div class="file-header">
    <span class="file-icon">📄</span>
    <span class="file-name">README.md</span>
    <span class="file-desc">Main project documentation</span>
  </div>
  <div class="file-body"><pre>
# Candidates DB – Docker Setup

PostgreSQL + Adminer, fully containerised. No external DB touched.

## Quick start
  docker compose up -d

## Adminer Login
  System   : PostgreSQL
  Server   : db
  Username : admin
  Password : secret
  Database : candidates

## SQL Operations

1. View ALL candidates
   SELECT * FROM candidates ORDER BY submitted_at;

2. Count total applicants
   SELECT COUNT(*) AS total_applicants FROM candidates;

3. Immediate joiners willing to relocate
   SELECT full_name, email, phone_number, years_experience
   FROM candidates
   WHERE notice_period_days = 0 AND willing_to_relocate = TRUE;

4. Filter by experience band
   SELECT * FROM candidates
   WHERE years_experience BETWEEN 3 AND 5
   ORDER BY years_experience DESC;

5. Candidates within budget (expected CTC ≤ 15 LPA)
   SELECT * FROM candidates
   WHERE expected_ctc_lpa &lt;= 15
   ORDER BY expected_ctc_lpa;

6. Hike % analysis
   SELECT * FROM v_hike_analysis;

7. Shortlisted candidates
   SELECT * FROM v_shortlisted;

8. Not willing to relocate
   SELECT full_name, current_location, email
   FROM candidates WHERE willing_to_relocate = FALSE;

9. Summary statistics
   SELECT COUNT(*), AVG(years_experience), AVG(expected_ctc_lpa)
   FROM candidates;

10. Search by name
    SELECT * FROM candidates WHERE LOWER(full_name) LIKE '%riya%';

## Ready-made Views
  SELECT * FROM v_immediate_joiners;
  SELECT * FROM v_hike_analysis;
  SELECT * FROM v_shortlisted;

## Stop containers
  docker compose down        -- keeps data
  docker compose down -v     -- deletes data
  </pre></div>
</div>

<!-- ── SECTION 4: STRUCTURE.md ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">4</div>
    <div class="section-title">STRUCTURE.md — File Structure</div>
  </div>

  <p>STRUCTURE.md explains every file in the project — what it is, what it does, and where it fits.</p>

  <div class="file-header">
    <span class="file-icon">📁</span>
    <span class="file-name">STRUCTURE.md</span>
    <span class="file-desc">Complete project file map</span>
  </div>
  <div class="file-body"><pre>
Data_docker/
│
├── docker-compose.yml     ← Defines all 3 containers
├── README.md              ← SQL operations explained line by line
├── STRUCTURE.md           ← This file
│
├── init/                  ← Auto-loaded into DB on first start
│   ├── 01_schema.sql      ← Creates the candidates table
│   ├── 02_seed.sql        ← Inserts all 35 candidate rows
│   ├── 03_views.sql       ← Pre-built views
│   └── 04_search.sql      ← search_candidates() function
│
└── app/                   ← Web app at localhost:8081
    ├── Dockerfile         ← PHP + PostgreSQL image
    ├── index.php          ← Search page
    ├── filter.php         ← Smart filter page
    ├── builder.php        ← Query builder page
    └── dashboard.php      ← Observability dashboard
  </pre></div>
</div>

<!-- ── SECTION 5: docker-compose.yml ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">5</div>
    <div class="section-title">docker-compose.yml — Container Configuration</div>
  </div>

  <p>This is the most important file. It defines all 3 containers, their settings, ports and how they connect to each other.</p>

  <div class="file-header">
    <span class="file-icon">🐳</span>
    <span class="file-name">docker-compose.yml</span>
    <span class="file-desc">Defines all containers</span>
  </div>
  <div class="file-body"><pre>
version: "3.9"

services:

  db:                                    # Container 1: Database
    image: postgres:16-alpine            # Use PostgreSQL version 16
    container_name: candidates_db        # Name of the container
    restart: unless-stopped             # Auto-restart if it crashes
    environment:
      POSTGRES_DB: candidates            # Create a database named 'candidates'
      POSTGRES_USER: admin               # Username to login
      POSTGRES_PASSWORD: secret          # Password to login
    ports:
      - "5432:5432"                      # Expose DB on port 5432
    volumes:
      - pgdata:/var/lib/postgresql/data  # Save data permanently
      - ./init:/docker-entrypoint-initdb.d  # Auto-run SQL files on first start

  adminer:                               # Container 2: Admin UI
    image: adminer:latest                # Use Adminer tool
    container_name: candidates_adminer
    restart: unless-stopped
    ports:
      - "8080:8080"                      # Available at localhost:8080
    depends_on:
      - db                               # Wait for DB to start first

  search:                                # Container 3: Web App
    build: ./app                         # Build from our Dockerfile
    container_name: candidates_search
    restart: unless-stopped
    ports:
      - "8081:80"                        # Available at localhost:8081
    volumes:
      - ./app:/var/www/html              # Mount app files
    depends_on:
      - db

volumes:
  pgdata:                                # Named volume = data survives restarts
  </pre></div>

  <h3>Line by Line Explanation</h3>
  <div class="explain">
    <div class="explain-row"><span class="explain-code">image: postgres:16-alpine</span><span class="explain-text">Download and use PostgreSQL version 16 (alpine = lightweight Linux)</span></div>
    <div class="explain-row"><span class="explain-code">container_name:</span><span class="explain-text">The name you see in Docker Desktop for this container</span></div>
    <div class="explain-row"><span class="explain-code">restart: unless-stopped</span><span class="explain-text">If container crashes, automatically restart it</span></div>
    <div class="explain-row"><span class="explain-code">environment:</span><span class="explain-text">Set environment variables — like configuration settings inside the container</span></div>
    <div class="explain-row"><span class="explain-code">ports: "5432:5432"</span><span class="explain-text">Left = your PC port, Right = container port. Maps them together</span></div>
    <div class="explain-row"><span class="explain-code">volumes: pgdata:...</span><span class="explain-text">Store database files in a named volume so data persists even if container is stopped</span></div>
    <div class="explain-row"><span class="explain-code">./init:/docker-entrypoint-initdb.d</span><span class="explain-text">Auto-run all .sql files in the init/ folder when database starts for the first time</span></div>
    <div class="explain-row"><span class="explain-code">depends_on: - db</span><span class="explain-text">This container will only start AFTER the db container is running</span></div>
    <div class="explain-row"><span class="explain-code">build: ./app</span><span class="explain-text">Build a custom Docker image using the Dockerfile inside the app/ folder</span></div>
  </div>
</div>

<!-- ── SECTION 6: 01_schema.sql ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">6</div>
    <div class="section-title">01_schema.sql — Table Structure</div>
  </div>

  <p>This file creates the <strong>candidates</strong> table in the database. It defines all columns — their names, data types and rules.</p>

  <div class="file-header">
    <span class="file-icon">🗂️</span>
    <span class="file-name">init/01_schema.sql</span>
    <span class="file-desc">Creates the candidates table</span>
  </div>
  <div class="file-body"><pre>
CREATE TABLE IF NOT EXISTS candidates (
    id                  SERIAL PRIMARY KEY,
    submitted_at        TIMESTAMP NOT NULL,
    full_name           VARCHAR(200) NOT NULL,
    phone_number        VARCHAR(30),
    email               VARCHAR(200),
    years_experience    NUMERIC(4,1),
    current_location    VARCHAR(100),
    current_ctc_lpa     NUMERIC(10,2),
    expected_ctc_lpa    NUMERIC(10,2),
    linkedin_url        TEXT,
    resume_url          TEXT,
    willing_to_relocate BOOLEAN,
    notice_period_days  INTEGER
);
  </pre></div>

  <h3>Column Explanation</h3>
  <table>
    <tr><th>Column</th><th>Data Type</th><th>Meaning</th><th>Example</th></tr>
    <tr><td>id</td><td>SERIAL PRIMARY KEY</td><td>Auto-number — unique ID for each row</td><td>1, 2, 3...</td></tr>
    <tr><td>submitted_at</td><td>TIMESTAMP NOT NULL</td><td>Date &amp; time of form submission</td><td>2026-04-13 14:56:55</td></tr>
    <tr><td>full_name</td><td>VARCHAR(200) NOT NULL</td><td>Name — max 200 characters, required</td><td>Riya Gupta</td></tr>
    <tr><td>phone_number</td><td>VARCHAR(30)</td><td>Phone — stored as text (handles +91, brackets)</td><td>7748077102</td></tr>
    <tr><td>email</td><td>VARCHAR(200)</td><td>Email address</td><td>riya@gmail.com</td></tr>
    <tr><td>years_experience</td><td>NUMERIC(4,1)</td><td>Experience — up to 4 digits, 1 decimal</td><td>3.5</td></tr>
    <tr><td>current_location</td><td>VARCHAR(100)</td><td>City — max 100 characters</td><td>Bangalore</td></tr>
    <tr><td>current_ctc_lpa</td><td>NUMERIC(10,2)</td><td>Current salary in LPA — 2 decimal places</td><td>6.50</td></tr>
    <tr><td>expected_ctc_lpa</td><td>NUMERIC(10,2)</td><td>Expected salary in LPA</td><td>15.00</td></tr>
    <tr><td>linkedin_url</td><td>TEXT</td><td>LinkedIn URL — TEXT = no size limit</td><td>linkedin.com/in/...</td></tr>
    <tr><td>resume_url</td><td>TEXT</td><td>Google Drive resume link</td><td>drive.google.com/...</td></tr>
    <tr><td>willing_to_relocate</td><td>BOOLEAN</td><td>TRUE = Yes, FALSE = No</td><td>TRUE</td></tr>
    <tr><td>notice_period_days</td><td>INTEGER</td><td>Notice in days — whole number only</td><td>30</td></tr>
  </table>

  <h3>Key Concepts Used</h3>
  <div class="explain">
    <div class="explain-row"><span class="explain-code">CREATE TABLE IF NOT EXISTS</span><span class="explain-text">Create the table only if it doesn't already exist — prevents errors on restart</span></div>
    <div class="explain-row"><span class="explain-code">SERIAL</span><span class="explain-text">Auto-incrementing number — PostgreSQL automatically gives 1, 2, 3... to each new row</span></div>
    <div class="explain-row"><span class="explain-code">PRIMARY KEY</span><span class="explain-text">Unique identifier — no two rows can have the same id</span></div>
    <div class="explain-row"><span class="explain-code">NOT NULL</span><span class="explain-text">This field is required — cannot be left empty</span></div>
    <div class="explain-row"><span class="explain-code">VARCHAR(n)</span><span class="explain-text">Text with a maximum length of n characters</span></div>
    <div class="explain-row"><span class="explain-code">TEXT</span><span class="explain-text">Text with no length limit — used for URLs</span></div>
    <div class="explain-row"><span class="explain-code">NUMERIC(10,2)</span><span class="explain-text">Decimal number — 10 total digits, 2 after decimal point</span></div>
    <div class="explain-row"><span class="explain-code">BOOLEAN</span><span class="explain-text">Only two values allowed: TRUE or FALSE</span></div>
    <div class="explain-row"><span class="explain-code">INTEGER</span><span class="explain-text">Whole number — no decimals</span></div>
    <div class="explain-row"><span class="explain-code">TIMESTAMP</span><span class="explain-text">Date + time stored together — e.g. 2026-04-13 14:56:55</span></div>
  </div>
</div>

<!-- ── SECTION 7: 02_seed.sql ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">7</div>
    <div class="section-title">02_seed.sql — Candidate Data</div>
  </div>

  <p>This file inserts all 35 candidates from your Google Form into the database. All CTC values were normalised to LPA (values over 1000 were in rupees — divided by 100,000).</p>

  <div class="file-header">
    <span class="file-icon">📊</span>
    <span class="file-name">init/02_seed.sql</span>
    <span class="file-desc">Inserts 35 candidates from Google Form</span>
  </div>
  <div class="file-body"><pre>
INSERT INTO candidates
  (submitted_at, full_name, phone_number, email,
   years_experience, current_location,
   current_ctc_lpa, expected_ctc_lpa,
   linkedin_url, resume_url,
   willing_to_relocate, notice_period_days)
VALUES
  ('2026-04-13 14:56:55', 'Riya Gupta', '7748077102', 'riyagup277@gmail.com',
   2.0, 'Bangalore', 6.00, 15.00,
   'https://linkedin.com/in/riya-gupta-06b307258/',
   'https://drive.google.com/open?id=1QtPhm4x...',
   TRUE, 30),

  ('2026-04-13 14:58:02', 'Thummala Saiprasanna', '6303599689', '...',
   4.0, 'Bangalore', 4.75, 8.00, NULL, '...', TRUE, 15),

  -- ... 33 more rows ...
  ;
  </pre></div>

  <h3>Data Normalisation Done</h3>
  <table>
    <tr><th>Original Value</th><th>Meaning</th><th>Stored As</th></tr>
    <tr><td>600000</td><td>6 Lakh = 6 LPA</td><td>6.00</td></tr>
    <tr><td>1400000</td><td>14 Lakh = 14 LPA</td><td>14.00</td></tr>
    <tr><td>13</td><td>Already in LPA</td><td>13.00</td></tr>
    <tr><td>8019385679 (in CTC field)</td><td>Phone number entered by mistake</td><td>NULL</td></tr>
    <tr><td>No (in LinkedIn field)</td><td>No LinkedIn profile</td><td>NULL</td></tr>
  </table>

  <div class="info-box">
    <strong>Rule used:</strong> If CTC value &gt; 1000 → it is in rupees → divide by 100,000 to get LPA.<br>
    If CTC value ≤ 100 → it is already in LPA → store as-is.
  </div>
</div>

<!-- ── SECTION 8: 03_views.sql ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">8</div>
    <div class="section-title">03_views.sql — Pre-built Views</div>
  </div>

  <p>A <strong>View</strong> is a saved SQL query that behaves like a virtual table. Instead of writing the same long query every time, you just call the view name.</p>

  <div class="file-header">
    <span class="file-icon">👁️</span>
    <span class="file-name">init/03_views.sql</span>
    <span class="file-desc">3 ready-made query views</span>
  </div>
  <div class="file-body"><pre>
-- View 1: Immediate joiners willing to relocate
CREATE OR REPLACE VIEW v_immediate_joiners AS
SELECT id, full_name, email, phone_number,
       years_experience, current_location,
       current_ctc_lpa, expected_ctc_lpa, notice_period_days
FROM   candidates
WHERE  willing_to_relocate = TRUE
  AND  notice_period_days  = 0
ORDER  BY years_experience DESC;

-- View 2: Hike % analysis
CREATE OR REPLACE VIEW v_hike_analysis AS
SELECT id, full_name,
       current_ctc_lpa,
       expected_ctc_lpa,
       ROUND(((expected_ctc_lpa - current_ctc_lpa)
              / NULLIF(current_ctc_lpa, 0)) * 100, 1) AS hike_pct,
       years_experience, notice_period_days, willing_to_relocate
FROM   candidates
ORDER  BY hike_pct DESC NULLS LAST;

-- View 3: Shortlisted candidates
CREATE OR REPLACE VIEW v_shortlisted AS
SELECT id, full_name, email, phone_number,
       years_experience, current_ctc_lpa, expected_ctc_lpa,
       notice_period_days, linkedin_url
FROM   candidates
WHERE  willing_to_relocate = TRUE
  AND  notice_period_days  &lt;= 30
  AND  (LOWER(current_location) LIKE '%bengal%'
     OR LOWER(current_location) LIKE '%bangal%')
ORDER  BY years_experience DESC, expected_ctc_lpa;
  </pre></div>

  <h3>View Explanations</h3>
  <table>
    <tr><th>View Name</th><th>What it returns</th><th>How to use</th></tr>
    <tr><td>v_immediate_joiners</td><td>Candidates with 0 days notice, willing to relocate</td><td>SELECT * FROM v_immediate_joiners;</td></tr>
    <tr><td>v_hike_analysis</td><td>Everyone with hike % calculated, highest first</td><td>SELECT * FROM v_hike_analysis;</td></tr>
    <tr><td>v_shortlisted</td><td>Bangalore-based, ≤30 days notice, willing to relocate</td><td>SELECT * FROM v_shortlisted;</td></tr>
  </table>

  <h3>Hike % Formula Explained</h3>
  <div class="explain">
    <div class="explain-row"><span class="explain-code">expected - current</span><span class="explain-text">Difference in CTC (how much more they want)</span></div>
    <div class="explain-row"><span class="explain-code">NULLIF(current_ctc_lpa, 0)</span><span class="explain-text">If current CTC is 0, return NULL instead — prevents divide-by-zero error</span></div>
    <div class="explain-row"><span class="explain-code">/ NULLIF(...) * 100</span><span class="explain-text">Divide by current CTC then multiply by 100 to get percentage</span></div>
    <div class="explain-row"><span class="explain-code">ROUND(..., 1)</span><span class="explain-text">Round result to 1 decimal place — e.g. 150.0%</span></div>
    <div class="explain-row"><span class="explain-code">NULLS LAST</span><span class="explain-text">Rows with NULL hike_pct appear at the bottom of results</span></div>
  </div>
</div>

<!-- ── SECTION 9: 04_search.sql ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">9</div>
    <div class="section-title">04_search.sql — Search Function</div>
  </div>

  <p>This file creates a custom <strong>PostgreSQL function</strong> called <code>search_candidates()</code>. It lets you search across name, email, phone and location without needing to use the <code>%</code> wildcard symbol.</p>

  <div class="file-header">
    <span class="file-icon">🔍</span>
    <span class="file-name">init/04_search.sql</span>
    <span class="file-desc">search_candidates() function</span>
  </div>
  <div class="file-body"><pre>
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
           willing_to_relocate, notice_period_days, linkedin_url
    FROM   candidates
    WHERE  full_name        ILIKE '%' || query || '%'
       OR  email            ILIKE '%' || query || '%'
       OR  phone_number     ILIKE '%' || query || '%'
       OR  current_location ILIKE '%' || query || '%'
    ORDER  BY full_name;
$$;
  </pre></div>

  <h3>Line by Line Explanation</h3>
  <div class="explain">
    <div class="explain-row"><span class="explain-code">CREATE OR REPLACE FUNCTION</span><span class="explain-text">Create this function — if it already exists, replace it (no error)</span></div>
    <div class="explain-row"><span class="explain-code">search_candidates(query TEXT)</span><span class="explain-text">Function name + one input parameter called "query" of type TEXT</span></div>
    <div class="explain-row"><span class="explain-code">RETURNS TABLE (...)</span><span class="explain-text">This function returns rows — like a table with these columns</span></div>
    <div class="explain-row"><span class="explain-code">LANGUAGE sql STABLE</span><span class="explain-text">Written in SQL; STABLE means results don't change within one query</span></div>
    <div class="explain-row"><span class="explain-code">$$ ... $$</span><span class="explain-text">Dollar signs mark the start and end of the function body</span></div>
    <div class="explain-row"><span class="explain-code">ILIKE</span><span class="explain-text">Case-insensitive LIKE — finds "riya", "Riya", "RIYA" all at once</span></div>
    <div class="explain-row"><span class="explain-code">'%' || query || '%'</span><span class="explain-text">Add % before and after the search term — so "Riya" becomes "%Riya%"</span></div>
    <div class="explain-row"><span class="explain-code">OR  email ILIKE ...</span><span class="explain-text">If not found in name, also check email, phone and location</span></div>
  </div>

  <h3>How to Use</h3>
  <div class="info-box">
    In Adminer → SQL command tab, type:<br><br>
    <code>SELECT * FROM search_candidates('Riya');</code> → finds Riya Gupta<br>
    <code>SELECT * FROM search_candidates('Bangalore');</code> → all Bangalore candidates<br>
    <code>SELECT * FROM search_candidates('9617');</code> → search by partial phone
  </div>
</div>

<!-- ── SECTION 10: Key SQL Concepts ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">10</div>
    <div class="section-title">Key SQL Concepts Used in This Project</div>
  </div>

  <h3>NULL</h3>
  <p>NULL means a field has no value — not zero, not empty text — just unknown or not filled.</p>
  <div class="explain">
    <div class="explain-row"><span class="explain-code">WHERE ctc IS NULL</span><span class="explain-text">Find rows where CTC was not filled</span></div>
    <div class="explain-row"><span class="explain-code">WHERE ctc IS NOT NULL</span><span class="explain-text">Find rows where CTC was filled</span></div>
    <div class="explain-row"><span class="explain-code">COALESCE(ctc, 0)</span><span class="explain-text">If ctc is NULL, use 0 instead</span></div>
    <div class="explain-row"><span class="explain-code">NULLIF(ctc, 0)</span><span class="explain-text">If ctc is 0, return NULL (prevents divide-by-zero)</span></div>
  </div>

  <h3>Adminer Filter Operators</h3>
  <table>
    <tr><th>Operator</th><th>Meaning</th><th>Example</th></tr>
    <tr><td>=</td><td>Exact match</td><td>location = 'Bangalore'</td></tr>
    <tr><td>!=</td><td>Not equal</td><td>location != 'Mumbai'</td></tr>
    <tr><td>&gt; / &lt;</td><td>Greater / Less than</td><td>experience &gt; 3</td></tr>
    <tr><td>&gt;= / &lt;=</td><td>Greater/Less or equal</td><td>notice &lt;= 30</td></tr>
    <tr><td>LIKE %%</td><td>Partial match (case sensitive)</td><td>name LIKE '%Riya%'</td></tr>
    <tr><td>ILIKE %%</td><td>Partial match (case insensitive) ← best</td><td>name ILIKE '%riya%'</td></tr>
    <tr><td>IN</td><td>Match from a list</td><td>city IN ('Pune','Chennai')</td></tr>
    <tr><td>IS NULL</td><td>Empty fields</td><td>linkedin IS NULL</td></tr>
    <tr><td>IS NOT NULL</td><td>Filled fields</td><td>linkedin IS NOT NULL</td></tr>
  </table>

  <h3>MD5</h3>
  <p>MD5 converts any text into a fixed 32-character hash. Used to store passwords securely.</p>
  <div class="explain">
    <div class="explain-row"><span class="explain-code">MD5('hello')</span><span class="explain-text">→ 5d41402abc4b2a76b9719d911017c592 (always same output for same input)</span></div>
    <div class="explain-row"><span class="explain-code">Not used in this project</span><span class="explain-text">Would be used if we added a login system with passwords</span></div>
  </div>
</div>

<!-- ── SECTION 11: Web App Pages ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">11</div>
    <div class="section-title">Web App — 4 Pages Built</div>
  </div>

  <table>
    <tr><th>Page</th><th>URL</th><th>File</th><th>Purpose</th><th>Who Uses</th></tr>
    <tr><td>Search</td><td>localhost:8081</td><td>index.php</td><td>Type name/phone/email → instant results</td><td>HR / Recruiter</td></tr>
    <tr><td>Smart Filter</td><td>localhost:8081/filter.php</td><td>filter.php</td><td>Dropdowns for city, exp, CTC, notice, relocate</td><td>HR / Recruiter</td></tr>
    <tr><td>Query Builder</td><td>localhost:8081/builder.php</td><td>builder.php</td><td>Choose any column + condition freely</td><td>HR / Recruiter</td></tr>
    <tr><td>Dashboard</td><td>localhost:8081/dashboard.php</td><td>dashboard.php</td><td>Stats, bar charts, all candidates at a glance</td><td>Manager</td></tr>
  </table>

  <h3>Frontend vs Backend</h3>
  <table>
    <tr><th>Layer</th><th>Technology</th><th>What it does</th><th>Visible?</th></tr>
    <tr><td>Frontend</td><td>HTML + CSS</td><td>The UI you see — buttons, tables, forms</td><td>YES</td></tr>
    <tr><td>Backend</td><td>PHP</td><td>Connects to DB, runs queries, returns data</td><td>NO</td></tr>
    <tr><td>Database</td><td>PostgreSQL</td><td>Stores all candidate data permanently</td><td>NO</td></tr>
  </table>

  <h3>Data Flow</h3>
  <div class="flow">
    <div class="flow-step"><div class="flow-box">Google Form (35 responses)</div></div>
    <div class="flow-arrow">↓</div>
    <div class="flow-step"><div class="flow-box">02_seed.sql (INSERT statements)</div></div>
    <div class="flow-arrow">↓</div>
    <div class="flow-step"><div class="flow-box">docker compose up -d</div></div>
    <div class="flow-arrow">↓</div>
    <div class="flow-step"><div class="flow-box">PostgreSQL in Docker Volume</div></div>
    <div class="flow-arrow">↓</div>
    <div class="flow-step"><div class="flow-box">4 Web Pages + Adminer</div></div>
  </div>
</div>

<!-- ── SECTION 12: Commands Reference ── -->
<div class="section page-break">
  <div class="section-header">
    <div class="section-num">12</div>
    <div class="section-title">Quick Commands Reference</div>
  </div>

  <h3>Docker Commands</h3>
  <table>
    <tr><th>Command</th><th>What it does</th></tr>
    <tr><td>docker compose up -d</td><td>Start all containers in background</td></tr>
    <tr><td>docker compose down</td><td>Stop containers — data is saved</td></tr>
    <tr><td>docker compose down -v</td><td>Stop containers + delete all data</td></tr>
    <tr><td>docker ps</td><td>List running containers</td></tr>
    <tr><td>docker logs candidates_db</td><td>View database logs</td></tr>
  </table>

  <h3>Useful SQL Queries</h3>
  <table>
    <tr><th>Query</th><th>What it returns</th></tr>
    <tr><td>SELECT * FROM candidates;</td><td>All 35 candidates</td></tr>
    <tr><td>SELECT * FROM v_shortlisted;</td><td>Best candidates for Bangalore role</td></tr>
    <tr><td>SELECT * FROM v_immediate_joiners;</td><td>Candidates who can join today</td></tr>
    <tr><td>SELECT * FROM v_hike_analysis;</td><td>Everyone with hike % shown</td></tr>
    <tr><td>SELECT * FROM search_candidates('Riya');</td><td>Search by any keyword</td></tr>
    <tr><td>SELECT COUNT(*) FROM candidates;</td><td>Total count</td></tr>
  </table>
</div>

</div><!-- end content -->

<div style="text-align:center;padding:30px;color:#aaa;font-size:12px;border-top:1px solid #eee;margin-top:20px;">
  Project: Candidates DB &nbsp;·&nbsp; Built with Docker + PostgreSQL + PHP &nbsp;·&nbsp; <?= date('d M Y') ?>
</div>

</body>
</html>
