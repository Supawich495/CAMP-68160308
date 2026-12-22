<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop #CSS - JS (Bootstrap)</title>

    <!-- Google Fonts เดิม -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Charmonman:wght@400;700&family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS (ถ้าอาจารย์แจกลิงก์เวอร์ชันอื่นให้เปลี่ยนตรงนี้ได้) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ไฟล์ CSS ของเรา (ต้องวางไว้หลัง Bootstrap เพื่อใช้สีธีมไทยทับได้) -->
    <link rel="stylesheet" href="{{ asset('css/mycss.css') }}">
</head>
<body class="py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">

                <h1 class="text-center mb-4">Workshop #HTML - FORM</h1>

                <div class="card thai-card shadow-sm">
                    <div class="card-body p-4">

                        <form id="workshopForm" class="needs-validation" novalidate>
                            <!-- ชื่อ - สกุล (แบ่ง 2 คอลัมน์บนจอคอม) -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="fname" class="form-label">ชื่อ</label>
                                    <input type="text" class="form-control" id="fname" name="fname" placeholder="กรอกชื่อจริง" required>
                                    <div class="invalid-feedback">กรุณากรอกชื่อ</div>
                                </div>
                                <div class="col-md-6">
                                    <label for="lname" class="form-label">สกุล</label>
                                    <input type="text" class="form-control" id="lname" name="lname" placeholder="กรอกนามสกุล" required>
                                    <div class="invalid-feedback">กรุณากรอกนามสกุล</div>
                                </div>
                            </div>

                            <!-- วันเกิด - อายุ -->
                            <div class="row g-3 mb-3">
                                <div class="col-md-8">
                                    <label for="birthday" class="form-label">วัน/เดือน/ปีเกิด</label>
                                    <input type="date" class="form-control" id="birthday" name="birthday" required>
                                    <div class="invalid-feedback">กรุณาเลือกวันเกิด</div>
                                </div>
                                <div class="col-md-4">
                                    <label for="age" class="form-label">อายุ</label>
                                    <input type="number" class="form-control" id="age" name="age" min="1" max="120" required>
                                    <div class="invalid-feedback">กรุณาระบุอายุ</div>
                                </div>
                            </div>

                            <!-- เพศ -->
                            <div class="mb-3">
                                <label class="form-label d-block">เพศ</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="male" name="gender" value="ชาย" required>
                                    <label class="form-check-label" for="male">ชาย</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="female" name="gender" value="หญิง" required>
                                    <label class="form-check-label" for="female">หญิง</label>
                                </div>
                                <div id="genderError" class="text-danger small mt-1 d-none">กรุณาเลือกเพศ</div>
                            </div>

                            <!-- รูป -->
                            <div class="mb-3">
                                <label for="photo" class="form-label">รูป</label>
                                <input class="form-control" type="file" id="photo" name="photo" accept="image/*">
                            </div>

                            <!-- ที่อยู่ -->
                            <div class="mb-3">
                                <label for="address" class="form-label">ที่อยู่</label>
                                <textarea class="form-control" id="address" name="address" rows="3" placeholder="กรอกที่อยู่" required></textarea>
                                <div class="invalid-feedback">กรุณากรอกที่อยู่</div>
                            </div>

                            <!-- สีที่ชอบ -->
                            <div class="mb-3">
                                <label for="color" class="form-label">สีที่ชอบ</label>
                                <select class="form-select" id="color" name="color" required>
                                    <option value="">-- เลือกสีที่ชอบ --</option>
                                    <option value="สีแดง">สีแดง</option>
                                    <option value="สีน้ำเงิน">สีน้ำเงิน</option>
                                    <option value="สีเขียว">สีเขียว</option>
                                    <option value="สีเหลือง">สีเหลือง</option>
                                    <option value="สีดำ">สีดำ</option>
                                </select>
                                <div class="invalid-feedback">กรุณาเลือกสีที่ชอบ</div>
                            </div>

                            <!-- แนวเพลงที่ชอบ -->
                            <div class="mb-3">
                                <label class="form-label d-block">แนวเพลงที่ชอบ</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="song1" name="music" value="เพื่อชีวิต" required>
                                    <label class="form-check-label" for="song1">เพื่อชีวิต</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="song2" name="music" value="ลูกทุ่ง" required>
                                    <label class="form-check-label" for="song2">ลูกทุ่ง</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="song3" name="music" value="อื่นๆ" required>
                                    <label class="form-check-label" for="song3">อื่นๆ</label>
                                </div>
                                <div id="musicError" class="text-danger small mt-1 d-none">กรุณาเลือกแนวเพลงที่ชอบ</div>
                            </div>

                            <!-- ยินยอมให้เก็บข้อมูล -->
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="agree" name="agree" required>
                                <label class="form-check-label" for="agree">ยินยอมให้เก็บข้อมูล</label>
                                <div class="invalid-feedback">กรุณากดยินยอมให้เก็บข้อมูล</div>
                            </div>

                            <!-- ปุ่ม Reset / Submit -->
                            <div class="d-flex justify-content-between">
                                <button type="reset" class="btn btn-outline-secondary px-4">Reset</button>
                                <button type="submit" class="btn btn-thai px-4">Submit</button>
                            </div>
                        </form>

                        <!-- กล่องแสดงผลลัพธ์ด้วย JS หลังกด Submit ผ่าน -->
                        <div id="resultBox" class="alert alert-success mt-4 d-none" role="alert">
                            <h5 class="alert-heading fw-bold">บันทึกข้อมูลเรียบร้อย</h5>
                            <hr>
                            <p class="mb-1"><strong>ชื่อ-สกุล:</strong> <span id="resName"></span></p>
                            <p class="mb-1"><strong>วันเกิด:</strong> <span id="resBirthday"></span> (อายุ <span id="resAge"></span> ปี)</p>
                            <p class="mb-1"><strong>เพศ:</strong> <span id="resGender"></span></p>
                            <p class="mb-1"><strong>สีที่ชอบ:</strong> <span id="resColor"></span></p>
                            <p class="mb-1"><strong>แนวเพลงที่ชอบ:</strong> <span id="resMusic"></span></p>
                            <p class="mb-0"><strong>ที่อยู่:</strong> <span id="resAddress"></span></p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript ของเรา -->
    <script>
        const form = document.getElementById('workshopForm');
        const birthdayInput = document.getElementById('birthday');
        const ageInput = document.getElementById('age');
        const genderError = document.getElementById('genderError');
        const musicError = document.getElementById('musicError');
        const resultBox = document.getElementById('resultBox');

        // 1. คำนวณอายุอัตโนมัติเมื่อเลือกวันเกิด
        birthdayInput.addEventListener('change', function () {
            if (!this.value) return;
            const [y, m, d] = this.value.split('-').map(Number);
            const today = new Date();
            let age = today.getFullYear() - y;
            const monthDiff = (today.getMonth() + 1) - m;
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < d)) {
                age--;
            }
            ageInput.value = age >= 0 ? age : '';
        });

        // 2. ตรวจสอบข้อมูลและแสดงผลตอนกด Submit
        form.addEventListener('submit', function (event) {
            event.preventDefault(); // กันไม่ให้หน้าเว็บโหลดใหม่ไปชน error 419 ของ Laravel

            const genderSelected = document.querySelector('input[name="gender"]:checked');
            const musicSelected = document.querySelector('input[name="music"]:checked');

            genderError.classList.toggle('d-none', Boolean(genderSelected));
            musicError.classList.toggle('d-none', Boolean(musicSelected));

            form.classList.add('was-validated');

            if (!form.checkValidity()) {
                resultBox.classList.add('d-none');
                return;
            }

            // ดึงค่าไปแสดงในกล่องผลลัพธ์
            document.getElementById('resName').textContent =
                document.getElementById('fname').value + ' ' + document.getElementById('lname').value;
            document.getElementById('resBirthday').textContent = birthdayInput.value;
            document.getElementById('resAge').textContent = ageInput.value;
            document.getElementById('resGender').textContent = genderSelected.value;
            document.getElementById('resColor').textContent = document.getElementById('color').value;
            document.getElementById('resMusic').textContent = musicSelected.value;
            document.getElementById('resAddress').textContent = document.getElementById('address').value;

            resultBox.classList.remove('d-none');
            resultBox.scrollIntoView({ behavior: 'smooth' });
        });

        // 3. ล้างสีแจ้งเตือนและซ่อนกล่องผลลัพธ์เมื่อกด Reset
        form.addEventListener('reset', function () {
            form.classList.remove('was-validated');
            genderError.classList.add('d-none');
            musicError.classList.add('d-none');
            resultBox.classList.add('d-none');
        });
    </script>
</body>
</html>
