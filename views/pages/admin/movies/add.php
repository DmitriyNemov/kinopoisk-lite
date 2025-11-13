<?php
/**
 * @var \App\Kernel\View\View $view
 */
?>
<?php $view->component('start');?>
    <h1>Add movie page</h1>
    <form action="/admin/movies/add" method="post" enctype="multipart/form-data">
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" name="title" required>
        </div>

        <div>
            <button type="submit">Add Movie</button>
        </div>
<?php $view->component('end');?>