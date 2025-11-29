<link rel="stylesheet" type="text/css" href="assets/style.css">
</head>

<body>
    <main>
        <dialog id="create-dialog">
            <form method="POST">
                <label class="label-name" for="name">Article name</label>
                <input class="article-name" type="text" id="name" name="name" maxlength="32" required>
                <button id="dialog-submit" class="left dialog-button dialog-disabled" type="submit"
                    disabled>Create</button>
                <button id="dialog-cancel" class="right dialog-button red">Cancel</button>
            </form>
        </dialog>
        <div id="content">
            <h1>Article list</h1>
            <div id="articles">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Article name</th>
                            <th scope="col">Likes</th>
                            <th scope="col">Dislikes</th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 0;
                        while ($row = $result->fetch_assoc()) {
                            $style = $counter < 10 ? "table-row" : "none";
                            ?>
                            <tr style="display: <?= $style; ?>" data-likes="<?= $row['likes']; ?>"
                                data-dislikes="<?= $row['dislikes']; ?>">
                                <th scope="row"><?= htmlspecialchars($row['name']); ?></th>
                                <td><?= $row['likes']; ?></th>
                                <td><?= $row['dislikes']; ?></th>
                                <td><a href="article/<?= $row['id']; ?>" class="show">Show</a></th>
                                <td><a href="article-edit/<?= $row['id']; ?>" class="edit">Edit</a></th>
                                <td><button class="red delete" data-id="<?= $row['id']; ?>">Delete</button></th>
                            </tr>
                            <?php
                            $counter++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div id="articles-buttons">
                <div class="left">
                    <button id="previous" disabled>Previous</button>
                    <button id="next" <?= $counter < 10 ? "disabled" : "" ?>>Next</button>
                </div>
                <div class="right">
                    <button id="sort-by-likes" class="sort">↕</button>
                    <button id="sort-by-dislikes" class="sort">↕</button>
                    <span id="page-count">Page count: <?= ceil($counter / 10) ?></span>
                    <button id="create-article">Create article</button>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/articles.js"></script>