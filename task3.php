<?php

$students = [

    "Aarav" => [
        "first_name" => "Aarav",
        "last_name" => "Patel",
        "email" => "aarav@gmail.com",
        "phone" => "9876543210"
    ],

    "Vivaan" => [
        "first_name" => "Vivaan",
        "last_name" => "Shah",
        "email" => "vivaan@gmail.com",
        "phone" => "9876543211"
    ],

    "Aditya" => [
        "first_name" => "Aditya",
        "last_name" => "Mehta",
        "email" => "aditya@gmail.com",
        "phone" => "9876543212"
    ],

    "Krishna" => [
        "first_name" => "Krishna",
        "last_name" => "Joshi",
        "email" => "krishna@gmail.com",
        "phone" => "9876543213"
    ],

    "Riya" => [
        "first_name" => "Riya",
        "last_name" => "Patel",
        "email" => "riya@gmail.com",
        "phone" => "9876543214"
    ],

    "Diya" => [
        "first_name" => "Diya",
        "last_name" => "Desai",
        "email" => "diya@gmail.com",
        "phone" => "9876543215"
    ],

    "Rahul" => [
        "first_name" => "Rahul",
        "last_name" => "Trivedi",
        "email" => "rahul@gmail.com",
        "phone" => "9876543216"
    ],

    "Neha" => [
        "first_name" => "Neha",
        "last_name" => "Pandya",
        "email" => "neha@gmail.com",
        "phone" => "9876543217"
    ],

    "Karan" => [
        "first_name" => "Karan",
        "last_name" => "Modi",
        "email" => "karan@gmail.com",
        "phone" => "9876543218"
    ],

    "Priya" => [
        "first_name" => "Priya",
        "last_name" => "Sharma",
        "email" => "priya@gmail.com",
        "phone" => "9876543219"
    ]

];

$selectedStudent = "";

if(isset($_POST['student']))
{
    $selectedStudent = $_POST['student'];
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Details</title>
</head>
<body>

<h2>Select Student</h2>

<form method="post">

    <label>Select Student :</label>

    <select name="student">

        <option value="">Select Student</option>

        <?php

        foreach($students as $name => $data)
        {
            $selected = "";

            if($selectedStudent == $name)
            {
                $selected = "selected";
            }

            echo "<option value='$name' $selected>$name</option>";
        }

        ?>

    </select>

    <br><br>

    <input type="submit" value="Submit">

</form>

<?php

if($selectedStudent != "")
{
    echo "<h2>Student Details</h2>";

    echo "<b>First Name : </b>".$students[$selectedStudent]['first_name']."<br><br>";

    echo "<b>Last Name : </b>".$students[$selectedStudent]['last_name']."<br><br>";

    echo "<b>Email : </b>".$students[$selectedStudent]['email']."<br><br>";

    echo "<b>Phone : </b>".$students[$selectedStudent]['phone']."<br><br>";
}

?>

</body>
</html>
