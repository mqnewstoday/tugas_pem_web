<?php

class Person {
    public $firstName;
    public $lastName;

    public function sayHello($name) {
        return "Hello " . $name . ", my name is " . $this->firstName . " " . $this->lastName;
    }

    public function sayGoodBye($name) {
        return "Good bye " . $name . ", from " . $this->firstName;
    }
}

$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Eko";

$joko = new Person();
$joko->firstName = "Joko";
$joko->lastName = "Nugroho";

$budi = new Person();
$budi->firstName = "Budi";
$budi->lastName = "Nugraha";

class Car {
    public $name;
    public $brand;

    public function startEngine() {
        return "Mesin mobil " . $this->brand . " " . $this->name . " dinyalakan.";
    }

    public function stopEngine() {
        return "Mesin mobil " . $this->brand . " " . $this->name . " dimatikan.";
    }
}

$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$almaz = new Car();
$almaz->name = "Almaz";
$almaz->brand = "Wuling";

$mobilio = new Car();
$mobilio->name = "Mobilio";
$mobilio->brand = "Honda";

?>