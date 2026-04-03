<?php
include "config.php";

$query = $_GET['query'] ?? '';
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? '';

$sql = "SELECT * FROM books WHERE title LIKE '%$query%'";

if($category != '') {
    $sql .= " AND category_id='$category'";
}

if($sort == "low") {
    $sql .= " ORDER BY price ASC";
} elseif($sort == "high") {
    $sql .= " ORDER BY price DESC";
}

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Books</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        /* BACK BUTTON */
        .top-bar {
            margin-bottom: 20px;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .back-btn:hover { background: #333; }

        .container {
            display: flex;
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
            height: fit-content;
        }
        .sidebar h3 { margin-top: 0; }
        .sidebar label {
            display: block;
            margin: 8px 0;
            cursor: pointer;
            font-size: 14px;
        }
        .sidebar button {
            margin-top: 15px;
            padding: 10px;
            width: 100%;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .sidebar button:hover { background: #0056b3; }

        /* BOOK GRID */
        .books {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 25px;
        }

        /* BOOK CARD */
        .book {
            background: white;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .book:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .book img {
            width: 100%;
            height: 200px;
            object-fit: contain;
            cursor: pointer;
            border-radius: 6px;
        }
        .book h3 {
            margin: 12px 0 5px;
            font-size: 16px;
        }
        .book h3 a {
            text-decoration: none;
            color: #222;
        }
        .book h3 a:hover { color: #007BFF; }
        .book p { margin: 5px 0; color: #666; font-size: 14px; }
        .price {
            color: #27ae60;
            font-weight: bold;
            font-size: 18px;
            margin: 10px 0;
        }

        /* VIEW BOOK BUTTON */
        .view-btn {
            display: inline-block;
            padding: 10px 0;
            width: 100%;
            background: #fff;
            color: #333;
            border: 2px solid #ddd;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
            margin-top: auto;
        }
        .view-btn:hover {
            background: #111;
            color: white;
            border-color: #111;
        }

        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 18px;
        }
    </style>
</head>
<body>

    <!-- BACK TO HOME -->
    <div class="top-bar">
        <a href="home.php" class="back-btn">← Back to Home</a>
    </div>

    <div class="container">

        <!-- SIDEBAR FILTERS -->
        <div class="sidebar">
            <h3>🔍 Filters</h3>
            <form method="GET" action="search.php">
                <input type="hidden" name="query" value="<?php echo htmlspecialchars($query); ?>">
                
                <h4>Category</h4>
                <label><input type="radio" name="category" value="" <?php if($category=='') echo 'checked'; ?>> All Categories</label>
                <label><input type="radio" name="category" value="5" <?php if($category=='5') echo 'checked'; ?>> Fiction</label>
                <label><input type="radio" name="category" value="8" <?php if($category=='8') echo 'checked'; ?>> Fantasy</label>
                <label><input type="radio" name="category" value="14" <?php if($category=='14') echo 'checked'; ?>> Education</label>
                
                <h4>Sort by Price</h4>
                <label><input type="radio" name="sort" value="low" <?php if($sort=='low') echo 'checked'; ?>> Low to High</label>
                <label><input type="radio" name="sort" value="high" <?php if($sort=='high') echo 'checked'; ?>> High to Low</label>
                
                <button type="submit">Apply Filters</button>
            </form>
        </div>

        <!-- BOOK RESULTS -->
        <div class="books">
            <?php if(mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="book">
                    <!-- 1. IMAGE LINKS TO DETAILS -->
                    <a href="book_details.php?id=<?php echo $row['id']; ?>">
                        <img src="books/<?php echo $row['image']; ?>" alt="<?php echo $row['title']; ?>">
                    </a>

                    <!-- 2. TITLE LINKS TO DETAILS -->
                    <h3><a href="book_details.php?id=<?php echo $row['id']; ?>"><?php echo $row['title']; ?></a></h3>

                    <p>by <?php echo $row['author']; ?></p>
                    <p class="price">₹<?php echo $row['price']; ?></p>

                    <!-- 3. BUTTON LINKS TO DETAILS -->
                    <a href="book_details.php?id=<?php echo $row['id']; ?>" class="view-btn">View Book</a>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-results">😕 No books found matching your search.</div>
            <?php endif; ?>
        </div>

    </div>

</body>
</html>