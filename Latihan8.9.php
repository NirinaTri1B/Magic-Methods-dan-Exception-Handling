<?php
// Mendefinisikan class custom exception yang mewarisi class dasar Exception
class customException extends Exception {
    public function errorMessage() {
        // Pesan error custom yang diambil dari properti Exception
        // Catatan: Baris dan file akan otomatis disesuaikan dengan lingkungan Anda.
        $errorMsg = 'Error on line ' . $this->getLine() . ' in ' . $this->getFile()
        . ': <b>' . $this->getMessage() . '</b> is not a valid E-Mail address';
        return $errorMsg;
    }
}

$invalid_email = "someone@example...com";

try {
    // Memeriksa validitas email yang TIDAK VALID
    if(filter_var($invalid_email, FILTER_VALIDATE_EMAIL) === FALSE) {

        throw new customException($invalid_email);
    }
}

catch (customException $e) {
 
    echo "Email " . $e->getMessage() . " tidak valid <br>";
    
    echo $e->errorMessage() . "<br>";
}


$valid_email = "mahasiswa@student.polsub.ac.id";

if(filter_var($valid_email, FILTER_VALIDATE_EMAIL) !== FALSE) {

    echo "Email $valid_email valid Email Address";
}

?>