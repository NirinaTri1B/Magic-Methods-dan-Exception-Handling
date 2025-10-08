<?php
// Membuat Custom Exception
class EmailException extends Exception {}

// Array data email
$emails = [
    "lab4a@polsub.ac.id",
    "lab4b@polsub.ac.id",
    "lab4c@polsub.ac.id",
    "lab4d@polsub.ac.id",
    "lab5a@polsub.ac.id",
    "lab5b@polsub.ac.id",
    "lab5c@polsub.ac.id",
    "lab5d@polsub.ac.id",
    "someone@example.com"
];

// Variabel untuk menghitung jumlah email valid dan tidak valid
$validLab4 = 0;
$validLab5 = 0;
$invalid = 0;

// Perulangan pengecekan email
foreach ($emails as $email) {
    try {
        // Validasi format email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new EmailException("$email tidak valid E-Mail address");
        }

        // Cek apakah mengandung kata lab4 atau lab5
        if (strpos($email, "lab4") !== false) {
            echo "$email mengandung kata 'lab4' dan E-mail valid<br>";
            $validLab4++;
        } elseif (strpos($email, "lab5") !== false) {
            echo "$email mengandung kata 'lab5' dan E-mail valid<br>";
            $validLab5++;
        } else {
            throw new EmailException("$email tidak mengandung kata 'lab4/lab5' dan tidak valid");
        }

    } catch (EmailException $e) {
        echo "Error caught on line " . $e->getLine() . " in " . $e->getFile() . ": " . $e->getMessage() . "<br>";
        $invalid++;
    }
}

// Menampilkan hasil akhir
echo "<br>Terdapat $validLab4 email lab4 dan $validLab5 email lab5<br>";
echo "Terdapat $invalid email bukan lab4/lab5<br>";
?>