 <?php 
 include '../config/SYD_Class.php';
 $coder=new sydClass();
 $natijo=$coder->search($_REQUEST['qry']);
 if($row=$natijo->fetch_array(MYSQLI_ASSOC)){
 	$sig=$row['Signature'];
 	$im=$row['image'];
 	echo ','.$im.','.$sig.',';
   // echo $natijo;
 	
 }

 ?>		
