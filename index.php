<!DOCTYPE html>
<html>
<head>
    <title>Credit Card Application</title>
</head>
<body>
    <h2>Apply for a Credit Card</h2>

    <form action="submit.php" method="POST">
        First Name (feature branchgit add .
git commit -m "Changed first name label in feature branch"
): <input type="text" name="first_name" required><br><br>
        Last Name: <input type="text" name="last_name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Phone: <input type="text" name="phone" required><br><br>
        Income: <input type="number" name="income" required><br><br>

        Card Type:
        <select name="card_type">
            <option value="1">Card Type 1</option>
            <option value="2">Card Type 2</option>
            <option value="3">Card Type 3</option>
        </select><br><br>

        <button type="submit">Submit Application</button>
    </form>
</body>
</html>
