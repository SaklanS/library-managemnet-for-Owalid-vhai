<?php
include '../includes/header.php';
include '../config/db_config.php';

$report_type = $_GET['type'] ?? 'issued';
?>

<main class="col-md-10 main-content fade-in">
    <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> Reports</h2>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="?type=issued" class="btn btn-outline-primary <?php echo $report_type == 'issued' ? 'active' : ''; ?>">
                    <i class="bi bi-arrow-up"></i> Issued Books
                </a>
                <a href="?type=available" class="btn btn-outline-primary <?php echo $report_type == 'available' ? 'active' : ''; ?>">
                    <i class="bi bi-check-circle"></i> Available Books
                </a>
                <a href="?type=overdue" class="btn btn-outline-primary <?php echo $report_type == 'overdue' ? 'active' : ''; ?>">
                    <i class="bi bi-exclamation-triangle"></i> Overdue Books
                </a>
                <a href="?type=members" class="btn btn-outline-primary <?php echo $report_type == 'members' ? 'active' : ''; ?>">
                    <i class="bi bi-people"></i> Member Activity
                </a>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <?php
                switch($report_type) {
                    case 'available': echo 'Available Books Report'; break;
                    case 'overdue': echo 'Overdue Books Report'; break;
                    case 'members': echo 'Member Activity Report'; break;
                    default: echo 'Issued Books Report'; 
                }
                ?>
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <?php
                            switch($report_type) {
                                case 'available':
                                    echo "<th>Book ID</th><th>Title</th><th>Author</th><th>Category</th><th>Available Qty</th>";
                                    break;
                                case 'overdue':
                                    echo "<th>Book Title</th><th>Member Name</th><th>Due Date</th><th>Days Overdue</th>";
                                    break;
                                case 'members':
                                    echo "<th>Member ID</th><th>Name</th><th>Department</th><th>Books Issued</th><th>Currently Active</th>";
                                    break;
                                default:
                                    echo "<th>Book Title</th><th>Member Name</th><th>Issue Date</th><th>Due Date</th><th>Status</th>";
                            }
                            ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($report_type == 'available') {
                            $query = "SELECT id, title, author, category, available FROM books WHERE available > 0 ORDER BY title";
                            $result = $conn->query($query);
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                        <td>#{$row['id']}</td>
                                        <td>{$row['title']}</td>
                                        <td>{$row['author']}</td>
                                        <td><span class='badge bg-info'>{$row['category']}</span></td>
                                        <td><strong>{$row['available']}</strong></td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted'>No available books</td></tr>";
                            }
                        } elseif ($report_type == 'overdue') {
                            $query = "SELECT b.title, m.name, br.due_date, DATEDIFF(CURDATE(), br.due_date) as days_overdue
                                FROM borrow_records br
                                JOIN books b ON br.book_id = b.id
                                JOIN members m ON br.member_id = m.id
                                WHERE br.status = 'overdue' OR (br.status = 'active' AND br.due_date < CURDATE())
                                ORDER BY br.due_date ASC";
                            $result = $conn->query($query);
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                        <td>{$row['title']}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['due_date']}</td>
                                        <td><span class='badge bg-danger'>{$row['days_overdue']} days</span></td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' class='text-center text-muted'>No overdue books</td></tr>";
                            }
                        } elseif ($report_type == 'members') {
                            $query = "SELECT m.id, m.name, m.department,
                                COUNT(br.id) as total_issues,
                                SUM(CASE WHEN br.status = 'active' THEN 1 ELSE 0 END) as active_issues
                                FROM members m
                                LEFT JOIN borrow_records br ON m.id = br.member_id
                                GROUP BY m.id, m.name, m.department
                                ORDER BY m.name";
                            $result = $conn->query($query);
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                        <td>#{$row['id']}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['department']}</td>
                                        <td><strong>{$row['total_issues']}</strong></td>
                                        <td><span class='badge bg-info'>{$row['active_issues']}</span></td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted'>No members</td></tr>";
                            }
                        } else {
                            $query = "SELECT b.title, m.name, br.issue_date, br.due_date, br.status
                                FROM borrow_records br
                                JOIN books b ON br.book_id = b.id
                                JOIN members m ON br.member_id = m.id
                                ORDER BY br.issue_date DESC";
                            $result = $conn->query($query);
                            if ($result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    $status_class = $row['status'] == 'returned' ? 'success' : 'warning';
                                    echo "<tr>
                                        <td>{$row['title']}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['issue_date']}</td>
                                        <td>{$row['due_date']}</td>
                                        <td><span class='badge bg-{$status_class}'>".ucfirst($row['status'])."</span></td>
                                    </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center text-muted'>No issued books</td></tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
