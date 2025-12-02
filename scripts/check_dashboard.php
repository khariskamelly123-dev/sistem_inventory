<?php
$headers = @get_headers('http://127.0.0.1:8000/dashboard', 1);
if ($headers === false) {
    echo "Request failed\n";
    exit(1);
}
if (isset($headers[0])) {
    echo $headers[0] . PHP_EOL;
}
if (isset($headers['Location'])) {
    if (is_array($headers['Location'])) {
        echo 'Location: ' . end($headers['Location']) . PHP_EOL;
    } else {
        echo 'Location: ' . $headers['Location'] . PHP_EOL;
    }
}
