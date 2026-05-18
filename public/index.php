<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/courses.php';

$page = $_GET['page'] ?? (current_user() ? 'courses' : 'login');
$user = current_user();

if ($page === 'course-xml') {
    require_login();
    header('Content-Type: application/xml; charset=UTF-8');
    readfile(__DIR__ . '/../data/courses.xml');
    exit;
}

if (in_array($page, ['courses', 'my-courses'], true)) {
    require_login();
}

if ($page === 'admin') {
    require_admin();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'register_account') {
            register_user($_POST['full_name'], $_POST['email'], $_POST['password']);
            flash('Account created. You can now log in.');
            redirect('index.php?page=login');
        }

        if ($action === 'login') {
            if (login_user($_POST['email'], $_POST['password'])) {
                redirect('index.php?page=courses');
            }
            flash('Invalid email or password.', 'error');
            redirect('index.php?page=login');
        }

        if ($action === 'logout') {
            logout_user();
            flash('You have been logged out.');
            redirect('index.php?page=login');
        }

        if ($action === 'enroll') {
            require_login();
            $message = register_for_course((int) $_SESSION['user']['id'], (int) $_POST['course_id']);
            flash($message, str_contains(strtolower($message), 'successful') ? 'success' : 'error');
            redirect('index.php?page=courses');
        }

        if ($action === 'drop') {
            require_login();
            drop_course((int) $_SESSION['user']['id'], (int) $_POST['course_id']);
            flash('Course removed from your registrations.');
            redirect('index.php?page=my-courses');
        }

        if ($action === 'save_course') {
            require_admin();
            save_course($_POST, isset($_POST['course_id']) && $_POST['course_id'] !== '' ? (int) $_POST['course_id'] : null);
            flash('Course saved.');
            redirect('index.php?page=admin');
        }

        if ($action === 'delete_course') {
            require_admin();
            delete_course((int) $_POST['course_id']);
            flash('Course deleted.');
            redirect('index.php?page=admin');
        }
    } catch (Throwable $exception) {
        flash('Unable to complete the request: ' . $exception->getMessage(), 'error');
        redirect('index.php?page=' . urlencode($page));
    }
}

