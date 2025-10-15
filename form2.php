<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<title>Another Form</title>
	</head>
    <body>
        <h1>Form</h1>
        <form method="GET" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            Name: <input type="text" name="input1" required /> *<br />
            <input type="radio" name="button1" value="one" />One 
            <input type="radio" name="button1" value="two" />Two <br /><br />
            <input type="submit" />
        </form>
        <h1>You entered: </h1>
        <p> <?php echo 'Name: ' . $_GET["input1"]; echo '<br /> Radio button option: ' . $_GET["button1"]; ?> </p>
    </body>
</html>