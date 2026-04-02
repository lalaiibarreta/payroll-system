<!DOCTYPE html>
<html>
<head>
    <title>Manual Payroll</title>
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .container {
            width: 600px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }
        button {
            padding: 10px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .result {
            background: #eef;
            padding: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manual Payroll Computation</h2>

    <form method="POST" action="save_payroll.php">

        <input type="text" name="emp_no" placeholder="Employee No" required>

        <input type="number" id="basic_salary" name="basic_salary" placeholder="Basic Salary">
        <input type="number" id="days_worked" name="days_worked" placeholder="Days Worked">
        <input type="number" id="overtime_hours" name="overtime_hours" placeholder="Overtime Hours">
        <input type="number" id="allowance" name="allowance" placeholder="Allowance">
        <input type="number" id="bonus" name="bonus" placeholder="Bonus">

        <h3>DEDUCTIONS</h3>
        <input type="number" id="sss" name="sss" placeholder="SSS">
        <input type="number" id="philhealth" name="philhealth" placeholder="PhilHealth">
        <input type="number" id="pagibig" name="pagibig" placeholder="Pag-IBIG">
        <input type="number" id="tax" name="tax" placeholder="Tax">

        <button type="button" onclick="computePayroll()">Compute</button>

        <div class="result">
            <p>Gross Pay: ₱ <span id="gross">0.00</span></p>
            <p>Total Deductions: ₱ <span id="deductions">0.00</span></p>
            <p>Net Pay: ₱ <span id="net">0.00</span></p>
        </div>

        <!-- hidden fields -->
        <input type="hidden" name="gross_pay" id="gross_input">
        <input type="hidden" name="total_deductions" id="deductions_input">
        <input type="hidden" name="net_pay" id="net_input">

        <button type="submit" id="saveBtn" disabled>Save Payroll</button>

    </form>
</div>

<script>
function computePayroll(){

    let basic = parseFloat(document.getElementById('basic_salary').value) || 0;
    let days = parseFloat(document.getElementById('days_worked').value) || 0;
    let ot = parseFloat(document.getElementById('overtime_hours').value) || 0;
    let allowance = parseFloat(document.getElementById('allowance').value) || 0;
    let bonus = parseFloat(document.getElementById('bonus').value) || 0;

    let sss = parseFloat(document.getElementById('sss').value) || 0;
    let philhealth = parseFloat(document.getElementById('philhealth').value) || 0;
    let pagibig = parseFloat(document.getElementById('pagibig').value) || 0;
    let tax = parseFloat(document.getElementById('tax').value) || 0;

    if(basic === 0 || days === 0){
        alert("Please input Basic Salary and Days Worked");
        return;
    }

    let daily_rate = basic / 26;
    let basic_pay = daily_rate * days;
    let overtime_pay = ot * ((daily_rate / 8) * 1.25);

    let gross = basic_pay + overtime_pay + allowance + bonus;
    let deductions = sss + philhealth + pagibig + tax;
    let net = gross - deductions;

    document.getElementById('gross').innerText = gross.toFixed(2);
    document.getElementById('deductions').innerText = deductions.toFixed(2);
    document.getElementById('net').innerText = net.toFixed(2);

    document.getElementById('gross_input').value = gross;
    document.getElementById('deductions_input').value = deductions;
    document.getElementById('net_input').value = net;

    document.getElementById('saveBtn').disabled = false;
}
</script>

</body>
</html>