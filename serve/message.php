<html>
    <head><title>Message</title></head>
    <body>
        <?php
            if(isset($_GET['message'])) {
                $message = $_GET['message'];

                print "<h3>" . $message . "</h3>";
            } else {
                print "<p>No Message!</p>";
                print "<p>Create a new Message ahora!</p>";
            }
        ?>
</html>