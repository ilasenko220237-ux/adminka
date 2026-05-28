<?php
// Подключение к базе данных
$host = 'localhost';
$dbname = 'x92351hi_123';
$username = 'x92351hi_123';
$password = 'x92351hi-123';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// Получение статистики


// Получение всех заявок
$stmt = $pdo->query("SELECT * FROM bookings ORDER BY id DESC");
$bookings = $stmt->fetchAll();

// Обработка действий
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve'])) {
        $id = $_POST['approve'];
        $pdo->prepare("UPDATE bookings SET status = 'approved' WHERE id = ?")->execute([$id]);
        header("Location: admin.php");
        exit;
    }
    if (isset($_POST['delete'])) {
        $id = $_POST['delete'];
        $pdo->prepare("DELETE FROM bookings WHERE id = ?")->execute([$id]);
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админка Karatell</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; }
        .header { background: #2c3e50; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 1.5rem; }
        .logout { background: #e74c3c; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 4px; }
        .container { max-width: 1400px; margin: 2rem auto; padding: 0 2rem; }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 2rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); text-align: center; }
        .stat-card h3 { font-size: 2rem; color: #3498db; margin-bottom: 0.5rem; }
        .stat-card p { color: #7f8c8d; }
        .refresh-btn { background: #3498db; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 4px; cursor: pointer; margin-bottom: 1rem; }
        .refresh-btn:hover { background: #2980b9; }
        table { width: 100%; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1); border-collapse: collapse; }
        th, td { padding: 1rem; text-align: left; border-bottom: 1px solid #ecf0f1; }
        th { background: #34495e; color: white; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        .status { padding: 0.25rem 0.75rem; border-radius: 20px; font-size: 0.875rem; font-weight: 500; }
        .status.pending { background: #f39c12; color: white; }
        .status.approved { background: #27ae60; color: white; }
        .status.cancelled { background: #e74c3c; color: white; }
        .actions { display: flex; gap: 0.5rem; }
        .btn { padding: 0.5rem 1rem; border: none; border-radius: 4px; cursor: pointer; font-size: 0.875rem; }
        .btn-approve { background: #27ae60; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-view { background: #3498db; color: white; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; }
        .modal-content { background: white; max-width: 600px; margin: 2rem auto; padding: 2rem; border-radius: 8px; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        .close { font-size: 1.5rem; cursor: pointer; }
        .detail-row { margin-bottom: 1rem; }
        .detail-row label { font-weight: 600; color: #7f8c8d; display: block; margin-bottom: 0.25rem; }
        .footer { text-align: center; padding: 2rem; color: #7f8c8d; margin-top: 2rem; }
    </style>
</head>
<body>
    <header class="header">
        <h1>🛠️ Админ-панель</h1>
        <a href="logout.php" class="logout">🚪 Выйти</a>
    </header>

    <div class="container">
        <h2>📋 Заявки на бронирование</h2>
        
        <div class="stats">
            <div class="stat-card">
                <h3><?= $stats['total'] ?></h3>
                <p>Всего</p>
            </div>
            <div class="stat-card">
                <h3><?= $stats['pending'] ?></h3>
                <p>Ожидают</p>
            </div>
            <div class="stat-card">
                <h3><?= $stats['approved'] ?></h3>
                <p>Одобрено</p>
            </div>
        </div>

        <button class="refresh-btn" onclick="location.reload()">🔄 Обновить</button>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Клиент</th>
                    <th>Телефон</th>
                    <th>Номер</th>
                    <th>Даты</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                <tr>
                    <td colspan="7" style="text-align: center;">Заявок пока нет</td>
                </tr>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                <tr>
                    <td><?= htmlspecialchars($booking['id']) ?></td>
                    <td><?= htmlspecialchars($booking['name'] . ' ' . $booking['surname']) ?></td>
                    <td><?= htmlspecialchars($booking['phone']) ?></td>
                    <td><?= htmlspecialchars($booking['room_name']) ?></td>
                    <td><?= date('d.m.Y', strtotime($booking['checkin'])) ?> - <?= date('d.m.Y', strtotime($booking['checkout'])) ?></td>
                    <td>
                        <span class="status <?= htmlspecialchars($booking['status'] ?? 'pending') ?>">
                            <?= $booking['status'] === 'approved' ? 'Одобрено' : ($booking['status'] === 'cancelled' ? 'Отклонено' : 'Ожидает') ?>
                        </span>
                    </td>
                    <td class="actions">
                        <button class="btn btn-view" onclick="showDetails(<?= htmlspecialchars(json_encode($booking)) ?>)">👁️</button>
                        <?php if (($booking['status'] ?? 'pending') === 'pending'): ?>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="approve" value="<?= $booking['id'] ?>">
                            <button type="submit" class="btn btn-approve">✅</button>
                        </form>
                        <?php endif; ?>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить заявку?')">
                            <input type="hidden" name="delete" value="<?= $booking['id'] ?>">
                            <button type="submit" class="btn btn-delete">🗑️</button>
                        </form>
                    </td>
                </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>📄 Детали заявки #<span id="detailId"></span></h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div id="detailContent"></div>
        </div>
    </div>

    <footer class="footer">
        karatell Admin Panel © <?= date('Y') ?>
    </footer>

    <script>
        function showDetails(booking) {
            document.getElementById('detailId').textContent = booking.id;
            document.getElementById('detailContent').innerHTML = `
                <div class="detail-row">
                    <label>Имя:</label>
                    <div>${booking.name} ${booking.surname}</div>
                </div>
                <div class="detail-row">
                    <label>Телефон:</label>
                    <div>${booking.phone}</div>
                </div>
                <div class="detail-row">
                    <label>Email:</label>
                    <div>${booking.email || 'Не указан'}</div>
                </div>
                <div class="detail-row">
                    <label>Категория:</label>
                    <div>${booking.category}</div>
                </div>
                <div class="detail-row">
                    <label>Номер:</label>
                    <div>${booking.room_name}</div>
                </div>
                <div class="detail-row">
                    <label>Заезд:</label>
                    <div>${new Date(booking.checkin).toLocaleDateString('ru-RU')}</div>
                </div>
                <div class="detail-row">
                    <label>Выезд:</label>
                    <div>${new Date(booking.checkout).toLocaleDateString('ru-RU')}</div>
                </div>
                <div class="detail-row">
                    <label>Статус:</label>
                    <div>${booking.status === 'approved' ? 'Одобрено' : (booking.status === 'cancelled' ? 'Отклонено' : 'Ожидает')}</div>
                </div>
            `;
            document.getElementById('detailModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('detailModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        }
    </script>
</body>
</html>