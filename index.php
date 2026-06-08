<?php
$Koneksyon = new mysqli("localhost", "root", "", "db_resort");
if ($Koneksyon->connect_error) {
    die("Connection failed: " . $Koneksyon->connect_error);
}

/* ---------------- ADD ---------------- */
if (isset($_POST['btnAdd'])) {
    $Name = $_POST['txtName'];
    $Role = $_POST['txtRole'];
    $Address = $_POST['txtAddress'];
    $Contact = $_POST['txtContact'];

    $SQL_ito = "INSERT INTO tbl_staff (Name, Role, Address, Contact_No)
                VALUES ('$Name', '$Role', '$Address', '$Contact')";
    $Koneksyon->query($SQL_ito);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

/* ---------------- UPDATE ---------------- */
if (isset($_POST['btnUpdate'])) {
    $id = $_POST['selected_id'];
    $Name = $_POST['txtName'];
    $Role = $_POST['txtRole'];
    $Address = $_POST['txtAddress'];
    $Contact = $_POST['txtContact'];

    $SQL_ito = "UPDATE tbl_staff
                SET Name='$Name', Role='$Role', Address='$Address', Contact_No='$Contact'
                WHERE Staff_ID=$id";
    $Koneksyon->query($SQL_ito);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

/* ---------------- DELETE ---------------- */
if (isset($_POST['delete'])) {
    $id = $_POST['selected_id'];
    $SQL_ito = "DELETE FROM tbl_staff WHERE Staff_ID=$id";
    $Koneksyon->query($SQL_ito);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

/* ---------------- EDIT DATA ---------------- */
$selected_id = $_GET['edit_id'] ?? '';
$edit_data = null;
$btn_name = "btnAdd";
$btn_label = "Add Staff";
$header = "Add New Staff";
if ($selected_id) {
    $result_edit = $Koneksyon->query("SELECT * FROM tbl_staff WHERE Staff_ID = $selected_id");
    if ($result_edit && $result_edit->num_rows > 0) {
        $edit_data = $result_edit->fetch_assoc();
        $btn_name = "btnUpdate";
        $btn_label = "Update Staff";
        $header = "Edit Staff";
    }
}

/* ---------------- SEARCH ---------------- */
$search_query = $_GET['search'] ?? '';
if (!empty($search_query)) {
    $SQL_select = "SELECT * FROM tbl_staff
                   WHERE Name LIKE '%$search_query%'
                   OR Role LIKE '%$search_query%'
                   OR Address LIKE '%$search_query%'
                   OR Contact_No LIKE '%$search_query%'";
} else {
    $SQL_select = "SELECT * FROM tbl_staff";
}
$result = $Koneksyon->query($SQL_select);
?>
<!DOCTYPE html>
<html>
<head>
<title>Resort Staff Management</title>
</head>
<body>
<h2><?php echo $header; ?></h2>
<!-- FORM -->
<form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
<?php if ($selected_id): ?>
<input type="hidden" name="selected_id" value="<?php echo $selected_id; ?>">
<?php endif; ?>
Name: <input type="text" name="txtName" value="<?php echo $edit_data['Name'] ?? ''; ?>" required><br><br>
Role: <input type="text" name="txtRole" value="<?php echo $edit_data['Role'] ?? ''; ?>" required><br><br>
Address: <input type="text" name="txtAddress" value="<?php echo $edit_data['Address'] ?? ''; ?>" required><br><br>
Contact No: <input type="text" name="txtContact" value="<?php echo $edit_data['Contact_No'] ?? ''; ?>" required><br><br>

<button type="submit" name="<?php echo $btn_name; ?>">
<?php echo $btn_label; ?>
</button>
<?php if ($selected_id): ?>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>">
<button type="button">Cancel</button>
</a>
<?php endif; ?>
</form>

<hr>
<h2>Staff List</h2>
<!-- SEARCH -->
<form method="GET">
<input type="text" name="search" placeholder="Search..." value="<?php echo $search_query; ?>">
<button type="submit">Search</button>
<?php if (!empty($search_query)): ?>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>">
<button type="button">Clear</button>
</a>
<?php endif; ?>
</form>
<br>
<table border="1" cellpadding="5" cellspacing="0">
<tr>
<th>ID</th>
<th>Name</th>
<th>Role</th>
<th>Address</th>
<th>Contact No</th>
<th>Actions</th>
</tr>
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr><td>{$row['Staff_ID']}</td>
        <td>{$row['Name']}</td>
        <td>{$row['Role']}</td>
        <td>{$row['Address']}</td>
        <td>{$row['Contact_No']}</td>
        <td>
        <form method='GET' style='display:inline;'>
        <input type='hidden' name='edit_id' value='{$row['Staff_ID']}'>
        <button type='submit'>Edit</button>
        </form>
        <form method='POST' style='display:inline;' onsubmit=\"return confirm('Delete this staff?');\">
        <input type='hidden' name='selected_id' value='{$row['Staff_ID']}'>
        <button type='submit' name='delete'>Delete</button>
        </form>
        </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6' style='text-align:center;'>No staff found.</td></tr>";
}
?>
</table>
</body>
</html>
