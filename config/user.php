<?php
include 'config.php';

 class User{
    private $conn;
    private $db='utenti';
    public $nome, $cognome, $email,$password;

    public __construct(PDO $conn){
         $this->conn=$conn;
    }
     
    public function setnome($nome){$this->nome=$nome;}
    public function getNome(){return $this->nome;}
    public function setCognome($cognome){ $this->cognome=$cognome;}
    public function getCognome(){return $this->cognome;}
    public function setEmail($email){ $this->email=$email;}
    public function getEmail(){return $this->email;}
    public function setPassword($password){ $this->password=$password;}
    
    public function insertAll($nome,$cognome,$email,$password){

        $sql="insert into {$this->db} (nome, cognome, email,password)
          Values($nome,$cognome,$email,$password) ";

          $stmt=$this->conn->prepare($sql);

           return $stmt->execute();

    }
    
 }
?>