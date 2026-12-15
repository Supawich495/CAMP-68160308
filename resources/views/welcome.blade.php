<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #HTML - FORM</title>

    <!-- ฟอนต์ Google Sans + Charmonman ตามที่คุณเลือก -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Charmonman:wght@400;700&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/mycss.css">
</head>
<body>
    <h1>Workshop #HTML - FORM</h1>

    <form action="" method="post">
        <table cellpadding="5">
            <tr>
                <td><label for="fname">ชื่อ</label></td>
                <td><input type="text" id="fname" name="fname"></td>
            </tr>
            <tr>
                <td><label for="lname">สกุล</label></td>
                <td><input type="text" id="lname" name="lname"></td>
            </tr>
            <tr>
                <td><label for="birthday">วัน/เดือน/ปีเกิด</label></td>
                <td><input type="date" id="birthday" name="birthday"></td>
            </tr>
            <tr>
                <td><label for="age">อายุ</label></td>
                <td><input type="number" id="age" name="age"></td>
            </tr>
            <tr>
                <td>เพศ</td>
                <td>
                    <input type="radio" id="male" name="gender" value="ชาย">
                    <label for="male">ชาย</label>
                    <input type="radio" id="female" name="gender" value="หญิง">
                    <label for="female">หญิง</label>
                </td>
            </tr>
            <tr>
                <td><label for="photo">รูป</label></td>
                <td><input type="file" id="photo" name="photo"></td>
            </tr>
            <tr>
                <td><label for="address">ที่อยู่</label></td>
                <td><textarea id="address" name="address" rows="5" cols="25"></textarea></td>
            </tr>
            <tr>
                <td><label for="color">สีที่ชอบ</label></td>
                <td>
                    <select id="color" name="color">
                        <option value="สีแดง">สีแดง</option>
                        <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                        <option value="สีเขียว">สีเขียว</option>
                        <option value="สีเหลือง">สีเหลือง</option>
                        <option value="สีดำ">สีดำ</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>แนวเพลงที่ชอบ</td>
                <td>
                    <input type="radio" id="song1" name="music" value="เพื่อชีวิต">
                    <label for="song1">เพื่อชีวิต</label>
                    <input type="radio" id="song2" name="music" value="ลูกทุ่ง">
                    <label for="song2">ลูกทุ่ง</label>
                    <input type="radio" id="song3" name="music" value="อื่นๆ">
                    <label for="song3">อื่นๆ</label>
                </td>
            </tr>
            <tr>
                <td colspan="2">
                    <br>
                    <input type="checkbox" id="agree" name="agree">
                    <label for="agree">ยินยอมให้เก็บข้อมูล</label>
                    <br><br>
                </td>
            </tr>
            <tr>
                <td><input type="reset" value="Reset"></td>
                <td align="center"><input type="submit" value="Submit"></td>
            </tr>
        </table>
    </form>

</body>
</html>
