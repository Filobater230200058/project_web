<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;

class SecurityController extends Controller
{
    public function index()
    {
        return view('security.index');
    }

    /**
     * Serve the WebCrypto demo page
     */
    public function webCryptoDemo()
    {
        return view('security.webcrypto-demo');
    }

    /**
     * Show the encryption form
     */
    public function showEncryptForm()
    {
        return view('security.encrypt');
    }

    /**
     * Encrypt a file
     */
    public function encrypt(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'password' => 'required|string|min:6',
        ]);

        try {
            $file = $request->file('file');
            $password = $request->input('password');
            
            // Read file content
            $fileContent = file_get_contents($file->getPathname());
            
            // Generate a random IV
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('AES-256-CBC'));
            
            // Encrypt the file content
            $encryptedData = openssl_encrypt($fileContent, 'AES-256-CBC', $password, 0, $iv);
            
            if ($encryptedData === false) {
                throw new \Exception('Encryption failed');
            }
            
            // Combine IV and encrypted data
            $encryptedContent = $iv . $encryptedData;
            
            // Generate filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION);
            $encryptedFileName = $originalName . '.enc';
            
            // Store encrypted file temporarily
            $tempPath = 'temp/' . uniqid() . '_' . $encryptedFileName;
            Storage::disk('local')->put($tempPath, $encryptedContent);
            
            // Return the encrypted file for download
            return Response::download(storage_path('app/' . $tempPath), $encryptedFileName)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Encryption failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the decryption form
     */
    public function showDecryptForm()
    {
        return view('security.decrypt');
    }

    /**
     * Decrypt a file
     */
    public function decrypt(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'password' => 'required|string',
        ]);

        try {
            $file = $request->file('file');
            $password = $request->input('password');
            
            // Read encrypted file content
            $encryptedContent = file_get_contents($file->getPathname());
            
            // Extract IV and encrypted data
            $ivLength = openssl_cipher_iv_length('AES-256-CBC');
            $iv = substr($encryptedContent, 0, $ivLength);
            $encryptedData = substr($encryptedContent, $ivLength);
            
            // Decrypt the file content
            $decryptedData = openssl_decrypt($encryptedData, 'AES-256-CBC', $password, 0, $iv);
            
            if ($decryptedData === false) {
                throw new \Exception('Decryption failed. Wrong password or corrupted file.');
            }
            
            // Generate filename
            $originalName = str_replace('.enc', '', $file->getClientOriginalName());
            $decryptedFileName = $originalName;
            
            // Store decrypted file temporarily
            $tempPath = 'temp/' . uniqid() . '_' . $decryptedFileName;
            Storage::disk('local')->put($tempPath, $decryptedData);
            
            // Return the decrypted file for download
            return Response::download(storage_path('app/' . $tempPath), $decryptedFileName)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Decryption failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the signing form
     */
    public function showSignForm()
    {
        return view('security.sign');
    }

    /**
     * Sign a file
     */
    public function sign(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'private_key' => 'required|file',
            'private_key_password' => 'nullable|string',
        ]);

        try {
            $file = $request->file('file');
            $privateKeyFile = $request->file('private_key');
            $privateKeyPassword = $request->input('private_key_password');
            
            // Read file content
            $fileContent = file_get_contents($file->getPathname());
            
            // Read private key
            $privateKeyContent = file_get_contents($privateKeyFile->getPathname());
            $privateKey = openssl_pkey_get_private($privateKeyContent, $privateKeyPassword);
            
            if (!$privateKey) {
                throw new \Exception('Invalid private key or wrong password');
            }
            
            // Generate signature
            openssl_sign($fileContent, $signature, $privateKey, OPENSSL_ALGO_SHA256);
            
            // Free the private key
            openssl_free_key($privateKey);
            
            // Generate signature filename
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $signatureFileName = $originalName . '.sig';
            
            // Store signature temporarily
            $tempPath = 'temp/' . uniqid() . '_' . $signatureFileName;
            Storage::disk('local')->put($tempPath, $signature);
            
            // Return the signature file for download
            return Response::download(storage_path('app/' . $tempPath), $signatureFileName)->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Signing failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the verification form
     */
    public function showVerifyForm()
    {
        return view('security.verify');
    }

    /**
     * Verify a file signature
     */
    public function verify(Request $request)
    {
        $request->validate([
            'file' => 'required|file',
            'public_key' => 'required|file',
            'signature' => 'required|file',
        ]);

        try {
            $file = $request->file('file');
            $publicKeyFile = $request->file('public_key');
            $signatureFile = $request->file('signature');
            
            // Read file content
            $fileContent = file_get_contents($file->getPathname());
            
            // Read public key
            $publicKeyContent = file_get_contents($publicKeyFile->getPathname());
            $publicKey = openssl_pkey_get_public($publicKeyContent);
            
            if (!$publicKey) {
                throw new \Exception('Invalid public key');
            }
            
            // Read signature
            $signature = file_get_contents($signatureFile->getPathname());
            
            // Verify signature
            $result = openssl_verify($fileContent, $signature, $publicKey, OPENSSL_ALGO_SHA256);
            
            // Free the public key
            openssl_free_key($publicKey);
            
            if ($result === 1) {
                return redirect()->back()->with('success', 'Signature is valid!');
            } elseif ($result === 0) {
                return redirect()->back()->withErrors(['error' => 'Signature is invalid!']);
            } else {
                throw new \Exception('Verification error');
            }
            
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Verification failed: ' . $e->getMessage()]);
        }
    }
}