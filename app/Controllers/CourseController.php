<?php
namespace App\Controllers;

use App\Core\Controller;

class CourseController extends Controller {

    public function index() {
        $this->checkModule('toggle_courses');
        $this->checkAuth();

        $stmt = $this->db->query("SELECT * FROM courses WHERE status = 'active' ORDER BY id DESC");
        $courses = $stmt->fetchAll();

        $this->render('courses/index', ['courses' => $courses]);
    }

    public function show($id) {
        $this->checkModule('toggle_courses');
        $this->checkAuth();

        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $course = $stmt->fetch();

        if (!$course) {
            die("Course not found.");
        }

        // Get lessons
        $stmt = $this->db->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$id]);
        $lessons = $stmt->fetchAll();

        // Check if user has passed the course quiz and got certificate
        $stmt = $this->db->prepare("SELECT * FROM certificates WHERE user_id = ? AND course_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $certificate = $stmt->fetch();

        $this->render('courses/show', [
            'course' => $course,
            'lessons' => $lessons,
            'certificate' => $certificate
        ]);
    }

    public function lesson($id, $lesson_id) {
        $this->checkModule('toggle_courses');
        $this->checkAuth();

        $stmt = $this->db->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$id]);
        $course = $stmt->fetch();

        $stmt = $this->db->prepare("SELECT * FROM lessons WHERE id = ? AND course_id = ?");
        $stmt->execute([$lesson_id, $id]);
        $lesson = $stmt->fetch();

        if (!$course || !$lesson) {
            die("Lesson not found.");
        }

        // Fetch all course lessons for sidebar
        $stmt = $this->db->prepare("SELECT * FROM lessons WHERE course_id = ? ORDER BY sort_order ASC");
        $stmt->execute([$id]);
        $lessons = $stmt->fetchAll();

        // Fetch course quiz if any
        $stmt = $this->db->prepare("SELECT * FROM quizzes WHERE course_id = ? LIMIT 1");
        $stmt->execute([$id]);
        $quiz = $stmt->fetch();

        $questions = [];
        if ($quiz) {
            $stmt = $this->db->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
            $stmt->execute([$quiz['id']]);
            $questions = $stmt->fetchAll();
        }

        $this->render('courses/lesson', [
            'course' => $course,
            'lesson' => $lesson,
            'lessons' => $lessons,
            'quiz' => $quiz,
            'questions' => $questions
        ]);
    }

    public function submitQuiz($id) {
        $this->checkModule('toggle_courses');
        $this->checkAuth();

        $quiz_id = $_POST['quiz_id'] ?? null;
        if (!$quiz_id) {
            die("Invalid Request.");
        }

        // Fetch quiz questions
        $stmt = $this->db->prepare("SELECT * FROM quiz_questions WHERE quiz_id = ?");
        $stmt->execute([$quiz_id]);
        $questions = $stmt->fetchAll();

        $correctCount = 0;
        $totalQuestions = count($questions);

        foreach ($questions as $q) {
            $userAns = $_POST['question_' . $q['id']] ?? '';
            if (strtolower(trim($userAns)) === strtolower(trim($q['correct_answer']))) {
                $correctCount++;
            }
        }

        $scorePercentage = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;
        $passed = $scorePercentage >= 80 ? 1 : 0;

        // Save Attempt
        $stmt = $this->db->prepare("INSERT INTO quiz_attempts (user_id, quiz_id, score, passed) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $quiz_id, $scorePercentage, $passed]);

        // Generate Certificate if passed
        if ($passed) {
            // Check if already has one
            $stmt = $this->db->prepare("SELECT id FROM certificates WHERE user_id = ? AND course_id = ?");
            $stmt->execute([$_SESSION['user_id'], $id]);
            if (!$stmt->fetch()) {
                $cert_id = 'CERT-' . strtoupper(substr(uniqid(), 7, 5)) . '-' . rand(100, 999);
                $stmt = $this->db->prepare("INSERT INTO certificates (user_id, course_id, certificate_id) VALUES (?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $id, $cert_id]);
            }
        }

        $this->json([
            'success' => true,
            'score' => $scorePercentage,
            'passed' => (bool)$passed,
            'message' => $passed ? 'Congratulations! You passed the course and unlocked your certificate.' : 'You scored ' . $scorePercentage . '%. A score of 80% or higher is required to pass.'
        ]);
    }

    public function certificate($id) {
        $this->checkModule('toggle_courses');
        $this->checkAuth();

        $stmt = $this->db->prepare("SELECT c.*, u.name as user_name, cr.title as course_title FROM certificates c 
            JOIN users u ON c.user_id = u.id 
            JOIN courses cr ON c.course_id = cr.id 
            WHERE c.user_id = ? AND c.course_id = ?");
        $stmt->execute([$_SESSION['user_id'], $id]);
        $certificate = $stmt->fetch();

        if (!$certificate) {
            die("Certificate not unlocked yet.");
        }

        // Render plain clean premium Certificate layout
        $viewPath = __DIR__ . "/../Views/courses/certificate.php";
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "Certificate view not found.";
        }
    }
}
