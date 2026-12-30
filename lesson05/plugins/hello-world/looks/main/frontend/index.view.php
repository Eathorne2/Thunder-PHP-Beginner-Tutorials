<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hello World</title>
    <link rel="stylesheet" href="<?= current_look_http('assets/css/style.css') ?>">
</head>
<body>

    <div class="card">

        <h1><?= esc(get_value('greeting')) ?>!</h1>

        <p>
            This is my first ThunderPHP plugin.
        </p>

        <p>
            Today's date is <?= date('jS F Y') ?>
        </p>

    </div>

</body>
</html>