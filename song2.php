<?php
// Text Content Display Page - made this more flexible for any kind of content
$contentTitle = "Match in the Rain"; 
$authorName = "Alec Benjamin";
$currentMood = "nostalgic"; // I always like tracking my mood when coding

$sectionCount = 3;
$repeatableSections = 2;  // sometimes you want to repeat certain parts
$specialSectionLines = 4;

// Sample content - replace with your own text
$textSections = [
    [
       "Seems you've been changing lately",
        "I can feel the distance in your touch",
        "There's two people in this hallway",
        "But there's only one of us",
        "That's tryna keep this fire going",
        "Should I just give up?",
        "I sense trouble on the horizon",
        "I'm afraid our time is up"
    ],
    [
        "The clouds are rolling in, I feel you drifting away",
        "And though my intuition tells me that it's too late",
        "That in these conditions tryna bring back the flame is like",
        "Tryna light a match in the rain",
        "I still want to make you love me, make you love me again",
        "Even though my intuition tells me that it's the end",
        "That in these conditions tryna bring back the flame is like",
        "Tryna light a match in the rain"
    ],
    [
        "Yeah, I can taste it, it's the end",
        "This love's impossible to save",
        "Though you embrace it, I can't face it",
        "So I look the other way",
        "There's trouble in your eyes",
        "But I pretend that we're okay",
        "I wish that we could compromise",
        "But there's just nothing left to say"
    ],
];

$repeatableContent = [
    "The clouds are rolling in, I feel you drifting away",
    "And though my intuition tells me that it's too late",
    "That in these conditions tryna bring back the flame is like",
    "Tryna light a match in the rain",
    "I still want to make you love me, make you love me again",
    "Even though my intuition tells me that it's the end",
    "That in these conditions tryna bring back the flame is like",
    "Tryna light a match in the rain"
];

$specialSection = [
   "Trying to light a match in the rain",
    "Like flying a kite in a hurricane",
    "Like riding a bike with no air or chain",
    "On a broken road, it's a losing game"
];

// Let me calculate total lines - I always forget to do this math
$totalLines = 0;
foreach($textSections as $section) {
    $totalLines += count($section);
}
$totalLines += count($repeatableContent) * $repeatableSections + count($specialSection);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $contentTitle . " - " . $authorName; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><?php echo $contentTitle; ?></h1>
            <h2>by <?php echo $authorName; ?></h2>
            <p class="mood"><em>Current mood: <?php echo $currentMood; ?></em></p>
        </header>

        <main class="content-area">
            <?php 
            // Going through each text section
            foreach ($textSections as $idx => $section): ?>
                <section class="text-section">
                    <h3>Section <?php echo $idx + 1; ?></h3>
                    <div class="content">
                        <?php 
                        // Display each line in the section
                        foreach($section as $line): ?>
                            <p><?php echo htmlspecialchars($line); ?></p>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>

            <section class="text-section">
                <h3>Repeatable Section</h3>
                <div class="content">
                    <?php for($i = 0; $i < $repeatableSections; $i++): ?>
                        <?php foreach($repeatableContent as $line): ?>
                            <p><?php echo htmlspecialchars($line); ?></p>
                        <?php endforeach; ?>
                        <?php 
                        // Add divider between repeats, but not after the last one
                        if($i < $repeatableSections - 1): ?>
                            <div class='repeat-divider'></div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            </section>

            <section class="text-section">
                <h3>Special Section</h3>
                <div class="content">
                    <?php foreach($specialSection as $line): ?>
                        <p><?php echo htmlspecialchars($line); ?></p>
                    <?php endforeach; ?>
                </div>
            </section>
        </main>

        <aside class="stats-panel">
            <h3>Content Statistics</h3>
            <div class="stat-item">
                <strong>Total lines of content:</strong> <?php echo $totalLines; ?>
            </div>
            <div class="stat-item">
                <strong>Number of sections:</strong> <?php echo count($textSections) + 2; ?>
            </div>
            <!-- Added some extra stats because why not -->
            <div class="stat-item">
                <strong>Repeatable sections count:</strong> <?php echo $repeatableSections; ?>
            </div>
        </aside>

    </div>
</body>
</html>