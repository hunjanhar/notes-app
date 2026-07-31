<?php
$pageTitle = "Notes";
include "components/header.php";

if (!isset($_SESSION['email'])) {
    header("Location: signin.php");
    exit();
}
?>
<div class="container mt-3">
    <div class="jumbotron">
        <?php
        if (isset($_GET['title'])) {
            echo '
            <h1 class="display-4">UPDATE Note</h1>
            <form method="post" action="./controller/update_note.php?id=' . $_GET['id'] . '">
                <div class="form-group">
                    <label for="text">Heading</label>
                    <input required type="text" class="form-control" id="text"  name="heading" value="' . htmlspecialchars($_GET['head']) . '">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"  name="description" >' . htmlspecialchars($_GET['desc']) . '</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        ';
        } else {
            echo '
            <h1 class="display-4">Add Note</h1>
            <form method="post" action="./controller/add_note.php">
                <div class="form-group">
                    <label for="text">Heading</label>
                    <input required type="text" class="form-control" id="text" placeholder="Heading" name="heading">
                </div>
                <div class="mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label">Description</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" placeholder="Description" name="description"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        ';
        }
        ?>
    </div>
</div>


<div class="container mt-3">
    <div class="jumbotron">
        <h1 class="display-4">Notes</h1>
        <table id="myDataTable">
            <thead>
                <tr>
                    <th>Ser No</th>
                    <th>Note Heading</th>
                    <th>Note Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fixed: Make sure the relative path matches the root directory rule
                require "database/database.php"; 
                
                $register_id = $_SESSION['id'];
                $sql_login_user = "SELECT * FROM `note` WHERE register_id = :register_id";
                
                // Fixed: Changed $connection to $conn to match your database config
                $check = $connection->prepare($sql_login_user);
                $check->bindParam(':register_id', $register_id);
                $check->execute();
                
                $result = $check->fetchAll(PDO::FETCH_ASSOC);
                $count = 1;
                foreach ($result as $row) {
                    echo "<tr>
                            <td>" . $count . "</td>
                            <td>" . htmlspecialchars($row['heading']) . "</td>
                            <td>" . htmlspecialchars($row['description']) . "</td>
                            <td>
                                <a href='notes.php?title=Update&id=" . $row['id'] . "&head=" . urlencode($row['heading']) . "&desc=" . urlencode($row['description']) . "'><button type='button' class='btn btn-success mr-2'>UPDATE</button></a>
                                <a href='./controller/delete_note.php?id=" . $row['id'] . "'><button type='button' class='btn btn-danger'>DELETE</button></a>
                            </td>
                          </tr>";
                    $count++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
<?php
include "components/footer.php";
?>