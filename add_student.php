<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body>

<div class="header-container">
    <h2>"Shree Patel Vidhya Mandir BCA College"</h2><br>
    <h2>Student Registration Form</h2>
</div>

<form action="insert_data.php" method="POST">
    <table border="2" align="center" cellpadding="10">
        <tr>
            <td>Gr No.:</td>
            <td><input type="text" name="gr_no" placeholder="Enter Gr No." required></td>
        </tr>
        <tr>
            <td>First Name:</td>
            <td><input type="text" name="firstname" placeholder="Enter First Name" required></td>
        </tr>
        <tr>
            <td>Middle Name:</td>
            <td><input type="text" name="middelname" placeholder="Enter Middle Name"></td>
        </tr>
        <tr>
            <td>Last Name:</td>
            <td><input type="text" name="lastname" placeholder="Enter Last Name" required></td>
        </tr>

        <tr>
            <td>Email:</td>
            <td><input type="email" name="email" placeholder="Enter Your Email"></td>
        </tr>
        <tr>
            <td>Mobile Number:</td>
            <td><input type="text" name="phone" placeholder="Enter Your Number"></td>
        </tr>
        <tr>
            <td>Parent Mobile Number:</td>
            <td><input type="text" name="parentphone" placeholder="Enter Parent Number"></td>
        </tr>
        <tr>
            <td>Gender:</td>
            <td>
                <input type="radio" name="gender" value="Male"> Male
                <input type="radio" name="gender" value="Female"> Female
            </td>
        </tr>
        <tr>
            <td>Date of Birth:</td>
            <td><input type="date" name="birthday"></td>
        </tr>
        <tr>
            <td>Address:</td>
            <td><textarea name="address" rows="3" cols="30" placeholder="Enter Address"></textarea></td>
        </tr>
        <tr>
            <td>Pin Code:</td>
            <td><input type="text" name="pin" placeholder="Enter Pin Code"></td>
        </tr>
        <tr>
            <td>State:</td>
            <td><input type="text" name="state" placeholder="Enter State"></td>
        </tr>
        <tr>
            <td>Country:</td>
            <td><input type="text" name="country" placeholder="Enter Country"></td>
        </tr>
        <tr>
            <td>Hobbies:</td>
            <td><input type="text" name="hobby[]" placeholder="Enter Hobbies"></td>
        </tr>
        <tr>
            <td><label>Qualification:</label></td>
            <td><select name="qualification" id="Qualification">
                <option value="Other">Select</option>
                <option value="Graduation">Graduation(Bachelors)</option>
                <option value="Post Graduation">Post Graduation(Masters)</option>
         <option value="PHD"> Doctor of Philosophy(PHD)</option></td>
        </tr>
        <tr>
            <td><label>Cources_Applied_For:</label></td>
            <td><select name="course" id="Cources_Applied_For">
                <option value="Other">Other</option>
                <option value="BCA">BCA(Bachelor Of Computer Application)</option>
                <option value="B.Com">B.Com(Bachelor Of Commerce)</option>
                <option value="B.Sc">B.Sc(Bachelor Of Science)</option>
                <option value="BA">BA(Bachelor Of Arts)</option>
                <option value="MCA">MCA(Master Of Computer Application)</option>
                <option value="M.Com">M.Com(Master Of Commerce)</option>
                <option value="M.Sc">M.Cs(Master Of Science)</option>
                <option value="MA">MA(Master Of Arts)</option>
                <option value="PHD"> Doctor of Philosophy(PHD)</option>
        </tr>
        <tr>
            <td>Obtained Marks:</td>
            <td><input type="number" name="mark" placeholder="Enter Total Marks"></td>
        </tr>
        <tr>
            <td colspan="2" style="text-align: center;">
                <button type="submit" name="submit" style="padding: 10px 20px; cursor: pointer;">Submit Registration</button>
            </td>
        </tr>
    </table>
</form>

</body>
</html>