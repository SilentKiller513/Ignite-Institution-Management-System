<?php

/**
 * Read-only aggregate queries for the admin Reports/Dashboard page
 * (admin/reports.html). Every number here comes from a real table — this
 * model intentionally does NOT reproduce a couple of the original mockup's
 * stat cards that the schema has no honest way to compute (teachers have
 * no hire date, so "New Hires" isn't derivable; courses have no
 * created-at column either, so "New Courses" isn't derivable; teachers
 * have a free-text `specialization`, not a `department`, so there is no
 * real "workload by department"). Those were swapped for the nearest
 * thing the schema actually supports — see the comment on each section
 * below — rather than inventing numbers.
 *
 * Month/week bucketing is done in PHP (not SQL DATE_FORMAT/interval
 * syntax) so the same queries work unchanged against both the real MySQL
 * backend and the SQLite harness used to verify this file.
 */
class Reports
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getDashboard(): array
    {
        return [
            "students"    => $this->studentsSection(),
            "attendance"  => $this->attendanceSection(),
            "teachers"    => $this->teachersSection(),
            "courses"     => $this->coursesSection(),
            "assignments" => $this->assignmentsSection(),
            "payments"    => $this->paymentsSection(),
            "feedback"    => $this->feedbackSection(),
        ];
    }


    /**
     * Data for the admin landing page (admin/dashboard.html): headline
     * totals, the enrollment-trend and fee-snapshot charts, and the
     * "recent / today" lists. Reuses the same section helpers as the
     * Reports page where the numbers are the same, so the two pages can
     * never disagree.
     */
    public function getOverview(): array
    {
        $students = $this->studentsSection();
        $monthKey = date("Y-m-01");

        $totalTeachers = (int) $this->db
            ->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
        $activeCourses = (int) $this->db
            ->query("SELECT COUNT(*) FROM courses WHERE status = 'Active'")->fetchColumn();

        // Fee snapshot for the CURRENT billing month.
        $sumStmt = $this->db->prepare("
            SELECT COALESCE(SUM(amount), 0) FROM payments
            WHERE status = ? AND for_month = ?
        ");
        $sumStmt->execute(["Completed", $monthKey]);
        $collected = (float) $sumStmt->fetchColumn();
        $sumStmt->execute(["Pending", $monthKey]);
        $pendingVerification = (float) $sumStmt->fetchColumn();

        // Outstanding = fees owed this month by active enrollments that
        // have no Completed or Pending payment yet for this month.
        $outStmt = $this->db->prepare("
            SELECT COALESCE(SUM(fp.amount), 0)
            FROM enrollments e
            INNER JOIN classes c ON c.class_id = e.class_id AND c.status = 'Active'
            INNER JOIN fee_packages fp ON fp.class_id = c.class_id AND fp.status = 'Active'
            WHERE e.status = 'Active'
              AND NOT EXISTS (
                SELECT 1 FROM payments p
                WHERE p.student_id = e.student_id
                  AND p.package_id = fp.package_id
                  AND p.for_month = ?
                  AND p.status IN ('Completed', 'Pending')
              )
        ");
        $outStmt->execute([$monthKey]);
        $outstanding = (float) $outStmt->fetchColumn();

        // Recent registrations (+ the class each is currently enrolled in).
        $recentStudents = [];
        $classStmt = $this->db->prepare("
            SELECT c.class_name FROM enrollments e
            INNER JOIN classes c ON c.class_id = e.class_id
            WHERE e.student_id = ? AND e.status = 'Active'
            ORDER BY e.enrollment_id DESC LIMIT 1
        ");
        foreach ($this->db->query("
            SELECT student_id, first_name, last_name, registration_date, status
            FROM students ORDER BY registration_date DESC, student_id DESC LIMIT 5
        ")->fetchAll() as $s) {
            $classStmt->execute([$s["student_id"]]);
            $recentStudents[] = [
                "name"   => $s["first_name"] . " " . $s["last_name"],
                "class"  => $classStmt->fetchColumn() ?: null,
                "joined" => $s["registration_date"],
                "status" => $s["status"]
            ];
        }

        $recentComplaints = $this->db->query("
            SELECT cp.subject, cp.status, cp.submitted_at,
                   s.first_name, s.last_name
            FROM complaints cp
            INNER JOIN students s ON s.student_id = cp.student_id
            ORDER BY cp.submitted_at DESC, cp.complaint_id DESC LIMIT 4
        ")->fetchAll();

        $pendingPayments = $this->db->query("
            SELECT s.first_name, s.last_name, p.amount, p.payment_date,
                   c.class_name
            FROM payments p
            INNER JOIN students s ON s.student_id = p.student_id
            INNER JOIN fee_packages fp ON fp.package_id = p.package_id
            INNER JOIN classes c ON c.class_id = fp.class_id
            WHERE p.status = 'Pending'
            ORDER BY p.payment_id DESC LIMIT 4
        ")->fetchAll();

        $todayStmt = $this->db->prepare("
            SELECT t.start_time, t.end_time, c.class_name,
                   te.first_name, te.last_name, cr.room_name
            FROM timetables t
            INNER JOIN classes c ON c.class_id = t.class_id
            INNER JOIN teachers te ON te.teacher_id = t.teacher_id
            LEFT JOIN classrooms cr ON cr.classroom_id = t.classroom_id
            WHERE t.day_of_week = ? AND t.status = 'Active'
            ORDER BY t.start_time
        ");
        $todayStmt->execute([date("l")]);
        $todaysClasses = $todayStmt->fetchAll();

        return [
            "totals" => [
                "students"       => $students["total_students"],
                "new_students"   => $students["new_this_month"],
                "teachers"       => $totalTeachers,
                "active_courses" => $activeCourses,
                "collected"      => round($collected, 2)
            ],
            "enrollment_chart" => $students["chart"],
            "fees" => [
                "month"                => date("F Y"),
                "collected"            => round($collected, 2),
                "outstanding"          => round($outstanding, 2),
                "pending_verification" => round($pendingVerification, 2)
            ],
            "recent_students"   => $recentStudents,
            "recent_complaints" => $recentComplaints,
            "pending_payments"  => $pendingPayments,
            "todays_classes"    => $todaysClasses
        ];
    }


    /* =========================
       Date-bucket helpers
       ========================= */

    // Last $count calendar months, oldest first, ending with the current
    // month. "key" is a Y-m string for matching against a Y-m-dd column
    // via substr(); "label" is what the chart shows on the axis.
    private function lastMonths(int $count): array
    {
        $months = [];

        for ($i = $count - 1; $i >= 0; $i--) {
            $t = strtotime("-{$i} months");
            $months[] = [
                "key"   => date("Y-m", $t),
                "label" => date("M", $t)
            ];
        }

        return $months;
    }

    // Last $count 7-day buckets, oldest first, ending today.
    private function lastWeeks(int $count): array
    {
        $weeks = [];

        for ($i = $count - 1; $i >= 0; $i--) {
            $start = date("Y-m-d", strtotime("-" . (($i + 1) * 7 - 1) . " days"));
            $end   = date("Y-m-d", strtotime("-" . ($i * 7) . " days"));

            $weeks[] = [
                "start" => $start,
                "end"   => $end,
                "label" => "Wk " . ($count - $i)
            ];
        }

        return $weeks;
    }


    /* =========================
       Students
       ========================= */

    private function studentsSection(): array
    {
        $total = (int) $this->db
            ->query("SELECT COUNT(*) FROM students")
            ->fetchColumn();

        $monthStartStmt = $this->db->prepare("
            SELECT COUNT(*) FROM students WHERE registration_date >= ?
        ");
        $monthStartStmt->execute([date("Y-m-01")]);
        $newThisMonth = (int) $monthStartStmt->fetchColumn();

        $activeCount = (int) $this->db
            ->query("SELECT COUNT(*) FROM students WHERE status = 'Active'")
            ->fetchColumn();
        $activeRate = $total > 0 ? round(($activeCount / $total) * 100) : 0;

        // "Dropout Rate" is read off enrollments.status = 'Dropped' (the
        // schema's real dropout signal), not students.status — a student
        // can drop one class and stay Active overall.
        $totalEnrollments = (int) $this->db
            ->query("SELECT COUNT(*) FROM enrollments")
            ->fetchColumn();
        $droppedEnrollments = (int) $this->db
            ->query("SELECT COUNT(*) FROM enrollments WHERE status = 'Dropped'")
            ->fetchColumn();
        $dropoutRate = $totalEnrollments > 0
            ? round(($droppedEnrollments / $totalEnrollments) * 100, 1)
            : 0;

        $months = $this->lastMonths(6);
        $counts = array_fill_keys(array_column($months, "key"), 0);

        $rowsStmt = $this->db->prepare("
            SELECT registration_date FROM students WHERE registration_date >= ?
        ");
        $rowsStmt->execute([$months[0]["key"] . "-01"]);
        foreach ($rowsStmt->fetchAll() as $row) {
            $key = substr((string) $row["registration_date"], 0, 7);
            if (isset($counts[$key])) {
                $counts[$key]++;
            }
        }

        return [
            "total_students" => $total,
            "new_this_month" => $newThisMonth,
            "active_rate"    => $activeRate,
            "dropout_rate"   => $dropoutRate,
            "chart" => [
                "labels" => array_column($months, "label"),
                "data"   => array_values($counts)
            ]
        ];
    }


    /* =========================
       Attendance
       ========================= */

    private function attendanceSection(): array
    {
        // "Late" counts as attended for the headline rate (the student
        // showed up); only "Absent" counts against it.
        $rows = $this->db->query("
            SELECT a.student_id, a.status, a.attendance_date, t.class_id
            FROM attendance a
            INNER JOIN timetables t ON a.timetable_id = t.timetable_id
        ")->fetchAll();

        $total = count($rows);
        $attended = 0;
        $classIds = [];
        $perStudent = []; // student_id => ["total" => n, "absent" => n]

        foreach ($rows as $row) {
            if ($row["status"] !== "Absent") {
                $attended++;
            }
            $classIds[$row["class_id"]] = true;

            $sid = $row["student_id"];
            if (!isset($perStudent[$sid])) {
                $perStudent[$sid] = ["total" => 0, "absent" => 0];
            }
            $perStudent[$sid]["total"]++;
            if ($row["status"] === "Absent") {
                $perStudent[$sid]["absent"]++;
            }
        }

        $avgAttendance = $total > 0 ? round(($attended / $total) * 100) : 0;

        $perfectAttendance = 0;
        $chronicAbsentees = 0;
        foreach ($perStudent as $stats) {
            if ($stats["absent"] === 0) {
                $perfectAttendance++;
            }
            // "Chronic" needs a few records on file, not just one bad day.
            if ($stats["total"] >= 3) {
                $rate = ($stats["total"] - $stats["absent"]) / $stats["total"];
                if ($rate < 0.75) {
                    $chronicAbsentees++;
                }
            }
        }

        // Weekly chart — last 6 weeks, zero-filled.
        $weeks = $this->lastWeeks(6);
        $weeklyStmt = $this->db->prepare("
            SELECT status, attendance_date
            FROM attendance
            WHERE attendance_date >= ?
        ");
        $weeklyStmt->execute([$weeks[0]["start"]]);
        $weeklyRows = $weeklyStmt->fetchAll();

        $weeklyTotals = [];
        $weeklyAttended = [];
        foreach ($weeks as $w) {
            $weeklyTotals[$w["label"]] = 0;
            $weeklyAttended[$w["label"]] = 0;
        }
        foreach ($weeklyRows as $row) {
            foreach ($weeks as $w) {
                if ($row["attendance_date"] >= $w["start"] && $row["attendance_date"] <= $w["end"]) {
                    $weeklyTotals[$w["label"]]++;
                    if ($row["status"] !== "Absent") {
                        $weeklyAttended[$w["label"]]++;
                    }
                    break;
                }
            }
        }

        $weeklyPct = [];
        foreach ($weeks as $w) {
            $label = $w["label"];
            $weeklyPct[] = $weeklyTotals[$label] > 0
                ? round(($weeklyAttended[$label] / $weeklyTotals[$label]) * 100)
                : 0;
        }

        return [
            "avg_attendance"     => $avgAttendance,
            "perfect_attendance" => $perfectAttendance,
            "chronic_absentees"  => $chronicAbsentees,
            "classes_tracked"    => count($classIds),
            "chart" => [
                "labels" => array_column($weeks, "label"),
                "data"   => $weeklyPct
            ]
        ];
    }


    /* =========================
       Teachers
       ========================= */

    private function teachersSection(): array
    {
        $total = (int) $this->db
            ->query("SELECT COUNT(*) FROM teachers")
            ->fetchColumn();

        $suspended = (int) $this->db
            ->query("SELECT COUNT(*) FROM teachers WHERE status = 'Suspended'")
            ->fetchColumn();

        $activeClassCount = (int) $this->db
            ->query("SELECT COUNT(*) FROM classes WHERE status = 'Active'")
            ->fetchColumn();

        $avgClassesPerWeek = $total > 0
            ? round($activeClassCount / $total, 1)
            : 0;

        $activeEnrollmentCount = (int) $this->db
            ->query("
                SELECT COUNT(*) FROM enrollments e
                INNER JOIN classes c ON e.class_id = c.class_id
                WHERE e.status = 'Active' AND c.status = 'Active'
            ")
            ->fetchColumn();

        $avgStudentsPerClass = $activeClassCount > 0
            ? round($activeEnrollmentCount / $activeClassCount, 1)
            : 0;

        // Chart: classes taught per teacher (the schema has no
        // "department" field for teachers — only a free-text
        // `specialization` — so this replaces the original mockup's
        // "Teacher Workload by Department" with something the data
        // actually supports).
        $rows = $this->db->query("
            SELECT
                t.teacher_id,
                t.first_name,
                t.last_name,
                COUNT(c.class_id) AS class_count
            FROM teachers t
            LEFT JOIN classes c ON c.teacher_id = t.teacher_id AND c.status = 'Active'
            GROUP BY t.teacher_id, t.first_name, t.last_name
            ORDER BY class_count DESC, t.first_name
            LIMIT 8
        ")->fetchAll();

        $labels = [];
        $data = [];
        foreach ($rows as $row) {
            $labels[] = $row["first_name"] . " " . substr($row["last_name"], 0, 1) . ".";
            $data[] = (int) $row["class_count"];
        }

        return [
            "total_teachers"         => $total,
            "avg_classes_per_week"   => $avgClassesPerWeek,
            "suspended"              => $suspended,
            "avg_students_per_class" => $avgStudentsPerClass,
            "chart" => [
                "labels" => $labels,
                "data"   => $data
            ]
        ];
    }


    /* =========================
       Courses
       ========================= */

    private function coursesSection(): array
    {
        $activeCourses = (int) $this->db
            ->query("SELECT COUNT(*) FROM courses WHERE status = 'Active'")
            ->fetchColumn();

        $totalClasses = (int) $this->db
            ->query("SELECT COUNT(*) FROM classes")
            ->fetchColumn();

        $activeClassCount = (int) $this->db
            ->query("SELECT COUNT(*) FROM classes WHERE status = 'Active'")
            ->fetchColumn();
        $activeEnrollmentCount = (int) $this->db
            ->query("
                SELECT COUNT(*) FROM enrollments e
                INNER JOIN classes c ON e.class_id = c.class_id
                WHERE e.status = 'Active' AND c.status = 'Active'
            ")
            ->fetchColumn();
        $avgEnrolment = $activeClassCount > 0
            ? round($activeEnrollmentCount / $activeClassCount, 1)
            : 0;

        $totalEnrollments = (int) $this->db
            ->query("SELECT COUNT(*) FROM enrollments")
            ->fetchColumn();
        $completedEnrollments = (int) $this->db
            ->query("SELECT COUNT(*) FROM enrollments WHERE status = 'Completed'")
            ->fetchColumn();
        $completionRate = $totalEnrollments > 0
            ? round(($completedEnrollments / $totalEnrollments) * 100)
            : 0;

        $rows = $this->db->query("
            SELECT co.course_name, COUNT(e.enrollment_id) AS cnt
            FROM enrollments e
            INNER JOIN classes c ON e.class_id = c.class_id
            INNER JOIN courses co ON c.course_id = co.course_id
            WHERE e.status = 'Active'
            GROUP BY co.course_id, co.course_name
            ORDER BY cnt DESC
            LIMIT 8
        ")->fetchAll();

        return [
            "active_courses"  => $activeCourses,
            "avg_enrolment"   => $avgEnrolment,
            "completion_rate" => $completionRate,
            "total_classes"   => $totalClasses,
            "chart" => [
                "labels" => array_column($rows, "course_name"),
                "data"   => array_map("intval", array_column($rows, "cnt"))
            ]
        ];
    }


    /* =========================
       Assignments
       ========================= */

    private function assignmentsSection(): array
    {
        $assignments = $this->db->query("
            SELECT assignment_id, class_id, issue_date FROM assignments
        ")->fetchAll();

        $rosterByClass = [];
        foreach ($this->db->query("
            SELECT class_id, COUNT(*) AS cnt FROM enrollments
            WHERE status = 'Active' GROUP BY class_id
        ")->fetchAll() as $row) {
            $rosterByClass[$row["class_id"]] = (int) $row["cnt"];
        }

        $submissionCounts = [];
        foreach ($this->db->query("
            SELECT assignment_id, COUNT(*) AS cnt FROM submissions
            GROUP BY assignment_id
        ")->fetchAll() as $row) {
            $submissionCounts[$row["assignment_id"]] = (int) $row["cnt"];
        }

        // Per-assignment completion % (submissions / class roster size),
        // skipping assignments whose class currently has no active roster
        // (nothing to divide by, and not the assignment's fault).
        $completions = []; // assignment_id => pct
        foreach ($assignments as $a) {
            $roster = $rosterByClass[$a["class_id"]] ?? 0;
            if ($roster > 0) {
                $submitted = $submissionCounts[$a["assignment_id"]] ?? 0;
                $completions[$a["assignment_id"]] = ($submitted / $roster) * 100;
            }
        }

        $avgCompletion = count($completions) > 0
            ? round(array_sum($completions) / count($completions))
            : 0;

        $months = $this->lastMonths(6);
        $byMonth = array_fill_keys(array_column($months, "key"), []);
        foreach ($assignments as $a) {
            if (!isset($completions[$a["assignment_id"]])) {
                continue;
            }
            $key = substr((string) $a["issue_date"], 0, 7);
            if (isset($byMonth[$key])) {
                $byMonth[$key][] = $completions[$a["assignment_id"]];
            }
        }
        $monthlyTrend = [];
        foreach ($months as $m) {
            $vals = $byMonth[$m["key"]];
            $monthlyTrend[] = count($vals) > 0 ? round(array_sum($vals) / count($vals)) : 0;
        }

        // On-time rate + average score, from actual submissions.
        $subRows = $this->db->query("
            SELECT s.submitted_at, s.marks, a.due_date, a.max_marks
            FROM submissions s
            INNER JOIN assignments a ON s.assignment_id = a.assignment_id
        ")->fetchAll();

        $totalSubs = count($subRows);
        $onTimeCount = 0;
        $scorePcts = [];
        foreach ($subRows as $row) {
            $submittedDate = substr((string) $row["submitted_at"], 0, 10);
            if ($submittedDate !== "" && $row["due_date"] !== null && $submittedDate <= $row["due_date"]) {
                $onTimeCount++;
            }
            if ($row["marks"] !== null && (float) $row["max_marks"] > 0) {
                $scorePcts[] = ((float) $row["marks"] / (float) $row["max_marks"]) * 100;
            }
        }
        $onTimeRate = $totalSubs > 0 ? round(($onTimeCount / $totalSubs) * 100) : 0;
        $avgScore = count($scorePcts) > 0 ? round(array_sum($scorePcts) / count($scorePcts)) : 0;

        return [
            "assignments_created" => count($assignments),
            "avg_completion"      => $avgCompletion,
            "on_time_rate"        => $onTimeRate,
            "avg_score"           => $avgScore,
            "chart" => [
                "labels" => array_column($months, "label"),
                "data"   => $monthlyTrend
            ]
        ];
    }


    /* =========================
       Payments
       ========================= */

    private function paymentsSection(): array
    {
        $collected = (float) ($this->db
            ->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'Completed'")
            ->fetchColumn());

        $outstanding = (float) ($this->db
            ->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'Pending'")
            ->fetchColumn());

        // Replaces the original mockup's "Overdue Invoices" — invoices
        // have no due date in this schema, so "overdue" isn't derivable;
        // a Pending payment is the real, available signal for "money
        // still owed and not yet confirmed".
        $pendingCount = (int) $this->db
            ->query("SELECT COUNT(*) FROM payments WHERE status = 'Pending'")
            ->fetchColumn();

        $denominator = $collected + $outstanding;
        $collectionRate = $denominator > 0 ? round(($collected / $denominator) * 100) : 0;

        return [
            "collected"       => round($collected, 2),
            "outstanding"     => round($outstanding, 2),
            "pending_count"   => $pendingCount,
            "collection_rate" => $collectionRate,
            "chart" => [
                "labels" => ["Collected", "Outstanding"],
                "data"   => [round($collected, 2), round($outstanding, 2)]
            ]
        ];
    }


    /* =========================
       Feedback
       ========================= */

    private function feedbackSection(): array
    {
        $avgRatingRaw = $this->db
            ->query("SELECT AVG(rating) FROM feedback")
            ->fetchColumn();
        $avgRating = $avgRatingRaw !== null ? round((float) $avgRatingRaw, 1) : 0;

        $responses = (int) $this->db
            ->query("SELECT COUNT(*) FROM feedback")
            ->fetchColumn();

        $complaintsFiled = (int) $this->db
            ->query("SELECT COUNT(*) FROM complaints")
            ->fetchColumn();

        $resolvedComplaints = (int) $this->db
            ->query("SELECT COUNT(*) FROM complaints WHERE status = 'Resolved'")
            ->fetchColumn();
        $resolvedRate = $complaintsFiled > 0
            ? round(($resolvedComplaints / $complaintsFiled) * 100)
            : 0;

        $distribution = array_fill(1, 5, 0);
        foreach ($this->db->query("
            SELECT rating, COUNT(*) AS cnt FROM feedback GROUP BY rating
        ")->fetchAll() as $row) {
            $r = (int) $row["rating"];
            if (isset($distribution[$r])) {
                $distribution[$r] = (int) $row["cnt"];
            }
        }

        return [
            "avg_rating"       => $avgRating,
            "responses"        => $responses,
            "complaints_filed" => $complaintsFiled,
            "resolved_rate"    => $resolvedRate,
            "chart" => [
                "labels" => ["1★", "2★", "3★", "4★", "5★"],
                "data"   => array_values($distribution)
            ]
        ];
    }
}
