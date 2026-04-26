<?php
include '../includes/header.php';
include '../config/db_config.php';

// Handle return book
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['return_id'])) {
    $id = intval($_POST['return_id']);
    $conn->query("UPDATE borrow_records SET return_date = CURDATE(), status = 'returned' WHERE id = $id");
    
    // Update book available count
    $book_id = $conn->query("SELECT book_id FROM borrow_records WHERE id = $id")->fetch_assoc()['book_id'];
    $conn->query("UPDATE books SET available = available + 1 WHERE id = $book_id");
}

// Get active borrowings
$active_borrows = $conn->query("
    SELECT br.id, b.title, m.name, br.issue_date, br.due_date,
           DATEDIFF(CURDATE(), br.due_date) as days_overdue
    FROM borrow_records br
    JOIN books b ON br.book_id = b.id
    JOIN members m ON br.member_id = m.id
    WHERE br.status = 'active'
    ORDER BY br.due_date ASC
");
?>

<main class="col-md-10 main-content fade-in">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-arrow-left-right"></i> Issue/Return Books</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#issueBookModal">
            <i class="bi bi-plus-circle"></i> Issue Book
        </button>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">Active Borrowings</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Member Name</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($active_borrows->num_rows > 0) {
                            while($borrow = $active_borrows->fetch_assoc()) {
                                $status_class = $borrow['days_overdue'] > 0 ? 'danger' : 'success';
                                $status_text = $borrow['days_overdue'] > 0 ? 'Overdue' : 'Active';
                                echo "<tr>
                                    <td>{$borrow['title']}</td>
                                    <td>{$borrow['name']}</td>
                                    <td>{$borrow['issue_date']}</td>
                                    <td>{$borrow['due_date']}</td>
                                    <td><span class='badge bg-{$status_class}'>{$status_text}</span></td>
                                    <td>
                                        <form method='POST' style='display:inline;'>
                                            <input type='hidden' name='return_id' value='{$borrow['id']}'>
                                            <button type='submit' class='btn btn-sm btn-success' onclick=\"return confirm('Return this book?')\">
                                                <i class='bi bi-check-circle'></i> Return
                                            </button>
                                        </form>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted'>No active borrowings</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<!-- Issue Book Modal -->
<div class="modal fade" id="issueBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Issue Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="issueBookForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Member</label>
                        <select class="form-select" name="member_id" required>
                            <option value="">-- Select Member --</option>
                            <?php
                            $members = $conn->query("SELECT id, name FROM members ORDER BY name");
                            while($member = $members->fetch_assoc()) {
                                echo "<option value='{$member['id']}'>{$member['name']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Book</label>
                        <select class="form-select" name="book_id" required>
                            <option value="">-- Select Book --</option>
                            <?php
                            $books = $conn->query("SELECT id, title, available FROM books WHERE available > 0 ORDER BY title");
                            while($book = $books->fetch_assoc()) {
                                echo "<option value='{$book['id']}'>{$book['title']} ({$book['available']} available)</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Issue Date</label>
                        <input type="date" class="form-control" name="issue_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Due Date</label>
                        <input type="date" class="form-control" name="due_date" value="<?php echo date('Y-m-d', strtotime('+14 days')); ?>" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Issue Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('issueBookForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('../api/borrow/issue.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error issuing book: ' + data.message);
        }
    });
});
</script>

<?php include '../includes/footer.php'; ?>
