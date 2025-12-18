# Manual Guide to Update Google Credentials in .env File

## Current State (Lines 60-63)
```
# Socialite Providers
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

## After Update (Example)
```
# Socialite Providers
GOOGLE_CLIENT_ID=1234567890-example.googleusercontent.com
GOOGLE_CLIENT_SECRET=G0oG1eSecr3tK3yHere
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

## Step-by-Step Instructions

1. **Open your [.env](file:///c%3A/Users/Administrator/OneDrive/Desktop/store/store/.env) file** in a text editor (like Notepad)

2. **Find lines 61-62**:
   ```
   GOOGLE_CLIENT_ID=
   GOOGLE_CLIENT_SECRET=
   ```

3. **Replace the empty values** with your actual Google credentials:
   - After `GOOGLE_CLIENT_ID=` add your actual Client ID
   - After `GOOGLE_CLIENT_SECRET=` add your actual Client Secret

4. **Example of what it should look like**:
   ```
   GOOGLE_CLIENT_ID=1234567890-example.googleusercontent.com
   GOOGLE_CLIENT_SECRET=G0oG1eSecr3tK3yHere
   ```

5. **Important formatting rules**:
   - Do NOT include quotes around the values
   - Do NOT include extra spaces before or after the equals sign
   - Make sure there are no typos in your credentials

6. **Save the file**

7. **Run clear-cache.bat**

8. **Restart your server**

9. **Test Google login again**

## Common Mistakes to Avoid

❌ `GOOGLE_CLIENT_ID="1234567890-example.googleusercontent.com"` (No quotes)
❌ `GOOGLE_CLIENT_ID = 1234567890-example.googleusercontent.com` (No spaces around =)
❌ `GOOGLE_CLIENT_ID=1234567890- example.googleusercontent.com` (No spaces in the value)

✅ `GOOGLE_CLIENT_ID=1234567890-example.googleusercontent.com` (Correct)