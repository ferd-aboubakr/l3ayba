<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement - Admin Dashboard</title>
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
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .form-header {
            margin-bottom: 2rem;
        }
        
        .form-header h2 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: #666;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e1e1;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 0.75rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            border: 1px solid #fcc;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Edit Announcement</h1>
        <div class="header-actions">
            <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_user']['name']); ?></span>
            <a href="/admin/annonces" class="btn btn-secondary">Back to Announcements</a>
            <a href="/admin/logout" class="btn btn-danger">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2>Edit Job Offer</h2>
                <p>Update the job offer details below</p>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="/admin/edit-annonce/<?php echo $annonce['id']; ?>">
                <input type="hidden" name="_csrf" value="<?php echo htmlspecialchars($csrfToken ?? ''); ?>">
                
                <div class="form-group">
                    <label for="titre">Job Title *</label>
                    <input type="text" id="titre" name="titre" value="<?php echo htmlspecialchars($annonce['titre']); ?>" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="entreprise_id">Company *</label>
                        <select id="entreprise_id" name="entreprise_id" required>
                            <option value="">Select a company</option>
                            <?php foreach ($entreprises as $entreprise): ?>
                                <option value="<?php echo $entreprise['id']; ?>" <?php echo $entreprise['id'] == $annonce['entreprise_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($entreprise['NAME']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="type_contrat">Contract Type *</label>
                        <select id="type_contrat" name="type_contrat" required>
                            <option value="">Select contract type</option>
                            <option value="CDI" <?php echo $annonce['type_contrat'] == 'CDI' ? 'selected' : ''; ?>>CDI</option>
                            <option value="CDD" <?php echo $annonce['type_contrat'] == 'CDD' ? 'selected' : ''; ?>>CDD</option>
                            <option value="Stage" <?php echo $annonce['type_contrat'] == 'Stage' ? 'selected' : ''; ?>>Stage</option>
                            <option value="Alternance" <?php echo $annonce['type_contrat'] == 'Alternance' ? 'selected' : ''; ?>>Alternance</option>
                            <option value="Freelance" <?php echo $annonce['type_contrat'] == 'Freelance' ? 'selected' : ''; ?>>Freelance</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="localisation">Location *</label>
                    <input type="text" id="localisation" name="localisation" value="<?php echo htmlspecialchars($annonce['localisation']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="description">Job Description *</label>
                    <textarea id="description" name="description" required placeholder="Describe the role, responsibilities, and what you're looking for..."><?php echo htmlspecialchars($annonce['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="competences">Required Skills</label>
                    <textarea id="competences" name="competences" placeholder="List the required skills and qualifications..."><?php echo htmlspecialchars($annonce['competences']); ?></textarea>
                </div>
                
                <div class="form-actions">
                    <a href="/admin/annonces" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Job Offer</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
