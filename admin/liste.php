<?php
session_start();

// Vérifier si l'admin est connecté
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

require_once '../config/database.php';

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$perPage = 20;
$offset = ($page - 1) * $perPage;

// Recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$whereClause = '';
$params = [];

if (!empty($search)) {
    $whereClause = "WHERE nom LIKE ? OR prenom LIKE ? OR email LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

// Compter le total
$countSql = "SELECT COUNT(*) as total FROM submissions $whereClause";
$stmt = $pdo->prepare($countSql);
$stmt->execute($params);
$totalRecords = $stmt->fetch()['total'];
$totalPages = ceil($totalRecords / $perPage);

// Récupérer les données
$sql = "SELECT * FROM submissions $whereClause ORDER BY date_creation DESC LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des inscriptions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <img src="../hep.png" alt="HEP Logo" style="height: 30px; margin-right: 10px;">
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                </span>
                <a class="nav-link" href="dashboard.php">
                    <i class="fas fa-home"></i> Accueil
                </a>
                <a class="nav-link" href="change_password.php">
                    <i class="fas fa-key"></i> Mot de passe
                </a>
                <a class="nav-link" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Liste des inscriptions (<span id="totalCount"><?php echo $totalRecords; ?></span>)
                </h5>
                <div>
                    <a href="export.php" class="btn btn-success btn-sm" id="exportBtn">
                        <i class="fas fa-download"></i> Exporter CSV
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Recherche -->
                <div class="mb-4">
                    <div class="row">
                        <div class="col-md-10">
                            <input type="text" class="form-control" id="searchInput" 
                                   placeholder="Rechercher par nom, prénom, email ou âge..." 
                                   value="<?php echo htmlspecialchars($search); ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-outline-secondary w-100" id="clearSearch">
                                <i class="fas fa-times"></i> Effacer
                            </button>
                        </div>
                    </div>
                    <div id="searchStatus" class="mt-2" style="display: none;">
                        <small class="text-muted">
                            <i class="fas fa-search"></i> Recherche en cours...
                        </small>
                    </div>
                </div>

                <div id="searchAlert" class="alert alert-info" <?php echo !empty($search) ? '' : 'style="display: none;"'; ?>>
                    <i class="fas fa-info-circle"></i>
                    Résultats pour: <strong id="searchTerm"><?php echo htmlspecialchars($search); ?></strong>
                    <button type="button" class="btn btn-sm btn-outline-secondary ms-2" id="clearSearchAlert">
                        <i class="fas fa-times"></i> Effacer
                    </button>
                </div>

                <div id="resultsContainer">
                    <?php if (empty($submissions)): ?>
                        <div class="text-center text-muted py-5" id="noResults">
                            <i class="fas fa-inbox fa-3x mb-3"></i>
                            <p><?php echo !empty($search) ? 'Aucun résultat trouvé.' : 'Aucune inscription pour le moment.'; ?></p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover" id="resultsTable">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Prénom</th>
                                        <th>Âge</th>
                                        <th>Email</th>
                                        <th>Date d'inscription</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="resultsBody">
                                    <?php foreach ($submissions as $submission): ?>
                                        <tr>
                                            <td><?php echo $submission['id']; ?></td>
                                            <td><?php echo htmlspecialchars($submission['nom']); ?></td>
                                            <td><?php echo htmlspecialchars($submission['prenom']); ?></td>
                                            <td><?php echo $submission['age']; ?></td>
                                            <td>
                                                <a href="mailto:<?php echo htmlspecialchars($submission['email']); ?>">
                                                    <?php echo htmlspecialchars($submission['email']); ?>
                                                </a>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i:s', strtotime($submission['date_creation'])); ?></td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $submission['id']; ?>" 
                                                   class="btn btn-sm btn-outline-primary me-1"
                                                   title="Modifier cette inscription">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button class="btn btn-sm btn-outline-danger" 
                                                        onclick="deleteSubmission(<?php echo $submission['id']; ?>)"
                                                        title="Supprimer cette inscription">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div id="paginationContainer">
                            <?php if ($totalPages > 1): ?>
                                <nav aria-label="Pagination">
                                    <ul class="pagination justify-content-center" id="pagination">
                                        <?php if ($page > 1): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                                    Précédent
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                                            <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                                <a class="page-link" href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                                    <?php echo $i; ?>
                                                </a>
                                            </li>
                                        <?php endfor; ?>

                                        <?php if ($page < $totalPages): ?>
                                            <li class="page-item">
                                                <a class="page-link" href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>">
                                                    Suivant
                                                </a>
                                            </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let searchTimeout;
        let currentSearch = '';
        let currentPage = 1;

        // Instant search functionality
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            // Show search status
            if (searchTerm !== currentSearch) {
                document.getElementById('searchStatus').style.display = 'block';
            }
            
            // Set timeout for search (300ms delay)
            searchTimeout = setTimeout(() => {
                performSearch(searchTerm, 1);
            }, 300);
        });

        // Clear search functionality
        document.getElementById('clearSearch').addEventListener('click', function() {
            document.getElementById('searchInput').value = '';
            performSearch('', 1);
        });

        document.getElementById('clearSearchAlert').addEventListener('click', function() {
            document.getElementById('searchInput').value = '';
            performSearch('', 1);
        });

        // Perform AJAX search
        function performSearch(searchTerm, page = 1) {
            currentSearch = searchTerm;
            currentPage = page;
            
            const url = `search_ajax.php?search=${encodeURIComponent(searchTerm)}&page=${page}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateResults(data);
                        updateURL(searchTerm, page);
                    }
                })
                .catch(error => {
                    console.error('Erreur de recherche:', error);
                })
                .finally(() => {
                    document.getElementById('searchStatus').style.display = 'none';
                });
        }

        // Update results display
        function updateResults(data) {
            const resultsContainer = document.getElementById('resultsContainer');
            const totalCount = document.getElementById('totalCount');
            const searchAlert = document.getElementById('searchAlert');
            const searchTerm = document.getElementById('searchTerm');
            const exportBtn = document.getElementById('exportBtn');
            
            // Update total count
            totalCount.textContent = data.totalRecords;
            
            // Update export button
            if (data.search) {
                exportBtn.href = `export.php?search=${encodeURIComponent(data.search)}`;
            } else {
                exportBtn.href = 'export.php';
            }
            
            // Show/hide search alert
            if (data.search) {
                searchTerm.textContent = data.search;
                searchAlert.style.display = 'block';
            } else {
                searchAlert.style.display = 'none';
            }
            
            // Update results
            if (data.data.length === 0) {
                resultsContainer.innerHTML = `
                    <div class="text-center text-muted py-5" id="noResults">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>${data.search ? 'Aucun résultat trouvé.' : 'Aucune inscription pour le moment.'}</p>
                    </div>
                `;
            } else {
                let tableHTML = `
                    <div class="table-responsive">
                        <table class="table table-hover" id="resultsTable">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Prénom</th>
                                    <th>Âge</th>
                                    <th>Email</th>
                                    <th>Date d'inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="resultsBody">
                `;
                
                data.data.forEach(submission => {
                    const date = new Date(submission.date_creation);
                    const formattedDate = date.toLocaleDateString('fr-FR') + ' ' + date.toLocaleTimeString('fr-FR');
                    
                    tableHTML += `
                        <tr>
                            <td>${submission.id}</td>
                            <td>${escapeHtml(submission.nom)}</td>
                            <td>${escapeHtml(submission.prenom)}</td>
                            <td>${submission.age}</td>
                            <td>
                                <a href="mailto:${escapeHtml(submission.email)}">
                                    ${escapeHtml(submission.email)}
                                </a>
                            </td>
                            <td>${formattedDate}</td>
                            <td>
                                <a href="edit.php?id=${submission.id}" 
                                   class="btn btn-sm btn-outline-primary me-1"
                                   title="Modifier cette inscription">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button class="btn btn-sm btn-outline-danger" 
                                        onclick="deleteSubmission(${submission.id})"
                                        title="Supprimer cette inscription">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                });
                
                tableHTML += `
                            </tbody>
                        </table>
                    </div>
                `;
                
                // Add pagination
                if (data.totalPages > 1) {
                    tableHTML += generatePagination(data);
                }
                
                resultsContainer.innerHTML = tableHTML;
            }
        }

        // Generate pagination HTML
        function generatePagination(data) {
            let paginationHTML = `
                <nav aria-label="Pagination">
                    <ul class="pagination justify-content-center" id="pagination">
            `;
            
            // Previous button
            if (data.currentPage > 1) {
                paginationHTML += `
                    <li class="page-item">
                        <a class="page-link" href="#" onclick="performSearch('${data.search}', ${data.currentPage - 1}); return false;">
                            Précédent
                        </a>
                    </li>
                `;
            }
            
            // Page numbers
            const startPage = Math.max(1, data.currentPage - 2);
            const endPage = Math.min(data.totalPages, data.currentPage + 2);
            
            for (let i = startPage; i <= endPage; i++) {
                const activeClass = i === data.currentPage ? 'active' : '';
                paginationHTML += `
                    <li class="page-item ${activeClass}">
                        <a class="page-link" href="#" onclick="performSearch('${data.search}', ${i}); return false;">
                            ${i}
                        </a>
                    </li>
                `;
            }
            
            // Next button
            if (data.currentPage < data.totalPages) {
                paginationHTML += `
                    <li class="page-item">
                        <a class="page-link" href="#" onclick="performSearch('${data.search}', ${data.currentPage + 1}); return false;">
                            Suivant
                        </a>
                    </li>
                `;
            }
            
            paginationHTML += `
                    </ul>
                </nav>
            `;
            
            return paginationHTML;
        }

        // Update URL without page reload
        function updateURL(searchTerm, page) {
            const url = new URL(window.location);
            if (searchTerm) {
                url.searchParams.set('search', searchTerm);
            } else {
                url.searchParams.delete('search');
            }
            
            if (page > 1) {
                url.searchParams.set('page', page);
            } else {
                url.searchParams.delete('page');
            }
            
            window.history.replaceState({}, '', url);
        }

        // Escape HTML to prevent XSS
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Delete submission function
        function deleteSubmission(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette inscription ?')) {
                fetch('delete.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({id: id})
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Refresh current search results
                        performSearch(currentSearch, currentPage);
                    } else {
                        alert('Erreur lors de la suppression');
                    }
                });
            }
        }

        // Initialize search on page load if there's a search parameter
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            const searchParam = urlParams.get('search');
            if (searchParam) {
                document.getElementById('searchInput').value = searchParam;
                currentSearch = searchParam;
            }
        });
    </script>
</body>
</html>