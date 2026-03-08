# Architecture Notes

## Modules

- `index.php`: entry and landing UX
- `pages/*`: user-facing feature modules
- `includes/db.php`: DB connection + data helpers
- `assets/*`: frontend scripts, styles, media

## Data Flow

1. User submits mood/interaction input.
2. PHP layer validates and persists data.
3. Response templates and user preferences shape output.
4. Dashboard modules render historical state.
