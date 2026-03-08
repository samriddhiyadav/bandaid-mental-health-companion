# BandAid - Emotional First Aid Platform

[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](./LICENSE)
[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4.svg)](#tech-stack)
[![Status](https://img.shields.io/badge/status-active-success.svg)](#)

BandAid is a mental wellness web app designed for emotional check-ins, mood journaling, playful stress-relief modules, and AI-assisted supportive responses.

## Problem Statement

Mental health support tools are often either too clinical or too generic. Users need lightweight emotional support interfaces that reduce friction, encourage consistent check-ins, and provide actionable self-regulation tools.

## Solution Overview

BandAid combines:
- mood tracking and journaling
- interactive mini-modules (game/quiz)
- user profile and preference handling
- AI-assisted response templates for context-aware support

## Architecture

```mermaid
graph LR
    U[User] --> UI[index.php + pages/*]
    UI --> APP[PHP Application Layer]
    APP --> DB[(MySQL)]
    APP --> AI[Response Template Engine]
```

## Tech Stack

- **Frontend**: PHP-rendered HTML/CSS/JS
- **Backend**: Core PHP
- **Database**: MySQL via PDO
- **AI Components**: response template logic and mood-adaptive messages
- **Runtime**: XAMPP / Apache + PHP + MySQL

## Features

- Mood entry and emotional journaling
- Personalized response style (serious/sarcastic)
- Wellness game and quiz modules
- Emergency helpline references
- User preference and session handling

## Project Structure

```text
bandaid/
  index.php
  pages/
    dashboard.php
    game.php
    quiz.php
  includes/
    db.php
  assets/
    images/
    js/
  docs/
    schema.sql
    DEPLOYMENT.md
    API.md
    SECURITY.md
  tests/
    README.md
```

## Screenshots

Add screenshots in `docs/screenshots/`:
- `home.png`
- `dashboard.png`
- `game-module.png`
- `quiz-module.png`

## Demo

- **Live URL**: `https://<your-demo-url>`
- **Demo GIF**: `docs/screenshots/demo.gif`

## Installation

1. Clone repository.
2. Copy `.env.example` to `.env` and configure DB settings.
3. Import `docs/schema.sql` in MySQL.
4. Start Apache/MySQL in XAMPP.
5. Open `http://localhost/bandaid`.

## Usage

1. Start session from home page.
2. Record mood entries.
3. Explore quiz/game therapeutic modules.
4. Review and adjust user preferences.

## API / Data Notes

BandAid is primarily server-rendered and DB-driven. Data-access helpers are defined in `includes/db.php`.

## Deployment Plan

Fastest deploy path:
- PHP app on **Railway** or **Render**
- Managed MySQL

Detailed steps: [docs/DEPLOYMENT.md](./docs/DEPLOYMENT.md)

## Security Notes

See [docs/SECURITY.md](./docs/SECURITY.md) for hardening checklist and privacy-oriented recommendations.

## Future Improvements

- Add background job for mood trend analysis.
- Add automated tests for mood and preference flows.
- Add stricter request validation and CSRF checks everywhere.
- Add observability for error and engagement metrics.
- Add accessibility audit and remediation pass.

## Contributing

See [CONTRIBUTING.md](./CONTRIBUTING.md).

## License

MIT License - see [LICENSE](./LICENSE).
