<?php
echo 'OPENSSL_PKCS1_PSS_PADDING: ';
var_dump(defined('OPENSSL_PKCS1_PSS_PADDING') ? OPENSSL_PKCS1_PSS_PADDING : 'undefined');
echo 'OPENSSL_RSA_PSS_SALTLEN_DIGEST: ';
var_dump(defined('OPENSSL_RSA_PSS_SALTLEN_DIGEST') ? OPENSSL_RSA_PSS_SALTLEN_DIGEST : 'undefined');
echo 'PHP version: ' . PHP_VERSION . PHP_EOL;
echo 'OpenSSL version: ' . OPENSSL_VERSION_TEXT . PHP_EOL;
