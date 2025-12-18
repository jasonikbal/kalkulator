<?php
$result = "";
$displayValue = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if it's a number/operator button press or an evaluation
    if (isset($_POST['input'])) {
         $displayValue = $_POST['display'] . $_POST['input'];
    } 
    elseif (isset($_POST['operator'])) {
        $displayValue = $_POST['display'] . $_POST['operator'];
    }
    elseif (isset($_POST['clear'])) {
        $displayValue = "";
    }
    elseif (isset($_POST['calculate'])) {
        $expression = $_POST['display'];
        // Basic validation to allow only numbers and operators
        if (preg_match('/^[0-9\+\-\*\/\.\s]+$/', $expression)) {
            try {
                // Use eval() with caution. For a simple calculator assignment this is standard, 
                // but real-world apps should use a parser.
                // We're catching division by zero via try/catch/logic if needed, 
                // though basic eval throws warnings/errors depending on PHP version.
                
                // Handling division by zero manually to be safe before eval
                if (strpos($expression, '/0') !== false) {
                     $result = "Error";
                     $displayValue = "Error";
                } else {
                    $res = eval("return $expression;");
                    $result = $res;
                    $displayValue = $res;
                }
            } catch (Throwable $e) {
                $result = "Error";
                $displayValue = "Error";
            }
        } else {
            $result = "Invalid Input";
            $displayValue = "";
        }
    } else {
        // Carry over old value if other unknown post
         $displayValue = isset($_POST['display']) ? $_POST['display'] : "";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator PHP Sederhana</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="calculator-container">
    <div class="calculator-display">
        <!-- Display Screen -->
        <form action="" method="post" id="calcForm">
            <input type="text" name="display" value="<?php echo htmlspecialchars($displayValue); ?>" readonly placeholder="0">
    </div>
    
    <div class="calculator-keys">
        
            <button type="submit" name="clear" value="C" class="key action-btn span-2">AC</button>
            <button type="submit" name="input" value="/" class="key operator-btn">&divide;</button>
            <button type="submit" name="input" value="*" class="key operator-btn">&times;</button>
            
            <button type="submit" name="input" value="7" class="key">7</button>
            <button type="submit" name="input" value="8" class="key">8</button>
            <button type="submit" name="input" value="9" class="key">9</button>
            <button type="submit" name="input" value="-" class="key operator-btn">&minus;</button>
            
            <button type="submit" name="input" value="4" class="key">4</button>
            <button type="submit" name="input" value="5" class="key">5</button>
            <button type="submit" name="input" value="6" class="key">6</button>
            <button type="submit" name="input" value="+" class="key operator-btn">+</button>
            
            <button type="submit" name="input" value="1" class="key">1</button>
            <button type="submit" name="input" value="2" class="key">2</button>
            <button type="submit" name="input" value="3" class="key">3</button>
            
            <!-- Using grid-row-end for enter button if using grid, or just flow -->
            <button type="submit" name="calculate" value="=" class="key equal-btn">=</button>
            
            <button type="submit" name="input" value="0" class="key span-2">0</button>
            <button type="submit" name="input" value="." class="key">.</button>
            
        </form>
    </div>
</div>

</body>
</html>
