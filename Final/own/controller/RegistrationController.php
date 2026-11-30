
<?php
function validateName($Name)
{
    if($Name == "")
        {
           return "	Please Enter Your Full Name";
        }

    if(!preg_match("/^[a-zA-Z ]{2,50}$/", $Name))
        {
             return "Name Must Contain Only Letters And Spaces";
        }

    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Please Enter A Valid Email";
        }

    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
             return "Enter A Valid Email Address";
        }

    return "";
}


function validateWebsite($Website)
{
    if($Website == "")
        {
            return "Please Enter Your Website URL";
        }

    if(!filter_var($Website, FILTER_VALIDATE_URL))
        {
            return "Enter A Valid Website URL";
        }

    return "";
}

function validateComment($Comment)
{
    if($Comment == "")
        {
            return "Please Write Your Comment";
        }

    if(strlen($Comment) > 500)
        {
            return "Comment Must Not Exceed 500 Characters";
        }

    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
        {
            return "Please Select Your Gender";
        }
    if(!in_array($Gender, array("Female", "Male", "Other")))
        {
            return "Select A Valid Gender";
        }

    return "";
}

$Name = $Email = $Website = $Comment = $Gender = "";
$NameError = $EmailError = $WebsiteError = "";
$CommentError = $GenderError = "";
$successMessage = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{

    $Name = trim($_POST["Name"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Website = trim($_POST["Website"] ?? "");
    $Comment = trim($_POST["Comment"] ?? "");
    $Gender = $_POST["Gender"] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $CommentError = validateComment($Comment);
    $GenderError = validateGender($Gender);

    if($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" &&   $GenderError == "")
        {
            $successMessage = "Registration Successful!";
        }
}

?>
