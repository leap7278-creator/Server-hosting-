<?php require_once "config.php";
$servers = $pdo->query("SELECT * FROM servers ORDER BY id DESC")->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ផ្ទាំងគ្រប់គ្រង Server Hosting</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-white min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- ក្បាលទំព័រ -->
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-cyan-400">🖥️ ការគ្រប់គ្រង Server Hosting</h1>
            <a href="add-server.php" class="bg-green-500 hover:bg-green-600 px-5 py-2 rounded-lg font-semibold">+ បន្ថែម Server</a>
        </div>

        <!-- បញ្ជី Server ជាកាត់ៗ -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($servers as $s): ?>
            <div class="bg-slate-800 border border-slate-700 rounded-xl p-6 shadow-lg hover:border-cyan-500 transition">
                <h3 class="text-xl font-bold text-cyan-300 mb-4"><?= $s->server_name ?></h3>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-400">🌐 IP Address</span>
                        <span class="font-mono text-white"><?= $s->ip_address ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">🔌 Port SSH</span>
                        <span class="font-mono text-yellow-400"><?= $s->ssh_port ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">👤 Username</span>
                        <span class="font-mono text-green-400"><?= $s->ssh_user ?></span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-400">🔑 Password</span>
                        <div class="flex items-center gap-2">
                            <input type="password" readonly value="<?= $s->ssh_pass ?>" 
                                class="bg-transparent font-mono text-red-400 w-28 text-right outline-none" id="pw<?=$s->id?>">
                            <button onclick="togglePass(<?=$s->id?>)" class="text-xs text-slate-400 hover:text-white">បង្ហាញ</button>
                        </div>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">💻 OS</span>
                        <span class="text-slate-300"><?= $s->os_type ?></span>
                    </div>
                </div>

                <!-- ប៊ូតុងសំខាន់ៗ -->
                <div class="mt-5 grid grid-cols-2 gap-2">
                    <button onclick="copySSH('<?=$s->ssh_user?>@<?=$s->ip_address?> -p <?=$s->ssh_port?>')" 
                        class="bg-slate-700 hover:bg-slate-600 py-2 rounded-lg text-sm">📋 ចម្លងព័ត៌មាន</button>
                    
                    <!-- ✅ ប៊ូតុង Login This Server ពិតប្រាកដ -->
                    <a href="terminal.php?id=<?= $s->id ?>" target="_blank"
                        class="bg-cyan-600 hover:bg-cyan-500 py-2 rounded-lg text-sm font-semibold text-center">
                        🔐 Login This Server
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>

<script>
function togglePass(id){
    const i = document.getElementById('pw'+id);
    i.type = i.type==='password'?'text':'password';
}
function copySSH(txt){
    navigator.clipboard.writeText(txt);
    alert('ចម្លងរួចរាល់៖ ssh ' + txt);
}
</script>
</body>
</html>
