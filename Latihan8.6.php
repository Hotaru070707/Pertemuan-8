<?php

class Address
{
    public $street;
    public $city;

    public function __construct($street = '', $city = '')
    {
        $this->street = $street;
        $this->city = $city;
    }
}

class Person
{
    public $name;
    public $address;

    public function __construct($name)
    {
        $this->name = $name;
        $this->address = new Address();
    }

    // Deep clone agar objek Address ikut dikloning
    public function __clone()
    {
        $this->address = clone $this->address;
    }
}

$bob = new Person('Bob');
$bob->address->street = 'North 1st Street';
$bob->address->city = 'San Jose';

// Clone objek Bob ke Alex
$alex = clone $bob;
$alex->name = 'Alex';
$alex->address->street = '1 Apple Park Way';
$alex->address->city = 'Cupertino';

// Hasil akhir
echo "<pre>";
echo "=== Data Bob ===\n";
var_dump($bob);
echo "\n=== Data Alex ===\n";
var_dump($alex);
echo "</pre>";

?>
