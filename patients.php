<?php
require_once 'includes/auth.php';
require_once 'config/database.php';

$search = trim($_GET['search'] ?? '');

if ($search !== '') {
    $findPatients = $pdo->prepare(
        'SELECT * FROM patients
         WHERE patient_number LIKE ?
            OR first_name LIKE ?
            OR last_name LIKE ?
         ORDER BY last_name, first_name'
    );

    $searchTerm = '%' . $search . '%';
    $findPatients->execute([$searchTerm, $searchTerm, $searchTerm]);
} else {
    $findPatients = $pdo->query(
        'SELECT * FROM patients ORDER BY last_name, first_name'
    );
}

$patients = $findPatients->fetchAll(PDO::FETCH_ASSOC);
$totalPatients = $pdo->query('SELECT COUNT(*) FROM patients')->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient List | Patient Records</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ── Page header ───────────────────────────────────────── */
        .page-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 28px;
        }
        .page-header h1 { margin: 0; }
        .page-header h1::after { margin-top: 10px; }

        .patient-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border-radius: 99px;
            background: linear-gradient(135deg, #159a8c, var(--teal));
            color: #fff;
            font-size: .88rem;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(15, 118, 110, .22);
            white-space: nowrap;
        }
        .patient-count svg { flex-shrink: 0; }

        /* ── Search bar ────────────────────────────────────────── */
        .search-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            max-width: 540px;
            margin-bottom: 24px;
            padding: 14px 18px;
            border: 1px solid rgba(220, 229, 226, .9);
            border-radius: 14px;
            background: rgba(255,255,255,.92);
            box-shadow: 0 6px 20px rgba(30,59,68,.07);
        }
        .search-bar input[type="search"] {
            flex: 1;
            min-width: 180px;
            margin: 0;
        }
        .search-bar button { white-space: nowrap; }
        .search-bar a.clear-btn {
            padding: 10px 15px;
            border-radius: 9px;
            background: #f0f4f3;
            color: var(--muted);
            font-size: .88rem;
            font-weight: 600;
            transition: background .2s;
        }
        .search-bar a.clear-btn:hover { background: #dce8e5; text-decoration: none; }

        /* ── Results meta ──────────────────────────────────────── */
        .results-meta {
            margin-bottom: 14px;
            color: var(--muted);
            font-size: .88rem;
        }
        .results-meta strong { color: var(--ink); }

        /* ── Table enhancements ────────────────────────────────── */
        .patient-num {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            background: #e8f5f3;
            color: var(--teal-dark);
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .03em;
        }
        .patient-name { font-weight: 600; color: var(--ink); }
        .patient-name small {
            display: block;
            margin-top: 2px;
            color: var(--muted);
            font-size: .78rem;
            font-weight: 400;
        }

        .gender-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: .78rem;
            font-weight: 700;
        }
        .gender-badge.male   { background: #eff6ff; color: #1d4ed8; }
        .gender-badge.female { background: #fdf2f8; color: #9d174d; }
        .gender-badge.other  { background: #f5f3ff; color: #5b21b6; }

        .phone-cell { color: var(--muted); font-size: .9rem; }
        .phone-cell a { color: var(--teal); font-weight: 400; }

        .action-cell { white-space: nowrap; }
        .btn-view {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            background: linear-gradient(135deg, #159a8c, var(--teal));
            color: #fff !important;
            font-size: .82rem;
            font-weight: 700;
            box-shadow: 0 3px 8px rgba(15,118,110,.18);
            transition: transform .18s, box-shadow .18s;
        }
        .btn-view:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px rgba(15,118,110,.26);
            text-decoration: none;
        }

        /* ── Empty state ───────────────────────────────────────── */
        .empty-state {
            padding: 56px 24px;
            border-radius: 15px;
            background: rgba(255,255,255,.88);
            box-shadow: 0 10px 30px rgba(30,59,68,.07);
            text-align: center;
            color: var(--muted);
        }
        .empty-state svg { margin-bottom: 16px; opacity: .4; }
        .empty-state p { margin: 0; font-size: 1.05rem; }
    </style>
</head>
<body>

    <p>
        <a href="dashboard.php">Dashboard</a> |
        <a href="patient_add.php">Register New Patient</a> |
        <a href="logout.php">Log Out</a>
    </p>

    <?php if (isset($_GET['added'])): ?>
        <p style="color: green;">Patient registered successfully.</p>
    <?php endif; ?>

    <div class="page-header">
        <h1>Patient List</h1>
        <span class="patient-count">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5v-2a4 4 0 00-5.356-3.712M9 20H4v-2a4 4 0 015.356-3.712M15 7a4 4 0 11-8 0 4 4 0 018 0zm6 3a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <?php echo number_format($totalPatients); ?> patient<?php echo $totalPatients != 1 ? 's' : ''; ?>
        </span>
    </div>

    <form method="GET" class="search-bar">
        <input
            type="search"
            name="search"
            placeholder="Search name or patient number…"
            value="<?php echo htmlspecialchars($search); ?>"
        >
        <button type="submit">Search</button>
        <?php if ($search !== ''): ?>
            <a href="patients.php" class="clear-btn">✕ Clear</a>
        <?php endif; ?>
    </form>

    <?php if ($search !== ''): ?>
        <p class="results-meta">
            Showing <strong><?php echo count($patients); ?></strong>
            result<?php echo count($patients) != 1 ? 's' : ''; ?>
            for &ldquo;<strong><?php echo htmlspecialchars($search); ?></strong>&rdquo;
        </p>
    <?php endif; ?>

    <?php if (count($patients) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Patient #</th>
                    <th>Name</th>
                    <th>Date of Birth</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $patient):
                    $genderRaw   = strtolower($patient['gender'] ?? '');
                    $genderClass = in_array($genderRaw, ['male','female']) ? $genderRaw : 'other';
                    $genderLabel = ucfirst($patient['gender'] ?? 'Other');

                    $dob     = $patient['date_of_birth'] ?? '';
                    $dobFmt  = $dob ? date('M j, Y', strtotime($dob)) : '—';
                    $age     = '';
                    if ($dob) {
                        $age = (new DateTime($dob))->diff(new DateTime())->y . ' yrs';
                    }

                    $phone = $patient['phone'] ?? '';
                ?>
                <tr>
                    <td>
                        <span class="patient-num">
                            <?php echo htmlspecialchars($patient['patient_number']); ?>
                        </span>
                    </td>
                    <td>
                        <span class="patient-name">
                            <?php echo htmlspecialchars($patient['first_name'] . ' ' . $patient['last_name']); ?>
                        </span>
                    </td>
                    <td>
                        <?php echo htmlspecialchars($dobFmt); ?>
                        <?php if ($age): ?>
                            <small><?php echo $age; ?></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="gender-badge <?php echo $genderClass; ?>">
                            <?php echo htmlspecialchars($genderLabel); ?>
                        </span>
                    </td>
                    <td class="phone-cell">
                        <?php if ($phone): ?>
                            <a href="tel:<?php echo htmlspecialchars($phone); ?>">
                                <?php echo htmlspecialchars($phone); ?>
                            </a>
                        <?php else: ?>
                            <span style="color:#bbb;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="action-cell">
                        <a class="btn-view" href="patient_view.php?id=<?php echo $patient['id']; ?>">
                            <svg width="13" height="13" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="empty-state">
            <svg width="48" height="48" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p>
                <?php if ($search !== ''): ?>
                    No patients match &ldquo;<?php echo htmlspecialchars($search); ?>&rdquo;.
                <?php else: ?>
                    No patients registered yet.
                <?php endif; ?>
            </p>
        </div>
    <?php endif; ?>

</body>
</html>
