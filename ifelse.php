<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>ប្រព័ន្ធឆែកឈ្មោះសិស្ស</title>
    <style>
        body { font-family: 'Kantumruy Pro', sans-serif; background-color: #f4f4f9; padding: 50px; text-align: center; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); display: inline-block; width: 350px; }
        input { padding: 10px; width: 80%; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .result { margin-top: 20px; padding: 15px; border-radius: 5px; font-weight: bold; }
        .success { background-color: #d4edda; color: #155724; }
        .warning { background-color: #fff3cd; color: #856404; }
        .danger { background-color: #f8d7da; color: #721c24; }
    </style>
</head>
<body>

<div class="card">
    <h2>បញ្ចូលឈ្មោះសិស្ស</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="បញ្ចូលឈ្មោះនៅទីនេះ..." required>
        <button type="submit">ឆែកលទ្ធផល</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = $_POST['username']; // ទទួលឈ្មោះពី Input

        echo '<div class="result">';
        
        // --- ផ្នែក Logic IF ELSEIF ELSE ---
        if ($name === "Admin") {
            echo '<div class="success">ស្វាគមន៍ Admin! អ្នកមានសិទ្ធិគ្រប់គ្រងប្រព័ន្ធ។</div>';
        } 
        elseif ($name === "សិស្សសាលាT") {
            echo '<div class="warning">ជម្រាបសួរ សិស្សសាលាT! អ្នកអាចចូលរៀនបាន។</div>';
        } 
        else {
            echo '<div class="danger">សុំទោស! ឈ្មោះ "'.$name.'" មិនមានក្នុងប្រព័ន្ធឡើយ។</div>';
        }
        
        echo '</div>';
    }
    ?>
</div>

</body>
</html>