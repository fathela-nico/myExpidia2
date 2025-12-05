<?php 
require_once("../xpedia/models/users.php");
$user = new User();

function generateRandomString($length = 20){
    return bin2hex(random_bytes($length/2));
}

if (isset($_POST['saveuser'])) {

    $userid       = $_POST['userid'];
    $username     = $_POST['username'];
    $firstname    = $_POST['firstname'];
    $lastname     = $_POST['lastname'];
    $password     = $_POST['password'];
    $salt         = generateRandomString(20); 
    $userpassword = hash('SHA256', $password . $salt); 
    $mobile       = $_POST['mobile'];
    $email        = $_POST['email'];
    $systemadmin  = $_POST['systemadmin'];

    
    $addedby = isset($_SESSION['userid']) ? $_SESSION['userid'] : 0;

    $response = $user->saveUser(
        $userid,
        $username,
        $firstname,
        $lastname,
        $userpassword,
        $salt,
        $email,
        $mobile,
        $systemadmin,
        $addedby
    );

    echo json_encode($response);
}

if (isset($_GET['getusers'])) {
    echo $user->getUsers();
}

if (isset($_GET['getuserdetails'])) {
    $userid = $_GET['userid'];
    echo $user->getUserDetails($userid);
}
?>
