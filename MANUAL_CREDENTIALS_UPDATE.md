# Manual Credentials Update Guide

If the automated script doesn't work, you can manually update your credentials:

## Step 1: Get Google Credentials

1. Go to https://console.developers.google.com/
2. Create a new project or select an existing one
3. Enable the Google+ API
4. Go to "Credentials" in the left sidebar
5. Click "Create Credentials" and select "OAuth client ID"
6. Choose "Web application" as the application type
7. Set the authorized redirect URI to: `http://localhost/auth/google/callback`
8. Click "Create"
9. Copy the Client ID and Client Secret

## Step 2: Update Your .env File Manually

1. Open your [.env](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/.env) file in a text editor
2. Find these lines:
   ```
   # Socialite Providers
   GOOGLE_CLIENT_ID=
   GOOGLE_CLIENT_SECRET=
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
   ```

3. Replace the empty values with your actual credentials:
   ```
   # Socialite Providers
   GOOGLE_CLIENT_ID=your_actual_google_client_id_here
   GOOGLE_CLIENT_SECRET=your_actual_google_client_secret_here
   GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
   ```

4. Save the file

## Step 3: Clear Cache and Restart

1. Run [clear-cache.bat](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/clear-cache.bat)
2. Restart your server
3. Test Google login again

## Example of What It Should Look Like

After updating, your Google credentials section should look something like this (with your actual values):

```
# Socialite Providers
GOOGLE_CLIENT_ID=1234567890-example.googleusercontent.com
GOOGLE_CLIENT_SECRET=G0oG1eSecr3tK3yHere
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

**Important Notes:**
- Do NOT include the quotes around your credentials
- Do NOT include any spaces before or after the equals sign
- Make sure there are no extra characters or typos in your credentials