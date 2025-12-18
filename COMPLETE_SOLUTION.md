# Complete Solution for Google Login Error

## The Problem
You're getting the error "Missing required parameter: client_id" because your Google credentials are not set in the [.env](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/.env) file.

## The Solution

### Step 1: Get Your Google Credentials

1. Go to https://console.developers.google.com/
2. Sign in with your Google account
3. Create a new project or select an existing one
4. Enable the Google+ API (if prompted)
5. Go to "Credentials" in the left sidebar
6. Click "Create Credentials" and select "OAuth client ID"
7. If prompted to configure the OAuth consent screen, do so:
   - Set User Type to "External"
   - Enter an App name (e.g., "My Store App")
   - Save the consent screen
8. Choose "Web application" as the application type
9. Give it a name (e.g., "My Store App")
10. Set the authorized redirect URI to: `http://localhost/auth/google/callback`
11. Click "Create"
12. Copy the Client ID and Client Secret - you'll need these

### Step 2: Update Your .env File

Open your [.env](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/.env) file and find these lines:

```
# Socialite Providers
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

Replace the empty values with your actual credentials:

```
# Socialite Providers
GOOGLE_CLIENT_ID=your_actual_google_client_id_here
GOOGLE_CLIENT_SECRET=your_actual_google_client_secret_here
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### Step 3: Clear Cache and Restart

1. Run [clear-cache.bat](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/clear-cache.bat)
2. Restart your server
3. Test Google login again

### Example of What It Should Look Like

After updating with real credentials, your [.env](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/.env) file should look something like this:

```
# Socialite Providers
GOOGLE_CLIENT_ID=1234567890-example.googleusercontent.com
GOOGLE_CLIENT_SECRET=G0oG1eSecr3tK3yHere
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

### Troubleshooting

If you still get errors after updating:

1. Make sure there are no extra spaces around the equals sign
2. Make sure there are no quotes around the credentials
3. Run [clear-cache.bat](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/clear-cache.bat) again
4. Restart your server completely

## Need Help Getting Credentials?

If you're having trouble getting Google credentials:

1. Make sure you're logged into a Google account
2. Make sure you've verified your email address
3. Make sure you've set up the OAuth consent screen correctly
4. Make sure the redirect URI exactly matches: `http://localhost/auth/google/callback`

The error will disappear once you add your actual Google Client ID and Secret to the [.env](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/.env) file.