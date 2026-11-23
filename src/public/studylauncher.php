<?php
// SPDX-License-Identifier: GPL-3.0-or-later

require_once "../Includes/bootstrap.php"; // initialize application

use Aprelendo\AuthGuard;

$user = AuthGuard::requirePageUser();

require_once PUBLIC_PATH . "head.php";
require_once PUBLIC_PATH . "header.php";

$lingobot_configured = !empty($user->google_ai_studio_token);

$ai_card_border_class = $lingobot_configured
    ? "border-success"
    : "border-secondary";
$ai_card_text_bg_class = $lingobot_configured
    ? "text-bg-success"
    : "text-bg-secondary";
$ai_button_class = $lingobot_configured ? "btn-success" : "btn-secondary";
$nuance_card_border_class = $lingobot_configured
    ? "border-info"
    : "border-secondary";
$nuance_card_text_bg_class = $lingobot_configured
    ? "text-bg-info"
    : "text-bg-secondary";
$nuance_button_class = $lingobot_configured
    ? "btn-info text-dark"
    : "btn-secondary text-light";
?>

<div class="container mtb d-flex flex-grow-1 flex-column">
    <div class="row">
        <div class="col-sm-12">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/texts">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="active">Study</span>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="col-sm-12">
            <main>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body">
                                <h5 class="card-title mb-2">Choose how you want to study today</h5>
                                <p class="mb-0 text-secondary">Pick a mode below to practice the words saved in
                                    your library.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                    <div class="col">
                        <div class="card h-100 border-primary shadow-sm">
                            <div class="card-header bg-gradient text-bg-primary d-flex align-items-center">
                                <span class="bi bi-card-text me-2"></span>
                                Classic Flashcards
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Prioritize Active Recall</h5>
                                <p class="card-text">Begin by recalling the word's meaning before viewing the example
                                    sentences. After reviewing the context, checking definitions (if needed), rate your
                                    confidence in your recall.</p>
                                <ul class="small text-start ps-3">
                                    <li><b>Benefits</b>: Ensures honest recall by forcing retrieval before context is
                                        revealed.</li>
                                    <li><b>Drawbacks</b>: Minimal writing/production practice; high risk of "skimming"
                                        or rushing through review.</li>
                                </ul>
                                <div class="mt-auto d-grid">
                                    <a href="/study" class="btn btn-primary">
                                        Start Classic Flashcards
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 border-warning shadow-sm">
                            <div class="card-header bg-gradient text-bg-warning d-flex align-items-center">
                                <span class="bi bi-keyboard me-2"></span>
                                Fill in the Blanks (Cloze)
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Reconstruct the Expression</h5>
                                <p class="card-text">
                                    Unscramble the hint to complete the blank. Each word in the expression
                                    is scrambled but <b>retains its original first letter and position</b> to guide you.
                                </p>
                                <ul class="small text-start ps-3">
                                    <li>
                                        <b>Benefits</b>: Reinforces spelling and active recall of the specific
                                        expression without the complexity of full sentence building.
                                    </li>
                                    <li>
                                        <b>Drawbacks</b>: Highly focused on vocabulary; provides less practice
                                        with broader grammar and sentence structure.
                                    </li>
                                </ul>
                                <div class="mt-auto d-grid">
                                    <a href="/studycloze" class="btn btn-warning text-dark">
                                        Start Cloze Flaschards
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 <?php echo $ai_card_border_class; ?> shadow-sm">
                            <div class="card-header bg-gradient <?php echo $ai_card_text_bg_class; ?> d-flex align-items-center">
                                <span class="bi bi-stars me-2"></span>
                                AI Feedback Writing (Lingobot)
                                <?php if (!$lingobot_configured): ?>
                                    <span class="bi bi-lock-fill ms-auto text-warning"
                                        title="Configure Lingobot in your profile to use this feature"></span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Produce Full Sentences</h5>
                                <p class="card-text">Practice your learned vocabulary with a complete answer challenge.
                                    Get instant feedback from Lingobot with suggestions for natural language
                                    improvement.</p>
                                <ul class="small text-start ps-3">
                                    <li><b>Benefits</b>: Converts passive vocabulary into active, usable knowledge
                                        with high-quality, immediate feedback.</li>
                                    <li><b>Drawbacks</b>: The most demanding mode; requires the highest effort and
                                        results in a slower, more deliberate pace. Also, AI can make mistakes,
                                        so use with care.</li>
                                </ul>
                                <div class="mt-auto d-grid">
                                    <?php if ($lingobot_configured): ?>
                                        <a href="/studyai" class="btn btn-success text-light">
                                            Start AI Writing Feedback
                                        </a>
                                    <?php else: ?>
                                        <a href="/userprofile"
                                            class="btn <?php echo $ai_button_class; ?> text-light position-relative"
                                            title="Configure Lingobot in your profile to use this feature">
                                            Configure Lingobot
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="card h-100 <?php echo $nuance_card_border_class; ?> shadow-sm">
                            <div class="card-header bg-gradient <?php echo $nuance_card_text_bg_class; ?> d-flex align-items-center">
                                <span class="bi bi-intersect me-2"></span>
                                Nuance Battle
                                <?php if (!$lingobot_configured): ?>
                                    <span class="bi bi-lock-fill ms-auto text-warning"
                                        title="Configure Lingobot in your profile to use this feature"></span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Compare Similar Words</h5>
                                <p class="card-text">
                                    Build sets of words that are easy to confuse, then practice choosing the best fit
                                    for subtle differences in meaning.
                                </p>
                                <ul class="small text-start ps-3">
                                    <li><b>Benefits</b>: Targets confusing near-synonyms directly and makes fine
                                        distinctions easier to notice.</li>
                                    <li><b>Drawbacks</b>: Requires pre-made word sets to start playing.</li>
                                </ul>
                                <div class="mt-auto d-grid">
                                    <?php if ($lingobot_configured): ?>
                                        <a href="/studynuance" class="btn <?php echo $nuance_button_class; ?>">
                                            Open Nuance Battle
                                        </a>
                                    <?php else: ?>
                                        <a href="/userprofile"
                                            class="btn <?php echo $nuance_button_class; ?>"
                                            title="Configure Lingobot in your profile to use this feature">
                                            Configure Lingobot
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</div>

<?php require_once "footer.php"; ?>
