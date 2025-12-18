<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('WebCrypto Demo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <a href="{{ route('security.index') }}" class="text-blue-600 hover:text-blue-900">&larr; Back to Security Utilities</a>
                    </div>

                    <h3 class="text-lg font-medium mb-4">WebCrypto API Demo</h3>
                    <p class="text-gray-600 mb-6">This demo shows how to perform client-side encryption and decryption using the WebCrypto API.</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="text-md font-medium mb-2">Input</h4>
                            <textarea id="inputText" rows="4" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Enter text to encrypt...">Hello, this is a secret message!</textarea>
                            <button id="encryptBtn" class="mt-2 inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Encrypt
                            </button>
                        </div>

                        <div>
                            <h4 class="text-md font-medium mb-2">Output</h4>
                            <textarea id="outputText" rows="4" class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" placeholder="Encrypted/Decrypted text will appear here..." readonly></textarea>
                            <button id="decryptBtn" class="mt-2 inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 focus:bg-green-700 active:bg-green-800 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Decrypt
                            </button>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h4 class="text-md font-medium mb-2">Status</h4>
                        <div id="status" class="p-4 bg-gray-100 rounded-md">
                            Ready to encrypt/decrypt. Click the buttons above to start.
                        </div>
                    </div>

                    <div class="mt-6">
                        <h4 class="text-md font-medium mb-2">How It Works</h4>
                        <ul class="list-disc list-inside text-gray-600">
                            <li>This demo uses the WebCrypto API available in modern browsers</li>
                            <li>Encryption is performed entirely in your browser - no data is sent to any server</li>
                            <li>We use AES-GCM encryption with a 256-bit key</li>
                            <li>The key is generated randomly each time you reload the page</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/webcrypto-demo.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize the demo
            const demo = new WebCryptoDemo();
            let encryptedData = null;
            
            // Generate a key when the page loads
            demo.generateKey().then(() => {
                document.getElementById('status').innerHTML = 'Ready! Key generated successfully.';
            }).catch(error => {
                document.getElementById('status').innerHTML = 'Error generating key: ' + error.message;
            });
            
            // Encrypt button handler
            document.getElementById('encryptBtn').addEventListener('click', async function() {
                const inputText = document.getElementById('inputText').value;
                
                if (!inputText) {
                    document.getElementById('status').innerHTML = 'Please enter some text to encrypt.';
                    return;
                }
                
                try {
                    document.getElementById('status').innerHTML = 'Encrypting...';
                    encryptedData = await demo.encryptData(inputText);
                    document.getElementById('outputText').value = encryptedData;
                    document.getElementById('status').innerHTML = 'Encryption successful!';
                } catch (error) {
                    document.getElementById('status').innerHTML = 'Error encrypting: ' + error.message;
                }
            });
            
            // Decrypt button handler
            document.getElementById('decryptBtn').addEventListener('click', async function() {
                if (!encryptedData) {
                    document.getElementById('status').innerHTML = 'Please encrypt some data first.';
                    return;
                }
                
                try {
                    document.getElementById('status').innerHTML = 'Decrypting...';
                    const decryptedData = await demo.decryptData(encryptedData);
                    document.getElementById('outputText').value = decryptedData;
                    document.getElementById('status').innerHTML = 'Decryption successful!';
                } catch (error) {
                    document.getElementById('status').innerHTML = 'Error decrypting: ' + error.message;
                }
            });
        });
    </script>
</x-app-layout>