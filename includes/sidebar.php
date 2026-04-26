            <nav class="col-md-2 d-md-block bg-light sidebar py-0">
                <div class="position-sticky pt-3">
                    <!-- User Profile Section -->
                    <div class="sidebar-user-section px-3 mb-4">
                        <div class="user-profile-card">
                            <div class="user-avatar">
                                <i class="bi bi-person-circle"></i>
                            </div>
                            <div class="user-info">
                                <h6 class="user-name mb-0"><?php echo $_SESSION['username']; ?></h6>
                                <small class="user-role">
                                    <span class="badge bg-primary">Admin</span>
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Main Navigation -->
                    <ul class="nav flex-column">
                        <!-- Dashboard Section -->
                        <li class="nav-section-title px-3 mt-3 mb-2">
                            <span>Main</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/dashboard.php">
                                <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                            </a>
                        </li>

                        <!-- Master Data Section -->
                        <li class="nav-section-title px-3 mt-4 mb-2">
                            <span>Master Data</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/books.php">
                                <i class="bi bi-book"></i> <span>Books Management</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/members.php">
                                <i class="bi bi-people"></i> <span>Members</span>
                            </a>
                        </li>

                        <!-- Transactions Section -->
                        <li class="nav-section-title px-3 mt-4 mb-2">
                            <span>Transactions</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/borrow.php">
                                <i class="bi bi-arrow-left-right"></i> <span>Issue/Return Books</span>
                            </a>
                        </li>

                        <!-- Reports Section -->
                        <li class="nav-section-title px-3 mt-4 mb-2">
                            <span>Reports & Analytics</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/reports.php?type=issued">
                                <i class="bi bi-arrow-up-right"></i> <span>Issued Books</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/reports.php?type=available">
                                <i class="bi bi-check-circle"></i> <span>Available Books</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/reports.php?type=overdue">
                                <i class="bi bi-exclamation-triangle"></i> <span>Overdue Books</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/library/pages/reports.php?type=members">
                                <i class="bi bi-graph-up"></i> <span>Member Activity</span>
                            </a>
                        </li>

                        <!-- System Section -->
                        <li class="nav-section-title px-3 mt-4 mb-2">
                            <span>System</span>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#settingsModal">
                                <i class="bi bi-gear"></i> <span>Settings</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#aboutModal">
                                <i class="bi bi-info-circle"></i> <span>About System</span>
                            </a>
                        </li>
                    </ul>

                    <!-- Sidebar Footer -->
                    <div class="sidebar-footer mt-5 px-3 pt-3 border-top">
                        <a href="/library/pages/logout.php" class="btn btn-sm btn-outline-danger w-100">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </div>
                </div>
            </nav>
