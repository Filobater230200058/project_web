# Google OAuth Setup for Any Account Login

## Step 1: Create Google OAuth Credentials

1. Go to https://console.developers.google.com/
2. Sign in with any Google account (it can be any account)
3. Create a new project:
   - Click "Select a project" dropdown (top left)
   - Click "New Project"
   - Enter a project name (e.g., "My Store App")
   - Click "Create"

4. Enable the Google+ API:
   - In the left sidebar, click "Library"
   - Search for "Google+ API"
   - Click on it and then click "Enable"

5. Configure OAuth consent screen:
   - In the left sidebar, click "OAuth consent screen"
   - Select "External" (this allows any Google user to login)
   - Click "Create"
   - Fill in the required fields:
     * App name: "My Store App" (or any name)
     * User support email: Your email
     * Developer contact information: Your email
   - Click "Save and Continue"
   - Click "Save and Continue" on Scopes (leave as is)
   - Click "Save and Continue" on Test users (leave as is)
   - Click "Back to Dashboard"

6. Create OAuth 2.0 credentials:
   - In the left sidebar, click "Credentials"
   - Click "Create Credentials" → "OAuth client ID"
   - Application type: "Web application"
   - Name: "My Store App Web Client"
   - Authorized redirect URIs: Add `http://localhost/auth/google/callback`
   - Click "Create"

7. Copy your credentials:
   - Copy the "Client ID"
   - Copy the "Client Secret"

## Step 2: Configure Your App for Any Account Login

To allow login from ANY Google account (not just test users):

1. In the Google Console, go to "OAuth consent screen"
2. Under "Publishing status", click "Publish App"
3. Confirm by clicking "Confirm"
4. This makes your app available to any Google user

## Important Notes

- Setting your app to "External" and publishing it allows ANY Google account to login
- During development, you can test with any account even before publishing
- The redirect URI must exactly match: `http://localhost/auth/google/callback`
- Make sure to use "Web application" type, not "Desktop application"