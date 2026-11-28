<?php
declare(strict_types=1);
error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

// Default values (empty form on GET, no undefined-variable notices)
$name = "";
$email = "";
$message = "";
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = isset($_POST["name"])    ? trim($_POST["name"])    : "";
    $email   = isset($_POST["email"])   ? trim($_POST["email"])   : "";
    $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

    // name: required, 2-60 chars
    if (!validate_required($name)) {
        $errors["name"] = "Error: name is required.";
    } elseif (!validate_length($name, 2, 60)) {
        $errors["name"] = "Error: invalid name, it must be 2 to 60 characters.";
    }

    // email: valid
    if (!validate_required($email)) {
        $errors["email"] = "Error: email is required.";
    } elseif (!validate_email($email)) {
        $errors["email"] = "Error: invalid email address.";
    }

    // message: required, 10-1000 chars
    if (!validate_required($message)) {
        $errors["message"] = "Error: message is required.";
    } elseif (!validate_length($message, 10, 1000)) {
        $errors["message"] = "Error: invalid message, it must be 10 to 1000 characters.";
    }

    // valid -> Post/Redirect/Get
    if (count($errors) == 0) {
        header("Location: success.php", true, 303);
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <form method="post" action="index.php" novalidate>
    <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>"></label>
    <?php if (isset($errors["name"])) { ?>
      <span style="color:red"><?php echo htmlspecialchars($errors["name"]); ?></span>
    <?php } ?>
    <br>

    <label>Email <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>"></label>
    <?php if (isset($errors["email"])) { ?>
      <span style="color:red"><?php echo htmlspecialchars($errors["email"]); ?></span>
    <?php } ?>
    <br>

    <label>Message <textarea name="message"><?php echo htmlspecialchars($message); ?></textarea></label>
    <?php if (isset($errors["message"])) { ?>
      <span style="color:red"><?php echo htmlspecialchars($errors["message"]); ?></span>
    <?php } ?>
    <br>
      

    <button type="submit">Send</button>
  </form>
</body>
</html>
