/**
 * WebCrypto API Demo for Client-Side Encryption/Decryption
 * This demonstrates how to perform cryptographic operations in the browser
 */

class WebCryptoDemo {
    constructor() {
        this.key = null;
    }

    // Generate a key for encryption/decryption
    async generateKey() {
        try {
            this.key = await window.crypto.subtle.generateKey(
                {
                    name: "AES-GCM",
                    length: 256,
                },
                true,
                ["encrypt", "decrypt"]
            );
            console.log("Key generated successfully");
            return this.key;
        } catch (error) {
            console.error("Error generating key:", error);
            throw error;
        }
    }

    // Encrypt data using AES-GCM
    async encryptData(data) {
        if (!this.key) {
            throw new Error("Key not generated. Call generateKey() first.");
        }

        try {
            // Convert string to ArrayBuffer
            const encoder = new TextEncoder();
            const dataBuffer = encoder.encode(data);

            // Generate a random IV
            const iv = window.crypto.getRandomValues(new Uint8Array(12));

            // Encrypt the data
            const encryptedBuffer = await window.crypto.subtle.encrypt(
                {
                    name: "AES-GCM",
                    iv: iv,
                },
                this.key,
                dataBuffer
            );

            // Combine IV and encrypted data
            const combinedBuffer = new Uint8Array(iv.length + encryptedBuffer.byteLength);
            combinedBuffer.set(iv, 0);
            combinedBuffer.set(new Uint8Array(encryptedBuffer), iv.length);

            // Convert to base64 for easy handling
            const encryptedBase64 = btoa(String.fromCharCode(...combinedBuffer));
            
            console.log("Data encrypted successfully");
            return encryptedBase64;
        } catch (error) {
            console.error("Error encrypting data:", error);
            throw error;
        }
    }

    // Decrypt data using AES-GCM
    async decryptData(encryptedData) {
        if (!this.key) {
            throw new Error("Key not generated. Call generateKey() first.");
        }

        try {
            // Convert base64 to ArrayBuffer
            const binaryString = atob(encryptedData);
            const bytes = new Uint8Array(binaryString.length);
            for (let i = 0; i < binaryString.length; i++) {
                bytes[i] = binaryString.charCodeAt(i);
            }

            // Extract IV and encrypted data
            const iv = bytes.slice(0, 12);
            const encryptedBuffer = bytes.slice(12).buffer;

            // Decrypt the data
            const decryptedBuffer = await window.crypto.subtle.decrypt(
                {
                    name: "AES-GCM",
                    iv: iv,
                },
                this.key,
                encryptedBuffer
            );

            // Convert ArrayBuffer to string
            const decoder = new TextDecoder();
            const decryptedData = decoder.decode(decryptedBuffer);
            
            console.log("Data decrypted successfully");
            return decryptedData;
        } catch (error) {
            console.error("Error decrypting data:", error);
            throw error;
        }
    }

    // Export key for storage/transmission
    async exportKey() {
        if (!this.key) {
            throw new Error("Key not generated. Call generateKey() first.");
        }

        try {
            const exported = await window.crypto.subtle.exportKey(
                "jwk",
                this.key
            );
            console.log("Key exported successfully");
            return exported;
        } catch (error) {
            console.error("Error exporting key:", error);
            throw error;
        }
    }

    // Import key from JWK format
    async importKey(keyData) {
        try {
            this.key = await window.crypto.subtle.importKey(
                "jwk",
                keyData,
                {
                    name: "AES-GCM",
                },
                true,
                ["encrypt", "decrypt"]
            );
            console.log("Key imported successfully");
            return this.key;
        } catch (error) {
            console.error("Error importing key:", error);
            throw error;
        }
    }
}

// Demo function to show how to use the WebCryptoDemo class
async function runDemo() {
    console.log("WebCrypto API Demo Started");

    try {
        const demo = new WebCryptoDemo();
        
        // Generate a key
        await demo.generateKey();
        
        // Data to encrypt
        const originalData = "Hello, this is a secret message!";
        console.log("Original data:", originalData);
        
        // Encrypt the data
        const encryptedData = await demo.encryptData(originalData);
        console.log("Encrypted data:", encryptedData);
        
        // Decrypt the data
        const decryptedData = await demo.decryptData(encryptedData);
        console.log("Decrypted data:", decryptedData);
        
        // Verify that decryption was successful
        if (originalData === decryptedData) {
            console.log("Encryption/Decryption successful!");
        } else {
            console.error("Encryption/Decryption failed!");
        }
        
        // Export and import key demo
        const exportedKey = await demo.exportKey();
        console.log("Exported key:", exportedKey);
        
        // Create a new demo instance and import the key
        const demo2 = new WebCryptoDemo();
        await demo2.importKey(exportedKey);
        
        // Encrypt with first instance and decrypt with second instance
        const encryptedData2 = await demo.encryptData("Another secret message");
        const decryptedData2 = await demo2.decryptData(encryptedData2);
        console.log("Cross-instance decryption:", decryptedData2);
        
    } catch (error) {
        console.error("Demo failed:", error);
    }
    
    console.log("WebCrypto API Demo Completed");
}

// Run the demo when the page loads
// document.addEventListener('DOMContentLoaded', runDemo);

// Export the class for use in other scripts
window.WebCryptoDemo = WebCryptoDemo;
window.runWebCryptoDemo = runDemo;