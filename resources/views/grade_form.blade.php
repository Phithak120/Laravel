<!DOCTYPE html>
<html>

<head>
    <title>ฟอร์มรับคะแนน</title>
    <style>
        body {
            font-family: 'Sarabun', sans-serif;
            padding: 20px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        label {
            display: inline-block;
            width: 150px;
        }
    </style>
</head>

<body>
    <h2>ฟอร์มรับคะแนน</h2>
    <form action="{{ url('/calculate-grade') }}" method="POST">
        @csrf
        <div class="input-group">
            <label>คะแนนเก็บ :</label>
            <input type="number" name="collect_score" required>
        </div>

        <div class="input-group">
            <label>คะแนนสอบกลางภาค :</label>
            <input type="number" name="mid_score" required>
        </div>

        <div class="input-group">
            <label>คะแนนสอบปลายภาค :</label>
            <input type="number" name="final_score" required>
        </div>

        <button type="submit">คำนวณเกรด</button>
    </form>
</body>

</html>