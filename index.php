<?php
include 'vitals.php';
include 'rules.php';
include 'validate.php';
include 'scanner.php';

foreach ($vitals as $record) {
    
    $callback = null;
    
    switch ($record['vital_type']) {
        case 'Temperature':
            $callback = 'checkTemperature';
            break;
        case 'Pulse':
            $callback = 'checkPulse';
            break;
        case 'BloodPresure':
            $callback = 'checkBloodPressure';
            break;
    }
    
    if ($callback) {
        $result = validateVital($record, $callback);
        echo "Patient: " . $result['patient_name'] . "<br>";
        echo "Vital: " . $result['vital_type'] . "<br>";
        echo "Value: " . $result['value'] . "<br>";
        echo "Status: " . $result['status'] . "<br>";
        echo "Message: " . $result['message'] . "<br>";
        echo "--------------------------<br>";
    }
}
echo "<br>Project Files:<br>";
scanFolder(__DIR__);
?>