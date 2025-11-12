echo "<?php
function generate_password(\$length = 8) {
    \$chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    \$password = '';
    for (\$i = 0; \$i < \$length; \$i++) {
        \$password .= \$chars[random_int(0, strlen(\$chars) - 1)];
    }
    return \$password;
}

echo 'Generated password: ' . generate_password();
?>" > index.php
