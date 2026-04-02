<?php
require_once 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* ADD EMPLOYEE */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first = $_POST['first_name'] ?? '';
    $last = $_POST['last_name'] ?? '';
    $name = $first . " " . $last;

    $employee_number = $_POST['employee_number'] ?? '';
    $position = $_POST['position'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $department = $_POST['department'] ?? '';
    $hire_date = $_POST['hire_date'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';

    $stmt = $conn->prepare("INSERT INTO employees 
    (name, employee_number, position, branch, department, hire_date, email, phone)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    if(!$stmt){
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssssssss", 
        $name, 
        $employee_number, 
        $position, 
        $branch, 
        $department, 
        $hire_date, 
        $email, 
        $phone
    );

    if($stmt->execute()){
        echo "<script>
            alert('Employee Added Successfully!');
            window.location='employees.php';
        </script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employees</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{display:flex;background:#f1f5f9;}

.sidebar{
width:250px;height:100vh;background:#0f172a;
padding:20px;position:fixed;color:white;
}

.logo{font-size:20px;margin-bottom:30px;}
.logo span{color:#3b82f6;}

.menu{list-style:none;}
.menu li{margin-bottom:10px;}

.menu a{
display:block;padding:10px;border-radius:8px;
color:#cbd5f5;text-decoration:none;
}

.menu a:hover{background:#1e293b;color:white;}

.main{
margin-left:250px;width:100%;padding:20px;
}

.navbar{
display:flex;justify-content:space-between;
align-items:center;background:white;
padding:15px 20px;border-radius:10px;
margin-bottom:20px;
}

.add-btn{
background:#0b1220;color:white;
padding:8px 14px;border:none;
border-radius:5px;cursor:pointer;
}

/* TABLE */
.employee-list {
    max-height:500px;
    overflow-y:auto;
}

table {
    width:100%;
    border-collapse:separate;
    border-spacing:0 10px;
}

th {
    text-align:left;
    padding:12px;
    font-size:13px;
    color:#64748b;
}

td {
    background:#e5e7eb;
    padding:15px;
}

tr td:first-child {
    border-top-left-radius:10px;
    border-bottom-left-radius:10px;
}
tr td:last-child {
    border-top-right-radius:10px;
    border-bottom-right-radius:10px;
}

/* BUTTONS */
.btn {
    border:none;
    padding:8px 12px;
    border-radius:20px;
    cursor:pointer;
    color:white;
    font-size:14px;
    margin-right:5px;
}

.btn-edit { background:#3b82f6; }
.btn-delete { background:#ef4444; }

.btn:hover { opacity:0.8; }

/* FORM */
input, select {
    height:38px;
    padding:8px;
    border-radius:5px;
    border:1px solid #ccc;
    width:100%;
}

/* PAGINATION */
.pagination a{
padding:8px 12px;
margin:2px;
background:#e5e7eb;
border-radius:5px;
text-decoration:none;
}

.pagination a.active{
background:#3b82f6;
color:white;
}

/* MODAL */
.modal{
display:none;position:fixed;
top:0;left:0;width:100%;height:100%;
background:rgba(0,0,0,0.4);
}

.modal-content{
background:#fff;width:600px;
margin:5% auto;padding:20px;
border-radius:10px;
}

.form-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:10px;
}

.full{grid-column:span 2;}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2 class="logo">THESIS <span>TITLE</span></h2>
    <ul class="menu">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="employees.php">Employees</a></li>
        <li><a href="time_tracker.php">Time Tracker</a></li>
        <li><a href="attendance.php">Attendance</a></li>
        <li><a href="payroll.php">Payroll</a></li>
        <li><a href="schedule.php">Schedule</a></li>
    </ul>
</div>

<!-- MAIN -->
<div class="main">

<div class="navbar">
    <h2>Employees</h2>
    <button class="add-btn" onclick="openModal()">+ Add Employee</button>
</div>

<!-- AUTO FILTER -->
<form method="GET" id="filterForm" style="margin-bottom:10px; display:flex; gap:10px;">
    
<input type="text" name="search" placeholder="Search name"
value="<?php echo $_GET['search'] ?? ''; ?>"
onkeyup="debounceSearch()">

<select name="branch" onchange="resetPageAndSubmit()">
<option value="">All Branch</option>
<option value="Binangonan Highway" <?php if(($_GET['branch'] ?? '')=='Binangonan Highway') echo 'selected'; ?>>Binangonan Highway</option>
<option value="Sumulong Highway" <?php if(($_GET['branch'] ?? '')=='Sumulong Highway') echo 'selected'; ?>>Sumulong Highway</option>
<option value="Shell Marcos" <?php if(($_GET['branch'] ?? '')=='Shell Marcos') echo 'selected'; ?>>Shell Marcos</option>
</select>

</form>

<?php
$search = $_GET['search'] ?? '';
$branch = $_GET['branch'] ?? '';

$limit = 10;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$start = ($page - 1) * $limit;

$sql = "FROM employees WHERE 1";

if($search != ''){
    $sql .= " AND name LIKE '%$search%'";
}

if($branch != ''){
    $sql .= " AND branch='$branch'";
}

/* TOTAL */
$total_result = $conn->query("SELECT COUNT(*) as total $sql");
$total = $total_result->fetch_assoc()['total'];
$pages = max(1, ceil($total / $limit));

if($page > $pages){
    $page = 1;
    $start = 0;
}

/* DATA */
$result = $conn->query("SELECT * $sql ORDER BY id DESC LIMIT $start, $limit");
?>

<div class="employee-list">
<table>

<tr>
    <th>Name</th>
    <th>Position</th>
    <th>Department</th>
    <th>Branch</th>
    <th>Email</th>
    <th>Action</th>
</tr>

<?php
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['position']}</td>
            <td>{$row['department']}</td>
            <td>{$row['branch']}</td>
            <td>{$row['email']}</td>
            <td>
                <a href='edit_employee.php?id={$row['id']}'>
                    <button class='btn btn-edit'><i class='fa fa-pen'></i></button>
                </a>

                <a href='delete_employee.php?id={$row['id']}' onclick=\"return confirm('Delete this employee?')\">
                    <button class='btn btn-delete'><i class='fa fa-trash'></i></button>
                </a>
            </td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='6'>No employees yet.</td></tr>";
}
?>

</table>
</div>

<!-- PAGINATION -->
<div class="pagination">
<?php for($i=1; $i <= $pages; $i++): ?>
<a href="?page=<?=$i?>&search=<?=$search?>&branch=<?=$branch?>"
class="<?=($i==$page)?'active':''?>">
<?=$i?>
</a>
<?php endfor; ?>
</div>

</div>

<!-- MODAL -->
<div id="employeeModal" class="modal">
<div class="modal-content">

<h2 style="text-align:center;">Add Employee</h2>

<form method="POST">
<div class="form-grid">

<input type="text" name="first_name" placeholder="First Name" required>
<input type="text" name="last_name" placeholder="Last Name" required>

<input type="text" name="employee_number" placeholder="Employee Number">
<input type="text" name="position" placeholder="Position">

<select name="branch" required>
<option value="">Select Branch</option>
<option value="Binangonan Highway">Binangonan Highway</option>
<option value="Sumulong Highway">Sumulong Highway</option>
<option value="Shell Marcos">Shell Marcos</option>
</select>

<input type="text" name="department" placeholder="Department">

<input type="date" name="hire_date" class="full">

<input type="email" name="email" placeholder="Email" class="full">
<input type="text" name="phone" placeholder="Phone" class="full">

</div>

<br>
<button type="submit">Save Employee</button>
<button type="button" onclick="closeModal()">Cancel</button>

</form>

</div>
</div>

<script>
let timer;

function debounceSearch(){
    clearTimeout(timer);
    timer = setTimeout(() => {
        resetPageAndSubmit();
    }, 500);
}

function resetPageAndSubmit(){
    let form = document.getElementById("filterForm");

    let existing = form.querySelector("input[name='page']");
    if(existing){
        existing.remove();
    }

    let pageInput = document.createElement("input");
    pageInput.type = "hidden";
    pageInput.name = "page";
    pageInput.value = 1;

    form.appendChild(pageInput);
    form.submit();
}

function openModal(){
document.getElementById("employeeModal").style.display="block";
}

function closeModal(){
document.getElementById("employeeModal").style.display="none";
}
</script>

</body>
</html>