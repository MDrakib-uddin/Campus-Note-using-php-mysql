<?php
function pageStart(string $title): void {
    $f = takeFlash();
    ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?=e($title)?> · <?=e(envv('APP_NAME','Campus Note'))?></title>
<link rel="stylesheet" href="assets/style.css"><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
</head><body>
<?php if (user()): ?>
<aside class="sidebar"><a class="brand" href="index.php"><span class="brand-mark">C</span><span>Campus<span class="brand-light">Note</span></span></a>
<div class="nav-label">WORKSPACE</div><a class="nav-link <?=currentPage()==='index.php'?'active':''?>" href="index.php">▦ <span>Dashboard</span></a>
<a class="nav-link <?=currentPage()==='notes.php'?'active':''?>" href="notes.php">▤ <span>All notes</span></a>
<?php if (user()['role']==='student'): ?><a class="nav-link <?=currentPage()==='favorites.php'?'active':''?>" href="favorites.php">★ <span>My favorites</span></a><?php endif; ?>
<a class="nav-link <?=currentPage()==='note_form.php'?'active':''?>" href="note_form.php">＋ <span>Create note</span></a>
<?php if (isAdmin()): ?><div class="nav-label">ADMINISTRATION</div><a class="nav-link <?=currentPage()==='users.php'?'active':''?>" href="users.php">♙ <span>Users</span></a><a class="nav-link <?=currentPage()==='subjects.php'?'active':''?>" href="subjects.php">◫ <span>Subjects</span></a><?php endif; ?>
<div class="sidebar-bottom"><div class="profile-mini"><div class="avatar"><?=e(strtoupper(substr(user()['name'],0,1)))?></div><div><strong><?=e(user()['name'])?></strong><small><?=e(ucfirst(user()['role']))?></small></div></div><a class="nav-link" href="logout.php">↪ <span>Sign out</span></a></div></aside>
<?php endif; ?>
<main class="<?=user()?'main':'auth-main'?>">
<?php if (user()): ?><header class="topbar"><div><span class="eyebrow">CAMPUS WORKSPACE</span><h1><?=e($title)?></h1></div><div class="top-user"><span><?=e(user()['name'])?></span><div class="avatar"><?=e(strtoupper(substr(user()['name'],0,1)))?></div></div></header><?php endif; ?>
<?php if ($f): ?><div class="alert <?=e($f['type'])?>"><?=e($f['message'])?></div><?php endif; ?>
<?php
}
function pageEnd(): void { echo '</main></body></html>'; }
function csrfField(): void { echo '<input type="hidden" name="_csrf" value="'.e(csrfToken()).'">'; }
