<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
$fullName = $_SESSION['full_name'];
$username = $_SESSION['username'] ?? '';
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการสมาชิก | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style> body { font-family: 'Kanit', sans-serif; } </style>
</head>
<body class="bg-slate-900 text-slate-300 flex h-screen overflow-hidden">

    <aside class="w-64 bg-slate-800/80 backdrop-blur-xl border-r border-slate-700/50 flex flex-col">
        <div class="h-20 flex items-center px-6 border-b border-slate-700/50">
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-cyan-500/10 border border-cyan-500/20 mr-3">
                <i data-lucide="dumbbell" class="text-cyan-400 w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-white font-bold text-lg">SportHub</h1>
                <p class="text-xs text-slate-400">ระบบยืม-คืนอุปกรณ์</p>
            </div>
        </div>
        <nav class="flex-1 py-6 px-4 space-y-2">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-xl transition-all">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                <span class="font-medium">ภาพรวม (Dashboard)</span>
            </a>
            <a href="borrow_return.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-xl transition-all">
                <i data-lucide="arrow-right-left" class="w-5 h-5"></i>
                <span class="font-medium">ทำรายการยืม-คืน</span>
            </a>
            <a href="equipments.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-xl transition-all">
                <i data-lucide="package" class="w-5 h-5"></i>
                <span class="font-medium">จัดการคลังอุปกรณ์</span>
            </a>
            <a href="users.php" class="flex items-center gap-3 px-4 py-3 bg-cyan-600/20 text-cyan-400 rounded-xl border border-cyan-500/20">
                <i data-lucide="users" class="w-5 h-5"></i>
                <span class="font-medium">จัดการสมาชิก</span>
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-xl transition-all">
                <i data-lucide="history" class="w-5 h-5"></i>
                <span class="font-medium">ประวัติการใช้งาน</span>
            </a>
        </nav>
        <div class="p-4 border-t border-slate-700/50">
            <button id="btnLogout" type="button" class="w-full flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                <i data-lucide="log-out" class="w-5 h-5"></i>
                <span class="font-medium">ออกจากระบบ</span>
            </button>
        </div>
    </aside>

    <main class="flex-1 flex flex-col overflow-hidden">
        <header class="h-16 bg-slate-900/50 border-b border-slate-700/50 flex items-center justify-between px-8">
            <h2 class="text-xl font-semibold text-white">จัดการสมาชิก</h2>
            <p class="text-sm text-slate-400"><?php echo htmlspecialchars($fullName); ?></p>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl border border-slate-700/50 shadow-lg overflow-hidden">
                <div class="p-6 border-b border-slate-700/50 flex items-center gap-2">
                    <i data-lucide="users" class="w-5 h-5 text-cyan-400"></i>
                    <h3 class="text-lg font-semibold text-white">รายชื่อสมาชิก (ดึงจากฐานข้อมูล sports_borrow_db ตาราง users)</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-900/50 text-slate-400">
                            <tr>
                                <th class="px-6 py-4 font-medium">รหัส</th>
                                <th class="px-6 py-4 font-medium">Username</th>
                                <th class="px-6 py-4 font-medium">ชื่อ-นามสกุล</th>
                                <th class="px-6 py-4 font-medium">บทบาท</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="divide-y divide-slate-700/50">
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-slate-500">กำลังโหลด...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();

        function loadUsers() {
            $.get('api/users.php', { action: 'read' }, function(res) {
                var tbody = $('#usersTableBody');
                tbody.empty();
                if (res.status !== 'success') {
                    tbody.append('<tr><td colspan="4" class="px-6 py-8 text-center text-red-400">โหลดข้อมูลไม่สำเร็จ: ' + (res.message || '') + '</td></tr>');
                    return;
                }
                if (!res.data || !res.data.length) {
                    tbody.append('<tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">ไม่มีข้อมูลสมาชิกในระบบ</td></tr>');
                    return;
                }
                $.each(res.data, function(i, row) {
                    var tr = $('<tr class="hover:bg-slate-700/30 transition-colors"></tr>');
                    tr.append('<td class="px-6 py-4 text-white font-medium">' + row.id + '</td>');
                    tr.append('<td class="px-6 py-4">' + escapeHtml(row.username) + '</td>');
                    tr.append('<td class="px-6 py-4">' + escapeHtml(row.full_name || '-') + '</td>');
                    tr.append('<td class="px-6 py-4"><span class="px-2 py-1 rounded-full text-xs ' + (row.role === 'admin' ? 'bg-cyan-500/20 text-cyan-400' : 'bg-slate-600 text-slate-300') + '">' + escapeHtml(row.role || 'user') + '</span></td>');
                    tbody.append(tr);
                });
            }, 'json').fail(function() {
                $('#usersTableBody').html('<tr><td colspan="4" class="px-6 py-8 text-center text-red-400">โหลดข้อมูลไม่สำเร็จ</td></tr>');
            });
        }

        function escapeHtml(s) {
            if (s == null) return '';
            var div = document.createElement('div');
            div.textContent = s;
            return div.innerHTML;
        }

        $(document).ready(function() {
            loadUsers();
            $('#btnLogout').on('click', function() {
                $.confirm({
                    title: 'ออกจากระบบ?',
                    content: 'คุณแน่ใจหรือไม่ว่าต้องการออกจากระบบ?',
                    type: 'red',
                    theme: 'modern',
                    buttons: {
                        confirm: { text: 'ใช่, ออกจากระบบ', btnClass: 'btn-red', action: function() { window.location.href = 'logout.php'; } },
                        cancel: { text: 'ยกเลิก', btnClass: 'btn-default' }
                    }
                });
            });
        });
    </script>
</body>
</html>
