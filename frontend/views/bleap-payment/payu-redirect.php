<center><h1>Please do not refresh this page...</h1></center>
<form method="post" action="<?= $action ?>" name="f1">
    <table border="1">
        <tbody>
            <?php
            foreach ($paramList as $name => $value) {
                echo '<input id="' . $name . '" type="hidden" name="' . $name . '" value=\'' . $value . '\'>';
            }
            ?>
        </tbody>
    </table>    
</form>
<script>
	document.f1.submit();
</script>