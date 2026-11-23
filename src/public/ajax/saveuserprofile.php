<?php
// SPDX-License-Identifier: GPL-3.0-or-later

require_once '../../Includes/bootstrap.php'; // initialize application

use Aprelendo\AuthGuard;
use Aprelendo\SecureEncryption;
use Aprelendo\InternalException;
use Aprelendo\UserException;

$user = AuthGuard::requireAjaxUser();

header('Content-Type: application/json; charset=utf-8');
$response = ['success' => false];

if (empty($_POST)) {
    echo json_encode($response);
    exit;
}

try {
    $user_id = $user->id;

    // save user profile information
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $new_password1 = $_POST['newpassword'] ?? '';
    $new_password2 = $_POST['newpassword-confirmation'] ?? '';
    $src_lang = $_POST['src_lang'] ?? '';
    $to_lang = $_POST['to_lang'] ?? '';
    $new_api_key = $_POST['google-ai-studio-token'] ?? '';
    $remove_api_key = $_POST['remove-google-ai-studio-token'] ?? '';
    if (!is_string($new_api_key) || !is_string($remove_api_key)
        || !in_array($remove_api_key, ['', '1'], true)) {
        throw new UserException('Invalid API key settings.');
    }
    $new_api_key = trim($new_api_key);
    if (strlen($new_api_key) > 1024
        || ($new_api_key !== '' && !preg_match('/\A[\x21-\x7E]+\z/', $new_api_key))) {
        throw new UserException('API key must be at most 1024 characters with no whitespace or control characters.');
    }
    if ($remove_api_key === '1' && $new_api_key !== '') {
        throw new UserException('Choose either to replace your API key or remove it, not both.');
    }

    // Never send the saved plaintext key to the browser or re-encrypt it unnecessarily.
    $google_ai_studio_token = $user->google_ai_studio_token;
    if ($remove_api_key === '1') {
        $google_ai_studio_token = '';
    } elseif ($new_api_key !== '') {
        $crypto = new SecureEncryption(ENCRYPTION_KEY);
        $google_ai_studio_token = $crypto->encrypt($new_api_key);
    }

    $user_data = [
        'new_username' => $username,
        'new_email' => $email,
        'password' => $password,
        'new_password' => $new_password1,
        'new_native_lang' => $src_lang,
        'new_lang' => $to_lang,
        'google_ai_studio_token' => $google_ai_studio_token
    ];

    if (empty($new_password1) && empty($new_password2)) {
        if (empty($password) && empty($user->google_id)) {
            throw new UserException('Please enter your current password and try again.');
        }
        
        $user->updateProfile($user_data);
    } else {
        if ($new_password1 !== $new_password2) {
            throw new UserException('Both new passwords should be identical. Please, try again.');
        }

        if (mb_strlen($new_password1) < 8) {
            throw new UserException('New password should be at least 8 characters long. Please, try again.');
        }

        $user->updateProfile($user_data);
    }

    $response = ['success' => true];
    echo json_encode($response);
    exit;
} catch (InternalException | UserException $e) {
    echo $e->getJsonError();
    exit;
} catch (Throwable $e) {
    echo json_encode($response);
    exit;
}
