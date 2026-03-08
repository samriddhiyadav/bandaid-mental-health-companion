# Deployment Guide (BandAid)

BandAid is a PHP + MySQL application.

## Recommended Quick Deploy: Railway

1. Push repository to GitHub.
2. Create Railway app service for PHP.
3. Add MySQL database service.
4. Configure env vars from `.env.example`.
5. Import `docs/schema.sql`.
6. Deploy and validate mood/dashboard/game/quiz flows.

## Alternative: Render

- Deploy PHP web service.
- Attach managed MySQL.
- Configure same env variables.

## Post-Deploy Checklist

- DB connection and migrations
- Session/cookie behavior under HTTPS
- Mood logging and retrieval
- emergency helpline data availability
