<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegistrarAuthController;
use App\Http\Controllers\Auth\TeacherAuthController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\TeacherDashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AccountingController;

// Home
Route::get('/', fn() => view('welcome'))->name('home');

// Fallback login route (your requested one)
Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');

// HR / Admin Login
Route::middleware('guest:hr')->group(function () {
    Route::get('/admin/login', [RegistrarAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [RegistrarAuthController::class, 'login'])->name('admin.login.submit');
});

// Teacher Login & Protected Routes
Route::prefix('teacher')->group(function () {
    Route::middleware('guest:teacher')->group(function () {
        Route::get('/login', [TeacherAuthController::class, 'showLoginForm'])->name('teacher.login');
        Route::post('/login', [TeacherAuthController::class, 'login'])->name('teacher.login.submit');
    });

    Route::middleware('auth:teacher')->group(function () {
        Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');
        Route::get('/profile', [TeacherDashboardController::class, 'editProfile'])->name('teacher.profile.edit');
        Route::put('/profile', [TeacherDashboardController::class, 'updateProfile'])->name('teacher.profile.update');

        Route::get('/batches/{batch_id}/students', [TeacherDashboardController::class, 'showBatchStudents'])->name('teacher.batch.students');
        Route::get('/batches/{batch_id}/students/{student_id}', [TeacherDashboardController::class, 'showStudentDetails'])->name('teacher.student.details');
        Route::post('/batches/{batch_id}/students/{student_id}/subjects/{subject_id}/grade', [TeacherDashboardController::class, 'updateGrade'])->name('teacher.updateGrade');
        Route::get('/batches/{batch_id}/students/{student_id}/download-pdf', [TeacherDashboardController::class, 'downloadStudentPDF'])->name('teacher.student.downloadPDF');

        Route::match(['get', 'post'], '/logout', [TeacherAuthController::class, 'logout'])->name('teacher.logout');
    });
});

// HR / Admin Logout
Route::match(['get', 'post'], '/admin/logout', [RegistrarAuthController::class, 'logout'])
    ->middleware('auth:hr')
    ->name('admin.logout');

// HR / Admin Protected Routes
Route::middleware('auth:hr')->prefix('admin')->group(function () {
    Route::get('/dashboard', [RegistrarController::class, 'dashboard'])->name('admin.dashboard');

    // Dedicated batches selection page (All Programs or specific program)
    Route::get('/dashboard/batches/{programId?}', [RegistrarController::class, 'dashboardBatchesPage'])
        ->name('admin.dashboard.batches');

    // Students table page
    Route::get('/dashboard/table', [RegistrarController::class, 'dashboardTable'])->name('admin.dashboard.table');

    // AJAX: Load batches for a program (no longer needed for frontend but kept if any legacy use)
    Route::get('/dashboard/batches-ajax/{programId?}', [RegistrarController::class, 'dashboardBatches'])->name('admin.dashboard.batches.ajax');

    // AJAX: Load students (used by dashboard_table.blade.php)
    Route::get('/dashboard/students', [RegistrarController::class, 'dashboardStudents'])->name('admin.dashboard.students');

    Route::get('/dashboard/manage', [RegistrarController::class, 'manageDashboard'])->name('admin.dashboard.manage');
    Route::put('/dashboard/manage', [RegistrarController::class, 'updateDashboard'])->name('admin.dashboard.manage.update');

    Route::get('/profile', [RegistrarController::class, 'editProfile'])->name('admin.profile.edit');
    Route::put('/profile', [RegistrarController::class, 'updateProfile'])->name('admin.profile.update');

    Route::get('/teachers', [RegistrarController::class, 'teachers'])->name('admin.teachers');
    Route::get('/teachers/archived', [RegistrarController::class, 'archivedTeachers'])->name('admin.teachers.archived');
    Route::get('/teachers/{id}', [RegistrarController::class, 'showTeacher'])->name('admin.teachers.show');
    Route::post('/teachers/store', [RegistrarController::class, 'storeTeacher'])->name('admin.teachers.store');
    Route::put('/teachers/{id}', [RegistrarController::class, 'updateTeacher'])->name('admin.teachers.update');
    Route::post('/teachers/{id}/archive', [RegistrarController::class, 'archiveTeacher'])->name('admin.teachers.archive');
    Route::post('/teachers/{id}/restore', [RegistrarController::class, 'restoreTeacher'])->name('admin.teachers.restore');
    Route::delete('/teachers/{id}', [RegistrarController::class, 'destroyTeacher'])->name('admin.teachers.destroy');

    Route::get('/students', [RegistrarController::class, 'students'])->name('admin.students');
    Route::get('/students/archived', [RegistrarController::class, 'archivedStudents'])->name('admin.students.archived');
    Route::post('/students/store', [RegistrarController::class, 'storeStudent'])->name('admin.students.store');
    Route::put('/students/{id}', [RegistrarController::class, 'updateStudent'])->name('admin.students.update');
    Route::post('/students/{id}/archive', [RegistrarController::class, 'archiveStudent'])->name('admin.students.archive');
    Route::get('/students/{id}/grades', [RegistrarController::class, 'viewGrades'])->name('admin.students.grades');
    Route::get('/students/{student}/grades/pdf', [RegistrarController::class, 'gradesPdf'])
    ->name('admin.students.grades.pdf');
    Route::post('/students/{id}/restore', [RegistrarController::class, 'restoreStudent'])->name('admin.students.restore');
    Route::delete('/students/{id}', [RegistrarController::class, 'destroyStudent'])->name('admin.students.destroy');

    Route::get('/programs', [RegistrarController::class, 'subjects'])->name('admin.programs');
    Route::get('/programs/archived', [RegistrarController::class, 'archivedPrograms'])->name('admin.programs.archived');
    Route::post('/programs/store', [RegistrarController::class, 'storeProgram'])->name('admin.programs.store');
    Route::put('/programs/{id}', [RegistrarController::class, 'updateProgram'])->name('admin.programs.update');
    Route::post('/programs/{id}/archive', [RegistrarController::class, 'archiveProgram'])->name('admin.programs.archive');
    Route::post('/programs/{id}/restore', [RegistrarController::class, 'restoreProgram'])->name('admin.programs.restore');
    Route::delete('/programs/{id}', [RegistrarController::class, 'destroyProgram'])->name('admin.programs.destroy');

    // CORRECTED: Route now has /admin prefix to match the JS fetch
    Route::get('/programs/by-batch/{batchId}', [RegistrarController::class, 'getProgramsByBatch'])
        ->name('admin.programs.byBatch');

    Route::post('/programs/subjects/store', [RegistrarController::class, 'storeSubject'])->name('admin.programs.subjects.store');
    Route::put('/programs/subjects/{subject}', [RegistrarController::class, 'updateSubject'])->name('admin.programs.subjects.update');
    Route::delete('/programs/subjects/{subject}', [RegistrarController::class, 'destroySubject'])->name('admin.programs.subjects.destroy');
    Route::post('/programs/subjects/{subject}/archive', [RegistrarController::class, 'archiveSubject'])->name('admin.programs.subjects.archive');
    Route::get('/programs/subjects/archived', [RegistrarController::class, 'archivedSubjects'])->name('admin.programs.subjects.archived');
    Route::post('/programs/subjects/{subject}/restore', [RegistrarController::class, 'restoreSubject'])->name('admin.programs.subjects.restore');

    Route::get('/batches', [RegistrarController::class, 'batches'])->name('admin.batches');
    Route::get('/batches/archived', [RegistrarController::class, 'archivedBatches'])->name('admin.batches.archived');
    Route::post('/batches/store', [RegistrarController::class, 'storeBatch'])->name('admin.batches.store');
    Route::put('/batches/{id}', [RegistrarController::class, 'updateBatch'])->name('admin.batches.update');
    Route::post('/batches/{id}/archive', [RegistrarController::class, 'archiveBatch'])->name('admin.batches.archive');
    Route::post('/batches/{id}/restore', [RegistrarController::class, 'restoreBatch'])->name('admin.batches.restore');
    Route::delete('/batches/{id}', [RegistrarController::class, 'destroyBatch'])->name('admin.batches.destroy');

    Route::get('/teachers/{id}/assign', [RegistrarController::class, 'assignTeacherForm'])->name('admin.teachers.assign');
    Route::post('/teachers/{id}/assign', [RegistrarController::class, 'assignTeacherStore'])->name('admin.teachers.assign.store');
    Route::patch('/teachers/{teacher}/assignments/{assignment}', [RegistrarController::class, 'updateAssignment'])->name('admin.teachers.assignments.update');
    Route::delete('/teachers/{teacher}/assignments/{assignment}', [RegistrarController::class, 'deleteAssignment'])->name('admin.teachers.assignments.delete');

    Route::get('/archives', fn() => redirect()->route('admin.programs.subjects.archived'))->name('admin.archives');
});

// Accounting Routes — uses HR guard (no conflict with teacher)
Route::prefix('accounting')->name('accounting.')->middleware('auth:hr')->group(function () {
    Route::get('/caregiving-elderly', [AccountingController::class, 'caregivingElderly'])->name('caregiving.elderly');
    Route::get('/student/{id}/caregiving-details', [AccountingController::class, 'caregivingStudentDetails'])->name('caregiving.student.details');

    Route::get('/healthcare-services', [AccountingController::class, 'healthCareServices'])
        ->name('healthcare.services');
    Route::get('/student/{id}/healthcare-details', [AccountingController::class, 'healthCareStudentDetails'])
        ->name('healthcare.student.details');
    Route::get('/student/{id}/healthcare-pdf', [AccountingController::class, 'generateHealthCarePDF'])
        ->name('healthcare.student.pdf');

    Route::get('/caregiving-nc2', [AccountingController::class, 'caregivingNC2'])->name('caregiving.nc2');
    Route::get('/student/{id}/caregiving-nc2-details', [AccountingController::class, 'caregivingNC2StudentDetails'])->name('caregiving.nc2.details');
    Route::get('/student/{id}/caregiving-nc2-pdf', [AccountingController::class, 'generateCaregivingNC2PDF'])->name('caregiving.nc2.pdf');
    
    Route::get('/', [AccountingController::class, 'index'])->name('index');
    Route::get('/profile', [AccountingController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AccountingController::class, 'updateProfile'])->name('profile.update');
    Route::post('/upload', [AccountingController::class, 'upload'])->name('upload');

    Route::delete('/files/{id}', [AccountingController::class, 'deleteFile'])->name('deleteFile');
    Route::post('/files/{id}/archive', [AccountingController::class, 'archiveFile'])->name('files.archive');
    Route::post('/files/archive-multiple', [AccountingController::class, 'archiveFiles'])->name('files.archiveMultiple');
    Route::get('/files/archived', [AccountingController::class, 'archivedFiles'])->name('files.archived');
    Route::get('/files/{id}/pdf', [AccountingController::class, 'downloadFilePdf'])->name('files.pdf');
    Route::post('/files/{id}/restore', [AccountingController::class, 'restoreFile'])->name('files.restore');

    Route::post('/students/store', [AccountingController::class, 'storeStudent'])->name('students.store');
    Route::get('/student/{id}/details', [AccountingController::class, 'studentDetails'])->name('student.details');
    Route::get('/student/{id}/caregiving-pdf', [AccountingController::class, 'generateCaregivingPDF'])->name('student.caregiving.pdf');
    Route::get('/student/{id}/pdf', [AccountingController::class, 'generatePDF'])->name('student.pdf');

    Route::post('/student/{id}/payment', [AccountingController::class, 'addPayment'])->name('student.addPayment');
    Route::post('/student/{id}/payment/update', [AccountingController::class, 'updatePayment'])->name('student.updatePayment');
    Route::delete('/student/{id}/payment/{paymentId}', [AccountingController::class, 'deletePayment'])->name('student.deletePayment');
    Route::get('/student/{studentId}/payment/{paymentId}', [AccountingController::class, 'getPayment'])->name('student.getPayment');

    Route::post('/payment-types', [AccountingController::class, 'addPaymentType'])->name('addPaymentType');
    Route::delete('/payment-types/{id}', [AccountingController::class, 'deletePaymentType'])->name('deletePaymentType');
    Route::get('/payment-types/{id}/edit', [AccountingController::class, 'editPaymentType'])->name('editPaymentType');
    Route::put('/payment-types/{id}', [AccountingController::class, 'updatePaymentType'])->name('updatePaymentType');

    Route::post('/courses/store', [AccountingController::class, 'storeCourse'])
        ->name('courses.store');
    Route::put('/courses/{id}', [AccountingController::class, 'updateCourse'])->name('courses.update');
    
    Route::get('/accounting/courses', [AccountingController::class, 'getCourses'])
        ->name('accounting.courses.index');
    Route::put('/accounting/courses/{id}', [AccountingController::class, 'updateCourse'])
        ->name('accounting.courses.update');

    Route::post('/courses/caregiving-nc2/store', [AccountingController::class, 'storeCaregivingNC2Course'])
        ->name('courses.caregiving-nc2.store');

    Route::get('/payment-types/archived', [AccountingController::class, 'archivedPaymentTypes'])->name('paymentTypes.archived');
    Route::post('/payment-types/{id}/restore', [AccountingController::class, 'restorePaymentType'])->name('paymentTypes.restore');
    Route::delete('/payment-types/{id}/force-delete', [AccountingController::class, 'forceDeletePaymentType'])->name('paymentTypes.forceDelete');

    Route::post('student/{id}/payment/custom', [AccountingController::class, 'addCustomPayment'])->name('payment.custom');
  
    Route::delete('/student/{id}/payment/{paymentId}', [AccountingController::class, 'deletePayment'])
        ->name('student.deletePayment');
});

// Avatar
Route::get('/avatars/{file}', [App\Http\Controllers\AvatarController::class, 'show'])->name('avatar.show');

// Keep-alive
Route::get('/keep-alive', fn() => response()->json(['status' => 'alive', 'time' => now()]));