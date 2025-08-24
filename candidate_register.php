<?php 
      include "header.php";
?>

<div class="row  offset-3" >
<h1>Candidate's Registration form :</h1>
    <div class="col-lg-9 mt-5 p-4 " style="border:2px solid black; border-radius:20px;background-color:skyblue">

    <?php 
    if(isset($_POST['btnsubmit']))
    {
      $name=mysqli_real_escape_string($con,$_POST['name']);
      $email=mysqli_real_escape_string($con,$_POST['email']);
      $age=mysqli_real_escape_string($con,$_POST['age']);
      $number=mysqli_real_escape_string($con,$_POST['number']);
      $address=mysqli_real_escape_string($con,$_POST['address']);
      $bankdetails=mysqli_real_escape_string($con,$_POST['bankdetails']);
      $selfdetails=mysqli_real_escape_string($con,$_POST['selfdetails']);
      $query="insert into candidateregister(name,email,age,number,address,bankdetails,selfdetails,curdate)values('$name','$email','$age','$number','$address''$bankdetails','$selfdetails',now(),";
    
      if(mysqli_query($con,$query)){
        echo "<script> alert('your message is submitted')</script>";
  }
     else{
           echo mysqli_error($con);
  }
}

?>

<form action="#" method="post">
  <label for="">Enter  Name: </label>
    <input type="text" class="form-control" name="name">
    <label for="">Enter  E-mail: </label>
    <input type="email" class="form-control" name="email">
    <label for="">Enter your Age :</label>
    <input type="number" class="form-control" name="age">
    <label for="">Enter phone-number: </label>
    <input type="tel" class="form-control" name="number">
    <label for="">Enter  Address : </label>
    <textarea class="form-control " name="address"></textarea>
    <label for="">Enter  Bank-balance and Property Details : </label>
    <textarea class="form-control " name="bankdetails"></textarea>
    <label for="">Enter your Details :</label>
    <textarea class="form-control" name="selfdetails"></textarea>
    <button class="btn btn-success btn-lg  m-4" name="btnsubmit">Submit</button>
  </form>
  </div>
  </div>

<?php
include "footer.php";
?>