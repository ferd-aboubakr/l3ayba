<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Job Dating</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 1.5rem;
        }
        
        .header-actions {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #4CAF50;
            color: white;
        }
        
        .btn-secondary {
            background: #2196F3;
            color: white;
        }
        
        .btn-danger {
            background: #f44336;
            color: white;
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            color: #666;
            margin-top: 0.5rem;
        }
        
        .section {
            background: white;
            margin-bottom: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .section-header {
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-header h2 {
            color: #333;
            font-size: 1.2rem;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        
        .table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        
        .table tr:hover {
            background: #f8f9fa;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border: 1px solid #c3e6cb;
        }
        
        .actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Admin Dashboard</h1>
        <div class="header-actions">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']['name']); ?></span>
            <a href="/admin/logout" class="btn btn-danger">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($_GET['success'])): ?>
            <div class="success">
                <?php
                if ($_GET['success'] === 'entreprise_created') {
                    echo 'Entreprise created successfully!';
                } elseif ($_GET['success'] === 'annonce_created') {
                    echo 'Job offer created successfully!';
                }
                ?>
            </div>
        <?php endif; ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $annonceStats['active']; ?></div>
                <div class="stat-label">Active Announcements</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $annonceStats['archived']; ?></div>
                <div class="stat-label">Archived Announcements</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($entreprises); ?></div>
                <div class="stat-label">Total Companies</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($students); ?></div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2>Recent Announcements</h2>
                <a href="/admin/annonces" class="btn btn-secondary">View All</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Company</th>
                        <th>Contract Type</th>
                        <th>Location</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentAnnonces as $annonce): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($annonce['titre']); ?></td>
                        <td><?php echo htmlspecialchars($annonce['entreprise_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($annonce['type_contrat']); ?></td>
                        <td><?php echo htmlspecialchars($annonce['localisation']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($annonce['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2>Quick Actions</h2>
            </div>
            <div style="display: flex; gap: 1rem; padding: 1rem;">
                <a href="/admin/create-annonce" class="btn btn-primary">Create Announcement</a>
                <a href="/admin/create-entreprise" class="btn btn-secondary">Add Company</a>
                <a href="/admin/students" class="btn btn-secondary">View Students</a>
                <a href="/admin/archived-annonces" class="btn btn-secondary">View Archives</a>
            </div>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2>Companies</h2>
                <a href="/admin/create-entreprise" class="btn btn-primary">Add Company</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Sector</th>
                        <th>Location</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entreprises as $entreprise): ?>
                    <tr>
                        <td><?php echo $entreprise['id']; ?></td>
                        <td><?php echo htmlspecialchars($entreprise['NAME']); ?></td>
                        <td><?php echo htmlspecialchars($entreprise['secteur']); ?></td>
                        <td><?php echo htmlspecialchars($entreprise['localisation']); ?></td>
                        <td><?php echo htmlspecialchars($entreprise['email']); ?></td>
                        <td><?php echo htmlspecialchars($entreprise['telephone'] ?? 'N/A'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div class="section">
            <div class="section-header">
                <h2>Job Offers</h2>
                <a href="/admin/create-annonce" class="btn btn-primary">Add Job Offer</a>
            </div>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Company</th>
                        <th>Contract Type</th>
                        <th>Location</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($annonces as $annonce): ?>
                    <tr>
                        <td><?php echo $annonce['id']; ?></td>
                        <td><?php echo htmlspecialchars($annonce['titre']); ?></td>
                        <td><?php echo htmlspecialchars($annonce['entreprise_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($annonce['type_contrat']); ?></td>
                        <td><?php echo htmlspecialchars($annonce['localisation']); ?></td>
                        <td><?php echo date('M j, Y', strtotime($annonce['created_at'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
