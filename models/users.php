<?php 
require_once("db.php");

class User extends db {

    function checkUser($userid, $username){
        $sql = "CALL sp_checkusername($userid, '$username')";
        $data = $this->getData($sql);
        return $data->rowCount();
    }

    function saveUser($userid, $username, $firstname, $lastname, $userpassword, $salt, $email, $mobile, $systemadmin, $addedby){
        
        if ($this->checkUser($userid, $username)) {
            return ["status"=>"exists", "message"=>"User already exists"];
        } else {
            $sql = "CALL sp_saveUser(
                        $userid, 
                        '$username', 
                        '$firstname', 
                        '$lastname', 
                        '$userpassword', 
                        '$salt', 
                        '$email',
                        '$mobile', 
                        $systemadmin, 
                        '$addedby'
                    )";

            $this->saveData($sql);
            return ["status"=>"success", "message"=>"User was saved"];
        }
    }

    function getUsers(){
        $sql = "CALL sp_getallusers()";
        return $this->getJSON($sql);
    }

    function getUserDetails($userid){
        $sql = "CALL sp_getuserdetails($userid)";
        return $this->getJSON($sql);
    }
}
?>
