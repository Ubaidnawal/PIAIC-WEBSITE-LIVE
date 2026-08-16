<?php
/*
 * Gmail App Password Setup:
 * 1. Go to https://myaccount.google.com/apppasswords (requires 2FA enabled)
 * 2. Generate a new app password for "Mail"
 * 3. Copy the 16-character password (looks like: abcd efgh ijkl mnop)
 * 4. Paste it below between the single quotes
 *
 * NOTE: Your regular Gmail password will NOT work here.
 *       You MUST use an App Password generated from the link above.
 */
define('GMAIL_APP_PASSWORD', ''); // <-- Paste your 16-char app password here
define('SMTP_DEBUG', false);      // Set to true for troubleshooting
