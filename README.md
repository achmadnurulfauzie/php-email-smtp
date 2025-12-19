# SMTP Email Test - PHP Native Implementation

A lightweight PHP email testing utility using PHPMailer without requiring Composer. This script enables SMTP email configuration testing with environment-based credential management.

## Table of Contents

- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Troubleshooting](#troubleshooting)
- [Security Notes](#security-notes)

---

## Features

- ✓ **No Composer Required** - Manual PHPMailer integration
- ✓ **Environment-Based Configuration** - Secure credential management via `.env` file
- ✓ **SMTP Support** - Compatible with Gmail, Office 365, and custom SMTP servers
- ✓ **Flexible Encryption** - Automatic SSL/TLS detection based on port configuration
- ✓ **Debug Capabilities** - Configurable SMTP debug levels
- ✓ **Professional HTML Templates** - Built-in email body templates
- ✓ **Error Handling** - Comprehensive exception handling and logging

---

## Requirements

### System Requirements

- **PHP Version:** 7.4 or higher
- **Operating System:** Linux, macOS, or Windows with PHP CLI
- **Network:** Outbound SMTP access to your mail server

### Required PHP Extensions

- `openssl` - For SSL/TLS encryption
- `sockets` - For SMTP communication

Verify extensions are enabled:
```bash
php -m | grep -E "openssl|sockets"
```

### File Structure

```
email-test/
├── send-email.php           # Main email sending script
├── config/
│   └── env-loader.php       # Environment variable loader utility
├── phpmailer/
│   ├── PHPMailer.php        # PHPMailer main class
│   ├── SMTP.php             # SMTP protocol handler
│   └── Exception.php        # Exception class
├── .env                     # Environment configuration (local)
├── .env.example             # Environment template
├── .gitignore               # Git ignore rules
└── README.md                # This file
```

---

## Installation

### Step 1: Download PHPMailer

Download the required PHPMailer files into the `phpmailer/` directory:

```bash
cd /home/ubuntu/Code/email-test

# Create phpmailer directory if it doesn't exist
mkdir -p phpmailer

# Download PHPMailer files
wget https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/PHPMailer.php -O phpmailer/PHPMailer.php
wget https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/SMTP.php -O phpmailer/SMTP.php
wget https://raw.githubusercontent.com/PHPMailer/PHPMailer/master/src/Exception.php -O phpmailer/Exception.php
```

Alternatively, copy manually downloaded PHPMailer files:

```bash
cp /path/to/downloaded/PHPMailer.php phpmailer/
cp /path/to/downloaded/SMTP.php phpmailer/
cp /path/to/downloaded/Exception.php phpmailer/
```

### Step 2: Create Config Directory

```bash
mkdir -p config
```

### Step 3: Copy EnvLoader

Ensure `config/env-loader.php` exists with the EnvLoader class implementation.

### Step 4: Setup Environment File

Copy the example environment file:

```bash
cp .env.example .env
```

Edit `.env` with your SMTP credentials:

```bash
nano .env
```

---

## Configuration

### Environment Variables (.env)

Configure your SMTP server settings in the `.env` file:

#### SMTP Configuration

| Variable | Value | Description |
|----------|-------|-------------|
| `SMTP_HOST` | `smtp.gmail.com` | SMTP server hostname |
| `SMTP_PORT` | `465` | SMTP server port (465 for SSL, 587 for STARTTLS) |
| `SMTP_AUTH` | `true` | Enable SMTP authentication |
| `SMTP_USERNAME` | `your-email@gmail.com` | SMTP login username |
| `SMTP_PASSWORD` | `app-password` | SMTP password or app-specific password |
| `SMTP_DEBUG` | `0` | Debug level (0-4) |

#### Sender Configuration

| Variable | Value | Description |
|----------|-------|-------------|
| `MAIL_FROM_EMAIL` | `noreply@example.com` | Sender email address |
| `MAIL_FROM_NAME` | `Your Company` | Sender display name |

#### Recipient Configuration

| Variable | Value | Description |
|----------|-------|-------------|
| `MAIL_TO_EMAIL` | `recipient@example.com` | Recipient email address |
| `MAIL_TO_NAME` | `Recipient Name` | Recipient display name |

### SMTP Server Examples

#### Gmail Configuration

```env
SMTP_HOST=smtp.gmail.com
SMTP_PORT=465
SMTP_AUTH=true
SMTP_USERNAME=your-email@gmail.com
SMTP_PASSWORD=your-16-character-app-password
SMTP_DEBUG=0
```

**Note:** Generate an App Password in your Google Account settings:
1. Go to [Google Account Security](https://myaccount.google.com/security)
2. Enable 2-Step Verification if not already enabled
3. Generate App Password for Mail application
4. Use the generated 16-character password

#### Office 365 Configuration

```env
SMTP_HOST=smtp.office365.com
SMTP_PORT=587
SMTP_AUTH=true
SMTP_USERNAME=your-email@company.com
SMTP_PASSWORD=your-office-365-password
SMTP_DEBUG=0
```

#### Custom SMTP Server

```env
SMTP_HOST=mail.example.com
SMTP_PORT=465
SMTP_AUTH=true
SMTP_USERNAME=username
SMTP_PASSWORD=password
SMTP_DEBUG=0
```

### Debug Levels

| Level | Description |
|-------|-------------|
| `0` | No debugging (production mode) |
| `1` | Show SMTP error messages only |
| `2` | Show SMTP commands and responses |
| `3` | Show SMTP commands, responses, and connection issues |
| `4` | Show all debug information including client output |

For troubleshooting, use `SMTP_DEBUG=2` or higher.

---

## Usage

### Basic Usage

Run the email test script:

```bash
cd /home/ubuntu/Code/email-test
php send-email.php
```

### Expected Output

**Successful Execution:**
```
✓ Email sent successfully
```

**Failed Execution:**
```
✗ Failed to send email
Error: SMTP Error: Could not authenticate.
```

### Testing Workflow

1. **Verify Configuration:**
   ```bash
   cat .env
   ```

2. **Test SMTP Connection:**
   ```bash
   php send-email.php
   ```

3. **Check Recipient Mailbox:**
   - Verify email received in recipient inbox
   - Check subject: `[TEST] SMTP Configuration Test - PHP Native (No Composer)`

4. **Review Debug Output:**
   - Set `SMTP_DEBUG=2` in `.env` for detailed SMTP communication logs
   - Check for authentication errors or connection issues

### Automated Testing Script

Create a test script to verify multiple recipients:

```bash
#!/bin/bash
# test-multiple.sh

RECIPIENTS=(
  "recipient1@example.com"
  "recipient2@example.com"
  "recipient3@example.com"
)

for EMAIL in "${RECIPIENTS[@]}"; do
  echo "Testing: $EMAIL"
  sed -i "s/^MAIL_TO_EMAIL=.*/MAIL_TO_EMAIL=$EMAIL/" .env
  php send-email.php
  sleep 2
done
```

Run with:
```bash
chmod +x test-multiple.sh
./test-multiple.sh
```

---

## Troubleshooting

### Common Issues

#### 1. "SMTP Error: Could not authenticate"

**Cause:** Invalid credentials or authentication failure

**Solution:**
- Verify `SMTP_USERNAME` and `SMTP_PASSWORD` are correct
- For Gmail: Use 16-character App Password, not regular password
- Ensure 2-Step Verification is enabled for Gmail
- Check if SMTP authentication is enabled on server

#### 2. "Network is unreachable"

**Cause:** Firewall blocking SMTP port

**Solution:**
```bash
# Test SMTP port connectivity
telnet smtp.gmail.com 465

# Or using nc (netcat)
nc -zv smtp.gmail.com 465
```

#### 3. "Connection refused"

**Cause:** SMTP server not responding or wrong host

**Solution:**
- Verify `SMTP_HOST` and `SMTP_PORT` are correct
- Check internet connectivity
- Confirm port is not blocked by firewall

#### 4. "OpenSSL Error"

**Cause:** Missing OpenSSL PHP extension

**Solution:**
```bash
# Check if openssl is installed
php -m | grep openssl

# If missing, install:
# Ubuntu/Debian
sudo apt-get install php-openssl

# CentOS/RHEL
sudo yum install php-openssl
```

#### 5. "Failed to parse .env file"

**Cause:** Incorrect `.env` format

**Solution:**
- Remove trailing spaces from lines
- Use `KEY=VALUE` format without quotes (unless needed)
- Ensure no special characters are unescaped
- Verify file encoding is UTF-8

### Enable Debug Mode

For detailed troubleshooting information:

1. Set `SMTP_DEBUG=2` in `.env`
2. Run the script:
   ```bash
   php send-email.php 2>&1 | tee debug.log
   ```
3. Review `debug.log` for SMTP communication details

### Verify PHP Configuration

```bash
# Check PHP configuration
php -i | grep -E "openssl|SMTP|mail"

# Check loaded extensions
php -m | grep -i mail
```

---

## Security Notes

### Critical Security Practices

1. **Never Commit `.env` File**
   - `.env` contains sensitive credentials
   - Ensure `.env` is in `.gitignore`
   - Only `.env.example` should be version controlled

2. **Credential Management**
   - Use application-specific passwords (Gmail App Passwords)
   - Rotate credentials regularly
   - Never share `.env` file
   - Use environment-based configuration in production

3. **File Permissions**
   ```bash
   # Restrict .env file access
   chmod 600 .env
   
   # Ensure phpmailer directory is readable
   chmod 755 phpmailer/
   ```

4. **SMTP Security**
   - Always use SSL/TLS encryption (port 465 or 587)
   - Verify certificate validity
   - Use strong, unique passwords

5. **Email Content**
   - Validate and sanitize user input
   - Use `htmlspecialchars()` for HTML content
   - Avoid embedding sensitive data in email body

### Environment Isolation

For production environments:

```bash
# Set strict permissions
umask 0077
touch .env
chmod 600 .env

# Verify permissions
ls -la .env
```

---

## Support & Additional Resources

- **PHPMailer Documentation:** https://github.com/PHPMailer/PHPMailer
- **Gmail App Passwords:** https://support.google.com/accounts/answer/185833
- **SMTP Port Reference:** https://www.mailgun.com/blog/email/smtp-ports/

---

## License

This project uses PHPMailer which is licensed under LGPL 2.1.

---

**Last Updated:** 2024
**Version:** 1.0
