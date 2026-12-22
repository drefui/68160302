<!DOCTYPE html>
<html lang="th">
<head>
    <title>Workshop#CSS-JS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
<script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;500;700&family=IBM+Plex+Sans+Thai:wght@400;500;700&family=Kanit:wght@400;500;700&family=Prompt:wght@400;500;700&display=swap">
    <style>
        :root {
            --font: 'Anuphan', sans-serif;
            --main: #1f8a56;
        }
        * { box-sizing: border-box; font-family: var(--font); }
        body {
            <div class="container">
            margin: 0;
            min-height: 100vh;
            display: flex;              /* จัดให้อยู่กลางจอ */
            justify-content: center;
            align-items: center;
            padding: 24px;
            background: #e6f4ec;
            color: #1d2b24;
        }
        form {
            width: 100%;
            max-width: 620px;
            background: #fff;
            padding: 32px 40px;
            border-radius: 16px;
            border-top: 8px solid mediumseagreen;
            box-shadow: 0 12px 32px rgba(31, 138, 86, .18);
        }
        h1 { margin: 0 0 20px; text-align: center; color: var(--main); font-size: 32px; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 8px 0; vertical-align: top; }
        td:first-child { width: 160px; padding-top: 16px; font-weight: 500; }
        input[type="text"], input[type="date"], input[type="file"], textarea, select {
            width: 100%;
            padding: 8px 12px;
            font-size: 15px;
            border: 1px solid #c5d8cd;
            border-radius: 8px;
            background: #fff;
        }
        textarea { resize: vertical; }
        input:focus, textarea:focus, select:focus {
            outline: 3px solid rgba(60, 179, 113, .35);
            border-color: mediumseagreen;
        }
        input[type="radio"], input[type="checkbox"] { accent-color: var(--main); }
        .choices { padding-top: 16px; }
        .choices label { margin-right: 16px; }
        input[type="reset"], input[type="submit"] {
            width: 100%;
            margin-top: 8px;
            padding: 10px;
            font-size: 16px;
            border: 2px solid var(--main);
            border-radius: 8px;
            cursor: pointer;
        }
        .actions { display: flex; gap: 16px; }
        input[type="reset"] { background: #fff; color: var(--main); }
        input[type="submit"] { background: var(--main); color: #fff; }
        @media (max-width: 520px) {
            form { padding: 24px 20px; }
            td:first-child { width: 110px; }
        }
    </style>
</head>
<body>
    <form action="#" method="get">
        <h1>Workshop#HTML-FORM</h1>
        <table>
            <tr>
                <td><label for="fname">ชื่อ</label></td>
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><label for="lname">นามสกุล</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>
            <tr>
                <td><label for="birthday">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id="birthday" name="b-date"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ</label></td>
                <td><input type="text" id="age" name="age"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td class="choices">
                    <input type="radio" id="radio-g1" name="g" value="m"> <label for="radio-g1">ชาย</label>
                    <input type="radio" id="radio-g2" name="g" value="w"> <label for="radio-g2">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="pic">รูป</label></td>
                <td><input type="file" id="pic" name="pic" accept="image/*"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="4"></textarea></td>
            </tr>
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color">
                        <option value="green">เขียว</option>
                        <option value="yellow">เหลือง</option>
                        <option value="red">แดง</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td class="choices">
                    <input type="radio" id="radio-s1" name="s" value="p"> <label for="radio-s1">เพื่อชีวิต</label>
                    <input type="radio" id="radio-s2" name="s" value="l"> <label for="radio-s2">ลูกทุ่ง</label>
                    <input type="radio" id="radio-s3" name="s" value="e"> <label for="radio-s3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <input type="checkbox" id="agree" name="agree" value="agree">
                    <label for="agree">ยินยอมให้เก็บข้อมูล</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <div class="actions">
                        <input type="reset" value="Reset">
                        <input type="submit" value="Submit">
                    </div>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>
