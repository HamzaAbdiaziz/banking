<?php
  //echo $_FILES['txtsin']['name']."<br>";
 ///echo $_FILES['txtsin']['type']."<br>";
    //  include "config/SYD_Class.php";
 //    // $coder=new sydClass();
  
  //$imagePath.=basename($_FILES['txtim']['name']);
  $name = $_REQUEST["name1"];
  $tell = $_REQUEST["tell"];
  $sex = $_REQUEST["sex1"];
  $birthdate = $_REQUEST["date1"];
  $placeOfBirth = $_REQUEST["birth1"];
  $email = $_REQUEST["email1"];
  $inhtirance = $_REQUEST["cbm_inhritanc_cust_print"]; 

  $responsible = $_REQUEST["cbm_cus_respo_print"]; 
  $address = $_REQUEST["cbm_cus_address_print"]; 

  $passpord_no = $_REQUEST["pass"];
  $type = $_REQUEST["typee"];


  //$inheritance = $_REQUEST["comboinh1"]; 
   $imagePath = $_FILES['txtf']['name']; 
 
  if (isset($_FILES["txtsin"]) && $_FILES["txtf"]["error"] === 0) {
   
    $imageTmpPath = $_FILES["txtf"]["tmp_name"];
    //$imageFileName = $_FILES["txtim"]["name"];
   // $imagePath = "images/".$imageFileName; 

    
    move_uploaded_file($imageTmpPath, $imagePath);
  }

  
  $signaturePath =$_FILES['txtsin']['name']; 
 //$signaturePath.=basename($_FILES['signature']['name']);
  if (isset($_FILES["txtsin"]) && $_FILES["txtsin"]["error"] === 0) {
    
    $signatureTmpPath = $_FILES["txtsin"]["tmp_name"];
    //$signatureFileName = $_FILES["signature"]["name"];
   // $signaturePath.=basename($_FILES['signature']['name']);

  
    move_uploaded_file($signatureTmpPath, $signaturePath);
  }

   $db=new mysqli("localhost","root","","onlinebanking");
   $sql ="insert into customers values(null,'$name','$tell','$sex','$birthdate','$placeOfBirth','$email','$inhtirance','$responsible','$address','$imagePath','$signaturePath','$passpord_no','$type','1','0')";
   $res=$db->query($sql);
     //echo $imagePath;
   // echo $sql;
    echo $res==1?"Inserted successfully":"falied";
  
?>
