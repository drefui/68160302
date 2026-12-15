<!DOCTYPE html>
<html>

<head>
    <title>Workshop#HTML-FORM</title>
    <link rel="stylesheet" href="css/mycss.css"/>
</head>
<body>
    <style>
        h1{
            color: mediumseagreen;
            font-size: 60px
        }
    </style>
    <form action = "#" method ="get">
        <table >
            <h1>Workshop#HTML-FORM</h1>
            <thead></thead>
            <tr>
                <td>
                    ชื่อ
                </td>
                <td> <input type="text" id="fname" name="fname"><br></td>
            </tr>
            <tr>
                <td>
                    นามสกุล
                </td>
                <td> <input type="text" id="fname" name="lname"><br></td>
            </tr>
            <tr>
                <td>
                    วัน/เดือน/ปีเกิด
                </td>
                <td> <input type="date" id="birthday" name="b-date"><br></td>
            </tr>
            <tr>
                <td>
                    อายุ
                </td>
                <td> <input type="text" id="fname" name="age"><br></td>
            </tr>
            <tr>
                <td>
                    เพศ
                </td>
                <td>
                    <input type="radio" id="radio-g1" value="m" name="g">
                    <label for="radio-g1">ชาย</label>
                    <input type="radio" id="radio-g2" value="w" name="g">
                    <label for="radio-g2">หญิง</label>
                </td>
            </tr>
            <tr>
                <td>
                    รูป
                </td>
                <td> <input type="file" id="pic" name="pic"><br></td>
            </tr>
            <tr>
                <td>
                    ที่อยู๋
                </td>
                <td>
                    <textarea rows="4" cols="40"></textarea><br>
                </td>
            </tr>
            <tr>
                <td>
                    สีที่ชอบ
                </td>
                <td> <select id="color" name="color" >

                        <option value="green">เขียว</option>

                        <option value="yellow">เหลือง</option>

                        <option value="red">แดง</option>

                </td>
            </tr>
            <tr>
                <td>
                    แนวเพลงที่ชอบ
                </td>
                <td> <input type="radio" id="radio-s1" value="p" name="s">
                    <label for="radio-s1">เพื่อชีวิต</label>
                    <input type="radio" id="radio-s2" value="l" name="s">
                    <label for="radio-s2">ลุกทุ่ง</label>
                    <input type="radio" id="radio-s3" value="e" name="s">
                    <label for="radio-s3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td>
                <input type="checkbox" id="agree" name="agree" value="agree">

                <label for="agree"> ยินยอมให้เก็บข้อมูล</label><br>
                </td>
            </tr>
            <tr>
                <td>

                    <input type="reset" value="Reset"><br>

                </td>
                <td>
                    <input type="submit" value="Submit"><br>
                </td>
            </tr>




        </table>
    </form>

</body>
</head>

</html>
