
<?php
include "../controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Form Validation </title>

    <link rel="stylesheet" href="../Design/Design.css">
</head>

<body>

    <h1>PHP Form Validation </h1>

    <p>*Required field</p>

    <form method="post" action="">
        <label for="Name">Name:</label>
        <input type="text" id="Name" name="Name"  value="<?php echo htmlspecialchars($Name); ?>">
        <span class="error">
            <?php echo $NameError; ?>
        </span>

        <label for="Email">Email:</label>
        <input type="email" id="Email" name="Email"  value="<?php echo htmlspecialchars($Email); ?>">
        <span class="error">
            <?php echo $EmailError; ?>
        </span>

        <label for="Website">Website:</label>
        <input type="url" id="Website" name="Website" value="<?php echo htmlspecialchars($Website); ?>">
        <span class="error">
            <?php echo $WebsiteError; ?>
        </span>

        <label for="Comment">Comment:</label>
        <textarea id="Comment" name="Comment" rows="4"><?php  echo htmlspecialchars($Comment)  ?></textarea>
        <span class="error">
            <?php echo $CommentError; ?>
        </span>

        <label>Gender:</label>
        <div class="gender">
            <input type="radio" name="Gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
            <input type="radio" name="Gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>>  Male
            <input type="radio" name="Gender" value="Other"  <?php if($Gender == "Other") echo "checked"; ?>>   Other
        </div>
        <span class="error"> <?php echo $GenderError; ?>  </span>
        <input type="submit" id="submit" value="Submit">

    </form>

    <?php
    if($successMessage != "")
    {
        echo "<p class='success'>$successMessage</p>";
    }
    ?>

</body>
</html>
