<?php
require_once('config/db.php');
// registraction form business logics
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if(isset($_POST["save_user"])){
     
       extract($_POST);

       foreach($_POST as $key=>$value){
        $_POST[$key] = trim($value);
       }

       $firstName = filter_var($firstName,FILTER_SANITIZE_SPECIAL_CHARS);
       $secondName = filter_var($secondName,FILTER_SANITIZE_SPECIAL_CHARS);
       $email = filter_var($email,FILTER_SANITIZE_EMAIL);
       $password = filter_var($password,FILTER_SANITIZE_SPECIAL_CHARS);
       
    }

    $password_hashed=password_hash($password,PASSWORD_DEFAULT);
    

    
    if(isset($_FILES["photo"]) && $_FILES["photo"]["error"]===0){
        $photo = $_FILES["photo"]["name"];
        $temp_name =$_FILES["photo"]["tmp_name"];
        $upload_dir = "upload/";

        if(!is_dir($upload_dir)){
            mkdir($upload_dir,0777,true);
        }

        $target_file = $upload_dir.basename($photo);

        if(move_uploaded_file($temp_name,$target_file)){
            
            $insertqry ="INSERT INTO trainees(firstName,lastName,email,password,photo) VALUES('$firstName','$secondName','$email','$password_hashed','$photo')";
            $email_check = mysqli_query($conn,"SELECT * FROM trainees where email ='$email'");
            if(mysqli_num_rows($email_check)>0){
                echo "The email is already existed";
            }else{
                $result = mysqli_query($conn,$insertqry);

                if($result){
                    echo "Insert successfully";
                }else{
                    echo"Insert failed".mysqli_error($conn);
                }
            }
        }
    }
}


//update logic

?>