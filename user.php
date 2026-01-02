<?php
require_once("../config/database.php");
    class user{
        
        public function all (){
            $users = db()->query("select * from user");
            return $users;
        }
        public function create($prenom, $nom, $genre){
        $stmt = db()->prepare("insert into user(prenom, nom, genre) values(:prenom, :nom, :genre)");
        $data = [":prenom"=>$prenom, ":nom"=>$nom, ":genre"=>$genre];
        return $stmt->execute($data);

        }
    }
    
?>