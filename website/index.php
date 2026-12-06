<?php
// i used this page: https://codeshack.io/how-to-create-pagination-php-mysql/ as a reference for pagination

// connect to bulletin database file
$db = new SQLite3('bulletin.db');

// number of pages
$results_per_page = 20;
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$page = ($page !== false && $page !== null && $page > 0) ? $page : 1;

$course_total = (int) $db->querySingle('select count(*) from Courses');
$totalPages = (int) ceil($course_total / $results_per_page);
$page = min($page, max(1, $totalPages)); // keep requests within range
$offset = ($page - 1) * $results_per_page;


$stmt = $db->prepare(
  'select * from courses order by deptID, courseID limit :limit offset :offset'
);
$stmt->bindValue(':limit', $results_per_page, SQLITE3_INTEGER);
$stmt->bindValue(':offset', $offset, SQLITE3_INTEGER);

$result = $stmt->execute();
?>

<!DOCTYPE html>
<html>
  <head>
    <link rel="stylesheet" href="style.css">
    <header>
      <h1>University of Puget Sound Course Bulletin</h1>
    </header>
  </head>
  <body>
    <div class="sidebar">
      <h2>Filters</h2>
      <form method="GET" action="search.php">
        <input id="test" name="this-is-silly">
        <input type="submit">
      </form>
    </div>
    <div class="main">
      <h2>Course Offerings</h2>
      <div id="course-offerings" class="list">
        <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)){
          echo $row['courseID'] . " " . $row['deptID'] . '<br>';
        } ?>
      </div>
      <?php if (ceil($totalPages) > 0): ?>
        <ul class="pagination">
          <?php ?>
            <li class="first"><a href="?page=1"><<</a></li>
          <?php ?>

          <?php if ($page > 1): ?>
            <li class="prev"><a href="?page=<?php echo $page-1 ?>"><</a></li>
          <?php endif; ?>

          <?php if ($page > 3): ?>
            <li class="start"><a href="?page=1">1</a></li>
            <li class="dots">...</li>
          <?php endif; ?>

          <?php if ($page-2 > 0): ?>
            <li class="page"><a href="?page=<?php echo $page-2 ?>"><?php echo $page-2 ?></a></li>
          <?php endif; ?>

          <?php if ($page-1 > 0): ?>
            <li class="page"><a href="?page=<?php echo $page-1 ?>"><?php echo $page-1 ?></a></li>
          <?php endif; ?>
          
          <li class="currentpage"><a href="?page=<?php echo $page ?>"><?php echo $page ?></a></li>
          
          <?php if ($page+1 < ceil($totalPages / $results_per_page)+1): ?>
            <li class="page"><a href="?page=<?php echo $page+1 ?>"><?php echo $page+1 ?></a></li>
          <?php endif; ?>

          <?php if ($page+2 < ceil($totalPages / $results_per_page)+1): ?>
            <li class="page"><a href="?page=<?php echo $page+2 ?>"><?php echo $page+2 ?></a></li>
          <?php endif; ?>
          
          <?php if ($page < $totalPages - 2): ?>
            <li class="dots">...</li>
            <li class="end">
              <a href="?page=<?= $totalPages ?>"><?= $totalPages ?></a>
            </li>
          <?php endif; ?>
          
          <?php if ($page < $totalPages): ?>
            <li class="next"><a href="?page=<?php echo $page+1 ?>">></a></li>
          <?php endif; ?>

          <?php if ($totalPages) ?>
            <li class="last"><a href="?page=<?=$totalPages?>">>></a></li>
          <?php ?>
        </ul>
      <?php endif; ?>
    </div>
  </body>
</html>

<?php unset($db); ?>