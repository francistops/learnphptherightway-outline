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

        table tr th,
        table tr td {
            padding: 5px;
            border: 1px #eee solid;
        }

        tfoot tr th,
        tfoot tr td {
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
            <!-- YOUR CODE -->
            <?php
            foreach ($transactionProcessedTable[0] as $key => $value) {
                echo '<tr>';
                echo "<td>{$value[0]}</td>";
                echo "<td>{$value[1]}</td>";
                echo "<td>{$value[2]}</td>";
                echo "<td>{$value[3]}</td>";
                echo '<tr>';
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Total Income:</th>
                <td><!-- YOUR CODE -->
                    <?= '$' . number_format($transactionProcessedTable[3], 2) ?>
                </td>
            </tr>
            <tr>
                <th colspan="3">Total Expense:</th>
                <td><!-- YOUR CODE -->
                    <?= '-$' . number_format(abs($transactionProcessedTable[2]), 2) ?>
                </td>
            </tr>
            <tr>
                <th colspan="3">Net Total:</th>
                <td><!-- YOUR CODE -->
                    <?= '$' . number_format($transactionProcessedTable[1], 2) ?>
                </td>
            </tr>
        </tfoot>
    </table>
</body>

</html>