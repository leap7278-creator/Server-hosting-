<?php require_once "config.php";
if($_SERVER['REQUEST_METHOD']==='POST'){
    $sql = "INSERT INTO servers (server_name,ip_address,ssh_port,ssh_user,ssh_pass,os_type) VALUES (?,?,?,?,?,?)";
    $pdo->prepare($sql)->execute([
        $_POST['name'],$_POST['ip'],$_POST['port'],$_POST['user'],$_POST['pass'],$_POST['os']
    ]);
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><title>បន្ថែម Server</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-slate-900 text-white min-h-screen flex items-center justify-center p-4">
<form method="post" class="bg-slate-800 p-8 rounded-xl w-full max-w-md space-y-4">
    <h2 class="text-2xl font-bold text-cyan-400 text-center">➕ បន្ថែម Server ថ្មី</h2>
    <input required name="name" placeholder="ឈ្មោះ Server" class="w-full p-3 rounded bg-slate-700">
    <input required name="ip" placeholder="IP Address" class="w-full p-3 rounded bg-slate-700">
    <input required name="port" value="22" placeholder="Port SSH" class="w-full p-3 rounded bg-slate-700">
    <input required name="user" value="root" placeholder="Username SSH" class="w-full p-3 rounded bg-slate-700">
    <input required name="pass" type="password" placeholder="Password SSH" class="w-full p-3 rounded bg-slate-700">
    <input name="os" placeholder="ប្រព័ន្ធប្រតិបត្តិការ" class="w-full p-3 rounded bg-slate-700">
    <button class="w-full bg-green-500 hover:bg-green-600 p-3 rounded font-bold">រក្សាទុក</button>
    <a href="index.php" class="block text-center text-slate-400 hover:text-white">ត្រឡប់ក្រោយ</a>
</form></body></html>
