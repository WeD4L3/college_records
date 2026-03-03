<?php

require "config.php";

if ($_SERVER['REQUEST_METHOD'] === "POST" && isset($_POST['add'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $course = trim($_POST['course']);

    $stmt = $pdo->prepare("INSERT INTO students (name,email,phone,course) VALUES (?,?,?,?)");
    $stmt->execute([$name, $email, $phone, $course]);
}

if(isset($_GET['delete'])){
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: index.php");
}


$students = $pdo->query("SELECT * FROM students")->fetchAll();

?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<div class="contianer vw-100 vh-100 align-items-center">
    <div class="p-5">
        <form method="POST">
            <div class="mb-3">
                <label for="exampleInputName1" class="form-label">Name</label>
                <input type="Name" name="name" class="form-control" id="exampleInputName1" aria-describedby="NameHelp">

            </div>
            <div class="mb-3">
                <label for="exampleInputEmail1" class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">

            </div>
            <div class="mb-3">
                <label for="exampleInputPhone1" class="form-label">Phone</label>
                <input type="tel" name="phone" class="form-control" id="exampleInputPhone1">
            </div>

            <div class="mb-3">
                <label for="exampleInputCourse1" class="form-label">Course</label>
                <input type="text" name="course" class="form-control" id="exampleInputCourse1" aria-describedby="CourseHelp">

            </div>

            <button type="submit" name="add" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <div class="p-5">

        <div class="table-responsive">
            <table class="table table-primary">
                <thead>
                    <p>All Students ( <?=count($students)?> )</p>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Course</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($students as $student):?>
                    <tr>
                        <td scope="row"><?=$student['id']?></td>
                        <td><?=htmlspecialchars($student['name'])?></td>
                        <td><?=htmlspecialchars($student['email'])?></td>
                        <td><?=htmlspecialchars($student['phone'])?></td>
                        <td><?=htmlspecialchars($student['course'])?></td>
                        <td><a href="?delete=<?=$student['id']?>" onclick="return confirm('Are you sure do you want to delete this student')" class="btn btn-danger">Delete</a></td>
                    </tr>
                    <?php endforeach;?>
                </tbody>
            </table>
        </div>
        

    </div>

</div>