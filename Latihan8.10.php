<?php
// Mendefinisikan class custom exception
class customException extends Exception {
    public function errorMessage() {
        // Pesan error kustom. Nomor baris dan file akan menyesuaikan lingkungan Anda.
        $errorMsg = 'Error on line ' . $this->getLine() . ' in ' . $this->getFile()
        . ': <b>' . $this->getMessage() . '</b> is not a valid E-Mail address';
        return $errorMsg;
    }
}

// --- PENGUJIAN PERTAMA: EMAIL TIDAK VALID ---

// Email yang sengaja dibuat tidak valid agar filter_var mengembalikan FALSE
$email_invalid = "someone@example...com"; 

try {
    // Memeriksa validitas email (akan GAGAL)
    if(filter_var($email_invalid, FILTER_VALIDATE_EMAIL) === FALSE) {
        // Melempar customException
        throw new customException($email_invalid);
    }
    
    // Logika tambahan dari gambar untuk multiple exception (tidak dipicu)
    // if(strpos($email_invalid, "example") !== FALSE) {
    //     throw new Exception("$email_invalid is an example e-mail");
    // }

}
// Menangkap customException (yang dilempar)
catch (customException $e) {
    // Baris 1: Output pesan kustom pertama (sama seperti di latihan)
    echo "Email " . $e->getMessage() . " tidak valid <br>";
    
    // Baris 2: Output pesan error yang lebih detail
    echo $e->errorMessage() . "<br>";
}
// catch (Exception $e) {
//     // Blok catch ini tidak akan dieksekusi
//     echo $e->getMessage();
// }

// --- PENGUJIAN KEDUA: EMAIL VALID ---

// Email valid yang akan lolos pemeriksaan
$email_valid = "mahasiswa@student.polsub.ac.id";

// Melakukan pengujian email valid setelah penanganan error selesai
if(filter_var($email_valid, FILTER_VALIDATE_EMAIL) !== FALSE) {
    // Baris 3: Output pesan untuk email valid (sama seperti di latihan)
    echo "Email $email_valid valid Email Address";
}

?>