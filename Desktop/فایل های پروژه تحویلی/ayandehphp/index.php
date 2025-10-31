<?php
// Database configuration
$host = 'localhost';
$dbname = 'mosh';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Function to normalize Persian/Arabic characters for search
function normalize_persian_arabic($text) {
    if (empty($text)) return '';
    
    // Convert to Persian standard characters
    $text = str_replace(['ي', 'ى'], 'ی', $text);  // Arabic yeh variations to Persian ی
    $text = str_replace(['ك'], 'ک', $text);        // Arabic kaf to Persian ک
    $text = str_replace(['آ', 'أ', 'إ'], 'ا', $text); // Alef variations to simple ا
    $text = str_replace(['ة'], 'ه', $text);        // Teh marbuta to heh
    $text = str_replace(['ۀ'], 'ه', $text);        // Heh with yeh above to heh
    
    return $text;
}

// Handle search for each column with character normalization
$search_id = isset($_GET['search_id']) ? $_GET['search_id'] : '';
$search_bachelor = isset($_GET['search_bachelor']) ? trim($_GET['search_bachelor']) : '';
$search_masters = isset($_GET['search_masters']) ? trim($_GET['search_masters']) : '';
$search_phd = isset($_GET['search_phd']) ? trim($_GET['search_phd']) : '';
$search_jobmarket = isset($_GET['search_jobmarket']) ? trim($_GET['search_jobmarket'] ): '';
$search_permit = isset($_GET['search_permit']) ? trim($_GET['search_permit']) : '';

$sql = "SELECT * FROM mianbarfinal WHERE 1=1";
$params = [];

