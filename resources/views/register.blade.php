<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ลงทะเบียน</title>
</head>

<body>
    <h1> Website : IT </h1>
    <form method="POST" action="register"> First name : <input type="text" name="fname"> <br /> Last name : <input
            type="text" name="lname"> <br /> <input type="hidden" name="_token" value="<?php echo csrf_token() ?>">
        <input type="submit" value="Send"> </form>
</body>

</html>