# Security Utility Documentation

This Laravel application provides a comprehensive security utility with both server-side and client-side cryptographic capabilities.

## Features

### Server-Side Security (OpenSSL)

1. **File Encryption/Decryption**
   - AES-256-CBC encryption with password-based keys
   - Secure random IV generation for each encryption operation
   - Downloadable encrypted/decrypted files

2. **Digital Signatures**
   - RSA-based digital signatures using private/public key pairs
   - Support for password-protected private keys
   - Signature verification to ensure file authenticity

### Client-Side Security (WebCrypto API)

1. **Browser-Based Encryption/Decryption**
   - AES-GCM encryption directly in the browser
   - No data leaves the client - maximum privacy
   - Modern cryptographic standards

## Usage

### Server-Side Utilities

Navigate to the "Security" section in the navigation menu to access:

1. **File Encryption**
   - Select a file and enter a password
   - Download the encrypted `.enc` file

2. **File Decryption**
   - Upload an encrypted `.enc` file
   - Enter the password used for encryption
   - Download the decrypted original file

3. **Digital Signature**
   - Select a file to sign
   - Upload your private key (and password if protected)
   - Download the generated `.sig` signature file

4. **Signature Verification**
   - Upload the original file
   - Upload the public key
   - Upload the signature file
   - See verification results

### Client-Side Utilities (WebCrypto Demo)

The WebCrypto demo demonstrates browser-based encryption without sending data to the server:

1. Enter text in the input box
2. Click "Encrypt" to encrypt the text in your browser
3. Click "Decrypt" to decrypt the text in your browser
4. All operations happen locally in your browser

## Technical Implementation

### Server-Side (PHP/OpenSSL)

- Uses Laravel framework with built-in OpenSSL functions
- AES-256-CBC for symmetric encryption
- RSA for asymmetric digital signatures
- Secure temporary file handling

### Client-Side (JavaScript/WebCrypto)

- Uses the WebCrypto API available in modern browsers
- AES-GCM for symmetric encryption
- All operations performed in the browser
- No server communication for cryptographic operations

## Requirements

- PHP 7.4 or higher
- OpenSSL extension enabled
- Modern web browser supporting WebCrypto API (Chrome, Firefox, Safari, Edge)

## Security Notes

- Always use strong passwords for encryption
- Keep private keys secure and never share them
- The WebCrypto demo generates a new key each time the page loads
- Server-side operations securely delete temporary files after download