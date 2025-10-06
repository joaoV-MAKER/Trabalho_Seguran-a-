<?php
// Acesse http://localhost/blog/hash.php para gerar um hash de senha (ex: "123456")
echo password_hash("123456", PASSWORD_BCRYPT);
?>
