<html>

<head>
    <title>{{ $title }}</title>
    <style>
        .success {
            width: 100%;
            background-color: green;
            text-align: center;
            color: #fff;
            padding: 5px;
        }

        .error {
            width: 100%;
            background-color: red;
            text-align: center;
            color: #fff;
            padding: 5px;
        }

        .warning {
            width: 100%;
            background-color: gold;
            text-align: center;
            color: #fff;
            padding: 5px;
        }

        li {
            list-style: none;
            float: left;
        }
    </style>
</head>

<body>
    <div style="background: red; width:100%;">
        <h3>This is Header</h3>
        <div style="width:100%;">
            <x-navbar-link />
        </div>
    </div>

</body>

</html>
