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
    <title>Dashboard | ระบบยืม-คืนอุปกรณ์กีฬา</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-confirm/3.3.4/jquery-confirm.min.js"></script>
    
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style> 
        body { font-family: 'Kanit', sans-serif; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #475569; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #64748b; }
    </style>
</head>
<body class="bg-slate-900 text-slate-300 flex h-screen overflow-hidden selection:bg-cyan-500/30">

    <aside class="w-64 bg-slate-800/80 backdrop-blur-xl border-r border-slate-700/50 flex flex-col transition-all duration-300 z-20">
        <div class="h-20 flex items-center px-6 border-b border-slate-700/50">
            <div class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-cyan-500/10 border border-cyan-500/20 mr-3">
                <i data-lucide="dumbbell" class="text-cyan-400 w-6 h-6"></i>
            </div>
            <div>
                <h1 class="text-white font-bold text-lg leading-tight">SportHub</h1>
                <p class="text-xs text-slate-400">ระบบยืม-คืนอุปกรณ์</p>
            </div>
        </div>

        <nav class="flex-1 overflow-y-auto py-6 px-4 space-y-2">
            <p class="px-2 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">เมนูหลัก</p>
            
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 bg-cyan-600/20 text-cyan-400 rounded-xl transition-all border border-cyan-500/20">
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
            <button id="btnLogout" type="button" class="w-full flex items-center gap-3 px-4 py-3 text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl transition-all">
                <i data-lucide="log-out" class="w-5 h-5"></i>
                <span class="font-medium">ออกจากระบบ</span>
            </button>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-screen overflow-hidden relative">
        <div class="absolute top-0 right-0 w-96 h-96 bg-cyan-600/10 rounded-full mix-blend-multiply filter blur-3xl opacity-50 pointer-events-none"></div>

        <header class="h-20 bg-slate-900/50 backdrop-blur-md border-b border-slate-700/50 flex items-center justify-between px-8 z-10 sticky top-0">
            <h2 class="text-2xl font-semibold text-white">ภาพรวมระบบ</h2>
            
            <div class="flex items-center gap-6">
                <div class="relative hidden md:block">
                    <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                    <input type="text" placeholder="ค้นหารายการ..." class="pl-10 pr-4 py-2 bg-slate-800 border border-slate-700 rounded-full text-sm text-white focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 w-64 transition-all">
                </div>

                <button class="relative p-2 text-slate-400 hover:text-white transition-colors">
                    <i data-lucide="bell" class="w-6 h-6"></i>
                    <span class="absolute top-1 right-1 w-2.5 h-2.5 bg-red-500 border-2 border-slate-900 rounded-full"></span>
                </button>

                <div class="flex items-center gap-3 pl-6 border-l border-slate-700">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-medium text-white"><?php echo htmlspecialchars($fullName); ?></p>
                        <p class="text-xs text-slate-400"><?php echo htmlspecialchars($username); ?></p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($fullName); ?>&background=0891b2&color=fff" alt="" class="w-10 h-10 rounded-full border-2 border-slate-700">
                </div>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-8 z-10">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-700/50 shadow-lg hover:border-cyan-500/30 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="boxes" class="w-6 h-6"></i>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 bg-slate-700 rounded-full text-slate-300">ทั้งหมด</span>
                    </div>
                    <p class="text-slate-400 text-sm font-medium mb-1">อุปกรณ์ในระบบ</p>
                    <h3 class="text-3xl font-bold text-white">450 <span class="text-sm font-normal text-slate-500">ชิ้น</span></h3>
                </div>

                <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-700/50 shadow-lg hover:border-green-500/30 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-green-500/20 flex items-center justify-center text-green-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="check-circle-2" class="w-6 h-6"></i>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 bg-slate-700 rounded-full text-slate-300">พร้อมใช้งาน</span>
                    </div>
                    <p class="text-slate-400 text-sm font-medium mb-1">อุปกรณ์ที่ว่าง</p>
                    <h3 class="text-3xl font-bold text-white">382 <span class="text-sm font-normal text-slate-500">ชิ้น</span></h3>
                </div>

                <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-700/50 shadow-lg hover:border-yellow-500/30 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-yellow-500/20 flex items-center justify-center text-yellow-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="arrow-right-left" class="w-6 h-6"></i>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 bg-slate-700 rounded-full text-slate-300">กำลังถูกยืม</span>
                    </div>
                    <p class="text-slate-400 text-sm font-medium mb-1">อยู่ระหว่างการยืม</p>
                    <h3 class="text-3xl font-bold text-white">65 <span class="text-sm font-normal text-slate-500">ชิ้น</span></h3>
                </div>

                <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-700/50 shadow-lg hover:border-red-500/30 transition-all group">
                    <div class="flex items-center justify-between mb-4">
                        <div class="w-12 h-12 rounded-xl bg-red-500/20 flex items-center justify-center text-red-400 group-hover:scale-110 transition-transform">
                            <i data-lucide="alert-circle" class="w-6 h-6"></i>
                        </div>
                        <span class="text-xs font-medium px-2.5 py-1 bg-red-500/10 border border-red-500/20 rounded-full text-red-400">ต้องติดตาม</span>
                    </div>
                    <p class="text-slate-400 text-sm font-medium mb-1">เลยกำหนดส่งคืน</p>
                    <h3 class="text-3xl font-bold text-red-400">3 <span class="text-sm font-normal text-red-500/50">รายการ</span></h3>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2 bg-slate-800/80 backdrop-blur-sm rounded-2xl border border-slate-700/50 shadow-lg overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-slate-700/50 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i data-lucide="clock" class="w-5 h-5 text-cyan-400"></i>
                            รายการเคลื่อนไหวล่าสุด
                        </h3>
                        <button class="text-sm text-cyan-400 hover:text-cyan-300 font-medium transition-colors">ดูประวัติทั้งหมด &rarr;</button>
                    </div>
                    <div class="overflow-x-auto flex-1">
                        <table class="w-full text-left text-sm whitespace-nowrap">
                            <thead class="bg-slate-900/50 text-slate-400">
                                <tr>
                                    <th class="px-6 py-4 font-medium">รหัสรายการ</th>
                                    <th class="px-6 py-4 font-medium">ผู้ยืม</th>
                                    <th class="px-6 py-4 font-medium">อุปกรณ์</th>
                                    <th class="px-6 py-4 font-medium">วันที่ทำรายการ</th>
                                    <th class="px-6 py-4 font-medium">สถานะ</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-700/50">
                                <tr class="hover:bg-slate-700/30 transition-colors">
                                    <td class="px-6 py-4 text-white font-medium">#TRX-2041</td>
                                    <td class="px-6 py-4">สมชาย ใจดี</td>
                                    <td class="px-6 py-4">ลูกฟุตบอล (Molten) <span class="text-xs text-slate-500 ml-1">x2</span></td>
                                    <td class="px-6 py-4 text-slate-400">วันนี้, 10:30 น.</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-yellow-500/10 text-yellow-400 text-xs font-medium border border-yellow-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-400"></span> กำลังยืม
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-700/30 transition-colors">
                                    <td class="px-6 py-4 text-white font-medium">#TRX-2040</td>
                                    <td class="px-6 py-4">สมหญิง รักเรียน</td>
                                    <td class="px-6 py-4">ไม้แบดมินตัน (Yonex) <span class="text-xs text-slate-500 ml-1">x1</span></td>
                                    <td class="px-6 py-4 text-slate-400">เมื่อวาน, 15:45 น.</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-500/10 text-green-400 text-xs font-medium border border-green-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span> คืนแล้ว
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-700/30 transition-colors">
                                    <td class="px-6 py-4 text-white font-medium">#TRX-2038</td>
                                    <td class="px-6 py-4">มานะ อดทน</td>
                                    <td class="px-6 py-4">ลูกบาสเกตบอล (Spalding) <span class="text-xs text-slate-500 ml-1">x1</span></td>
                                    <td class="px-6 py-4 text-slate-400">25 ก.พ. 2026</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-500/10 text-red-400 text-xs font-medium border border-red-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-400 animate-pulse"></span> เกินกำหนด
                                        </span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-slate-700/30 transition-colors">
                                    <td class="px-6 py-4 text-white font-medium">#TRX-2035</td>
                                    <td class="px-6 py-4">ปิติ ยินดี</td>
                                    <td class="px-6 py-4">ไม้ปิงปอง (Butterfly) <span class="text-xs text-slate-500 ml-1">x2</span></td>
                                    <td class="px-6 py-4 text-slate-400">24 ก.พ. 2026</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-500/10 text-green-400 text-xs font-medium border border-green-500/20">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span> คืนแล้ว
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-700/50 shadow-lg">
                        <h3 class="text-lg font-semibold text-white mb-4">เมนูด่วน (Quick Actions)</h3>
                        <div class="space-y-3">
                            <button class="w-full flex items-center justify-between p-4 bg-cyan-600 hover:bg-cyan-500 text-white rounded-xl transition-colors shadow-lg shadow-cyan-500/20 group">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="plus-circle" class="w-5 h-5 group-hover:scale-110 transition-transform"></i>
                                    <span class="font-medium">สร้างรายการยืมใหม่</span>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                            </button>
                            <button class="w-full flex items-center justify-between p-4 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-colors group">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="corner-down-left" class="w-5 h-5 text-green-400 group-hover:scale-110 transition-transform"></i>
                                    <span class="font-medium">รับคืนอุปกรณ์</span>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                            </button>
                            <button class="w-full flex items-center justify-between p-4 bg-slate-700 hover:bg-slate-600 text-white rounded-xl transition-colors group">
                                <div class="flex items-center gap-3">
                                    <i data-lucide="user-plus" class="w-5 h-5 text-blue-400 group-hover:scale-110 transition-transform"></i>
                                    <span class="font-medium">เพิ่มสมาชิกใหม่</span>
                                </div>
                                <i data-lucide="chevron-right" class="w-4 h-4 opacity-50 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                            </button>
                        </div>
                    </div>

                    <div class="bg-slate-800/80 backdrop-blur-sm rounded-2xl p-6 border border-slate-700/50 shadow-lg">
                        <h3 class="text-sm font-semibold text-slate-400 mb-4 uppercase tracking-wider">หมวดหมู่ยอดนิยม</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-white">ลูกฟุตบอล</span>
                                    <span class="text-slate-400">45/50 (ว่าง 5)</span>
                                </div>
                                <div class="w-full bg-slate-700 rounded-full h-2">
                                    <div class="bg-yellow-400 h-2 rounded-full" style="width: 90%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-white">ไม้แบดมินตัน</span>
                                    <span class="text-slate-400">10/30 (ว่าง 20)</span>
                                </div>
                                <div class="w-full bg-slate-700 rounded-full h-2">
                                    <div class="bg-green-400 h-2 rounded-full" style="width: 33%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-sm mb-1">
                                    <span class="text-white">ลูกบาสเกตบอล</span>
                                    <span class="text-slate-400">28/30 (ว่าง 2)</span>
                                </div>
                                <div class="w-full bg-slate-700 rounded-full h-2">
                                    <div class="bg-red-400 h-2 rounded-full" style="width: 93%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        lucide.createIcons();
        $(document).ready(function() {
            $('#btnLogout').on('click', function(e) {
                e.preventDefault();
                $.confirm({
                    title: 'ออกจากระบบ?',
                    content: 'คุณแน่ใจหรือไม่ว่าต้องการออกจากระบบ?',
                    type: 'red',
                    theme: 'modern',
                    buttons: {
                        confirm: {
                            text: 'ใช่, ออกจากระบบ',
                            btnClass: 'btn-red',
                            action: function () {
                                window.location.href = 'logout.php';
                            }
                        },
                        cancel: {
                            text: 'ยกเลิก',
                            btnClass: 'btn-default'
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>
