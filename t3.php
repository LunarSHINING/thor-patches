<?php
// resources and biomes can later be pulled from a DB or static list
$resources = ['Clay', 'Berry', 'Mushroom', 'Fiber', 'Wood', 'Stone', 'Metal', 'Animal', 'Bait Fish', 'Lake Fish', 'Glyph', 'Sand', 'Flower'];
$biomes = ['Pine Forest', 'Calm Forest', 'Swamp', 'Rocky Garden', 'Safe Meadows', 'Breezy Grasslands', 'Autumn Forest', 'Misty Tundra', 'Snowy Peaks', 'Desert Wasteland', 'Jungle', 'Sapwoods'];
$tierRange = range(1, 10);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $output = [];
    foreach ($biomes as $biome) {
        $description = $_POST['desc'][$biome] ?? '';
        foreach ($resources as $resource) {
            foreach ($tierRange as $tier) {
                $key = $biome . '_' . $resource . '_T' . $tier;
                if (!empty($_POST['tier'][$key])) {
                    $output[] = [
                        'biome' => $biome,
                        'resource' => $resource,
                        'tier' => 'T' . $tier,
                        'description' => $description
                    ];
                }
            }
        }
    }
    header('Content-Type: application/json');
    header('Content-Disposition: attachment; filename="biome_data.json"');
    echo json_encode($output, JSON_PRETTY_PRINT);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Biome Resource Editor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #111;
            color: #eee;
            padding: 20px;
        }
        textarea {
            width: 100%;
            height: 60px;
            margin-bottom: 10px;
        }
        .biome {
            margin-bottom: 40px;
            border: 1px solid #444;
            padding: 10px;
        }
        .resource {
            margin: 10px 0;
        }
        .tier-label {
            display: inline-block;
            margin-right: 8px;
        }
        input[type="submit"] {
            padding: 10px 20px;
            font-size: 16px;
            margin-top: 20px;
            background-color: #2ecc71;
            border: none;
            cursor: pointer;
            color: #fff;
        }
        input[type="submit"]:hover {
            background-color: #27ae60;
        }
    </style>
</head>
<body>
    <h1>Biome Resource Editor</h1>
    <form method="POST">
        <?php foreach ($biomes as $biome): ?>
            <div class="biome">
                <h2><?php echo htmlspecialchars($biome); ?></h2>
                <label>Description:</label>
                <textarea name="desc[<?php echo $biome; ?>]"></textarea>
                <?php foreach ($resources as $resource): ?>
                    <div class="resource">
                        <strong><?php echo $resource; ?>:</strong>
                        <?php foreach ($tierRange as $tier): 
                            $name = $biome . '_' . $resource . '_T' . $tier;
                        ?>
                            <label class="tier-label">
                                <input type="checkbox" name="tier[<?php echo $name; ?>]">
                                T<?php echo $tier; ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <input type="submit" value="Generate JSON">
    </form>
</body>
</html>
