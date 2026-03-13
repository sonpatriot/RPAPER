# Security Policy

## Reporting a Vulnerability

If you discover a security vulnerability in this project, please do not report it publicly. Instead, contact the developer directly or open a private issue if available.

## Supported Versions

Currently, only the latest version of this rolling paper app is supported for security updates.

## Secure Deployment Recommendations

1. **Production Config**: Always use a strong password for your MySQL database.
2. **File Permissions**: Ensure the `data/` directory (if using SQLite) is not writable by unauthorized users and is protected by `.htaccess`.
3. **HTTPS**: Always serve this application over HTTPS in production to protect message content and user data.
4. **PHP Security**: Disable `display_errors` in your production `php.ini`.
