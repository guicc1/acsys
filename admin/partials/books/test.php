<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grouped Table with Clickable Rows</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            display: block;
            overflow-y: auto;
            max-height: 400px; /* Adjust height as needed */
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            white-space: nowrap;
        }
        th {
            background-color: #f4f4f4;
            position: sticky;
            top: 0;
            z-index: 2;
        }
        .group-header {
            background-color: #ccc;
            font-weight: bold;
            display: flex;
            align-items: center;
            cursor: pointer;
            user-select: none;
            padding: 10px;
            position: sticky;
            top: 0;
            z-index: 1;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Item</th>
                <th>Price</th>
            </tr>
        </thead>
        <tbody>
            <tr class="group-header" data-group="fruits">
                <td colspan="3">Fruits</td>
            </tr>
            <tr class="group-fruits">
                <td></td>
                <td>Apple</td>
                <td>$1</td>
            </tr>
            <tr class="group-fruits">
                <td></td>
                <td>Banana</td>
                <td>$0.5</td>
            </tr>
            <tr class="group-header" data-group="vegetables">
                <td colspan="3">Vegetables</td>
            </tr>
            <tr class="group-vegetables">
                <td></td>
                <td>Carrot</td>
                <td>$0.8</td>
            </tr>
            <tr class="group-vegetables">
                <td></td>
                <td>Broccoli</td>
                <td>$1.2</td>
            </tr>
        </tbody>
    </table>
    
    <script>
        $(document).ready(function() {
            $('.group-header').on('click', function() {
                let group = $(this).data('group');
                $('.group-' + group).toggleClass('hidden');
            });
        });
    </script>
</body>
</html>
