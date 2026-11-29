<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gemini AI Connection Test</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 650px;
            margin: 50px auto;
            padding: 20px;
        }
        textarea {
            width: 100%;
            height: 120px;
            padding: 10px;
            box-sizing: border-box;
        }
        button {
            padding: 12px 20px;
            margin-top: 12px;
            cursor: pointer;
        }
        #result {
            margin-top: 20px;
            padding: 15px;
            background: #f2f2f2;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>

<h2>Gemini AI Connection Test</h2>

<p>Enter a sample customer message:</p>

<textarea id="message">I received my order, but one item is damaged. Please help me get a replacement.</textarea>

<br>

<button onclick="analyseMessage()">Analyse with Gemini AI</button>

<div id="result">AI results will appear here.</div>

<script>
async function analyseMessage() {
    const result = document.getElementById('result');
    const message = document.getElementById('message').value;

    result.textContent = 'Analysing customer message... Please wait.';

    try {
        const response = await fetch('api/analyze.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: message })
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.error || 'AI request failed.');
        }

        result.textContent = JSON.stringify(data.analysis, null, 2);

    } catch (error) {
        result.textContent = 'Error: ' + error.message;
    }
}
</script>

</body>
</html>