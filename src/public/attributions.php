<?php
// SPDX-License-Identifier: GPL-3.0-or-later

require_once '../Includes/bootstrap.php'; // initialize application

use Aprelendo\Database;
use Aprelendo\User;
use Aprelendo\UserAuth;

$pdo = Database::connection();

require_once PUBLIC_PATH . 'head.php';

$user = new User($pdo);
$user_auth = new UserAuth($user);

if (!$user_auth->isLoggedIn()) {
    require_once PUBLIC_PATH . 'simpleheader.php';
} else {
    require_once PUBLIC_PATH . 'header.php';
}
?>

<div class="container mtb d-flex flex-grow-1 flex-column">
    <div class="row">
        <div class="col-sm-12">
            <nav>
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="/">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <span class="active">Attributions</span>
                    </li>
                </ol>
            </nav>
            <main class="simple-text">
                <section>
                    <h4>Attributions</h4>
                    <p>Aprelendo was built using the following free and open source tools:</p>
                    <ul>
                        <li>
                            <a href="https://nginx.org/" target="_blank" rel="noopener noreferrer">Nginx</a>, by
                            Igor Sysoev
                        </li>
                        <li>
                            <a href="https://php.net/" target="_blank" rel="noopener noreferrer">PHP</a>, by The
                            PHP Group
                        </li>
                        <li>
                            <a href="https://jquery.com/" target="_blank" rel="noopener noreferrer">jQuery</a>,
                            by the jQuery Foundation
                        </li>
                        <li>
                            <a href="https://getbootstrap.com/" target="_blank"
                                rel="noopener noreferrer">Bootstrap</a>, by Bootstrap Team
                        </li>
                        <li>
                            <a href="https://aistudio.google.com/" target="_blank" rel="noopener noreferrer">Google Gemini</a>,
                            for providing the AI model that powers Lingobot's language-tutoring capabilities.
                        </li>
                        <li>
                            <a href="https://github.com/mozilla/readability" target="_blank"
                                rel="noopener noreferrer">Readability</a>, by Mozilla (used to fetch texts from
                            external web sources)
                        </li>
                        <li>
                            <a href="https://github.com/cure53/DOMPurify" target="_blank"
                                rel="noopener noreferrer">DOMPurify</a>, by cure53 (used to sanitize
                            imported web content and rendered Lingobot responses)
                        </li>
                        <li>
                            <a href="https://github.com/markedjs/marked" target="_blank"
                                rel="noopener noreferrer">marked</a>, by marked.js Team (used to render
                            Lingobot's markdown responses)
                        </li>
                        <li>
                            <a href="https://github.com/bazh/subtitles-parser" target="_blank"
                                rel="noopener noreferrer">Subtitles parser</a>, by <a
                                href="https://github.com/bazh" target="_blank" rel="noopener noreferrer">Anton
                                Bazhenov</a> (used to parse offline video subtitles).
                        </li>
                        <li>
                            <a href="https://github.com/intity/epub-js/" target="_blank"
                                rel="noopener noreferrer">epub-js</a>, by Intity (used to render epub files)
                        </li>
                        <li>
                            <a href="https://www.chartjs.org/" target="_blank"
                                rel="noopener noreferrer">Chart.js</a>, by Chart.js Team (used to render
                            statistics charts)
                        </li>
                    </ul>
                    <p>Other attributions:</p>
                    <ul>
                        <li>
                            <a href="https://matomo.org/" target="_blank" rel="noopener noreferrer">Matomo</a>,
                            by Matomo (web analytics platform that provides privacy-focused tracking)
                        </li>
                        <li>
                            <a href="https://icons.getbootstrap.com/" target="_blank" rel="noopener noreferrer">
                                Bootstrap Icons</a>, by Bootstrap Team
                        </li>
                        <li>Flag icons designed by
                            <a href="https://github.com/HatScripts/circle-flags" target="_blank"
                                rel="noopener noreferrer">HatScripts</a>
                        </li>
                        <li>Frequency lists by
                            <a href="https://github.com/hermitdave/FrequencyWords" target="_blank"
                                rel="noopener noreferrer">Hermit Dave</a>
                        </li>
                        <li>Theme based on
                            <a href="https://blacktie.co/demo/solid/index.html" target="_blank"
                                rel="noopener noreferrer">Solid</a>, by
                            <a href="https://blacktie.co/" target="_blank"
                                rel="noopener noreferrer">Blacktie</a>
                        </li>
                        <li>Wallpaper by
                            <a href="https://unsplash.com/photos/MKeQGpkPgwc" target="_blank"
                                rel="noopener noreferrer">JD X</a> from <a href="https://unsplash.com"
                                target="_blank" rel="noopener noreferrer">Unsplash</a>
                        </li>
                    </ul>
                </section>
            </main>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
