<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php?status=login-required');
    exit;
}

require_once 'db.php';

$orders = $conn->query('SELECT fullname, menu, order_date FROM orders ORDER BY id DESC');
$messages = $conn->query('SELECT fullname, email, phone, location, message FROM messages ORDER BY id DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        :root {
            --bg: #f5efe4;
            --surface: rgba(255, 251, 245, 0.88);
            --brand: #8b4d2f;
            --brand-strong: #5c2c18;
            --text: #25170f;
            --muted: #705a49;
            --line: rgba(102, 67, 39, 0.14);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 28px 20px;
            font-family: Georgia, "Times New Roman", serif;
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(215, 162, 79, 0.28), transparent 34%),
                linear-gradient(180deg, #fbf5eb 0%, var(--bg) 100%);
        }

        .card {
            max-width: 980px;
            margin: 0 auto;
            padding: 28px;
            border-radius: 28px;
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: 0 24px 50px rgba(67, 39, 18, 0.14);
            backdrop-filter: blur(14px);
        }

        h2 {
            margin: 0;
            font-size: 2rem;
        }

        .subtext {
            margin: 8px 0 0;
            color: var(--muted);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-top: 22px;
        }

        th {
            padding: 0 14px 10px;
            text-align: left;
            color: var(--brand);
            font-size: 0.86rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        td {
            padding: 16px 14px;
            background: rgba(255, 255, 255, 0.9);
            border-top: 1px solid var(--line);
            border-bottom: 1px solid var(--line);
        }

        td:first-child {
            border-left: 1px solid var(--line);
            border-radius: 14px 0 0 14px;
        }

        td:last-child {
            border-right: 1px solid var(--line);
            border-radius: 0 14px 14px 0;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .user-badge {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.82);
            border: 1px solid var(--line);
        }

        .dashboard-grid {
            display: grid;
            gap: 24px;
            margin-top: 24px;
        }

        .panel {
            padding: 22px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.55);
        }

        .panel h3 {
            margin: 0;
            font-size: 1.45rem;
        }

        .panel-copy {
            margin: 8px 0 0;
            color: var(--muted);
        }

        .table-wrap {
            overflow-x: auto;
        }

        a {
            color: var(--brand);
            text-decoration: none;
            font-weight: 700;
        }

        @media (max-width: 640px) {
            .card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="topbar">
            <div>
                <h2>Order Dashboard</h2>
                <p class="subtext">Track the latest guest orders and contact messages in one place.</p>
            </div>
            <div class="user-badge">
                <span>Signed in as <?php echo htmlspecialchars($_SESSION['user'], ENT_QUOTES, 'UTF-8'); ?></span>
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="panel">
                <h3>Food Orders</h3>
                <p class="panel-copy">Review the most recent orders submitted by guests.</p>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Customer</th>
                            <th>Menu</th>
                            <th>Order Date</th>
                        </tr>
                        <?php if ($orders && $orders->num_rows > 0): ?>
                            <?php while ($row = $orders->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['fullname'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['menu'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['order_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3">No orders found.</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>

            <div class="panel">
                <h3>Contact Messages</h3>
                <p class="panel-copy">View people who contacted the hotel and read their messages.</p>
                <div class="table-wrap">
                    <table>
                        <tr>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Location</th>
                            <th>Message</th>
                        </tr>
                        <?php if ($messages && $messages->num_rows > 0): ?>
                            <?php while ($row = $messages->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['fullname'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['location'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8'); ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No contact messages found.</td>
                            </tr>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<?php
$conn->close();
?>
