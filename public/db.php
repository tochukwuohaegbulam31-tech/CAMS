<?php
session_start();
try {
 $db=new PDO(getenv('DB_DSN'),getenv('DB_USER'),getenv('DB_PASSWORD'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
} catch(Throwable $e){http_response_code(503);exit('Database configuration pending.');}
function query($sql,$types='',...$values){global $db;$s=$db->prepare($sql);$s->execute($values);return $s;}
function rows($sql,$types='',...$values){return query($sql,$types,...$values)->fetchAll(PDO::FETCH_ASSOC);}
function h($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function go($url){header('Location: '.$url);exit;}
if(empty($_SESSION['token']))$_SESSION['token']=bin2hex(random_bytes(24));
function token(){echo '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">';}
function check_token(){if(!hash_equals($_SESSION['token'],$_POST['token']??''))exit('Invalid form.');}
