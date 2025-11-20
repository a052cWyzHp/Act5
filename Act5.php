<!DOCTYPE html>
<html>
<body>
 
<h1>Event Registration</h1>
 
<form method="post">
<label>Full Name:</label><input type="text" name="fullname" required><br><br>
<label>Email:</label><input type="email" name="email" required><br><br>
<label>Contact Number:</label><input type="tel" name="phoneNumber" required maxlength="11" minlength="11"><br><br>
<label>Event Date:</label><input type="date" name="date" required><br><br>
<label>Event Time:</label><input type="time" name="time" required><br><br>
<label>Number of Attendees:</label><input type="number" name="attendees" required><br><br>
<label>Ticket Type:</label><select name="ticketType" required>
    <option value="" disabled selected>Please choose an option.</option>
    <option value="regular">Regular</option>
    <option value="vip">VIP</option>
    <option value="student">Student</option>
</select>
<br><br>
<label>Gender:</label>
Male<input type="radio" name="gender" value="male" required>
Female<input type="radio" name="gender" value="female"><br><br>
<label>Add-ons:</label>
<input type="checkbox" name="addons[]" value="Snacks">Snacks ₱50
<input type="checkbox" name="addons[]" value="Shirt">T-Shirt ₱150
<input type="checkbox" name="addons[]" value="Backstage Pass">Backstage Pass ₱300<br><br>
<button type="submit">Register</button>
</form>
 
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $phoneNumber = $_POST["phoneNumber"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $attendees = $_POST["attendees"];
    $ticketType = $_POST["ticketType"];
    $gender = $_POST["gender"];
    $addons = $_POST["addons"];
 
 
    $ticketPrice = 0;
    if ($ticketType == "regular") {
        $ticketPrice = 300;
    } elseif ($ticketType == "vip") {
        $ticketPrice = 600;
    } elseif ($ticketType == "student") {
        $ticketPrice = 200;
    }
    $basePrice = $ticketPrice * $attendees;
    $discountAmount = 0;
    $groupDiscount = false;
    if ($attendees >= 5) {
        $groupDiscount = true;
        $discountAmount = 0.1 * $basePrice;
    }
    $totalPrice = $basePrice - $discountAmount;
 
    $addonPrice = 0;
    foreach ($addons as $addon) {
        if ($addon == "Snacks") {
            $addonPrice += 50 * $attendees;
        } elseif ($addon == "Shirt") {
            $addonPrice += 150 * $attendees;
        } elseif ($addon == "Backstage Pass") {
            $addonPrice += 300 * $attendees;
        }
    }
 
    $finalPrice = $totalPrice + $addonPrice;
 
    echo "
    <table border='1' cellpadding='10' cellspacing='0'>
        <tr>
            <th>Field</th>
            <th>Value</th>
        </tr>
        <tr>
            <td>Full Name</td><td>$fullname</td>
        </tr>
        <tr>
            <td>Email</td><td>$email</td>
        </tr>
        <tr>
            <td>Number of Attendees</td><td>$attendees</td>
        </tr>
        <tr>
            <td>Ticket Type</td><td>$ticketType</td>
        </tr>
        <tr>
            <td>Add-ons</td><td>" . implode(", ", $addons) . "</td>
        </tr>
        <tr>
            <td>Subtotal</td><td>$basePrice</td>
        </tr>
        <tr>
            <td>Group Discount (10%)</td><td>$discountAmount</td>
        </tr>
        <tr>
            <td>Add-ons Total</td>><td>$addonPrice</td>
        </tr>
        <tr style='background: #f8b34cff; font-weight: bold;'>
            <td>Final Total</td><td>$finalPrice</td>
        </tr>
    </table>
    ";
}
?>
</body>
</html>
