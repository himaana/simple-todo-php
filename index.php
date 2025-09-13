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
}
?>

<h1>Todo App</h1>

<form method="POST">
    <label>Apa Kegiatanmu Hari Ini?</label>
    <input type="text" name="todo">
    <button type="submit">Simpan</button>
</form>

<ul>
    <li>
        <input type="checkbox" name="todo">
        <label>Todo 1</label>
        <a href="#">hapus</a>
    </li>
    <li>
        <input type="checkbox" name="todo">
        <label>Todo 2</label>
        <a href="#">hapus</a>
    </li>
    <li>
        <input type="checkbox" name="todo">
        <label>Todo 2</label>
        <a href="#">hapus</a>
    </li>
    <li>
        <input type="checkbox" name="todo">
        <label>Todo 3</label>
        <a href="#">hapus</a>
    </li>
</ul>