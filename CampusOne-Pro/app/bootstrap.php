<?php
declare(strict_types=1);
$config = require __DIR__ . '/../config/config.php';
date_default_timezone_set($config['timezone'] ?? 'UTC');
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('campusone_session');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$isHttps,'httponly'=>true,'samesite'=>'Lax']);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

function db(): PDO {
    static $pdo = null;
    global $config;
    if ($pdo instanceof PDO) return $pdo;
    $d = $config['db'];
    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $d['host'], $d['port'], $d['database'], $d['charset']);
    $pdo = new PDO($dsn, $d['username'], $d['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function url(string $page = 'dashboard', array $params = []): string { return 'index.php?' . http_build_query(['page'=>$page] + $params); }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if (!hash_equals(csrf_token(), (string)($_POST['csrf'] ?? ''))) { http_response_code(419); exit('Your session token expired. Refresh the page and try again.'); } }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type,'message'=>$message]; }
function take_flash(): ?array { $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): void { if (!current_user()) redirect(url('login')); }
function role_label(string $role): string { return ['admin'=>'Admin','teacher'=>'Teacher','student'=>'Student','accountant'=>'Accountant','parent'=>'Parent/Guardian'][$role] ?? ucfirst($role); }
function audit(string $action, ?string $module = null, ?int $recordId = null): void {
    if (!current_user()) return;
    $stmt = db()->prepare('INSERT INTO audit_logs (user_id, action, module_key, record_id, ip_address) VALUES (?,?,?,?,?)');
    $stmt->execute([current_user()['id'], $action, $module, $recordId, substr((string)($_SERVER['REMOTE_ADDR'] ?? ''),0,45)]);
}
function module_definitions(): array {
    return [
      'departments'=>['Departments','apartment','Academic structure','admin',['name'=>'Department name','code'=>'Department code','head'=>'Department head','email'=>'Contact email','status'=>'Status']],
      'students'=>['Students','school','Student directory','admin,teacher,accountant,parent',['name'=>'Full name','student_no'=>'Student ID','email'=>'Email','phone'=>'Phone','department'=>'Department','course'=>'Course','year'=>'Year','status'=>'Status']],
      'guardians'=>['Guardians','family','Parent and guardian contacts','admin,teacher,accountant,parent',['name'=>'Full name','relationship'=>'Relationship','email'=>'Email','phone'=>'Phone','student_id'=>'Student ID','address'=>'Address']],
      'courses'=>['Courses','menu_book','Course catalogue','admin,teacher,student,accountant,parent',['name'=>'Course name','code'=>'Course code','department'=>'Department','duration'=>'Duration','capacity'=>'Seat capacity','status'=>'Status']],
      'teachers'=>['Teachers','co_present','Faculty directory','admin,teacher',['name'=>'Full name','employee_id'=>'Employee ID','email'=>'Email','phone'=>'Phone','department'=>'Department','designation'=>'Designation']],
      'subjects'=>['Subjects','auto_stories','Subject catalogue','admin,teacher,student,parent',['name'=>'Subject name','code'=>'Subject code','course'=>'Course','teacher'=>'Teacher','semester'=>'Semester','credits'=>'Credits']],
      'enrollments'=>['Enrollments','how_to_reg','Student course registrations','admin,teacher,accountant',['student'=>'Student','course'=>'Course','academic_year'=>'Academic year','semester'=>'Semester','enrolled_on'=>'Enrollment date','status'=>'Status']],
      'attendance'=>['Attendance','fact_check','Attendance register','admin,teacher,student,parent',['student'=>'Student','subject'=>'Subject','date'=>'Date','period'=>'Period','status'=>'Attendance status','remarks'=>'Remarks']],
      'exams'=>['Exams','event_note','Examination schedule','admin,teacher,student,parent',['name'=>'Exam name','course'=>'Course','subject'=>'Subject','exam_date'=>'Exam date','max_marks'=>'Maximum marks','venue'=>'Venue']],
      'results'=>['Results','workspace_premium','Student results','admin,teacher,student,parent',['student'=>'Student','exam'=>'Exam','subject'=>'Subject','marks'=>'Marks obtained','grade'=>'Grade','remarks'=>'Remarks']],
      'fees'=>['Fees','request_quote','Fee plans and dues','admin,accountant,student,parent',['student'=>'Student','fee_type'=>'Fee type','amount'=>'Amount','due_date'=>'Due date','status'=>'Status','academic_year'=>'Academic year']],
      'payments'=>['Payments','payments','Payment transactions','admin,accountant,student,parent',['student'=>'Student','receipt_no'=>'Receipt number','amount'=>'Amount','payment_date'=>'Payment date','method'=>'Payment method','status'=>'Status']],
      'classrooms'=>['Classrooms','meeting_room','Room and facility allocation','admin,teacher',['name'=>'Room name','building'=>'Building','capacity'=>'Capacity','room_type'=>'Room type','status'=>'Status']],
      'timetables'=>['Timetables','calendar_month','Class schedules','admin,teacher,student,parent',['course'=>'Course','subject'=>'Subject','teacher'=>'Teacher','day'=>'Day','start_time'=>'Start time','end_time'=>'End time','room'=>'Room']],
      'assignments'=>['Assignments','assignment','Coursework and submissions','admin,teacher,student,parent',['title'=>'Assignment title','course'=>'Course','subject'=>'Subject','assigned_by'=>'Assigned by','due_date'=>'Due date','status'=>'Status']],
      'activities'=>['Student Activities','sports_soccer','Clubs, events and activities','admin,teacher,student,parent',['name'=>'Activity name','category'=>'Category','coordinator'=>'Coordinator','event_date'=>'Event date','venue'=>'Venue','status'=>'Status']],
    ];
}
function can_access_module(string $key): bool {
    $defs = module_definitions(); $user = current_user();
    if (!$user || !isset($defs[$key])) return false;
    $roles = explode(',', $defs[$key][3]);
    return in_array($user['role'], $roles, true);
}
function can_write_module(string $key): bool {
    $u = current_user();
    if (!$u || !can_access_module($key)) return false;
    if ($u['role'] === 'admin') return true;
    if ($u['role'] === 'teacher') return in_array($key, ['students','guardians','courses','subjects','enrollments','attendance','exams','results','classrooms','timetables','assignments','activities'], true);
    if ($u['role'] === 'accountant') return in_array($key, ['fees','payments'], true);
    return false;
}
function get_records(string $module): array {
    $s = db()->prepare('SELECT id, data, created_at, updated_at FROM module_records WHERE module_key=? ORDER BY id DESC'); $s->execute([$module]);
    $rows = array_map(function($r){ $data=json_decode($r['data'],true) ?: []; return ['id'=>(int)$r['id'],'data'=>$data,'created_at'=>$r['created_at'],'updated_at'=>$r['updated_at']]; }, $s->fetchAll());
    $u = current_user();
    // Basic record-level privacy: students see only records linked to their email/student ID;
    // parents see records linked to guardian records matching their account email.
    if (!$u || !in_array($u['role'], ['student','parent'], true)) return $rows;
    $linkedIds = [];
    if ($u['role'] === 'student') {
        if ($module === 'students') return array_values(array_filter($rows, fn($r) => strcasecmp((string)($r['data']['email'] ?? ''), $u['email']) === 0));
        $s2 = db()->prepare("SELECT data FROM module_records WHERE module_key='students'"); $s2->execute();
        foreach ($s2->fetchAll() as $r) { $d=json_decode($r['data'],true) ?: []; if (strcasecmp((string)($d['email']??''),$u['email'])===0) { $linkedIds[]=(string)($d['student_no']??''); $linkedIds[]=(string)($d['name']??''); } }
    } else {
        if ($module === 'guardians') return array_values(array_filter($rows, fn($r) => strcasecmp((string)($r['data']['email'] ?? ''), $u['email']) === 0));
        $s2 = db()->prepare("SELECT data FROM module_records WHERE module_key='guardians'"); $s2->execute();
        foreach ($s2->fetchAll() as $r) { $d=json_decode($r['data'],true) ?: []; if (strcasecmp((string)($d['email']??''),$u['email'])===0) $linkedIds[]=(string)($d['student_id']??''); }
        if ($module === 'students') return array_values(array_filter($rows, fn($r) => in_array((string)($r['data']['student_no']??''),$linkedIds,true)));
    }
    $linkedIds = array_values(array_filter(array_unique($linkedIds), fn($v)=>$v!==''));
    if (!$linkedIds) return [];
    return array_values(array_filter($rows, function($r) use ($linkedIds) {
        foreach (['student','student_id'] as $field) if (isset($r['data'][$field]) && in_array((string)$r['data'][$field],$linkedIds,true)) return true;
        return false;
    }));
}
