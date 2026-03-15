<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>ลงทะเบียนอบรมสัมมนา - Training Registration</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              light: '#f0f7ff',
              primary: '#3b82f6',
              dark: '#1e40af',
            }
          }
        }
      }
    }
  </script>
  <style data-purpose="typography">
    @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&display=swap');
    body { font-family: 'Sarabun', sans-serif; }
  </style>
  <style data-purpose="layout-tweaks">
    .form-container {
      box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
    }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #d1d5db; padding: 10px 14px; text-align: left; }
    thead { background-color: #eff6ff; }
    th { font-weight: 600; color: #1e40af; font-size: 0.875rem; }
    td { color: #374151; font-size: 0.875rem; }
    tbody tr:hover { background-color: #f0f7ff; }
  </style>
</head>
<body class="bg-brand-light min-h-screen flex flex-col">

<?php
// ---- Process form submission ----
$successMessage = '';
if (isset($_POST['submit'])) {
    $fullname = htmlspecialchars($_POST['fullname'] ?? '');
    $email    = htmlspecialchars($_POST['email'] ?? '');
    $course   = htmlspecialchars($_POST['course'] ?? '');
    $type     = htmlspecialchars($_POST['type'] ?? '');

    // อาหาร (Checkbox)
    if (isset($_POST['food']) && is_array($_POST['food'])) {
        $food = implode(", ", array_map('htmlspecialchars', $_POST['food']));
    } else {
        $food = "ไม่ระบุ";
    }

    // ค่าลงทะเบียน
    $price = ($type === "Onsite") ? 1500 : 800;

    // บันทึกลงไฟล์
    $data = $fullname . "|" . $email . "|" . $course . "|" . $food . "|" . $type . "|" . $price . "\n";
    file_put_contents("register.txt", $data, FILE_APPEND);

    $successMessage = "
        <div class='mb-6 bg-green-50 border border-green-200 rounded-xl p-5 text-sm text-green-800 space-y-1'>
            <p class='font-bold text-green-700 text-base mb-2'>✅ ลงทะเบียนสำเร็จ!</p>
            <p><span class='font-semibold'>ชื่อ:</span> {$fullname}</p>
            <p><span class='font-semibold'>อีเมล:</span> {$email}</p>
            <p><span class='font-semibold'>หัวข้ออบรม:</span> {$course}</p>
            <p><span class='font-semibold'>อาหาร:</span> {$food}</p>
            <p><span class='font-semibold'>รูปแบบ:</span> {$type}</p>
            <p><span class='font-semibold'>ค่าลงทะเบียน:</span> " . number_format($price, 2) . " บาท</p>
        </div>
    ";
}
?>

<!-- Header -->
<header class="w-full py-12 px-4 bg-white border-b border-blue-100" data-purpose="page-header">
  <div class="max-w-4xl mx-auto text-center">
    <h1 class="text-3xl md:text-4xl font-bold text-brand-dark mb-4">ลงทะเบียนอบรมสัมมนา</h1>
    <p class="text-gray-600 text-lg">กรุณากรอกข้อมูลด้านล่างเพื่อสำรองที่นั่งเข้าร่วมการอบรมเชิงปฏิบัติการ</p>
  </div>
</header>

<!-- Main -->
<main class="flex-grow flex flex-col items-center p-6 md:p-12 gap-10" data-purpose="main-content">

  <!-- Registration Form -->
  <div class="bg-white w-full max-w-2xl rounded-2xl p-8 md:p-10 form-container">

    <?php echo $successMessage; ?>

    <form action="" method="POST" class="space-y-6">

      <!-- ชื่อ-นามสกุล -->
      <div data-purpose="input-group">
        <label class="block text-sm font-semibold text-gray-700 mb-2" for="fullname">ชื่อ-นามสกุล</label>
        <input
          class="w-full rounded-lg border-gray-300 focus:border-brand-primary focus:ring-brand-primary transition-all duration-200"
          id="fullname" name="fullname" type="text"
          placeholder="ตัวอย่าง: สมชาย ใจดี" required/>
      </div>

      <!-- Email -->
      <div data-purpose="input-group">
        <label class="block text-sm font-semibold text-gray-700 mb-2" for="email">อีเมล</label>
        <input
          class="w-full rounded-lg border-gray-300 focus:border-brand-primary focus:ring-brand-primary transition-all duration-200"
          id="email" name="email" type="email"
          placeholder="example@email.com" required/>
      </div>

      <!-- หัวข้ออบรม -->
      <div data-purpose="input-group">
        <label class="block text-sm font-semibold text-gray-700 mb-2" for="course">หัวข้ออบรม</label>
        <select
          class="w-full rounded-lg border-gray-300 focus:border-brand-primary focus:ring-brand-primary transition-all duration-200"
          id="course" name="course" required>
          <option disabled selected value="">กรุณาเลือกหัวข้ออบรม</option>
          <option value="AI สำหรับงานสำนักงาน">AI สำหรับงานสำนักงาน</option>
          <option value="Excel สำหรับการทำงาน">Excel สำหรับการทำงาน</option>
          <option value="การเขียนเว็บด้วย PHP">การเขียนเว็บด้วย PHP</option>
        </select>
      </div>

      <!-- อาหาร (Checkbox) -->
      <div data-purpose="checkbox-group">
        <span class="block text-sm font-semibold text-gray-700 mb-3">อาหารที่ต้องการ (เลือกได้มากกว่า 1 ข้อ)</span>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <label class="flex items-center space-x-3 cursor-pointer group">
            <input class="rounded text-brand-primary focus:ring-brand-primary" name="food[]" type="checkbox" value="ปกติ"/>
            <span class="text-gray-600 group-hover:text-brand-dark transition-colors">ปกติ</span>
          </label>
          <label class="flex items-center space-x-3 cursor-pointer group">
            <input class="rounded text-brand-primary focus:ring-brand-primary" name="food[]" type="checkbox" value="มังสวิรัติ"/>
            <span class="text-gray-600 group-hover:text-brand-dark transition-colors">มังสวิรัติ</span>
          </label>
          <label class="flex items-center space-x-3 cursor-pointer group">
            <input class="rounded text-brand-primary focus:ring-brand-primary" name="food[]" type="checkbox" value="ฮาลาล"/>
            <span class="text-gray-600 group-hover:text-brand-dark transition-colors">ฮาลาล</span>
          </label>
        </div>
      </div>

      <!-- รูปแบบการเข้าร่วม (Radio) -->
      <div data-purpose="radio-group">
        <span class="block text-sm font-semibold text-gray-700 mb-3">รูปแบบการเข้าร่วม</span>
        <div class="flex flex-wrap gap-6">
          <label class="flex items-center space-x-3 cursor-pointer group">
            <input class="text-brand-primary focus:ring-brand-primary" name="type" type="radio" value="Onsite" required/>
            <span class="text-gray-600 group-hover:text-brand-dark transition-colors">Onsite</span>
          </label>
          <label class="flex items-center space-x-3 cursor-pointer group">
            <input class="text-brand-primary focus:ring-brand-primary" name="type" type="radio" value="Online"/>
            <span class="text-gray-600 group-hover:text-brand-dark transition-colors">Online</span>
          </label>
        </div>
      </div>

      <!-- Submit -->
      <div class="pt-6" data-purpose="form-actions">
        <button
          class="w-full bg-brand-primary hover:bg-brand-dark text-white font-bold py-3 px-6 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5"
          type="submit" name="submit">
          ลงทะเบียน
        </button>
      </div>

    </form>
  </div>

  <!-- Registered Users Table -->
  <?php if (file_exists("register.txt") && filesize("register.txt") > 0): ?>
  <div class="bg-white w-full max-w-5xl rounded-2xl p-8 md:p-10 form-container">
    <h3 class="text-xl font-bold text-brand-dark mb-6">รายชื่อผู้ลงทะเบียนทั้งหมด</h3>
    <div class="overflow-x-auto">
      <table>
        <thead>
          <tr>
            <th>ชื่อ</th>
            <th>Email</th>
            <th>หัวข้อ</th>
            <th>อาหาร</th>
            <th>รูปแบบ</th>
            <th>ค่าลงทะเบียน</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $lines = file("register.txt");
          foreach ($lines as $line) {
              $line = trim($line);
              if ($line === '') continue;
              list($_name, $_email, $_course, $_food, $_type, $_price) = explode("|", $line);
              echo "<tr>
                      <td>{$_name}</td>
                      <td>{$_email}</td>
                      <td>{$_course}</td>
                      <td>{$_food}</td>
                      <td>{$_type}</td>
                      <td>" . number_format((float)$_price, 2) . " บาท</td>
                    </tr>";
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

</main>

<!-- Footer -->
<footer class="w-full py-6 text-center text-gray-400 text-sm" data-purpose="page-footer">
  <p>© 2023 Thanik Plabsongkhram. All rights reserved.</p>
</footer>

</body>
</html>
