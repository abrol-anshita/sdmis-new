<center><h1>Please do not refresh this page...</h1></center>
<form method="post" action="<?=$action?>" name="redirect">
    <input type="hidden" name="encRequest" value="<?=$encRequest;?>" />
    <input type="hidden" name="access_code" value="<?=$accessCode;?>" />
</form>
<script>
	document.redirect.submit();
</script>