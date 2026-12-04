<?php
$con = mysqli_connect("localhost", "root", "", "internship");


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $que = "SELECT s.*, d.* FROM students AS s 
            LEFT JOIN students_detail AS d ON s.gr_no = d.gr_no 
            WHERE s.id = '$id'";
    $res = mysqli_query($con, $que);
    $row = mysqli_fetch_assoc($res);
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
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
    $hobby = $_POST['hobby'];
    $qualification = $_POST['qualification'];
    $course = $_POST['course'];
    $mark = $_POST['mark'];

    mysqli_begin_transaction($con);

    if (empty($gr_no) || empty($firstname) || empty($middelname) || empty($lastname) || 
        empty($email) || empty($phone) || empty($parentphone) || empty($gender) || 
        empty($birthday) || empty($address) || empty($pin) || empty($state) || empty($country) || empty($hobby) || empty($qualification) || empty($course) || empty($mark)) 
   {
        echo "<script>alert('All fields are required!'); window.history.back();</script>";
        exit();
   }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
    {
        echo "<script>alert('Invalid email format!'); window.history.back();</script>";
        exit();
    }

    try {
    
        $upd1 = "UPDATE students SET firstname='$firstname', middelname='$middelname', lastname='$lastname' WHERE id='$id'";
        mysqli_query($con, $upd1);

        $upd2 = "UPDATE students_detail SET email='$email', phone='$phone', parentphone='$parentphone', gender='$gender', birthday='$birthday', address='$address', pin='$pin', state='$state', country='$country', hobby='$hobby', qualification='$qualification', course='$course', mark='$mark' WHERE gr_no='$gr_no'";
        mysqli_query($con, $upd2);

        mysqli_commit($con);
        echo "<script>alert('Record Updated Successfully'); window.location='index.php';</script>";
    } 
    catch (Exception $e) {
        mysqli_rollback($con);
        echo "Update Failed: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>
    <div class="header-container">
        <h2>Update Student Record</h2>
    </div>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
        <table border="1" align="center" cellpadding="10">
            <tr>
               <td>GR No:</td>
               <td><input type="text" name="gr_no" value="<?php echo $row['gr_no']; ?>" readonly></td>
            </tr>
            <tr>
               <td>First Name:</td>
               <td><input type="text" name="firstname" value="<?php echo $row['firstname']; ?>"></td>
            </tr>
            <tr>
                <td>Middle Name:</td>
                <td><input type="text" name="middelname" value="<?php echo $row['middelname']; ?>"></td>
            </tr>
            <tr>
                <td>Last Name:</td>
                <td><input type="text" name="lastname" value="<?php echo $row['lastname']; ?>"></td>
            </tr>
            <tr>
                <td>Email:</td>
                <td><input type="email" name="email" value="<?php echo $row['email']; ?>"></td>
            </tr>
            <tr>
                <td>Phone:</td>
                <td><input type="text" name="phone" value="<?php echo $row['phone']; ?>"></td>
            </tr>
            <tr>
                <td>Parent Phone:</td>
                <td><input type="text" name="parentphone" value="<?php echo $row['parentphone']; ?>"></td>
            </tr>
            <tr>
                <td>Gender:</td>
                <td><input type="text" name="gender" value="<?php echo $row['gender']; ?>"></td>
            </tr>
            <tr>
                <td>Birthday:</td>
                <td><input type="date" name="birthday" value="<?php echo $row['birthday']; ?>"></td>
            </tr>
            <tr>
                <td>Address:</td>
                <td><textarea name="address"><?php echo $row['address']; ?></textarea></td>
            </tr>
            <tr>
                <td>Pin Code:</td>
                <td><input type="text" name="pin" value="<?php echo $row['pin']; ?>"></td>
            </tr>
            <tr>
                <td>State:</td>
                <td><input type="text" name="state" value="<?php echo $row['state']; ?>"></td>
            </tr>
            <tr>
                <td>Country:</td>
                <td><input type="text" name="country" value="<?php echo $row['country']; ?>"></td>
            </tr>
            <tr>
                <td>Hobby:</td>
                <td><input type="text" name="hobby" value="<?php echo $row['hobby']; ?>"></td>
            </tr>
            <tr>
                <td>Qualification:</td>
                <td><input type="text" name="qualification" value="<?php echo $row['qualification']; ?>"></td>
            </tr>
            <tr>
                <td>Course:</td>
                <td><input type="text" name="course" value="<?php echo $row['course']; ?>"></td>
            </tr>
            <tr>
                <td>Marks:</td>
                <td><input type="number" name="mark" value="<?php echo $row['mark']; ?>"></td>
            </tr>
            <tr>
                <td colspan="2" align="center"><button type="submit" name="update" style="background:green; color:white; padding:10px;">Save Changes</button></td>
            </tr>
        </table>
    </form>
</body>
</html>