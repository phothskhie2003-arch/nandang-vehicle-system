<?php
require_once 'config.php';

// Validate positive integer ID from query string
$rawId = $_GET['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = null;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM rentals WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Record - Vehicle Rental Information System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --canvasBeige: #F3EFE6;
            --surfaceSand: #FAF8F3;
            --panelLinen: #E7E0D0;
            --olivePrimary: #4A5D3B;
            --oliveHover: #3A4B2E;
            --oliveDeep: #2A3622;
            --inkMuted: #585F51;
            --borderWarm: #D4CCB8;
            --dangerInk: #8C2D23;
            --dangerSurface: #FDF1EF;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", "Segoe UI", system-ui, sans-serif;
            background: var(--canvasBeige);
            color: var(--oliveDeep);
            line-height: 1.55;
        }
        /* Top Studio Band */
        .topBand {
            background: var(--oliveDeep);
            color: #FAF8F3;
            padding: 1rem 1.5rem;
            border-bottom: 4px solid var(--olivePrimary);
        }
        .topBandInner {
            max-width: 980px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .topBand h1 {
            margin: 0;
            font-family: "Fraunces", Georgia, serif;
            font-size: 1.45rem;
            font-weight: 600;
            letter-spacing: -0.01em;
        }
        .backPortalLink {
            color: #E7E0D0;
            text-decoration: none;
            font-size: 0.9rem;
            border-bottom: 1px solid rgba(231, 224, 208, 0.45);
            padding-bottom: 2px;
        }
        .backPortalLink:hover, .backPortalLink:focus-visible {
            color: #FFFFFF;
            border-color: #FFFFFF;
            outline: none;
        }
        /* Main Container */
        .pageShell {
            max-width: 980px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }
        .surfacePanel {
            background: var(--surfaceSand);
            border: 1px solid var(--borderWarm);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 8px 24px rgba(42, 54, 34, 0.06);
        }
        .actionBar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }
        .sectionHeading {
            margin: 0;
            font-family: "Fraunces", Georgia, serif;
            font-size: 1.25rem;
            color: var(--oliveDeep);
        }
        /* Buttons & Links */
        .btnPrimary, .btnSecondary, .btnDanger {
            display: inline-block;
            padding: 0.55rem 1.05rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            font-family: inherit;
        }
        .btnPrimary {
            background: var(--olivePrimary);
            color: #FAF8F3;
        }
        .btnPrimary:hover, .btnPrimary:focus-visible {
            background: var(--oliveHover);
            outline: 2px solid var(--oliveDeep);
            outline-offset: 2px;
        }
        .btnSecondary {
            background: var(--panelLinen);
            color: var(--oliveDeep);
            border-color: var(--borderWarm);
        }
        .btnSecondary:hover, .btnSecondary:focus-visible {
            background: #DDD4C0;
            outline: 2px solid var(--olivePrimary);
            outline-offset: 2px;
        }
        .btnDanger {
            background: var(--dangerInk);
            color: #FAF8F3;
        }
        .btnDanger:hover, .btnDanger:focus-visible {
            background: #6F221A;
            outline: 2px solid var(--oliveDeep);
            outline-offset: 2px;
        }
        /* Ledger Table */
        .tableWrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.94rem;
        }
        th, td {
            text-align: left;
            padding: 0.78rem 0.85rem;
            border-bottom: 1px solid var(--borderWarm);
        }
        th {
            background: var(--panelLinen);
            color: var(--oliveDeep);
            font-weight: 700;
        }
        tbody tr:hover { background: #F5F1E8; }
        .rowActions { display: flex; gap: 0.65rem; flex-wrap: wrap; }
        .rowActions a {
            color: var(--olivePrimary);
            font-weight: 600;
            text-decoration: none;
        }
        .rowActions a:hover, .rowActions a:focus-visible {
            text-decoration: underline;
            outline: none;
        }
        .rowActions a.deleteAction { color: var(--dangerInk); }
        /* Form Layout */
        .formStack { display: grid; gap: 1rem; max-width: 560px; }
        .fieldRow { display: grid; gap: 0.35rem; }
        .fieldRow label { font-weight: 600; font-size: 0.92rem; color: var(--oliveDeep); }
        .fieldRow input, .fieldRow select {
            width: 100%;
            padding: 0.62rem 0.78rem;
            border: 1px solid var(--borderWarm);
            border-radius: 8px;
            background: #FFFFFF;
            color: var(--oliveDeep);
            font-family: inherit;
            font-size: 0.95rem;
        }
        .fieldRow input:focus, .fieldRow select:focus {
            outline: 2px solid var(--olivePrimary);
            border-color: var(--olivePrimary);
        }
        .errorBox {
            background: var(--dangerSurface);
            border: 1px solid #E5B4AE;
            border-left: 4px solid var(--dangerInk);
            color: var(--dangerInk);
            border-radius: 8px;
            padding: 0.9rem 1.1rem;
            margin-bottom: 1.1rem;
        }
        .errorBox ul { margin: 0.4rem 0 0 1.2rem; padding: 0; }
        /* Detail List */
        .detailList {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin: 1.25rem 0;
        }
        .detailItem {
            background: var(--canvasBeige);
            border: 1px solid var(--borderWarm);
            border-radius: 8px;
            padding: 0.85rem 1rem;
        }
        .detailLabel {
            display: block;
            font-size: 0.82rem;
            color: var(--inkMuted);
            margin-bottom: 0.25rem;
        }
        .detailValue {
            font-weight: 600;
            color: var(--oliveDeep);
            word-break: break-word;
        }
        .formFooter {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }
        .emptyState {
            padding: 1.5rem;
            text-align: center;
            color: var(--inkMuted);
            background: var(--canvasBeige);
            border-radius: 8px;
            border: 1px dashed var(--borderWarm);
        }

    </style>
</head>
<body>
    <!-- Top Studio Header -->
    <header class="topBand">
        <div class="topBandInner">
            <h1>Vehicle Rental Information System</h1>
            <a class="backPortalLink" href="index.php">Back to List</a>
        </div>
    </header>

    <!-- Single Record Details -->
    <main class="pageShell">
        <section class="surfacePanel">
            <?php if ($record === null): ?>
                <p class="emptyState">Record not found.</p>
                <div class="formFooter">
                    <a class="btnSecondary" href="index.php">Back</a>
                </div>
            <?php else: ?>
                <h2 class="sectionHeading">Record Details</h2>
                <div class="detailList">
                    <div class="detailItem">
                        <span class="detailLabel">ID</span>
                        <span class="detailValue"><?= htmlspecialchars((string) $record['id'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detailItem">
                        <span class="detailLabel">Customer Name</span>
                        <span class="detailValue"><?= htmlspecialchars((string) $record['customer_name'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detailItem">
                        <span class="detailLabel">Vehicle Plate</span>
                        <span class="detailValue"><?= htmlspecialchars((string) $record['vehicle_plate'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detailItem">
                        <span class="detailLabel">Rental Start</span>
                        <span class="detailValue"><?= htmlspecialchars((string) $record['rental_start'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detailItem">
                        <span class="detailLabel">Return Date</span>
                        <span class="detailValue"><?= htmlspecialchars((string) $record['return_date'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
                <div class="formFooter">
                    <a class="btnPrimary" href="edit.php?id=<?= urlencode((string) $record['id']) ?>">Edit</a>
                    <a class="btnSecondary" href="index.php">Back</a>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
