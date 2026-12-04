<?php
$con = mysqli_connect("localhost", "root", "", "internship");

if(isset($_POST['submit']))
{
    $gr_no = $_POST['gr_no'];
    $firstname = $_POST['firstname'];
    $middelname = $_POST['middelname'];
    $lastname = $_POST['lastname'];

    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $parentphone = $_POST['parentphone'];
    $gender = $_POST['gender'];
    $birthday = $_POST['birthday'];
    $address = $_POST['address'];
    $pin = $_POST['pin'];
    $state = $_POST['state'];
    $country = $_POST['country'];
    $hobby = isset($_POST['hobby']) ? implode(", ", $_POST['hobby']) : "";
    $qualification = $_POST['qualification'];
    $course = $_POST['course'];
    $mark = $_POST['mark']; 

    if (empty($gr_no) || empty($firstname) || empty($middelname) || empty($lastname) || empty($email) || empty($phone) || empty($parentphone) || empty($gender) || empty($birthday) || empty($address) || empty($pin) || empty($state) || empty($country) || empty($hobby) || empty($qualification) || empty($course) || empty($mark)) 
   {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit();
   }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
    {
        echo "<script>alert('Invalid email format!'); window.history.back();</script>";
        exit();
    }

    $query1 = "INSERT INTO students (gr_no, firstname, middelname, lastname) 
               VALUES ('$gr_no', '$firstname', '$middelname', '$lastname')";
    
    $res1 = mysqli_query($con, $query1);

    if($res1) {
       
        $query2 = "INSERT INTO students_detail (gr_no, email, phone, parentphone, gender, birthday, address, pin, state, country, hobby, qualification, course, mark) 
                   VALUES ('$gr_no', '$email', '$phone', '$parentphone', '$gender', '$birthday', '$address', '$pin', '$state', '$country', '$hobby', '$qualification', '$course', '$mark')";
        
        $res2 = mysqli_query($con, $query2);

        if($res2) 
        {
            echo "<script>alert('Student Full Record Saved!'); window.location='index.php';</script>";
        } 
        else 
        {
            echo "Error in Detail Table: " . mysqli_error($con);
        }
    } else  {
        echo "Error in Basic Table: " . mysqli_error($con);
    }
}
?>