# Data Access and Integration Notes

BandAid uses server-rendered PHP pages with DB helper methods in `includes/db.php`.

## Core Operations

- user/session lookup
- mood entry logging
- AI response retrieval from templates
- helpline retrieval by country/region
- preference updates and therapy session logging

## Recommendation

Split helper functions into dedicated service files (`moodService`, `userService`, `supportService`) for better long-term maintainability.
