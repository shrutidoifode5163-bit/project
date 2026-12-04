# Scamlytics – Smart Scam Analytics

**Diploma in Computer Engineering – Final Year Project (Milestone 1: ~50% Completion)**

Scamlytics is a lightweight, offline-friendly scam awareness and input-validation web application built with **PHP, HTML, CSS, vanilla JavaScript, and SQLite**. It is structured for local PHP execution so it can later be packaged inside an Android WebView wrapper.

## Current Status (Milestone 1)

- Project folder structure and PHP runtime configuration
- SQLite database schema, connection helper, and initialization script
- Scamlytics UI layout, branding, responsive CSS, and bottom navigation
- Screens: Dashboard, Message Scanner, URL Scanner, Offer Scanner, About, and a Scan History placeholder
- Client-side and server-side input validation with working Clear actions

> **Note:** Full scam detection rules, keyword scoring, scan history persistence, and Android APK packaging belong to the next development milestone.

## Running Locally

From the project root:

```bash
php database/init_db.php
php -S 127.0.0.1:8080
```

Then open `http://127.0.0.1:8080` in a browser.
