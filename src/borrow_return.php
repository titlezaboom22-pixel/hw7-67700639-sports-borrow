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
    <title>ทำรายการยืม-คืน | ระบบยืม-คืนอุปกรณ์กีฬา</title>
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
            <a href="borrow_return.php" class="flex items-center gap-3 px-4 py-3 bg-cyan-600/20 text-cyan-400 rounded-xl border border-cyan-500/20">
                <i data-lucide="arrow-right-left" class="w-5 h-5"></i>
                <span class="font-medium">ทำรายการยืม-คืน</span>
            </a>
            <a href="equipments.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-xl transition-all">
                <i data-lucide="package" class="w-5 h-5"></i>
                <span class="font-medium">จัดการคลังอุปกรณ์</span>
            </a>
            <a href="users.php" class="flex items-center gap-3 px-4 py-3 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-xl transition-all">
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
            <h2 class="text-xl font-semibold text-white">ทำรายการยืม-คืน</h2>
            <p class="text-sm text-slate-400"><?php echo htmlspecialchars($fullName); ?></p>
        </header>

        <div class="flex-1 overflow-y-auto p-8">
            <div class="mb-6 flex justify-end">
                <button type="button" id="btnAddBorrow" class="flex items-center gap-2 px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl transition">
                    <i data-lucide="plus-circle" class="w-5 h-5"></i>
                    <span>เพิ่มรายการยืม</span>
                </button>
            </div>

            <!-- รายการอุปกรณ์ที่มีในระบบ (ดูว่ามีอะไรยืมได้บ้าง) -->
            <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl border border-slate-700/50 shadow-lg overflow-hidden mb-8">
                <div class="p-6 border-b border-slate-700/50 flex items-center justify-between flex-wrap gap-2">
                    <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                        <i data-lucide="package" class="w-5 h-5 text-cyan-400"></i>
                        อุปกรณ์ที่มีในระบบ — มีอะไรยืมได้บ้าง
                    </h3>
                    <a href="init_equipments_sample.php" class="text-sm text-cyan-400 hover:text-cyan-300">เพิ่มอุปกรณ์ตัวอย่าง</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-900/50 text-slate-400">
                            <tr>
                                <th class="px-6 py-3 font-medium">ชื่ออุปกรณ์</th>
                                <th class="px-6 py-3 font-medium text-center">จำนวนทั้งหมด</th>
                                <th class="px-6 py-3 font-medium text-center">พร้อมยืม</th>
                                <th class="px-6 py-3 font-medium">สถานะ</th>
                            </tr>
                        </thead>
                        <tbody id="equipmentCatalogBody" class="divide-y divide-slate-700/50">
                            <tr><td colspan="4" class="px-6 py-6 text-center text-slate-500">กำลังโหลด...</td></tr>
                        </tbody>
                    </table>
                </div>
                <div id="equipmentCatalogEmpty" class="hidden p-6 text-center text-slate-500">
                    ยังไม่มีข้อมูลอุปกรณ์
                    <div class="mt-3 flex justify-center gap-2 flex-wrap">
                        <a href="init_equipments_sample.php" class="inline-block px-4 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg text-sm">เพิ่มอุปกรณ์ตัวอย่าง</a>
                        <a href="equipments.php" class="inline-block px-4 py-2 bg-slate-600 hover:bg-slate-500 text-white rounded-lg text-sm">จัดการคลังอุปกรณ์</a>
                    </div>
                </div>
            </div>

            <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl border border-slate-700/50 shadow-lg overflow-hidden">
                <div class="p-6 border-b border-slate-700/50 flex items-center gap-2">
                    <i data-lucide="corner-down-left" class="w-5 h-5 text-green-400"></i>
                    <h3 class="text-lg font-semibold text-white">รายการที่กำลังยืมอยู่ — ยืนยันคืนอุปกรณ์</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-900/50 text-slate-400">
                            <tr>
                                <th class="px-6 py-4 font-medium">รหัสรายการ</th>
                                <th class="px-6 py-4 font-medium">ผู้ยืม</th>
                                <th class="px-6 py-4 font-medium">อุปกรณ์</th>
                                <th class="px-6 py-4 font-medium">จำนวน</th>
                                <th class="px-6 py-4 font-medium">วันที่ยืม</th>
                                <th class="px-6 py-4 font-medium text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody id="borrowTableBody" class="divide-y divide-slate-700/50">
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">กำลังโหลด...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <div id="modalBorrow" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 hidden">
        <div class="bg-slate-800 w-full max-w-md rounded-2xl border border-slate-700 shadow-2xl p-6">
            <h3 class="text-lg font-semibold text-white mb-4">เพิ่มรายการยืม</h3>
            <form id="formBorrow" class="space-y-4">
                <div>
                    <label class="block text-slate-400 text-sm mb-1">อุปกรณ์</label>
                    <select name="equipment_id" required class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white">
                        <option value="">-- เลือกอุปกรณ์ --</option>
                    </select>
                    <div id="noEquipmentHint" class="hidden mt-2 p-3 bg-amber-500/10 border border-amber-500/20 rounded-lg text-sm text-amber-200">
                        ยังไม่มีอุปกรณ์ในระบบ — กดปุ่มด้านล่างเพื่อเพิ่มอุปกรณ์ตัวอย่าง แล้วรายการจะโผล่ใน dropdown ทันที
                        <div class="mt-2 flex flex-wrap gap-2">
                            <button type="button" id="btnSeedEquipment" class="px-3 py-1.5 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg text-sm">เพิ่มอุปกรณ์ตัวอย่างเลย</button>
                            <a href="equipments.php" class="inline-block px-3 py-1.5 bg-slate-600 hover:bg-slate-500 text-white rounded-lg text-sm">จัดการคลังอุปกรณ์</a>
                        </div>
                    </div>
                </div>
                <div>
                    <label class="block text-slate-400 text-sm mb-1">ชื่อผู้ยืม</label>
                    <input type="text" name="borrower_name" required placeholder="กรอกชื่อผู้ยืม" class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white">
                </div>
                <div>
                    <label class="block text-slate-400 text-sm mb-1">จำนวน</label>
                    <input type="number" name="quantity" min="1" value="1" required class="w-full px-4 py-2 bg-slate-900 border border-slate-700 rounded-lg text-white">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2 bg-cyan-600 hover:bg-cyan-500 text-white rounded-lg transition">บันทึก</button>
                    <button type="button" id="btnCloseModal" class="px-4 py-2 bg-slate-700 hover:bg-slate-600 text-white rounded-lg transition">ยกเลิก</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function loadEquipmentCatalog() {
            $.get('api/equipments.php', { action: 'read' }, function(res) {
                var tbody = $('#equipmentCatalogBody');
                var emptyDiv = $('#equipmentCatalogEmpty');
                tbody.closest('.overflow-x-auto').show();
                emptyDiv.addClass('hidden');
                tbody.empty();
                if (res.status !== 'success' || !res.data || !res.data.length) {
                    tbody.empty();
                    tbody.closest('.overflow-x-auto').hide();
                    emptyDiv.removeClass('hidden');
                    return;
                }
                tbody.closest('.overflow-x-auto').show();
                $.each(res.data, function(i, e) {
                    var avail = parseInt(e.available_qty, 10) || 0;
                    var total = parseInt(e.total_qty, 10) || 0;
                    var statusClass = avail > 0 ? 'text-green-400' : 'text-slate-500';
                    var statusText = avail > 0 ? 'พร้อมยืม' : 'ไม่ว่าง';
                    var tr = $('<tr class="hover:bg-slate-700/30 transition-colors"></tr>');
                    tr.append('<td class="px-6 py-4 text-white font-medium">' + escapeHtml(e.name) + '</td>');
                    tr.append('<td class="px-6 py-4 text-center text-slate-300">' + total + '</td>');
                    tr.append('<td class="px-6 py-4 text-center ' + statusClass + '">' + avail + '</td>');
                    tr.append('<td class="px-6 py-4"><span class="text-xs ' + statusClass + '">' + statusText + '</span></td>');
                    tbody.append(tr);
                });
            }, 'json').fail(function() {
                $('#equipmentCatalogBody').html('<tr><td colspan="4" class="px-6 py-6 text-center text-red-400">โหลดไม่สำเร็จ</td></tr>');
            });
        }

        function loadBorrowed() {
            $.get('api/borrows.php', { action: 'list_borrowed' }, function(res) {
                var tbody = $('#borrowTableBody');
                tbody.empty();
                if (res.status !== 'success' || !res.data.length) {
                    tbody.append('<tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">ไม่มีรายการที่กำลังยืมอยู่</td></tr>');
                    return;
                }
                $.each(res.data, function(i, row) {
                    var date = row.borrowed_at ? new Date(row.borrowed_at).toLocaleString('th-TH') : '-';
                    var tr = $('<tr class="hover:bg-slate-700/30 transition-colors"></tr>');
                    tr.append('<td class="px-6 py-4 text-white font-medium">#' + row.id + '</td>');
                    tr.append('<td class="px-6 py-4">' + escapeHtml(row.borrower_name) + '</td>');
                    tr.append('<td class="px-6 py-4">' + escapeHtml(row.equipment_name) + '</td>');
                    tr.append('<td class="px-6 py-4">' + row.quantity + '</td>');
                    tr.append('<td class="px-6 py-4 text-slate-400">' + date + '</td>');
                    var btn = $('<button type="button" class="confirm-return px-4 py-2 rounded-lg bg-green-600 hover:bg-green-500 text-white text-sm font-medium transition" data-id="' + row.id + '">ยืนยันคืน</button>');
                    tr.append($('<td class="px-6 py-4 text-center"></td>').append(btn));
                    tbody.append(tr);
                });
            }, 'json').fail(function() {
                $('#borrowTableBody').html('<tr><td colspan="6" class="px-6 py-8 text-center text-red-400">โหลดข้อมูลไม่สำเร็จ</td></tr>');
            });
        }

        function escapeHtml(s) {
            if (!s) return '';
            var div = document.createElement('div');
            div.textContent = s;
            return div.innerHTML;
        }

        function refillModalEquipmentSelect() {
            $.get('api/equipments.php', { action: 'read' }, function(res) {
                var sel = $('select[name="equipment_id"]');
                sel.find('option:not(:first)').remove();
                if (res.status === 'success' && res.data && res.data.length) {
                    $.each(res.data, function(i, e) {
                        var qty = parseInt(e.available_qty, 10) || 0;
                        var label = escapeHtml(e.name) + ' (ว่าง ' + qty + (qty === 0 ? ' - ไม่พร้อมยืม)' : ')');
                        sel.append('<option value="' + e.id + '"' + (qty === 0 ? ' disabled' : '') + '>' + label + '</option>');
                    });
                    $('#noEquipmentHint').addClass('hidden');
                } else {
                    sel.append('<option value="" disabled>— ไม่มีอุปกรณ์ในระบบ —</option>');
                    $('#noEquipmentHint').removeClass('hidden');
                }
            }, 'json');
        }
        function openBorrowModal() {
            $('#modalBorrow').removeClass('hidden');
            refillModalEquipmentSelect();
        }
        $(document).ready(function() {
            loadEquipmentCatalog();
            loadBorrowed();
            $('#btnAddBorrow').on('click', openBorrowModal);
            $('#btnCloseModal').on('click', function() { $('#modalBorrow').addClass('hidden'); });
            $('#btnSeedEquipment').on('click', function() {
                var btn = $(this);
                btn.prop('disabled', true).text('กำลังเพิ่ม...');
                $.post('api/seed_equipments.php', {}, function(res) {
                    if (res.status === 'success') {
                        refillModalEquipmentSelect();
                        loadEquipmentCatalog();
                        $.confirm({ title: 'สำเร็จ', content: res.message, type: 'green', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                    } else {
                        $.confirm({ title: 'ข้อผิดพลาด', content: res.message || 'เพิ่มไม่สำเร็จ', type: 'red', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                    }
                    btn.prop('disabled', false).text('เพิ่มอุปกรณ์ตัวอย่างเลย');
                }, 'json').fail(function() {
                    $.confirm({ title: 'ข้อผิดพลาด', content: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้', type: 'red', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                    btn.prop('disabled', false).text('เพิ่มอุปกรณ์ตัวอย่างเลย');
                });
            });
            $('#formBorrow').on('submit', function(e) {
                e.preventDefault();
                var fd = { action: 'create_borrow', equipment_id: $('[name="equipment_id"]').val(), borrower_name: $('[name="borrower_name"]').val(), quantity: $('[name="quantity"]').val() };
                $.post('api/borrows.php', fd, function(res) {
                    if (res.status === 'success') {
                        $.confirm({ title: 'สำเร็จ', content: res.message, type: 'green', theme: 'modern', buttons: { ok: { text: 'ตกลง', action: function() { $('#modalBorrow').addClass('hidden'); loadBorrowed(); } } } });
                    } else {
                        $.confirm({ title: 'ข้อผิดพลาด', content: res.message || 'ดำเนินการไม่สำเร็จ', type: 'red', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                    }
                }, 'json');
            });

            $(document).on('click', '.confirm-return', function() {
                var id = $(this).data('id');
                var btn = $(this);
                $.confirm({
                    title: 'ยืนยันการคืนอุปกรณ์',
                    content: 'คุณต้องการยืนยันว่าอุปกรณ์ชิ้นนี้ถูกคืนแล้วใช่หรือไม่?',
                    type: 'green',
                    theme: 'modern',
                    buttons: {
                        confirm: {
                            text: 'ยืนยันคืน',
                            btnClass: 'btn-green',
                            action: function() {
                                btn.prop('disabled', true).text('กำลังดำเนินการ...');
                                $.post('api/borrows.php', { action: 'confirm_return', id: id }, function(res) {
                                    if (res.status === 'success') {
                                        $.confirm({ title: 'สำเร็จ', content: res.message, type: 'green', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                                        loadBorrowed();
                                    } else {
                                        $.confirm({ title: 'ข้อผิดพลาด', content: res.message || 'ดำเนินการไม่สำเร็จ', type: 'red', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                                        btn.prop('disabled', false).text('ยืนยันคืน');
                                    }
                                }, 'json').fail(function() {
                                    $.confirm({ title: 'ข้อผิดพลาด', content: 'ไม่สามารถติดต่อเซิร์ฟเวอร์ได้', type: 'red', theme: 'modern', buttons: { ok: { text: 'ตกลง' } } });
                                    btn.prop('disabled', false).text('ยืนยันคืน');
                                });
                            }
                        },
                        cancel: { text: 'ยกเลิก', btnClass: 'btn-default' }
                    }
                });
            });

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
