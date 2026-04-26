        </div>
    </div>
    <footer class="bg-light py-4 mt-5 border-top">
        <div class="container text-center text-muted">
            <p>&copy; 2026 Library Management System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Settings Modal -->
    <div class="modal fade" id="settingsModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-gear"></i> System Settings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Default Loan Duration</h6>
                                <small class="text-muted">Currently: 14 days</small>
                            </div>
                            <span class="badge bg-primary">14 days</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Fine Per Day</h6>
                                <small class="text-muted">For overdue books</small>
                            </div>
                            <span class="badge bg-info">Not Set</span>
                        </a>
                        <a href="#" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Max Books Per Member</h6>
                                <small class="text-muted">Maximum borrowing limit</small>
                            </div>
                            <span class="badge bg-success">Unlimited</span>
                        </a>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" disabled>Edit Settings</button>
                </div>
            </div>
        </div>
    </div>

    <!-- About System Modal -->
    <div class="modal fade" id="aboutModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-info-circle"></i> About Library System</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <i class="bi bi-book" style="font-size: 3rem; color: var(--primary-color);"></i>
                    </div>
                    <h6 class="text-center mb-1">Library Management System</h6>
                    <p class="text-center text-muted mb-4">
                        <strong>Version 1.0</strong><br>
                        April 2026
                    </p>
                    <hr>
                    <h6>System Information</h6>
                    <div class="list-group list-group-sm">
                        <div class="list-group-item">
                            <small><strong>Application:</strong> Library Management System</small>
                        </div>
                        <div class="list-group-item">
                            <small><strong>Version:</strong> 1.0</small>
                        </div>
                        <div class="list-group-item">
                            <small><strong>Database:</strong> MySQL</small>
                        </div>
                        <div class="list-group-item">
                            <small><strong>Backend:</strong> PHP (Procedural)</small>
                        </div>
                        <div class="list-group-item">
                            <small><strong>Frontend:</strong> HTML5, CSS3, Bootstrap 5</small>
                        </div>
                    </div>
                    <hr>
                    <p class="small text-muted text-center mb-0">
                        A simple, modern Library Management System for managing books, members, and borrowing transactions.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person"></i> User Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div style="font-size: 4rem; color: var(--primary-color);">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item">
                            <small class="text-muted">USERNAME</small>
                            <h6 class="mb-0"><?php echo $_SESSION['username']; ?></h6>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted">ROLE</small>
                            <h6 class="mb-0"><span class="badge bg-primary">Admin</span></h6>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted">LOGIN STATUS</small>
                            <h6 class="mb-0"><span class="badge bg-success">Active</span></h6>
                        </div>
                        <div class="list-group-item">
                            <small class="text-muted">LAST LOGIN</small>
                            <h6 class="mb-0"><?php echo date('d M Y, H:i'); ?></h6>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" disabled>Change Password</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/library/assets/js/script.js"></script>
</body>
</html>
