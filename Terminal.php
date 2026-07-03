<?php require_once "config.php";
if(!isset($_GET['id'])){ header("Location: index.php"); exit; }
$s = $pdo->prepare("SELECT * FROM servers WHERE id=?");
$s->execute([$_GET['id']]);
$s = $s->fetch(PDO::FETCH_OBJ);
if(!$s){ header("Location: index.php"); exit; }

// 👉 អាសយដ្ឋាន WebSSH Gateway ដែលអ្នកនឹងដំឡើងខាងក្រោម
$webssh_host = "http://localhost:2222"; 
// ទម្រង់ URL ភ្ជាប់ស្វ័យប្រវត្តិ
$ssh_url = "$webssh_host/ssh/host/$s->ip_address/port/$s->ssh_port/username/$s->ssh_user/password/$s->ssh_pass";
?>
<!DOCTYPE html><html><head><meta charset="utf-8">
<title>SSH Terminal - <?= $s->server_name ?></title>
<style>html,body,iframe{margin:0;padding:0;height:100%;width:100%;border:none;background:#000}</style>
</head><body>
<!-- បង្ហាញ Terminal ពេញអេក្រង់ -->
<iframe src="<?= $ssh_url ?>" allow="clipboard-read;clipboard-write"></iframe>
</body></html>
