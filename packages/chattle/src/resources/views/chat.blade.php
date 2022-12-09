<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Welcome to chat!</title>
</head>
<body>
    <h1>Welcome to chat!</h1>
    <form action="{{ route('chat') }}" method="POST">
        @csrf
        Name: <input type="text" name="name"><br>
        Surname: <input type="text" name="surname"><br>
        <input type="submit" value="Submit">
    </form>
</body>
</html>
