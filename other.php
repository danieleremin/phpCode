<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<title>Other page and form</title>
	</head>
	<body>
        <?php
            echo "Form";
        ?>
        <br />
        <form action="submit.php" method="POST">
            Name: <input type="text" name="name" required /> *<br />
            Password: <input type="password" name="password" /><br />
            <input type="submit" />
        </form>
        <br />
		<a href="/">main</a>
	</body>
</html>
