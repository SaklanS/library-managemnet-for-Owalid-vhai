<?php
include '../includes/header.php';
include '../config/db_config.php';

// Get statistics
$total_books = $conn->query("SELECT SUM(quantity) as total FROM books")->fetch_assoc()['total'] ?? 0;
$available_books = $conn->query("SELECT SUM(available) as total FROM books")->fetch_assoc()['total'] ?? 0;
$issued_books = $total_books - $available_books;
$total_members = $conn->query("SELECT COUNT(*) as total FROM members")->fetch_assoc()['total'] ?? 0;
$overdue_books = $conn->query("SELECT COUNT(*) as total FROM borrow_records WHERE status = 'overdue'")->fetch_assoc()['total'] ?? 0;
$active_loans = $conn->query("SELECT COUNT(*) as total FROM borrow_records WHERE status = 'active'")->fetch_assoc()['total'] ?? 0;
$returned_books = $conn->query("SELECT COUNT(*) as total FROM borrow_records WHERE status = 'returned'")->fetch_assoc()['total'] ?? 0;
?>

<main class="col-md-10 main-content fade-in">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="mb-0">
                <i class="bi bi-speedometer2"></i> Dashboard
            </h2>
            <small class="text-muted">Welcome back! Here's your library overview.</small>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#quickAddModal">
                    <i class="bi bi-plus-circle"></i> Quick Add
                </button>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="location.reload()">
                    <i class="bi bi-arrow-clockwise"></i> Refresh
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card quick-action">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number text-primary"><?php echo $total_books; ?></div>
                        <div class="stat-label">Total Books</div>
                    </div>
                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addBookModal" title="Add New Book">
                        <i class="bi bi-plus"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success quick-action">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number" style="color: #198754;"><?php echo $available_books; ?></div>
                        <div class="stat-label">Available Books</div>
                    </div>
                    <a href="/library/pages/reports.php?type=available" class="btn btn-sm btn-success" title="View Available">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning quick-action">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number" style="color: #ffc107;"><?php echo $active_loans; ?></div>
                        <div class="stat-label">Active Loans</div>
                    </div>
                    <a href="/library/pages/borrow.php" class="btn btn-sm btn-warning" title="Manage Loans">
                        <i class="bi bi-arrow-left-right"></i>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger quick-action">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-number" style="color: #dc3545;"><?php echo $overdue_books; ?></div>
                        <div class="stat-label">Overdue Books</div>
                    </div>
                    <a href="/library/pages/reports.php?type=overdue" class="btn btn-sm btn-danger" title="View Overdue">
                        <i class="bi bi-exclamation-triangle"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-people"></i> Total Members
                        </h6>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <div style="font-size: 2.5rem; color: var(--primary-color); font-weight: bold;">
                        <?php echo $total_members; ?>
                    </div>
                    <small class="text-muted">Active members in system</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-check-circle"></i> Returned Books
                        </h6>
                        <a href="/library/pages/reports.php?type=issued" class="btn btn-sm btn-success">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                    <div style="font-size: 2.5rem; color: #198754; font-weight: bold;">
                        <?php echo $returned_books; ?>
                    </div>
                    <small class="text-muted">Completed transactions</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="card-title mb-0">
                            <i class="bi bi-bar-chart"></i> Issued Books
                        </h6>
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#issueBookModal">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <div style="font-size: 2.5rem; color: #0d6efd; font-weight: bold;">
                        <?php echo $issued_books; ?>
                    </div>
                    <small class="text-muted">Currently on loan</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Books Section -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-exclamation-triangle"></i> Overdue Books (<?php echo $overdue_books; ?>)
                    </h5>
                    <a href="/library/pages/reports.php?type=overdue" class="btn btn-sm btn-outline-danger">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Book Title</th>
                                    <th>Member Name</th>
                                    <th>Due Date</th>
                                    <th>Days Overdue</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $overdue_query = "SELECT br.id, b.title, m.name, br.due_date, 
                                    DATEDIFF(CURDATE(), br.due_date) as days_overdue
                                    FROM borrow_records br
                                    JOIN books b ON br.book_id = b.id
                                    JOIN members m ON br.member_id = m.id
                                    WHERE br.status = 'overdue'
                                    ORDER BY br.due_date ASC
                                    LIMIT 5";
                                $overdue_result = $conn->query($overdue_query);
                                
                                if ($overdue_result->num_rows > 0) {
                                    while($row = $overdue_result->fetch_assoc()) {
                                        echo "<tr>
                                            <td><strong>{$row['title']}</strong></td>
                                            <td>{$row['name']}</td>
                                            <td>{$row['due_date']}</td>
                                            <td><span class='badge bg-danger'>{$row['days_overdue']} days</span></td>
                                            <td>
                                                <a href='/library/pages/borrow.php' class='btn btn-sm btn-primary'>
                                                    <i class='bi bi-arrow-counterclockwise'></i> Return
                                                </a>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center text-muted py-4'><i class='bi bi-check-circle'></i> No overdue books</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-clock-history"></i> Recent Transactions
                    </h5>
                    <a href="/library/pages/reports.php?type=issued" class="btn btn-sm btn-outline-primary">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Book</th>
                                    <th>Member</th>
                                    <th>Issue Date</th>
                                    <th>Due Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $recent_query = "SELECT b.title, m.name, br.issue_date, br.due_date, br.status
                                    FROM borrow_records br
                                    JOIN books b ON br.book_id = b.id
                                    JOIN members m ON br.member_id = m.id
                                    ORDER BY br.created_at DESC
                                    LIMIT 8";
                                $recent_result = $conn->query($recent_query);
                                
                                if ($recent_result->num_rows > 0) {
                                    while($row = $recent_result->fetch_assoc()) {
                                        $status_class = ($row['status'] == 'returned') ? 'success' : (($row['status'] == 'overdue') ? 'danger' : 'warning');
                                        echo "<tr>
                                            <td><small>{$row['title']}</small></td>
                                            <td><small>{$row['name']}</small></td>
                                            <td><small>{$row['issue_date']}</small></td>
                                            <td><small>{$row['due_date']}</small></td>
                                            <td><span class='badge bg-{$status_class}'>" . ucfirst($row['status']) . "</span></td>
                                        </tr>";
                                    }
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Quick Add Modal -->
<div class="modal fade" id="quickAddModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Quick Add Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="list-group list-group-lg">
                    <button type="button" class="list-group-item list-group-item-action" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#addBookModal">
                        <i class="bi bi-book me-3" style="color: var(--primary-color); font-size: 1.5rem;"></i>
                        <div>
                            <h6 class="mb-0">Add New Book</h6>
                            <small class="text-muted">Add a new book to the library</small>
                        </div>
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                        <i class="bi bi-person-plus me-3" style="color: #198754; font-size: 1.5rem;"></i>
                        <div>
                            <h6 class="mb-0">Add New Member</h6>
                            <small class="text-muted">Register a new member</small>
                        </div>
                    </button>
                    <button type="button" class="list-group-item list-group-item-action" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#issueBookModal">
                        <i class="bi bi-arrow-left-right me-3" style="color: #ffc107; font-size: 1.5rem;"></i>
                        <div>
                            <h6 class="mb-0">Issue Book</h6>
                            <small class="text-muted">Issue a book to a member</small>
                        </div>
                    </button>
                    <a href="/library/pages/reports.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-bar-chart me-3" style="color: #0d6efd; font-size: 1.5rem;"></i>
                        <div>
                            <h6 class="mb-0">View Reports</h6>
                            <small class="text-muted">Generate and view reports</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Book Modal (copied from books.php) -->
<div class="modal fade" id="addBookModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Book</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addBookForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Author</label>
                        <input type="text" class="form-control" name="author" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <input type="text" class="form-control" name="category">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ISBN</label>
                        <input type="text" class="form-control" name="isbn">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" class="form-control" name="quantity" min="1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Member Modal (copied from members.php) -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addMemberForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Roll Number</label>
                        <input type="text" class="form-control" name="roll_number">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <input type="text" class="form-control" name="department">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contact</label>
                        <input type="text" class="form-control" name="contact">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Issue Book Modal (copied from borrow.php) -->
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
document.getElementById('addBookForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('../api/books/add.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error adding book');
        }
    });
});

document.getElementById('addMemberForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch('../api/members/add.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Error adding member');
        }
    });
});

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

