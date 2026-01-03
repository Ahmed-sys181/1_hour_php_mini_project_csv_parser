<?php 

$results = require APP_PATH . 'App.php';
$data = $results['data'];

?>

<!DOCTYPE html>
<html>
    <head>
        <title>Transactions</title>
        <style>
            table {
                width: 100%;
                border-collapse: collapse;
                text-align: center;
            }

            table tr th, table tr td {
                padding: 5px;
                border: 1px #eee solid;
            }

            tfoot tr th, tfoot tr td {
                font-size: 20px;
            }

            tfoot tr th {
                text-align: right;
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check #</th>
                    <th>Description</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                
                    foreach($data as $value){
                        echo '<tr>';
                        foreach($value as  $key=>$cell){
                            if ( $key === 'Amount' && $cell >= 0){
                                echo '<td style="color: green;" >' . $cell . '</td>';
                            }elseif($key === 'Amount' && $cell < 0){
                                echo '<td style="color: red;" >' . $cell . '</td>';
                            }
                            echo '<td>'. $cell .'</td>';
                        }
                        echo '</tr>';
                    }

                ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total Income:</th>
                    <td>
                        <?php echo $results['totalIncome'] ?>
                    </td>
                </tr>
                <tr>
                    <th colspan="3">Total Expense:</th>
                    <td><?php echo $results['totalExpenses']  ?></td>
                </tr>
                <tr>
                    <th colspan="3">Net Total:</th>
                    <td><?php echo $results['netTotal'] ?></td>
                </tr>
            </tfoot>
        </table>
    </body>
</html>
