<?php

declare(strict_types = 1);

// Data extraction from CSV
$file = FILES_PATH . 'sample_1.csv';

if (file_exists($file) && is_readable($file)) {
    $handle = fopen($file, 'r');
    $header = fgetcsv($handle);
    
    while (($line = fgetcsv($handle)) !== false) {
        $line = array_map('trim', $line);
        $data[] = array_combine($header, $line);
    }
    
    fclose($handle);
}

////// Helper functions 
// format and clean data 

// Date formatting
foreach($data as &$row) {
    if (!empty($row['Date'])) {
        $row['Date'] = DateTime::createFromFormat('m/d/Y', $row['Date']);
        $row['Date'] = $row['Date']->format('M j, Y');
    }
}

// amount formatting
foreach($data as &$row) {
    if (!empty($row['Amount'])) {
        $row['Amount'] = str_replace([',', '$'], '', $row['Amount']);
        $row['Amount'] = (float) $row['Amount'];
    }
}


// calculate total amounts 
$income = function ($data) {
    $total = 0;
    foreach($data as $row) {
        if ($row['Amount'] >= 0) {
            $total += $row['Amount'];
        }
    }
    return $total;
};

// calculate total expenses 
$expenses = function ($data) {
    $total = 0;
    foreach($data as $row) {
        if ($row['Amount'] < 0) {
            $total += $row['Amount'];
        }
    }
    return $total;
};

return [
    'data' => $data ,
    'totalIncome' => $income($data),
    'totalExpenses' => $expenses($data),
    'netTotal' => $income($data) + $expenses($data)
];