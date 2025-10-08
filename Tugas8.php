
<?php
class customException extends Exception {
    public function errorMessage() {
        // pesan error kustom
        $errorMsg = 'Error on line '.$this->getLine().' in '.$this->getFile()
            .': <b>'.$this->getMessage().'</b> is not a valid E-Mail address';
        return $errorMsg;
    }
}

// contoh data email (masukkan/ubah sesuai kebutuhan)
$emails = [
    "lab4a@polsub.ac.id",
    "lab4b@polsub.ac.id",
    "lab4c@polsub.ac.id",
    "lab4d@polsub.ac.id",
    "lab5a@polsub.ac.id",
    "lab5b@polsub.ac.id",
    "lab5c@polsub.ac.id",
    "someone@example...com",   // invalid format
    "user@domain.com"         // valid, tapi bukan lab4/lab5
];

// inisialisasi counter
$countLab4 = 0;
$countLab5 = 0;
$countOtherValid = 0;
$countInvalid = 0;

// proses tiap email
foreach ($emails as $email) {
    try {
        // validasi format email
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === FALSE) {
            // lempar customException jika format tidak valid
            throw new customException($email);
        }

        // jika valid, cek apakah mengandung kata 'lab4' atau 'lab5'
        if (strpos($email, "lab4") !== FALSE) {
            echo $email . " mengandung kata 'lab4' dan E-mail valid<br>";
            $countLab4++;
        } elseif (strpos($email, "lab5") !== FALSE) {
            echo $email . " mengandung kata 'lab5' dan E-mail valid<br>";
            $countLab5++;
        } else {
            echo $email . " tidak mengandung kata 'lab4'/'lab5' tetapi E-mail valid<br>";
            $countOtherValid++;
        }
    }
    catch (customException $e) {
        // tampilkan pesan error kustom dan hitung invalid
        echo $e->errorMessage() . "<br>";
        $countInvalid++;
    }
}

// tampilkan ringkasan hitungan
echo "<br>Terdapat $countLab4 email lab4 dan $countLab5 email lab5<br>";
echo "Terdapat $countOtherValid email valid tetapi bukan lab4/5<br>";
echo "Terdapat $countInvalid email tidak valid (format salah)<br>";
?>
