<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; }
        .container { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); max-width: 500px; width: 90%; }
        h2 { color: #667eea; text-align: center; margin-bottom: 30px; }
        input, select { width: 100%; padding: 12px; margin: 8px 0 20px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 14px; transition: 0.3s; }
        input:focus, select:focus { outline: none; border-color: #667eea; }
        label { color: #555; font-weight: bold; }
        button { width: 100%; padding: 14px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        button:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102,126,234,0.4); }
    </style>
</head>
<body>

<div class="container">
<h2>Student Registration Form</h2>

<form method="POST" action="save.php">

    <label>Name</label>
    <input type="text" name="name" required>
    
    <label>Email</label>
    <input type="email" name="email" required>
    
    <label>Reg No</label>
    <input type="text" name="regno" required>
    
    <label>County</label>
    <input type="text" name="county" required>
    
    <label>Date of Birth</label>
    <input type="date" name="dob" required>

    <label>Gender</label>
    <select name="gender" required>
        <option value="">Select</option>
        <option>Male</option>
        <option>Female</option>
    </select>

    <label>Course</label>
    <input type="text" name="course" required>

    <button type="submit">Submit</button>

</form>
</div>


</body>
</html>
