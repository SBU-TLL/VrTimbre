<?php
// Developer build helper: archive the app into VrTimbre.zip.
// Run from the command line only:  php zip.php
//
// SECURITY: this must never be reachable as a web endpoint. It shell-executes, so as
// a web page any visitor could trigger a full-directory archive (CPU/disk DoS) and
// download a copy of the entire app source. Restrict to CLI.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This is a CLI build helper and is disabled over the web.');
}

shell_exec('zip -r VrTimbre.zip .');
