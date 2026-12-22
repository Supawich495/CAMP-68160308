<!doctype html>
<html lang="th">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>workshop-css-js</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Charmonman:wght@400;700&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/mycss.css">
  </head>
  <body class="p-4">
    <div class="container">
      <h1 class="mb-4">Workshop #HTML - FORM</h1>

      <form action="" method="post">
        <table cellpadding="5">
          <tr>
            <td><label for="fname" class="form-label">ชื่อ</label></td>
            <td><input type="text" class="form-control" id="fname" name="fname"></td>
          </tr>
          <tr>
            <td><label for="lname" class="form-label">สกุล</label></td>
            <td><input type="text" class="form-control" id="lname" name="lname"></td>
          </tr>
          <tr>
            <td><label for="birthday" class="form-label">วัน/เดือน/ปีเกิด</label></td>
            <td><input type="date" class="form-control" id="birthday" name="birthday"></td>
          </tr>
          <tr>
            <td><label for="age" class="form-label">อายุ</label></td>
            <td><input type="number" class="form-control" id="age" name="age"></td>
          </tr>
          <tr>
            <td>เพศ</td>
            <td>
              <input type="radio" class="form-check-input" id="male" name="gender" value="ชาย">
              <label for="male" class="form-check-label me-3">ชาย</label>
              <input type="radio" class="form-check-input" id="female" name="gender" value="หญิง">
              <label for="female" class="form-check-label">หญิง</label>
            </td>
          </tr>
          <tr>
            <td><label for="photo" class="form-label">รูป</label></td>
            <td><input type="file" class="form-control" id="photo" name="photo"></td>
          </tr>
          <tr>
            <td><label for="address" class="form-label">ที่อยู่</label></td>
            <td><textarea class="form-control" id="address" name="address" rows="5" cols="25"></textarea></td>
          </tr>
          <tr>
            <td><label for="color" class="form-label">สีที่ชอบ</label></td>
            <td>
              <select class="form-select" id="color" name="color">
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
              <input type="radio" class="form-check-input" id="song1" name="music" value="เพื่อชีวิต">
              <label for="song1" class="form-check-label me-3">เพื่อชีวิต</label>
              <input type="radio" class="form-check-input" id="song2" name="music" value="ลูกทุ่ง">
              <label for="song2" class="form-check-label me-3">ลูกทุ่ง</label>
              <input type="radio" class="form-check-input" id="song3" name="music" value="อื่นๆ">
              <label for="song3" class="form-check-label">อื่นๆ</label>
            </td>
          </tr>
          <tr>
            <td colspan="2">
              <br>
              <input type="checkbox" class="form-check-input" id="agree" name="agree">
              <label for="agree" class="form-check-label">ยินยอมให้เก็บข้อมูล</label>
              <br><br>
            </td>
          </tr>
          <tr>
            <td><input type="reset" class="btn btn-secondary" value="Reset"></td>
            <td align="center"><input type="submit" class="btn btn-primary" value="Submit"></td>
          </tr>
        </table>
      </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>