if (!empty($search_id)) {
    $normalized_id = normalize_persian_arabic($search_id);
    $sql .= " AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(id, 'ي', 'ی'), 'ى', 'ی'), 'ك', 'ک'), 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه') LIKE :search_id";
    $params[':search_id'] = "%$normalized_id%";
}
if (!empty($search_bachelor)) {
    $normalized_bachelor = normalize_persian_arabic($search_bachelor);
    $sql .= " AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(bachelor_name, 'ي', 'ی'), 'ى', 'ی'), 'ك', 'ک'), 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه') LIKE :search_bachelor";
    $params[':search_bachelor'] = "%$normalized_bachelor%";
}
if (!empty($search_masters)) {
    $normalized_masters = normalize_persian_arabic($search_masters);
    $sql .= " AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(masters_name, 'ي', 'ی'), 'ى', 'ی'), 'ك', 'ک'), 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه') LIKE :search_masters";
    $params[':search_masters'] = "%$normalized_masters%";
}
if (!empty($search_phd)) {
    $normalized_phd = normalize_persian_arabic($search_phd);
    $sql .= " AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phd_name, 'ي', 'ی'), 'ى', 'ی'), 'ك', 'ک'), 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه') LIKE :search_phd";
    $params[':search_phd'] = "%$normalized_phd%";
}
if (!empty($search_jobmarket)) {
    $normalized_jobmarket = normalize_persian_arabic($search_jobmarket);
    $sql .= " AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(jobmarket_name, 'ي', 'ی'), 'ى', 'ی'), 'ك', 'ک'), 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه') LIKE :search_jobmarket";
    $params[':search_jobmarket'] = "%$normalized_jobmarket%";
}
if (!empty($search_permit)) {
    $normalized_permit = normalize_persian_arabic($search_permit);
    $sql .= " AND REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(permit_name, 'ي', 'ی'), 'ى', 'ی'), 'ك', 'ک'), 'آ', 'ا'), 'أ', 'ا'), 'إ', 'ا'), 'ة', 'ه') LIKE :search_permit";
    $params[':search_permit'] = "%$normalized_permit%";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mianbar Final Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .search-box {
            margin-bottom: 25px;
            padding: 20px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: 1px solid #dee2e6;
        }
        .search-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .search-row:last-child {
            margin-bottom: 0;
        }
        .search-field {
            display: flex;
            flex-direction: column;
            min-width: 160px;
            flex: 1;
        }
        .search-field label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #495057;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .search-field input {
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            width: 100%;
            transition: all 0.3s ease;
            background: white;
        }
        .search-field input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
            transform: translateY(-1px);
        }
        .search-field input::placeholder {
            color: #6c757d;
            font-style: italic;
        }
        .search-buttons {
            display: flex;
            gap: 10px;
            align-items: flex-end;
            margin-top: 20px;
        }
        .search-box button {
            padding: 12px 24px;
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,123,255,0.3);
        }
        .search-box button:hover {
            background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,123,255,0.4);
        }
        .search-box button:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0,123,255,0.3);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        tr:hover {
            background-color: #e0e0e0;
        }
        .no-results {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>نرم افزار میانبر تحصیلی</h1>
        
        <div class="search-box">
            <form method="GET" action="">
                <div class="search-row">
                    <div class="search-field">
                        <label for="search_id">ID</label>
                        <input type="text" name="search_id" id="search_id" placeholder="Search ID..." 
                               value="<?php echo htmlspecialchars($search_id); ?>">
                    </div>
                    <div class="search-field">
                        <label for="search_bachelor">Bachelor Name</label>
                        <input type="text" name="search_bachelor" id="search_bachelor" placeholder="Search Bachelor..." 
                               value="<?php echo htmlspecialchars($search_bachelor); ?>">
                    </div>
                    <div class="search-field">
                        <label for="search_masters">Masters Name</label>
                        <input type="text" name="search_masters" id="search_masters" placeholder="Search Masters..." 
                               value="<?php echo htmlspecialchars($search_masters); ?>">
                    </div>
                </div>
                <div class="search-row">
                    <div class="search-field">
                        <label for="search_phd">PhD Name</label>
                        <input type="text" name="search_phd" id="search_phd" placeholder="Search PhD..." 
                               value="<?php echo htmlspecialchars($search_phd); ?>">
                    </div>
                    <div class="search-field">
                        <label for="search_jobmarket">Job Market Name</label>
                        <input type="text" name="search_jobmarket" id="search_jobmarket" placeholder="Search Job Market..." 
                               value="<?php echo htmlspecialchars($search_jobmarket); ?>">
                    </div>
                    <div class="search-field">
                        <label for="search_permit">Permit Name</label>
                        <input type="text" name="search_permit" id="search_permit" placeholder="Search Permit..." 
                               value="<?php echo htmlspecialchars($search_permit); ?>">
                    </div>
                </div>
                <div class="search-buttons">
                    <button type="submit">Search</button>
                    <button type="button" onclick="clearAllSearch()">Clear All</button>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Bachelor Name</th>
                    <th>Masters Name</th>
                    <th>PhD Name</th>
                    <th>Job Market Name</th>
                    <th>Permit Name</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($results) > 0): ?>
                    <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['id']); ?></td>
                            <td><?php echo htmlspecialchars($row['bachelor_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['masters_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['phd_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['jobmarket_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['permit_name']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="no-results">
                            <?php 
                            $any_search = $search_id || $search_bachelor || $search_masters || $search_phd || $search_jobmarket || $search_permit;
                            echo $any_search ? 'No results found for your search criteria.' : 'No records found in the database.'; 
                            ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        function clearAllSearch() {
            // Clear all search fields
            document.getElementById('search_id').value = '';
            document.getElementById('search_bachelor').value = '';
            document.getElementById('search_masters').value = '';
            document.getElementById('search_phd').value = '';
            document.getElementById('search_jobmarket').value = '';
            document.getElementById('search_permit').value = '';
            
            // Submit form to reload all results
            window.location.href = window.location.pathname;
        }

        // Allow Enter key to submit search from any field
        const searchFields = document.querySelectorAll('.search-field input');
        searchFields.forEach(field => {
            field.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.form.submit();
                }
            });
        });
    </script>
</body>
</html>
