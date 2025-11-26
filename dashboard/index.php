<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="dist/main.css">

    <title>Demo</title>
</head>

<body class="dark dashboard">

<?php include 'sidebar.php'?>
<?php include 'content.php'?>


</body>
<script>

    document.querySelector('.toggle-sidebar')
        .addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('active');
        });

</script>
</html>