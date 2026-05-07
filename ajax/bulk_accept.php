<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

date_default_timezone_set('Asia/Manila');

function h($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function buildDateWindow(string $mode, string $monthInput, string $rangeStart, string $rangeEnd): array
{
    $today = date('Y-m-d');

    switch ($mode) {
        case 'month':
            if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthInput)) {
                throw new InvalidArgumentException('Invalid month format. Use YYYY-MM.');
            }

            $start = $monthInput . '-01';
            $endExclusive = date('Y-m-d', strtotime($start . ' +1 month'));
            $label = date('F Y', strtotime($start));
            break;

        case 'first_week':
            if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthInput)) {
                throw new InvalidArgumentException('Invalid month format. Use YYYY-MM.');
            }

            $start = $monthInput . '-01';
            // inclusive 1st to 7th, so exclusive end is 8th
            $endExclusive = date('Y-m-d', strtotime($start . ' +7 days'));
            $label = 'First week of ' . date('F Y', strtotime($start));
            break;

        case 'range':
            if (!preg_match('/^\d{4}-(0[1-9]|[12]\d|3[01])$/', $rangeStart)) {
                throw new InvalidArgumentException('Invalid range start date. Use YYYY-MM-DD.');
            }
            if (!preg_match('/^\d{4}-(0[1-9]|[12]\d|3[01])$/', $rangeEnd)) {
                throw new InvalidArgumentException('Invalid range end date. Use YYYY-MM-DD.');
            }

            if ($rangeEnd < $rangeStart) {
                throw new InvalidArgumentException('Range end date must not be earlier than range start date.');
            }

            $start = $rangeStart;
            // inclusive end date, so exclusive end is next day
            $endExclusive = date('Y-m-d', strtotime($rangeEnd . ' +1 day'));
            $label = $rangeStart . ' to ' . $rangeEnd;
            break;

        default:
            throw new InvalidArgumentException('Invalid mode selected.');
    }

    return [
        'start' => $start,
        'endExclusive' => $endExclusive,
        'today' => $today,
        'label' => $label,
    ];
}

function checkApprove($lid, $eid)
{
    global $conn;

    $required = getRequired($eid);
    $approvedEnough = true;

    $checkQ = "SELECT COUNT(*) FROM leave_accept WHERE fldLeaveID='$lid' AND fldAccept=1";
    $checkStmt = $conn->query($checkQ);
    $checkCount = (int)$checkStmt->fetchColumn();

    if ($checkCount < $required) {
        $approvedEnough = false;
    }

    $confQ = "SELECT l_remarks FROM leave_info WHERE l_id='$lid'";
    $confStmt = $conn->query($confQ);
    $conf = $confStmt->fetchColumn();

    if ((string)$conf === '1') {
        $approvedEnough = true;
    }

    return $approvedEnough;
}

function getRequired($empid)
{
    global $connkdt;

    $grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$empid'";
    $grpStmt = $connkdt->query($grpQ);
    $grp = $grpStmt->fetchColumn();

    $role = "0";
    $roleQ = "SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empid'";
    $roleStmt = $connkdt->query($roleQ);
    if ($roleStmt->rowCount() > 0) {
        $role = $roleStmt->fetchColumn();
    }

    $nonP3 = [];
    $nonP2 = ['ACT', 'ADM', 'CIV', 'CRY', 'CHE', 'EE', 'PIP', 'CEM', 'DXT', 'ETCL', 'MPM', 'MIL'];

    if (in_array($grp, $nonP3, true) || in_array($grp, $nonP2, true)) {
        $mgaOne = ["1", "2", "3", "4"];
    } else {
        $mgaOne = ["2", "3", "4"];
    }

    $required = 2;
    if (in_array((string)$role, $mgaOne, true)) {
        $required = 1;
    }

    return $required;
}

$result = [
    'generated' => false,
    'error' => '',
    'label' => '',
    'selectQueryDisplay' => '',
    'matchCount' => 0,
    'notApprovedIds' => [],
    'notApprovedCount' => 0,
    'updateQueryDisplay' => '',
];

$mode = $_POST['mode'] ?? 'month';
$monthInput = $_POST['month_input'] ?? date('Y-m');
$rangeStart = $_POST['range_start'] ?? date('Y-m-01');
$rangeEnd = $_POST['range_end'] ?? date('Y-m-d');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $window = buildDateWindow($mode, $monthInput, $rangeStart, $rangeEnd);
        $start = $window['start'];
        $endExclusive = $window['endExclusive'];
        $today = $window['today'];

        $result['label'] = $window['label'];

        $selectQueryDisplay = "SELECT * FROM leave_info
WHERE DATE(l_sdate) <= DATE(NOW())
  AND l_remarks IS NULL
  AND l_edate >= '{$start}'
  AND l_sdate < '{$endExclusive}'
ORDER BY l_id;";

        $sql = "SELECT l_id, l_eid, l_ename, l_type, l_file, l_sdate, l_edate, l_remarks
                FROM leave_info
                WHERE DATE(l_sdate) <= :today
                  AND l_remarks IS NULL
                  AND l_edate >= :startDate
                  AND l_sdate < :endExclusive
                ORDER BY l_id";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':today' => $today,
            ':startDate' => $start,
            ':endExclusive' => $endExclusive,
        ]);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $matchCount = count($rows);

        $notApprovedIds = [];
        foreach ($rows as $row) {
            $l_id = (int)$row['l_id'];
            $l_eid = (string)$row['l_eid'];

            if (!checkApprove($l_id, $l_eid)) {
                $notApprovedIds[] = $l_id;
            }
        }

        $notApprovedCount = count($notApprovedIds);

        $updateQueryDisplay = "UPDATE leave_info
