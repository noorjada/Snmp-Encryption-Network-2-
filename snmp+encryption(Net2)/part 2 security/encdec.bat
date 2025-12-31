@echo off
REM OpenSSL Encryption and Decryption Batch Script
REM Usage: encdec <filename> <yourname>
REM Example: encdec test.txt yazan

REM Check if correct number of arguments provided
if "%~1"=="" (
    echo Error: Missing filename argument
    echo Usage: encdec ^<filename^> ^<yourname^>
    exit /b 1
)

if "%~2"=="" (
    echo Error: Missing name argument
    echo Usage: encdec ^<filename^> ^<yourname^>
    exit /b 1
)

REM Set variables
set FILENAME=%~1
set YOURNAME=%~2
set KEYFILE=%YOURNAME%key.hex
set ENCFILE=%FILENAME%.enc
set HASHFILE=%FILENAME%.sha256
set DECFILE=%FILENAME%.dec
set DECHASHFILE=%FILENAME%.dec.sha256

echo ========================================
echo OpenSSL Encryption/Decryption Script
echo ========================================
echo File: %FILENAME%
echo Name: %YOURNAME%
echo ========================================

REM Step 1: Generate a 32-byte shared key
echo.
echo Step 1: Generating 32-byte shared key...
openssl rand -hex 32 > %KEYFILE%
if errorlevel 1 (
    echo Error: Failed to generate key
    exit /b 1
)
echo Key saved to: %KEYFILE%

REM Step 2: Encrypt the file with AES-256-CBC
echo.
echo Step 2: Encrypting file...
openssl enc -aes-256-cbc -pbkdf2 -in %FILENAME% -out %ENCFILE% -pass file:%KEYFILE%
if errorlevel 1 (
    echo Error: Failed to encrypt file
    exit /b 1
)
echo Encrypted file saved to: %ENCFILE%

REM Step 3: Compute hash of original file
echo.
echo Step 3: Computing SHA-256 hash of original file...
openssl dgst -sha256 -binary %FILENAME% > %HASHFILE%
if errorlevel 1 (
    echo Error: Failed to compute hash
    exit /b 1
)
echo Hash saved to: %HASHFILE%

REM Step 4: Decrypt the file
echo.
echo Step 4: Decrypting file...
openssl enc -aes-256-cbc -d -pbkdf2 -in %ENCFILE% -out %DECFILE% -pass file:%KEYFILE%
if errorlevel 1 (
    echo Error: Failed to decrypt file
    exit /b 1
)
echo Decrypted file saved to: %DECFILE%

REM Step 5: Compare original file with decrypted file
echo.
echo Step 5: Comparing original and decrypted files...
FC.exe /B %FILENAME% %DECFILE%
if errorlevel 1 (
    echo Warning: Files are different!
) else (
    echo Success: Files are identical!
)

REM Step 6: Compute hash of decrypted file
echo.
echo Step 6: Computing SHA-256 hash of decrypted file...
openssl dgst -sha256 -binary %DECFILE% > %DECHASHFILE%
if errorlevel 1 (
    echo Error: Failed to compute decrypted file hash
    exit /b 1
)
echo Hash saved to: %DECHASHFILE%

REM Step 7: Compare original hash with decrypted file hash
echo.
echo Step 7: Comparing hash files...
FC.exe /B %HASHFILE% %DECHASHFILE%
if errorlevel 1 (
    echo Warning: Hashes are different!
) else (
    echo Success: Hashes are identical!
)

echo.
echo ========================================
echo Script completed successfully!
echo ========================================
echo.
echo Generated files:
echo   - %KEYFILE% (encryption key)
echo   - %ENCFILE% (encrypted file)
echo   - %HASHFILE% (original file hash)
echo   - %DECFILE% (decrypted file)
echo   - %DECHASHFILE% (decrypted file hash)
echo ========================================