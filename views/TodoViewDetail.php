<?php
if (!isset($todo) || empty($todo)) {
    echo "Data todo tidak tersedia";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Todo - <?= htmlspecialchars($todo['title']) ?></title>
    <link href="/assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Primary Colors - Matching Dashboard */
            --primary: #6366F1;
            --primary-dark: #4F46E5;
            --primary-light: #818CF8;
            --primary-bg: #EEF2FF;
            
            /* Sidebar Colors */
            --sidebar-dark: #1E293B;
            --sidebar-darker: #0F172A;
            
            /* Success - Green */
            --success: #10B981;
            --success-dark: #059669;
            --success-bg: #D1FAE5;
            
            /* Warning - Orange */
            --warning: #F59E0B;
            --warning-dark: #D97706;
            --warning-bg: #FEF3C7;
            
            /* Danger - Red */
            --danger: #EF4444;
            --danger-dark: #DC2626;
            --danger-bg: #FEE2E2;
            
            /* Info - Cyan */
            --info: #06B6D4;
            --info-dark: #0891B2;
            --info-bg: #CFFAFE;
            
            /* Neutrals */
            --white: #FFFFFF;
            --bg-main: #F1F5F9;
            --bg-light: #F8FAFC;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --text-dark: #1E293B;
            
            /* Shadows */
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg-main);
            min-height: 100vh;
            padding: 2rem;
            color: var(--text-dark);
            line-height: 1.6;
        }
        
        /* Back Button */
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            background: var(--white);
            color: var(--gray-700);
            text-decoration: none;
            padding: 0.875rem 1.75rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.95rem;
            box-shadow: var(--shadow);
            transition: all 0.3s ease;
            margin-bottom: 2rem;
            border: 1px solid var(--gray-200);
        }
        
        .back-button:hover {
            background: var(--sidebar-dark);
            color: var(--white);
            transform: translateX(-4px);
            box-shadow: var(--shadow-md);
            border-color: var(--sidebar-dark);
        }
        
        /* Main Container */
        .detail-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .detail-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
        }
        
        /* Header Section */
        .detail-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 3rem 2.5rem;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }
        
        /* Decorative pattern */
        .detail-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
        }
        
        .todo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
        }
        
        .todo-icon i {
            font-size: 2rem;
            color: var(--white);
        }
        
        .detail-title {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 1.25rem;
            line-height: 1.3;
        }
        
        /* Status Badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.625rem 1.5rem;
            border-radius: 24px;
            font-weight: 600;
            font-size: 0.95rem;
            backdrop-filter: blur(10px);
        }
        
        .status-badge.pending {
            background: var(--warning-bg);
            color: var(--warning-dark);
            border: 2px solid var(--warning);
        }
        
        .status-badge.completed {
            background: var(--success-bg);
            color: var(--success-dark);
            border: 2px solid var(--success);
        }
        
        /* Content Section */
        .detail-content {
            padding: 2.5rem;
        }
        
        /* Info Boxes */
        .info-box {
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 1.75rem;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
        }
        
        .info-box:hover {
            background: var(--white);
            border-color: var(--primary-light);
            box-shadow: var(--shadow-md);
        }
        
        .info-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-500);
            margin-bottom: 0.875rem;
        }
        
        .info-label i {
            font-size: 0.95rem;
            color: var(--primary);
        }
        
        .info-value {
            font-size: 1.05rem;
            color: var(--text-dark);
            line-height: 1.7;
        }
        
        /* Time Grid */
        .time-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .time-box {
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 1.75rem;
            transition: all 0.3s ease;
        }
        
        .time-box:hover {
            background: var(--white);
            border-color: var(--info);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }
        
        .time-day {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }
        
        .time-detail {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            font-size: 0.95rem;
            margin-top: 0.5rem;
        }
        
        .time-detail i {
            color: var(--info);
        }
        
        /* ID Box */
        .id-box {
            background: var(--primary-bg);
            border: 2px solid var(--primary);
            border-radius: 12px;
            padding: 1.75rem;
            text-align: center;
        }
        
        .id-badge {
            display: inline-block;
            background: var(--white);
            color: var(--primary);
            padding: 0.75rem 2rem;
            border-radius: 12px;
            font-family: 'Courier New', monospace;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: var(--shadow);
            border: 2px solid var(--primary);
        }
        
        /* Action Buttons */
        .action-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }
        
        .btn-action {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            border: 2px solid;
            font-weight: 600;
            font-size: 0.95rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.625rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-edit {
            background: var(--warning);
            border-color: var(--warning);
            color: var(--white);
        }
        
        .btn-edit:hover {
            background: var(--warning-dark);
            border-color: var(--warning-dark);
            color: var(--white);
        }
        
        .btn-delete {
            background: var(--danger);
            border-color: var(--danger);
            color: var(--white);
        }
        
        .btn-delete:hover {
            background: var(--danger-dark);
            border-color: var(--danger-dark);
            color: var(--white);
        }
        
        /* Modal Styling */
        .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }
        
        .modal-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            border: none;
            padding: 1.5rem 2rem;
        }
        
        .modal-header .modal-title {
            color: var(--white);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .btn-close {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 8px;
            opacity: 1;
            filter: brightness(0) invert(1);
        }
        
        .btn-close:hover {
            background: rgba(255, 255, 255, 0.5);
        }
        
        .modal-body {
            padding: 2rem;
            background: var(--white);
        }
        
        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .form-label i {
            color: var(--primary);
        }
        
        .form-control, .form-select {
            border: 2px solid var(--gray-300);
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
            background: var(--white);
            font-size: 0.95rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-bg);
            outline: none;
        }
        
        .modal-footer {
            border: none;
            padding: 1.5rem 2rem;
            background: var(--gray-50);
        }
        
        .modal-footer .btn {
            padding: 0.75rem 1.75rem;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }
        
        .modal-footer .btn-secondary {
            background: var(--gray-500);
            color: var(--white);
        }
        
        .modal-footer .btn-secondary:hover {
            background: var(--gray-600);
        }
        
        .modal-footer .btn-primary {
            background: var(--primary);
            color: var(--white);
        }
        
        .modal-footer .btn-primary:hover {
            background: var(--primary-dark);
        }
        
        .modal-footer .btn-danger {
            background: var(--danger);
            color: var(--white);
        }
        
        .modal-footer .btn-danger:hover {
            background: var(--danger-dark);
        }
        
        /* Delete Modal Special Header */
        .modal-header.danger {
            background: linear-gradient(135deg, var(--danger), var(--danger-dark));
        }
        
        /* Text danger */
        .text-danger {
            color: var(--danger) !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }
            
            .detail-header {
                padding: 2rem 1.5rem;
            }
            
            .detail-title {
                font-size: 1.75rem;
            }
            
            .detail-content {
                padding: 1.5rem;
            }
            
            .time-grid {
                grid-template-columns: 1fr;
            }
            
            .action-section {
                grid-template-columns: 1fr;
            }
        }
        
        /* Smooth animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .detail-card {
            animation: fadeIn 0.4s ease;
        }
    </style>
</head>
<body>
    <div class="detail-container">
        <!-- Back Button -->
        <a href="index.php" class="back-button">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar Todo
        </a>
        
        <!-- Detail Card -->
        <div class="detail-card">
            <!-- Header -->
            <div class="detail-header">
                <div class="header-content">
                    <div class="todo-icon">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h1 class="detail-title"><?= htmlspecialchars($todo['title']) ?></h1>
                    
                    <?php 
                    $isFinished = ($todo['is_finished'] === 't' || $todo['is_finished'] === true || $todo['is_finished'] === '1' || $todo['is_finished'] === 1);
                    ?>
                    
                    <div class="status-badge <?= $isFinished ? 'completed' : 'pending' ?>">
                        <i class="fas fa-<?= $isFinished ? 'check-circle' : 'clock' ?>"></i>
                        <?= $isFinished ? 'Selesai' : 'Belum Selesai' ?>
                    </div>
                </div>
            </div>
            
            <!-- Content -->
            <div class="detail-content">
                <!-- Description -->
                <div class="info-box">
                    <div class="info-label">
                        <i class="fas fa-align-left"></i>
                        Deskripsi
                    </div>
                    <div class="info-value">
                        <?php if (!empty($todo['description'])): ?>
                            <?= nl2br(htmlspecialchars($todo['description'])) ?>
                        <?php else: ?>
                            <span style="color: var(--gray-400); font-style: italic;">Tidak ada deskripsi</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Time Information -->
                <div class="time-grid">
                    <div class="time-box">
                        <div class="info-label">
                            <i class="fas fa-calendar-plus"></i>
                            Tanggal Dibuat
                        </div>
                        <?php
                        $createdDate = new DateTime($todo['created_at']);
                        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        $monthNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 
                                       'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                        $dayName = $dayNames[$createdDate->format('w')];
                        $monthName = $monthNames[(int)$createdDate->format('n')];
                        ?>
                        <div class="time-day">
                            <?= $dayName ?>, <?= $createdDate->format('d') ?> <?= $monthName ?> <?= $createdDate->format('Y') ?>
                        </div>
                        <div class="time-detail">
                            <i class="fas fa-clock"></i>
                            <?= $createdDate->format('H:i') ?> WIB
                        </div>
                    </div>
                    
                    <div class="time-box">
                        <div class="info-label">
                            <i class="fas fa-calendar-check"></i>
                            Terakhir Diupdate
                        </div>
                        <?php
                        $updatedDate = new DateTime($todo['updated_at']);
                        $dayName = $dayNames[$updatedDate->format('w')];
                        $monthName = $monthNames[(int)$updatedDate->format('n')];
                        ?>
                        <div class="time-day">
                            <?= $dayName ?>, <?= $updatedDate->format('d') ?> <?= $monthName ?> <?= $updatedDate->format('Y') ?>
                        </div>
                        <div class="time-detail">
                            <i class="fas fa-clock"></i>
                            <?= $updatedDate->format('H:i') ?> WIB
                        </div>
                    </div>
                </div>
                
                <!-- ID Box -->
                <div class="id-box">
                    <div class="info-label" style="justify-content: center;">
                        <i class="fas fa-hashtag"></i>
                        ID Todo
                    </div>
                    <div class="id-badge">#<?= $todo['id'] ?></div>
                </div>
                
                <!-- Action Buttons -->
                <div class="action-section">
                    <button class="btn-action btn-edit" 
                            onclick="showModalEditTodo(<?= $todo['id'] ?>, '<?= htmlspecialchars(addslashes($todo['title'])) ?>', '<?= htmlspecialchars(addslashes($todo['description'] ?? '')) ?>', '<?= $todo['is_finished'] ?>')">
                        <i class="fas fa-edit"></i>
                        Ubah Todo
                    </button>
                    <button class="btn-action btn-delete" 
                            onclick="showModalDeleteTodo(<?= $todo['id'] ?>, '<?= htmlspecialchars(addslashes($todo['title'])) ?>')">
                        <i class="fas fa-trash-alt"></i>
                        Hapus Todo
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- MODAL EDIT TODO -->
    <div class="modal fade" id="editTodo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-edit"></i>
                        Ubah Todo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="?page=update" method="POST">
                    <input name="id" type="hidden" id="inputEditTodoId">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="inputEditTitle" class="form-label">
                                <i class="fas fa-heading"></i>
                                Judul <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="title" class="form-control" id="inputEditTitle" required maxlength="250">
                        </div>
                        <div class="mb-3">
                            <label for="inputEditDescription" class="form-label">
                                <i class="fas fa-align-left"></i>
                                Deskripsi
                            </label>
                            <textarea name="description" class="form-control" id="inputEditDescription" rows="4"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="selectEditStatus" class="form-label">
                                <i class="fas fa-tasks"></i>
                                Status
                            </label>
                            <select class="form-select" name="is_finished" id="selectEditStatus">
                                <option value="0">Belum Selesai</option>
                                <option value="1">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- MODAL DELETE TODO -->
    <div class="modal fade" id="deleteTodo" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header danger">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle"></i>
                        Hapus Todo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-trash-alt fa-3x mb-3" style="color: var(--danger);"></i>
                    <h5 style="color: var(--text-dark); font-weight: 700;">Apakah Anda yakin?</h5>
                    <p class="mb-0" style="color: var(--gray-600);">
                        Anda akan menghapus todo: <strong style="color: var(--danger);" id="deleteTodoTitle"></strong>
                    </p>
                    <p style="color: var(--gray-500); font-size: 0.9rem; margin-top: 0.5rem;">
                        Tindakan ini tidak dapat dibatalkan!
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <a id="btnDeleteTodo" class="btn btn-danger">
                        <i class="fas fa-trash"></i> Ya, Hapus
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="/assets/vendor/bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
    <script>
    function showModalEditTodo(todoId, title, description, isFinished) {
        document.getElementById("inputEditTodoId").value = todoId;
        document.getElementById("inputEditTitle").value = title;
        document.getElementById("inputEditDescription").value = description;
        let statusValue = (isFinished === 't' || isFinished === '1' || isFinished === 1 || isFinished === true) ? '1' : '0';
        document.getElementById("selectEditStatus").value = statusValue;
        var myModal = new bootstrap.Modal(document.getElementById("editTodo"));
        myModal.show();
    }
    
    function showModalDeleteTodo(todoId, title) {
        document.getElementById("deleteTodoTitle").innerText = title;
        document.getElementById("btnDeleteTodo").setAttribute("href", `?page=delete&id=${todoId}`);
        var myModal = new bootstrap.Modal(document.getElementById("deleteTodo"));
        myModal.show();
    }
    </script>
</body>
</html>
