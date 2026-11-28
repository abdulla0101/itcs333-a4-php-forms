<?php

require_once __DIR__ . '/../src/validate.php';

$name = "";
$email = "";
$message = "";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = isset($_POST["name"]) && is_string($_POST["name"])
        ? $_POST["name"] : "";

    $email = isset($_POST["email"]) && is_string($_POST["email"])
        ? $_POST["email"] : "";

    $message = isset($_POST["message"]) && is_string($_POST["message"])
        ? $_POST["message"] : "";

    // Check name input
    if (!validate_required($name)) {
        $errors["name"] = "Name is required.";
    } else if (!validate_length($name, 2, 60)) {
      $errors["name"] = "Error: Name must be between 2 and 60 characters.";
    }

    // Validate email
    if (!validate_email($email)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    // Validate message
    if (!validate_required($message)) {
        $errors["message"] = "Message is required.";
    } else if (!validate_length($message, 10, 1000)) {
      $errors["message"] = "Error: Message must be between 10 and 1000 characters.";    }

    // Redirect if there are no errors
    if (empty($errors)) {
        header("Location: index.php?success=1", true, 303);
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
</head>

<body>

    <h1>Contact Form</h1>

    <?php if (isset($_GET["success"])) { ?>
        <p>Thank you! Your form was submitted successfully.</p>
    <?php } ?>

    <form method="POST" action="index.php">

        <div>
            <label for="name">Name:</label>

            <input
                type="text"
                id="name"
                name="name"
                value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <?php if (isset($errors["name"])) { ?>
                <p><?php echo htmlspecialchars($errors["name"], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
        </div>

        <div>
            <label for="email">Email:</label>

            <input
                type="text"
                id="email"
                name="email"
                value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <?php if (isset($errors["email"])) { ?>
                <p><?php echo htmlspecialchars($errors["email"], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
        </div>

        <div>
            <label for="message">Message:</label>

            <textarea
                id="message"
                name="message"
            ><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></textarea>

            <?php if (isset($errors["message"])) { ?>
                <p><?php echo htmlspecialchars($errors["message"], ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
        </div>

        <button type="submit">Submit</button>

    </form>

</body>
</html>