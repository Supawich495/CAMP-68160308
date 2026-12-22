<!DOCTYPE html>
<html lang="th">

<head>
    <title>Workshop#CSS-JS</title>
    <!-- meta -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- bootstrap 6 alpha 2 (ตามของอาจารย์) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous">
    </script>

    <!-- font: คงฟอนต์ธีมไทยเดิม (ถ้าอาจารย์บังคับใช้ Kanit ให้เปลี่ยนลิงก์นี้เป็น Kanit แทน) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Charmonman:wght@400;700&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
        rel="stylesheet">

    <!-- custom css (ถ้าใช้ชื่อ mycss.css ให้แก้เป็น css/mycss.css) -->
    <link rel="stylesheet" href="{{ asset('css/mycss.css') }}" />
</head>

<body>
    <div class="container mt-9">
        <div class="row">
            <div class="col-2"></div>
            <div class="col">
                <h1 class="text-center mb-4">Workshop #CSS - JS</h1>

                <form action="#" method="get" class="thai-form" data-bs-validate novalidate>
                    <div class="row">
                        <div class="sm:col-6 mb-4">
                            <label for="fname" class="form-label">ชื่อ</label>
                            <input type="text" class="form-control" id="fname" name="fname" value="" required>
                            <div class="invalid-feedback">
                                โปรดระบุชื่อ
                            </div>
                        </div>

                        <div class="sm:col-6 mb-4">
                            <label for="lname" class="form-label">นามสกุล</label>
                            <input type="text" class="form-control" id="lname" name="lname" value="" required>
                            <div class="invalid-feedback">
                                โปรดระบุนามสกุล
                            </div>
                        </div>

                        <div class="sm:col-6 mb-4">
                            <label for="dob" class="form-label">วัน/เดือน/ปีเกิด</label>
                            <input type="date" class="form-control" id="dob" name="dob" required>
                            <div class="invalid-feedback">
                                โปรดระบุ วัน/เดือน/ปีเกิด
                            </div>
                        </div>

                        <div class="sm:col-6 mb-4">
                            <label for="age" class="form-label">อายุ</label>
                            <input type="number" class="form-control" id="age" name="age" min="0" max="120">
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label">เพศ</label>
                            <div class="form-field">
                                <input id="radio-m" name="gender" type="radio" value="ชาย" class="radio" required>
                                <label for="radio-m">ชาย</label>
                            </div>
                            <div class="form-field">
                                <input id="radio-f" name="gender" type="radio" value="หญิง" class="radio" required>
                                <label for="radio-f">หญิง</label>
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label" for="picture">รูป</label>
                            <div class="input-group mb-3">
                                <label class="input-group-text" for="picture">Upload</label>
                                <input type="file" class="form-control" name="picture" id="picture" accept="image/*">
                            </div>
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label" for="address">ที่อยู่</label>
                            <textarea class="form-control" name="address" id="address" rows="5"></textarea>
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label" for="mycolor">สีที่ชอบ</label>
                            <select name="mycolor" id="mycolor" class="form-control">
                                <option value="สีแดง">สีแดง</option>
                                <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                                <option value="สีเหลือง">สีเหลือง</option>
                                <option value="สีเขียว">สีเขียว</option>
                            </select>
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label">แนวเพลงที่ชอบ</label>
                            <div class="form-field">
                                <input type="radio" class="radio" id="radio-s1" value="s1" name="song" required>
                                <label for="radio-s1">เพื่อชีวิต</label>
                            </div>
                            <div class="form-field">
                                <input type="radio" class="radio" id="radio-s2" value="s2" name="song" required>
                                <label for="radio-s2">ลูกทุ่ง</label>
                            </div>
                            <div class="form-field">
                                <input type="radio" class="radio" id="radio-s3" value="s3" name="song" required>
                                <label for="radio-s3">อื่นๆ</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-field">
                                <input type="checkbox" id="consent" name="consent" class="check">
                                <label for="consent">ยินยอมให้เก็บข้อมูล</label>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="col-12 mb-9">
                            <div class="d-flex justify-content-between">
                                <input type="reset" value="Reset" class="btn-outline theme-secondary">
                                <input type="submit" value="Submit" class="btn-solid theme-success">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-2"></div>
        </div>
    </div>

    <!-- JS เสริม: คำนวณอายุอัตโนมัติจากวันเกิด (ลบออกได้ถ้าอยากให้เหมือนของอาจารย์เป๊ะ) -->
    <script>
        document.getElementById('dob').addEventListener('change', function () {
            if (!this.value) return;
            const [y, m, d] = this.value.split('-').map(Number);
            const today = new Date();
            let age = today.getFullYear() - y;
            const monthDiff = (today.getMonth() + 1) - m;
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < d)) {
                age--;
            }
            document.getElementById('age').value = age >= 0 ? age : '';
        });
    </script>
</body>

</html>
