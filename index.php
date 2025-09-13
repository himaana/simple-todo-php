<?php
$todos = [];
if (file_exists('todo.txt')) {
    $file = file_get_contents('todo.txt');
    $todos = unserialize($file);
}

if (isset($_POST['todo'])) {
    $data = $_POST['todo'];
    $todos[] = [
        'todo' => $data,
        'status' => 0
    ];
    file_put_contents('todo.txt', serialize($todos));
    header('Location:index.php');
}

if (isset($_GET['status'])) {
    $todos[$_GET['key']]['status'] = $_GET['status'];
    file_put_contents('todo.txt', serialize($todos));
    header('Location:index.php');
}
?>

<h1>Todo App</h1>

<form method="POST">
    <label>Apa Kegiatanmu Hari Ini?</label><br>
    <input type="text" name="todo">
    <button type="submit">Simpan</button>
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
            <a href='#'>hapus</a>
        </li>
    <?php endforeach ?>
</ul>