$flash = flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="assets/styles.css">
  <script src="assets/app.js" defer></script>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="index.php?page=courses">
      <span class="brand-mark">G</span>
      <span>Greenfield Institute</span>
    </a>
    <nav>
      <?php if ($user): ?>
        <a href="index.php?page=courses">Courses</a>
        <a href="index.php?page=my-courses">My Courses</a>
        <?php if ($user['role'] === 'admin'): ?>
          <a href="index.php?page=admin">Admin</a>
        <?php endif; ?>
        <form method="post" class="inline">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="logout">
          <button class="link-button" type="submit">Log out</button>
        </form>
      <?php else: ?>
        <a href="index.php?page=login">Log in</a>
        <a href="index.php?page=register">Create account</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="shell">
    <?php if ($flash): ?>
      <div class="notice <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <?php if ($page === 'login'): ?>
      <section class="auth-layout">
        <div>
          <p class="eyebrow">Course registration</p>
          <h1>Manage enrollment from one reliable system.</h1>
          <p class="lede">Students can browse courses and register instantly. Administrators can keep course capacity and registration records accurate.</p>
          <dl class="sample-logins">
            <div><dt>Admin</dt><dd>admin@greenfield.test / password</dd></div>
            <div><dt>Student</dt><dd>student@greenfield.test / password</dd></div>
          </dl>
        </div>
        <form method="post" class="panel form-stack">
          <h2>Log in</h2>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="login">
          <label>Email <input required type="email" name="email" autocomplete="email"></label>
          <label>Password <input required type="password" name="password" autocomplete="current-password"></label>
          <button type="submit">Log in</button>
          <p>No account? <a href="index.php?page=register">Create a student account</a>.</p>
        </form>
      </section>

    <?php elseif ($page === 'register'): ?>
      <section class="narrow">
        <form method="post" class="panel form-stack">
          <h1>Create student account</h1>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="register_account">
          <label>Full name <input required name="full_name" minlength="2"></label>
          <label>Email <input required type="email" name="email"></label>
          <label>Password <input required type="password" name="password" minlength="8"></label>
          <button type="submit">Create account</button>
        </form>
      </section>

    <?php elseif ($page === 'courses'): ?>
      <?php
        $search = trim($_GET['search'] ?? '');
        $department = trim($_GET['department'] ?? '');
        $courses = all_courses($search, $department);
        $departments = departments();
      ?>
      <section class="page-head">
        <div>
          <p class="eyebrow">Available courses</p>
          <h1>Course catalog</h1>
        </div>
        <a class="secondary" href="index.php?page=course-xml">View XML course data</a>
      </section>
      <form class="filters" method="get">
        <input type="hidden" name="page" value="courses">
        <input name="search" value="<?= e($search) ?>" placeholder="Search code, title, or instructor">
        <select name="department">
          <option value="">All departments</option>
          <?php foreach ($departments as $dept): ?>
            <option value="<?= e($dept) ?>" <?= $department === $dept ? 'selected' : '' ?>><?= e($dept) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
      </form>
      <section class="course-grid">
        <?php foreach ($courses as $course): ?>
          <?php $remaining = (int) $course['capacity'] - (int) $course['enrolled']; ?>
          <article class="course-card">
            <div class="course-title">
              <span class="code"><?= e($course['code']) ?></span>
              <span class="seats"><?= $remaining ?> seats left</span>
            </div>
            <h2><?= e($course['title']) ?></h2>
            <p><?= e($course['description']) ?></p>
            <dl>
              <div><dt>Department</dt><dd><?= e($course['department']) ?></dd></div>
              <div><dt>Instructor</dt><dd><?= e($course['instructor']) ?></dd></div>
              <div><dt>Schedule</dt><dd><?= e($course['schedule']) ?></dd></div>
            </dl>
            <form method="post">
              <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
              <input type="hidden" name="action" value="enroll">
              <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
              <button type="submit" <?= $remaining <= 0 ? 'disabled' : '' ?>>Register</button>
            </form>
          </article>
        <?php endforeach; ?>
      </section>

    <?php elseif ($page === 'my-courses'): ?>
      <?php
        $myCourses = student_courses((int) $_SESSION['user']['id']);
      ?>
      <section class="page-head">
        <div>
          <p class="eyebrow">Student dashboard</p>
          <h1>My registered courses</h1>
        </div>
      </section>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Code</th><th>Course</th><th>Schedule</th><th>Registered</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($myCourses as $course): ?>
              <tr>
                <td><?= e($course['code']) ?></td>
                <td><?= e($course['title']) ?></td>
                <td><?= e($course['schedule']) ?></td>
                <td><?= e($course['registered_at']) ?></td>
                <td>
                  <form method="post">
                    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                    <input type="hidden" name="action" value="drop">
                    <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
                    <button class="danger" type="submit">Drop</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    <?php elseif ($page === 'admin'): ?>
      <?php
        $editCourse = isset($_GET['edit']) ? find_course((int) $_GET['edit']) : null;
        $summary = registration_summary();
        $adminCourses = all_courses();
      ?>
      <section class="admin-grid">
        <form method="post" class="panel form-stack">
          <h1><?= $editCourse ? 'Edit course' : 'Add course' ?></h1>
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="action" value="save_course">
          <input type="hidden" name="course_id" value="<?= e($editCourse['id'] ?? '') ?>">
          <label>Code <input required name="code" value="<?= e($editCourse['code'] ?? '') ?>"></label>
          <label>Title <input required name="title" value="<?= e($editCourse['title'] ?? '') ?>"></label>
          <label>Department <input required name="department" value="<?= e($editCourse['department'] ?? '') ?>"></label>
          <label>Instructor <input required name="instructor" value="<?= e($editCourse['instructor'] ?? '') ?>"></label>
          <label>Capacity <input required type="number" min="1" name="capacity" value="<?= e((string) ($editCourse['capacity'] ?? 25)) ?>"></label>
          <label>Schedule <input required name="schedule" value="<?= e($editCourse['schedule'] ?? '') ?>"></label>
          <label>Description <textarea required name="description"><?= e($editCourse['description'] ?? '') ?></textarea></label>
          <button type="submit">Save course</button>
        </form>
        <section>
          <h1>Registration monitor</h1>
          <div class="metrics">
            <?php foreach ($summary as $item): ?>
              <div class="metric">
                <strong><?= e($item['code']) ?></strong>
                <span><?= (int) $item['enrolled'] ?> / <?= (int) $item['capacity'] ?> enrolled</span>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Code</th><th>Title</th><th>Dept.</th><th>Actions</th></tr></thead>
              <tbody>
                <?php foreach ($adminCourses as $course): ?>
                  <tr>
                    <td><?= e($course['code']) ?></td>
                    <td><?= e($course['title']) ?></td>
                    <td><?= e($course['department']) ?></td>
                    <td class="actions">
                      <a class="secondary" href="index.php?page=admin&edit=<?= (int) $course['id'] ?>">Edit</a>
                      <form method="post" data-confirm="Delete this course?">
                        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="delete_course">
                        <input type="hidden" name="course_id" value="<?= (int) $course['id'] ?>">
                        <button class="danger" type="submit">Delete</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
      </section>
    <?php endif; ?>
  </main>
</body>
</html>
