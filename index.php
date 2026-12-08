
<?php
$submitted = false;

if (isset($_POST["submit"])) {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $course = htmlspecialchars($_POST["course"]);
    $address = htmlspecialchars($_POST["address"]);

    $submitted = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Registration Form</title>

    <style>
        body {
            font-family: Arial;
            background-color: #eaf2f8;
            padding: 30px;
        }

        .container {
            width: 400px;
            margin: auto;
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px gray;
        }

        h2 {
            text-align: center;
            color: #24527a;
        }

        label {
            font-weight: bold;
        }

        input, select, textarea {
            width: 100%;
            padding: 9px;
            margin: 8px 0 15px;
            border: 1px solid #aaa;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #24527a;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #163954;
        }

        .result {
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 10px;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 10px;
            border: 1px solid #aaa;
            word-break: break-word;
        }

        td:first-child {
            font-weight: bold;
            background-color: #d6eaf8;
        }

        .success {
            color: green;
            text-align: center;
        }
    </style>

    <!-- jQuery Library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // JavaScript validation
        function validateForm() {

            var phone = document.getElementById("phone").value;

            if (!/^[0-9]{10}$/.test(phone)) {
                alert("Enter a valid 10 digit phone number");
                return false;
            }

            return true;
        }

        // jQuery function
        $(document).ready(function() {

            $("input").focus(function() {
                $(this).css("background-color", "#eaf2f8");
            });

            $("input").blur(function() {
                $(this).css("background-color", "white");
            });

        });
    </script>

</head>

<body>

<div class="container">

<?php if (!$submitted) { ?>

    <h2>Student Registration Form</h2>

    <form method="POST" onsubmit="return validateForm()">

        <label>Full Name:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Phone Number:</label>
        <input type="text" id="phone" name="phone"
               maxlength="10" required>

        <label>Gender:</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option>Male</option>
            <option>Female</option>
            <option>Other</option>
        </select>

        <label>Course:</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option>Computer Science</option>
            <option>Information Science</option>
            <option>Electronics</option>
            <option>Mechanical</option>
        </select>

        <label>Address:</label>
        <textarea name="address" rows="3" required></textarea>

        <button type="submit" name="submit" value="1">
            Submit Registration
        </button>

    </form>

<?php } else { ?>

    <h2 class="success">Registration Successful!</h2>

    <div class="result">

        <h3>Student Details</h3>

        <table>
            <tr>
                <td>Name</td>
                <td><?php echo $name; ?></td>
            </tr>

            <tr>
                <td>Email</td>
                <td><?php echo $email; ?></td>
            </tr>

            <tr>
                <td>Phone</td>
                <td><?php echo $phone; ?></td>
            </tr>

            <tr>
                <td>Gender</td>
                <td><?php echo $gender; ?></td>
            </tr>

            <tr>
                <td>Course</td>
                <td><?php echo $course; ?></td>
            </tr>

            <tr>
                <td>Address</td>
                <td><?php echo nl2br($address); ?></td>
            </tr>
        </table>

    </div>

    <br>

    <button onclick="window.location.href=window.location.pathname">
        Register Another Student
    </button>

<?php } ?>

</div>

</body>
</html>
