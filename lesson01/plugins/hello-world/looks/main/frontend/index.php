<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hello World</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 40px;
        }

        .card{
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            border-top: 5px solid #af4646;
            box-shadow: 0 4px 15px #0001;
        }

        h1{
            color: #af4646;
        }
    </style>
</head>
<body>

    <div class="card">

        <h1>Hello World!</h1>

        <p>
            This is my first ThunderPHP plugin.
        </p>

        <p>
            Today's date is <?= date('jS F Y') ?>
        </p>

    </div>

</body>
</html>