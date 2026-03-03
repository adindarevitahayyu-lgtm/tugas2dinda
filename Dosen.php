<?php
require_once "User.php";

class Dosen extends User {

    private $nidn;

    public function __construct($nama, $email, $nidn) {
        parent::__construct($nama, $email);
        $this->nidn = $nidn;
    }

    public function setNidn($nidn) {
        $this->nidn = $nidn;
    }

    public function getNidn() {
        return $this->nidn;
    }

    public function getInfo() {
        return parent::getInfo() .
               "NIDN: " . $this->nidn . "<br>" .
               "Role: Dosen<br>";
    }
}

?>