SET l_remarks = 1
WHERE DATE(l_sdate) <= DATE(NOW())
  AND l_remarks IS NULL
  AND l_edate >= '{$start}'
  AND l_sdate < '{$endExclusive}'";

        if ($notApprovedCount > 0) {
            $updateQueryDisplay .= "\n  AND l_id NOT IN (" . implode(', ', $notApprovedIds) . ")";
        }

        $updateQueryDisplay .= ";\n";

        $result['generated'] = true;
        $result['selectQueryDisplay'] = $selectQueryDisplay;
        $result['matchCount'] = $matchCount;
        $result['notApprovedIds'] = $notApprovedIds;
        $result['notApprovedCount'] = $notApprovedCount;
        $result['updateQueryDisplay'] = $updateQueryDisplay;
    } catch (Throwable $e) {
        $result['error'] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual Leave Bulk Accept Query Generator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            margin: 0;
            padding: 24px;
            color: #1f2937;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        .card {
            background: #fff;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }
        h1, h2, h3 {
            margin-top: 0;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
        }
        input, select, button, textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }
        .hidden {
            display: none;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
        }
        button:hover {
            background: #1d4ed8;
        }
        pre {
            white-space: pre-wrap;
            word-break: break-word;
            background: #0f172a;
            color: #e2e8f0;
            padding: 16px;
            border-radius: 10px;
            overflow-x: auto;
        }
        .pill {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            background: #e2e8f0;
            font-size: 13px;
            margin-right: 8px;
            margin-bottom: 8px;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 14px;
            border-radius: 8px;
        }
        .muted {
            color: #64748b;
            font-size: 13px;
        }
        .count {
            font-size: 28px;
            font-weight: 700;
            margin: 8px 0 0;
        }
        .list-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
            min-height: 60px;
        }
        @media (max-width: 800px) {
            .grid, .grid-3 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <h1>Manual Leave Bulk Accept Query Generator</h1>
        <p class="muted">
            This page only generates the SELECT and UPDATE queries. It does not execute the UPDATE.
        </p>
    </div>

    <div class="card">
        <form method="post">
            <div class="grid-3">
                <div>
                    <label for="mode">Request Type</label>
                    <select name="mode" id="mode" onchange="toggleInputs()">
                        <option value="month" <?php echo $mode === 'month' ? 'selected' : ''; ?>>Whole Month</option>
                        <option value="first_week" <?php echo $mode === 'first_week' ? 'selected' : ''; ?>>First Week of Month</option>
                        <option value="range" <?php echo $mode === 'range' ? 'selected' : ''; ?>>Custom Date Range</option>
                    </select>
                </div>

                <div id="monthInputWrap">
                    <label for="month_input">Month</label>
                    <input type="month" name="month_input" id="month_input" value="<?php echo h($monthInput); ?>">
                </div>

                <div id="rangeStartWrap">
                    <label for="range_start">Range Start</label>
                    <input type="date" name="range_start" id="range_start" value="<?php echo h($rangeStart); ?>">
                </div>

                <div id="rangeEndWrap">
                    <label for="range_end">Range End</label>
                    <input type="date" name="range_end" id="range_end" value="<?php echo h($rangeEnd); ?>">
                </div>
            </div>

            <div style="margin-top:16px;">
                <button type="submit">Generate Queries</button>
            </div>
        </form>
    </div>

    <?php if ($result['error'] !== ''): ?>
        <div class="card">
            <div class="error"><?php echo h($result['error']); ?></div>
        </div>
    <?php endif; ?>

    <?php if ($result['generated']): ?>
        <div class="card">
            <h2>Request Summary</h2>
            <span class="pill"><?php echo h($result['label']); ?></span>
        </div>

        <div class="grid">
            <div class="card">
                <h3>Total Matching Pending Records</h3>
                <div class="count"><?php echo (int)$result['matchCount']; ?></div>
            </div>

            <div class="card">
                <h3>Not Approved Count</h3>
                <div class="count"><?php echo (int)$result['notApprovedCount']; ?></div>
            </div>
        </div>

        <div class="card">
            <h2>SELECT Query</h2>
            <pre><?php echo h($result['selectQueryDisplay']); ?></pre>
        </div>

        <div class="card">
            <h2>Not Approved IDs</h2>
            <div class="list-box">
                <?php if (!empty($result['notApprovedIds'])): ?>
                    <?php echo h(implode(', ', $result['notApprovedIds'])); ?>
                <?php else: ?>
                    <span class="muted">None. All matching pending records are currently approvable.</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <h2>UPDATE Query</h2>
            <pre><?php echo h($result['updateQueryDisplay']); ?></pre>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleInputs() {
    const mode = document.getElementById('mode').value;
    const monthWrap = document.getElementById('monthInputWrap');
    const rangeStartWrap = document.getElementById('rangeStartWrap');
    const rangeEndWrap = document.getElementById('rangeEndWrap');

    if (mode === 'range') {
        monthWrap.classList.add('hidden');
        rangeStartWrap.classList.remove('hidden');
        rangeEndWrap.classList.remove('hidden');
    } else {
        monthWrap.classList.remove('hidden');
        rangeStartWrap.classList.add('hidden');
        rangeEndWrap.classList.add('hidden');
    }
}

toggleInputs();
</script>
</body>
</html>