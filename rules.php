<?php
function checkTemperature($data) {
    $val = $data['value'];
    if ($val > 99) {
        $data['status'] = 'HIGH';
        $data['message'] = 'Fever detected';
    } elseif ($val < 95) {
        $data['status'] = 'LOW';
        $data['message'] = 'Hypothermia risk';
    } else {
        $data['status'] = 'NORMAL';
        $data['message'] = 'Temperature is normal';
    }
    return $data;
}

function checkPulse($data) {
    $val = $data['value'];
    if ($val > 100) {
        $data['status'] = 'HIGH';
        $data['message'] = 'Pulse rate high';
    } elseif ($val < 60) {
        $data['status'] = 'LOW';
        $data['message'] = 'Pulse rate low';
    } else {
        $data['status'] = 'NORMAL';
        $data['message'] = 'Pulse is normal';
    }
    return $data;
}

function checkBloodPressure($data) {
    $parts = explode('/', $data['value']);
    $systolic = intval($parts[0]);
    if ($systolic >= 130) {
        $data['status'] = 'HIGH';
        $data['message'] = 'High Blood Pressure detected';
    } elseif ($systolic < 90) {
        $data['status'] = 'LOW';
        $data['message'] = 'Low Blood Pressure detected';
    } else {
        $data['status'] = 'NORMAL';
        $data['message'] = 'BP is normal';
    }
    return $data;
}
?>