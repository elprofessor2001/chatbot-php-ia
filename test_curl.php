<?php
if (function_exists('curl_version')) {
    echo "✅ cURL est activé !";
} else {
    echo "❌ cURL n'est pas activé, active-le dans php.ini";
}
