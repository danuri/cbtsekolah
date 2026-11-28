<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'AuthController::index');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// ADMIN ROUTES
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('/', 'Admin\DashboardController::index');
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Master Data
    $routes->get('master', 'Admin\MasterDataController::index');
    $routes->post('master/class/save', 'Admin\MasterDataController::saveClass');
    $routes->post('master/class/delete/(:num)', 'Admin\MasterDataController::deleteClass/$1');
    $routes->post('master/subject/save', 'Admin\MasterDataController::saveSubject');
    $routes->post('master/subject/delete/(:num)', 'Admin\MasterDataController::deleteSubject/$1');
    $routes->post('master/room/save', 'Admin\MasterDataController::saveRoom');
    $routes->post('master/room/delete/(:num)', 'Admin\MasterDataController::deleteRoom/$1');
    $routes->post('master/user/save', 'Admin\MasterDataController::saveUser');
    $routes->post('master/user/delete/(:num)', 'Admin\MasterDataController::deleteUser/$1');
    $routes->post('master/user/import-csv', 'Admin\MasterDataController::importStudentsCsv');
    $routes->get('master/cards', 'Admin\MasterDataController::printCards');

    // Exam Schedules & Tokens
    $routes->get('schedules', 'Admin\ScheduleController::index');
    $routes->post('schedules/save', 'Admin\ScheduleController::save');
    $routes->post('schedules/regenerate-token/(:num)', 'Admin\ScheduleController::regenerateToken/$1');
    $routes->post('schedules/toggle/(:num)', 'Admin\ScheduleController::toggleActive/$1');
    $routes->post('schedules/delete/(:num)', 'Admin\ScheduleController::delete/$1');

    // Monitoring & Location Supervision
    $routes->get('monitor', 'Admin\MonitorController::index');
    $routes->post('monitor/reset-login/(:num)', 'Admin\MonitorController::resetLogin/$1');
    $routes->post('monitor/unlock-session/(:num)', 'Admin\MonitorController::unlockSession/$1');
    $routes->post('monitor/force-finish/(:num)', 'Admin\MonitorController::forceFinish/$1');
    $routes->get('monitor/print-attendance/(:num)', 'Admin\MonitorController::printAttendance/$1');
});

// TEACHER ROUTES
$routes->group('teacher', ['filter' => 'role:teacher'], static function ($routes) {
    $routes->get('/', 'Teacher\DashboardController::index');
    $routes->get('dashboard', 'Teacher\DashboardController::index');

    // Question Banks & XLSX Import/Export
    $routes->get('banks', 'Teacher\QuestionBankController::index');
    $routes->get('banks/template-xlsx', 'Teacher\QuestionBankController::downloadTemplateXlsx');
    $routes->post('banks/save', 'Teacher\QuestionBankController::saveBank');
    $routes->post('banks/delete/(:num)', 'Teacher\QuestionBankController::deleteBank/$1');
    $routes->get('banks/(:num)', 'Teacher\QuestionBankController::manage/$1');
    $routes->get('banks/(:num)/export-xlsx', 'Teacher\QuestionBankController::exportBankXlsx/$1');
    $routes->post('banks/(:num)/import-xlsx', 'Teacher\QuestionBankController::importQuestionsXlsx/$1');
    $routes->post('banks/(:num)/publish', 'Teacher\QuestionBankController::publish/$1');

    // Stimuli (Wacana)
    $routes->post('banks/(:num)/stimulus/save', 'Teacher\QuestionBankController::saveStimulus/$1');
    $routes->post('banks/(:num)/stimulus/delete/(:num)', 'Teacher\QuestionBankController::deleteStimulus/$1/$2');

    // Questions (6 Types)
    $routes->post('banks/(:num)/question/save', 'Teacher\QuestionBankController::saveQuestion/$1');
    $routes->post('banks/(:num)/question/delete/(:num)', 'Teacher\QuestionBankController::deleteQuestion/$1/$2');
    $routes->post('banks/(:num)/question/import-json', 'Teacher\QuestionBankController::importQuestionsJson/$1');

    // Grading & Results
    $routes->get('grading', 'Teacher\GradingController::index');
    $routes->get('grading/schedule/(:num)', 'Teacher\GradingController::scheduleDetail/$1');
    $routes->post('grading/session/(:num)/grade-essay', 'Teacher\GradingController::saveEssayGrade/$1');
    $routes->get('grading/schedule/(:num)/export-csv', 'Teacher\GradingController::exportCsv/$1');
});

// STUDENT ROUTES
$routes->group('student', ['filter' => 'role:student'], static function ($routes) {
    $routes->get('/', 'Student\DashboardController::index');
    $routes->get('dashboard', 'Student\DashboardController::index');
    $routes->post('exam/start', 'Student\ExamController::startExam');
    $routes->get('exam/play/(:num)', 'Student\ExamController::play/$1');
    $routes->get('exam/questions/(:num)', 'Student\ExamController::getCachedQuestions/$1');
    $routes->post('exam/sync/(:num)', 'Student\ExamController::syncAnswers/$1');
    $routes->post('exam/violation/(:num)', 'Student\ExamController::reportViolation/$1');
    $routes->post('exam/submit/(:num)', 'Student\ExamController::submitExam/$1');
    $routes->get('exam/result/(:num)', 'Student\ExamController::result/$1');
});
