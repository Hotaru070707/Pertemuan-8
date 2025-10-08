<?php

function CheckNum($number) {
    if ($number > 1) {
        // Perbaikan: parameter Exception tidak menggunakan named argument 'message'
        throw new Exception("Value must be 1 or below");
    }
    return true;
}

try {
    // Trigger exception
    CheckNum(2);
    echo "Number is valid.";
} catch (Exception $e) {
    // Tangkap dan tampilkan pesan error
    echo "Error: " . $e->getMessage();
}

?>
