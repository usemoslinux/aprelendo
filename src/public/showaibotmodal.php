<?php
// SPDX-License-Identifier: GPL-3.0-or-later

require_once '../Includes/bootstrap.php'; // initialize application

use Aprelendo\AuthGuard;

$user = AuthGuard::requirePageUser();

$has_google_token = !empty($user->google_ai_studio_token);
?>

<!-- AI Bot Text Modal -->
<div class="modal fade" id="ask-ai-bot-modal" data-keyboard="true" tabindex="-1"
     data-has-google-token="<?php echo $has_google_token ? '1' : '0'; ?>"
     aria-labelledby="ask-ai-bot-modal-label" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ask-ai-bot-modal-label">Ask AI</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <!-- Modal Body -->
            <div class="modal-body">
                <div id="ai-bot-alert-box" class="d-none"></div>
                <!-- Prompt Form -->
                <div id="prompt-form">
                    <form>
                        <!-- Provider Selection -->
                        <div class="mb-3">
                            <label for="ai-provider" class="form-label">Select AI Provider</label>
                            <select class="form-select" id="ai-provider">
                                <option value="lingobot" <?php echo $has_google_token ? 'selected' : 'disabled'; ?>>
                                    Lingobot (Google Gemini)
                                </option>
                                <option value="claude" <?php echo !$has_google_token ? 'selected' : ''; ?>>
                                    Claude
                                </option>
                                <option value="openai">OpenAI</option>
                            </select>
                            <small id="ai-provider-help" class="text-secondary d-block mt-2"></small>
                        </div>

                        <!-- Category Selection -->
                        <div class="mb-3">
                            <label for="prompt-category" class="form-label">Select a Category</label>
                            <select class="form-select" id="prompt-category">
                                <option value="">Choose a category...</option>
                                <option value="synonyms">Synonyms, Antonyms & Nuances</option>
                                <option value="formality">Formal & Informal</option>
                                <option value="context">Context & Regional Usage</option>
                                <option value="practical">Collocations & Idioms</option>
                                <option value="pop">Popular Culture</option>
                                <option value="personalized">Personalized Learning</option>
                            </select>
                        </div>

                        <!-- Prompt Selection -->
                        <div class="mb-3">
                            <label for="prompt-select" class="form-label">Select Prompt</label>
                            <select class="form-select" id="prompt-select" disabled>
                                <option value="">First select a category...</option>
                            </select>
                        </div>

                        <!-- Custom Prompt Textarea -->
                        <div class="mb-3">
                            <label for="custom-prompt" class="form-label">Your Prompt</label>
                            <textarea class="form-control" id="custom-prompt" rows="6"></textarea>
                        </div>
                    </form>
                </div>

                <!-- AI Answer Section -->
                <div id="ai-answer" class="d-none">
                    <!-- AI's response will be rendered here -->
                    <div id="ai-answer-content" tabindex="0" role="region"
                        aria-label="Lingobot response" aria-busy="false"></div>
                    <small>AI can make mistakes. Use its answers as a reference only.</small>
                </div>
            </div>
            <div class="modal-footer">
                <div id="normal-footer">
                    <button type="button" class="btn btn-link" data-bs-dismiss="modal">Cancel</button>
                    <button id="btn-ask-ai-bot" type="button" class="btn btn-primary">
                        Ask AI
                    </button>
                </div>
                <div id="back-footer" class="d-none">
                    <button id="back-to-form" class="btn btn-primary">Back</button>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="/css/showaibotmodal.css">

<script defer src="/js/showaibotmodal.js"></script>
<script defer src="/js/aibot.js"></script>
<script src="https://cdn.jsdelivr.net/npm/marked@18.2.1/lib/marked.umd.js"
    integrity="sha384-eGsnYqMR1DwKM8Hap0jzlzZulA9iLneQ1yxDuryiYhQd2xn7qVXF+6yXoP7plj95"
    crossorigin="anonymous" defer></script>
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.5.0/dist/purify.min.js"
    integrity="sha384-DOUwTXbuiiQxlONuue5N42674XXDfjIJ/LTPtJMZ2ZV1Ir4NRQ3OnM/yM505YQAc"
    crossorigin="anonymous" defer></script>
