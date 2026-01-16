<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 0;
        }
        header{
            background-color: gray;
            color: white;
            overflow: hidden;
            margin: 0;
            padding: 0;
        }
        header h2{
            margin-left: 10px;
        }
        .contain{
            background-color: rgb(245, 198, 255);
            margin: 0;
        }
    </style>
</head>
<body>
    <header>
        <h2>Welcome To The School Zone <a href="/logout">Logout</a></h2>
    </header>
    <div class="contain">
    <h1>dashboard</h1>
    <h2>Avaible Courses</h2>
    <ul>
    <?php foreach($courses as $cours): ?>
        <li>title: <?= $cours['title'] ?>,  description: <?= $cours['description'] ?> <a href="/enroll?c=<?= $cours['id'] ?>&s=<?= $_SESSION['id'] ?>">enroll</a></li>
    <?php endforeach; ?>
    </ul>
    <h2>Courses Enrolled To</h2>
    <ul>
    <?php foreach($ens as $en): ?>
        <li>title: <?= $en['title'] ?>,    description:   <?= $en['description'] ?>,  Enrollment Date: <?= $en['enrollment_date'] ?></li>
    <?php endforeach; ?>
    </ul>
    </div>
</body>
</html>