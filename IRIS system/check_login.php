<?php 
    session_start();
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "iris_productnew";

    $objCon = mysqli_connect($servername, $username, $password, $dbname);

    $strSQL = "SELECT * FROM member WHERE Username ='".mysqli_real_escape_string($objCon,$_POST['txtusername'])."'
    and Password ='".mysqli_real_escape_string($objCon,$_POST['txtpassword'])."' ";
    $objQuery = mysqli_query($objCon,$strSQL);
    $objResult = mysqli_fetch_array($objQuery,MYSQLI_ASSOC);
    if(!$objResult)
    {
        echo "Username and Password Incorrect!";
        header("location:index.php");
    }
    else
    {
        $_SESSION["UserID"] = $objResult["UserID"];
        $_SESSION["Status"] = $objResult["Status"];

        if($objResult["Status"] == "Teacher")
        {
            header("location:teacher_page.php");
        }
        else
        {
            header("location:student_page.php");
        }
    }
    mysqli_close($objCon);
?>