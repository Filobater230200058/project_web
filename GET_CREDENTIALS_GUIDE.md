# How to Get Social Login Credentials

## Google Credentials

1. Go to https://console.developers.google.com/
2. Create a new project or select an existing one
3. Enable the Google+ API
4. Go to "Credentials" in the left sidebar
5. Click "Create Credentials" and select "OAuth client ID"
6. Choose "Web application" as the application type
7. Set the authorized redirect URI to: `http://localhost/auth/google/callback`
8. Click "Create"
9. Copy the Client ID and Client Secret

## LinkedIn Credentials

1. Go to https://www.linkedin.com/developers/
2. Click "Create App"
3. Fill in the required information
4. In the "Auth" tab, add the redirect URL: `http://localhost/auth/linkedin/callback`
5. Copy the Client ID and Client Secret

## Microsoft Credentials

1. Go to https://portal.azure.com/
2. Navigate to "Azure Active Directory" > "App registrations"
3. Click "New registration"
4. Give your app a name
5. Set the redirect URI to: `http://localhost/auth/microsoft/callback` (Web platform)
6. Click "Register"
7. Copy the Application (client) ID
8. Go to "Certificates & secrets" to create a client secret
9. Copy the client secret

## After Getting Credentials

Replace the empty values in your .env file with your actual credentials:

```
# Socialite Providers
GOOGLE_CLIENT_ID=your_actual_google_client_id_here
GOOGLE_CLIENT_SECRET=your_actual_google_client_secret_here

LINKEDIN_CLIENT_ID=your_actual_linkedin_client_id_here
LINKEDIN_CLIENT_SECRET=your_actual_linkedin_client_secret_here

MICROSOFT_CLIENT_ID=your_actual_microsoft_client_id_here
MICROSOFT_CLIENT_SECRET=your_actual_microsoft_client_secret_here
```

After updating the .env file:
1. Run clear-cache.bat
2. Restart your server
3. Test the social login buttons again