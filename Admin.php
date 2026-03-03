<?php
require_once "User.php";

class Admin extends User {

    private $idAdmin;

    public function __construct($nama, $email, $idAdmin) {
        parent::__construct($nama, $email);
        $this->idAdmin = $idAdmin;
    }

    public function setIdAdmin($idAdmin) {
        $this->idAdmin = $idAdmin;
    }

    public function getIdAdmin() {
        return $this->idAdmin;
    }

    public function getInfo() {
        return parent::getInfo() .
               "ID Admin: " . $this->idAdmin . "<br>" .
               "Role: Admin<br>";
    }
}

?>