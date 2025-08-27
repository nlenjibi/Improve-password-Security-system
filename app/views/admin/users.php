<?=render('admin/header', ['title' => $title])?>
<main>
    <h1>Welcome to the <?=$title?> View</h1>
    <?php if (!empty($rows)): ?>
        <ul>
            <?php foreach ($rows as $row): ?>
                <li><?= htmlspecialchars($row['username']) ?> (<?= htmlspecialchars($row['email']) ?>)</li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
    <p>This is the <?=$title?> view file for demonstration purposes.</p>

</main>
<?php render('admin/footer')?>