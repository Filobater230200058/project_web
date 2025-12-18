# Social Login Troubleshooting Guide

## Common Issues and Solutions

### 1. "Failed to login with google" or similar error

**Cause:** Missing or incorrect credentials in the .env file

**Solution:**
1. Make sure you have registered your application with Google
2. Add your credentials to the .env file:
   ```
   GOOGLE_CLIENT_ID=your_actual_google_client_id
   GOOGLE_CLIENT_SECRET=your_actual_google_client_secret
   GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
   ```

### 2. "Class 'Laravel\Socialite\Facades\Socialite' not found"

**Cause:** Socialite package is not installed

**Solution:**
1. Run: `composer require laravel/socialite`
2. Run the refresh-and-test.bat script

### 3. Redirect URI mismatch

**Cause:** The redirect URI in your provider dashboard doesn't match the one in your application

**Solution:**
1. Check your provider's dashboard (Google, LinkedIn, Microsoft)
2. Make sure the redirect URI exactly matches:
   - Google: `http://localhost:8000/auth/google/callback`
   - LinkedIn: `http://localhost:8000/auth/linkedin/callback`
   - Microsoft: `http://localhost:8000/auth/microsoft/callback`

### 4. Database migration issues

**Cause:** The social login columns haven't been added to the users table

**Solution:**
1. Run: `php artisan migrate`
2. Check that the migration for social login columns was executed

## Testing Steps

1. Run `diagnose-socialite.bat` to check installation
2. Run `refresh-and-test.bat` to clear cache and start the server
3. Visit `http://localhost:8000/login`
4. Click on a social login button
5. Check the error message displayed (if any)

## How to Register Your Applications

### Google:
1. Go to https://console.developers.google.com/
2. Create a new project
3. Enable the Google+ API
4. Create OAuth 2.0 credentials
5. Set authorized redirect URI: `http://localhost:8000/auth/google/callback`

### LinkedIn:
1. Go to https://www.linkedin.com/developers/
2. Create a new app
3. In the "Auth" tab, add redirect URL: `http://localhost:8000/auth/linkedin/callback`

### Microsoft:
1. Go to https://portal.azure.com/
2. Navigate to Azure Active Directory > App registrations
3. Create a new registration
4. Add redirect URI: `http://localhost:8000/auth/microsoft/callback` (Web platform)

## Need More Help?

If you're still experiencing issues:

1. Check the detailed error message displayed on the login page
2. Make sure all environment variables are correctly set
3. Clear all caches using the refresh-and-test.bat script
4. Restart the development server