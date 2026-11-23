<?php
// SPDX-License-Identifier: GPL-3.0-or-later

require_once '../../Includes/bootstrap.php'; // initialize application

use Aprelendo\AuthGuard;
use Aprelendo\AIBot;
use Aprelendo\UserException;

$user = AuthGuard::requireAjaxUser();

header('Content-Type: application/x-ndjson; charset=utf-8');
header('Cache-Control: no-cache');
header('X-Accel-Buffering: no'); // Disable buffering in Nginx
header('Connection: keep-alive');

try {
    if (empty($user->google_ai_studio_token)) {
        throw new UserException('Configure your Google AI Studio API key in your profile to use Lingobot.');
    }
    $prompt = $_POST['prompt'] ?? '';
    if (!is_string($prompt) || !preg_match('//u', $prompt)) {
        throw new UserException('Error: Empty or malformed prompt.');
    }
    $prompt = trim($prompt);
    if ($prompt === '' || preg_match('/\A\s*\z/u', $prompt)) {
        throw new UserException('Please enter a question.');
    }
    if (mb_strlen($prompt) > 4000) {
        throw new UserException('Please keep your question to 4000 characters or fewer.');
    }

    $ai_bot = new AIBot($user->google_ai_studio_token, $user->lang, $user->native_lang);

    // Stream the AI response
    $ai_bot->streamReply($prompt);
} catch (UserException $e) {
    echo json_encode(['type' => 'error', 'message' => $e->getMessage()], JSON_INVALID_UTF8_SUBSTITUTE) . "\n";
    exit;
} catch (Throwable $e) {
    echo json_encode(['type' => 'error', 'message' => 'Unable to get AI response. Please try again.']) . "\n";
    exit;
}
