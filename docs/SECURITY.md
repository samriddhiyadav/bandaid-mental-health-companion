# Security Checklist

## Risks

- Sensitive emotional data requires privacy-first handling.
- Session misuse can expose user state.
- User-generated text fields must be sanitized consistently.

## Required Hardening

1. Enforce CSRF protection on all mutating forms.
2. Use strict output encoding for all dynamic text.
3. Keep DB errors internal; show generic public errors.
4. Use secure cookies in production (HTTPS only).
5. Restrict logs to avoid storing sensitive raw user content.

## Production

- least-privilege DB user
- HTTPS only
- centralized error logging and alerting
