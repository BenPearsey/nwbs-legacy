<!-- resources/views/emails/agent_welcome.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to the Agent Portal</title>
</head>
<body>
    <h1>Welcome, {{ $user->name }}!</h1>
    <p>Your agent account has been created successfully. Below are your login details:</p>
    <p>Email: {{ $user->email }}</p>
    <p>Temporary Password: {{ $tempPassword }}</p>
    <p><a href="http://portal.noworrybizsolutions.com">Click here to log in</a></p>
    <p>You will need to change your password when you log in for the first time. You can change it by clicking on profile in the top right corner.</p>
</body>
</html>

