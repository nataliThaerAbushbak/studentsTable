<?php
//NATALI THAER ABU SHBAK 220230818 
$students = [
    ['stdNo' => '20003', 'stdName' => 'Ahmed Ali', 'stdEmail' => 'ahmed@gmail.com', 'stdGAP' => 88.7],
    ['stdNo' => '30004', 'stdName' => 'Mona Khalid', 'stdEmail' => 'mona@gmail.com', 'stdGAP' => 78.5],
    ['stdNo' => '10002', 'stdName' => 'Bilal Hmaza', 'stdEmail' => 'bilal@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10005', 'stdName' => 'Said Ali', 'stdEmail' => 'said@gmail.com', 'stdGAP' => 98.7],
    ['stdNo' => '10007', 'stdName' => 'Mohammed Ahmed', 'stdEmail' => 'mohamed@gmail.com', 'stdGAP' => 98.7],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Student Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffeef5;
            color: #444;
            text-align: center;
        }

        h2 {
            color: #d63384;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            background: white;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #f0a6ca;
            text-align: center;
        }

        th {
            background: #ffb6c1;
            color: white;
        }

        tr:hover {
            background-color: #ffe6f0;
            cursor: pointer;
        }

        #controls {
            margin: 20px;
        }

        input,
        button {
            padding: 8px;
            margin: 5px;
            border-radius: 8px;
            border: 1px solid #f0a6ca;
        }

        button {
            background: #ff69b4;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #d63384;
        }

        #search {
            width: 200px;
        }
    </style>
</head>

<body>

    <h2>📋 Students Table</h2>

    <div id="controls">
        <input type="text" id="search" placeholder="🔍 Search by name...">
        <br>
        <input type="text" id="stdNo" placeholder="Student No">
        <input type="text" id="stdName" placeholder="Name">
        <input type="email" id="stdEmail" placeholder="Email">
        <input type="number" id="stdGAP" placeholder="GPA">
        <button onclick="addStudent()">➕ Add</button>
    </div>

    <table id="studentTable">
        <thead>
            <tr>
                <th>#</th>
                <th>Student No</th>
                <th>Name</th>
                <th>Email</th>
                <th>GPA</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            foreach ($students as $s): ?>
                <tr onclick="removeRow(this)">
                    <td><?= $i++; ?></td>
                    <td><?= $s['stdNo']; ?></td>
                    <td><?= $s['stdName']; ?></td>
                    <td><?= $s['stdEmail']; ?></td>
                    <td><?= $s['stdGAP']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p id="count">Student number: <?= count($students); ?></p>

    <script>
        function addStudent() {
            let table = document.getElementById("studentTable").getElementsByTagName('tbody')[0];
            let rowCount = table.rows.length + 1;

            let stdNo = document.getElementById("stdNo").value;
            let stdName = document.getElementById("stdName").value;
            let stdEmail = document.getElementById("stdEmail").value;
            let stdGAP = document.getElementById("stdGAP").value;

            if (stdNo == "" || stdName == "" || stdEmail == "" || stdGAP == "") {
                alert("⚠️ Please fill all fields");
                return;
            }

            let row = table.insertRow();
            row.setAttribute("onclick", "removeRow(this)");

            row.insertCell(0).innerHTML = rowCount;
            row.insertCell(1).innerHTML = stdNo;
            row.insertCell(2).innerHTML = stdName;
            row.insertCell(3).innerHTML = stdEmail;
            row.insertCell(4).innerHTML = stdGAP;

            document.getElementById("count").innerText = "Student number: " + rowCount;

            document.getElementById("stdNo").value = "";
            document.getElementById("stdName").value = "";
            document.getElementById("stdEmail").value = "";
            document.getElementById("stdGAP").value = "";
        }


        function updateCount() {
            let count = document.getElementById("studentTable").rows.length - 1;
            document.getElementById("count").innerText = "Student number: " + count;
        }

        document.getElementById("search").addEventListener("keyup", function () {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll("#studentTable tbody tr");
            rows.forEach(r => {
                let name = r.cells[2].innerText.toLowerCase();
                r.style.display = name.includes(filter) ? "" : "none";
            });
        });
    </script>

</body>

</html>