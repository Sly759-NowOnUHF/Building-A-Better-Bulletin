<?php
// i used this page: https://codeshack.io/how-to-create-pagination-php-mysql/ as a reference for pagination

// connect to bulletin database file
$db = new SQLite3('bulletin.db');
$search = $_GET['search'] ?? '';
$dept = $_GET['dept'] ?? "";
$where = '';

if($search !== "") {
  $where = "where courseID like '%$search%' or courseName like '%$search%' or deptID like '%$search%' or description like '%$search%'";
} 

$result = $db->query("select * from Courses $where order by deptID, courseID");

$depts = $db->query("select * from Department order by deptID")
?>

<!DOCTYPE html>
<html>
  <head>
    <title>Course Bulletin</title>
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <div class="header">
      <a href="https://pugetsound.edu"><img src="pugetsoundLogoWideMaroon.png" style="float:left;height:5rem;padding-left:1em;"></a>
      <h1>Course Bulletin</h1>
    </div>
    <div class="sidebar">
      <h2>Filters</h2>
      <form method="GET">
        <label name="dept">Department</label>
        <select name="dept">
          <option value=""></option>
          <?php while($dept = $depts->fetchArray(SQLITE3_ASSOC)) { ?>
            <option value="<?=$dept['deptID']?>"><?=$dept['deptName']?></option>
          <?php } ?>
        </select>
        <input name="search">
        <input type="submit" value="Search">
      </form>
    </div>
    <div class="main">
      <h2>Course Offerings</h2>
      <div id="course-offerings" class="list">
        <?php while ($row = $result->fetchArray(SQLITE3_ASSOC)){?>
          <div class="course">
            <p><?=$row['deptID']?> <?=$row['courseID']?></p>
            <h3><?=$row['courseName']?></h3>
            <p><?=$row['description']?></p>
            <hr>
            <p>Credits: <?=$row['credits']?></p>
          </div>
        <?php } ?>
      </div>
    </div>
  </body>
</html>

<?php unset($db); ?>
