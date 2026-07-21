

<?php

for ($i = 1; $i <= 100; $i++) {

    if ($i % 3 === 0 && $i % 5 === 0) {
        echo "HACKADEMY<br>";
    } elseif ($i % 3 === 0) {
        echo "PHP<br>";
    } elseif ($i % 5 === 0) {
        echo "JAVASCRIPT<br>";
    } else {
        echo "$i<br>";
    }
}
