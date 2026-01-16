<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body{
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        form{
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column; 
            gap: 20px;
            border: 1px solid;
            padding: 20px;
            border-radius: 10px;
            background-color: rgb(255, 249, 246);
        }
    </style>
</head>
<body>
    
    <form class="" action="" method= "post">
        <h1>register</h1>
        <input type="text" name="name" placeholder="full name" required>
        <input type="email" name="email" placeholder="email" required>
        <input type="password" name="password" placeholder="password" required>
        <input type="submit">
        <a href="/login">Login</a>
        <a href="/">Register</a>
    </form>
</body>
</html>