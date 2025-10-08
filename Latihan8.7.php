<?php
// Fungsi dengan pengecualian (Exception)
function checkNum($number) {
    if($number > 1) {
        // Melempar objek Exception jika nilai lebih dari 1
        throw new Exception("Value must be 1 or below. The given value is: " . $number);
    }
    return true;
}

// Blok try...catch untuk mencoba dan menangani pengecualian

try {
    // Mencoba menjalankan fungsi dengan nilai yang akan menyebabkan Exception
    echo "Checking number... <br>";
    checkNum(2); 
    
    // Baris ini tidak akan dieksekusi jika Exception dilempar
    echo "If you see this, the number is fine.";

} catch (Exception $e) {
    // Menangkap dan mengelola Exception jika ada
    echo "Caught exception: " . $e->getMessage() . "<br>";
    echo "Execution continues after the catch block.";
}

?>