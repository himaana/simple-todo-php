<?php
// initialize empty array
$todos = [];

// check if there is an existing data
// if so, parse the data
if (file_exists('todo.txt')) {
    $file = file_get_contents('todo.txt');
    $todos = unserialize($file);
}

// Add data
if (isset($_POST['todo'])) {
    $data = $_POST['todo'];
    $todos[] = [
        'todo' => $data,
        'status' => 0
    ];
    saveData($todos);
}

// Change status
if (isset($_GET['status'])) {
    $todos[$_GET['key']]['status'] = $_GET['status'];
    saveData($todos);
}

// Delete data
if (isset($_GET['hapus'])) {
    unset($todos[$_GET['key']]);
    saveData($todos);
}

function saveData($todos)
{
    // function to save data and then redirect the web
    file_put_contents('todo.txt', serialize($todos));
    header('Location:index.php');
}
?>

<h1>Todo App</h1>

<form method="POST">
    <label>What are your activities today?</label><br>
    <input type="text" name="todo">
    <button type="submit">Save</button>
</form>

<p>List To-Do:</p>
<ul>
    <?php foreach ($todos as $key => $value): ?>
        <li>
            <input type="checkbox" name="todo"
                onclick="window.location.href = 'index.php?status=<?php echo ($value['status'] == 1) ? '0' : '1'; ?>&key=<?php echo $key ?>'"<?php
                            if ($value['status'] == 1)
                                echo 'checked';
                            ?>>
            <label>
                <?php
                if ($value['status'] == 1)
                    echo '<del>' . $value['todo'] . '</del>';
                else
                    echo $value['todo'];
                ?>
            </label>
            <a href="index.php?hapus=1&key=<?php echo $key; ?>"
                onclick="return confirm('Are you sure to delete this to-do')">hapus</a>
        </li>
    <?php endforeach ?>
</ul>