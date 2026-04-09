<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Currency Converter</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f2f2;
        }

        .container {
            width: 350px;
            margin: 50px auto;
            background: #ccc;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        input, select {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
        }

        button {
            width: 95%;
            padding: 10px;
            background: #2d8cf0;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #1a73e8;
        }

        .result {
            margin-top: 15px;
            background: black;
            color: white;
            padding: 15px;
            min-height: 50px;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Currency Converter APP</h2>

    <label>Enter Amount in FRW</label>
    <input type="number" id="amount" placeholder="Enter amount">

    <label>Select Currency</label>
    <select id="currency">
        <option value="USD">USD</option>
        <option value="EURO">EURO</option>
    </select>

    <label>Rate</label>
    <input type="number" id="rate" placeholder="Enter rate">

    <button onclick="convertCurrency()">CONVERT</button>

    <div class="result" id="result">
        Result Here...
    </div>
</div>

<script>
    function convertCurrency() {
        let amount = document.getElementById("amount").value;
        let currency = document.getElementById("currency").value;
        let rate = document.getElementById("rate").value;
        let resultBox = document.getElementById("result");

        // Validation
        if (amount === "" || rate === "") {
            resultBox.innerHTML = "Please enter all values!";
            return;
        }

        let converted = amount * rate;

        resultBox.innerHTML = amount + " FRW = " + converted + " " + currency;
    }
</script>

</body>
</html>