<!DOCTYPE html>
<html>

<head>

    <title>Workshop #HTML-FORM</title>
    <link rel="stylesheet" href="{{ asset('asset/mystyle.css') }}?v={{ time() }}">
</head>

<body>
    <div class="card">
        <h1>Workshop #HTML-FORM</h1>

        <table>
            <!-- แถวเดิมทั้งหมด ไม่ต้องแก้ -->
        </table>
    </div>
    <table>
        <tr>
            <td>ชื่อ &nbsp;</td>
            <td><input></td>
        </tr>
        <tr>
            <td>สกุล &nbsp;</td>
            <td><input></td>
        </tr>
        <tr>
            <td>วัน/เดือน/ปีเกิด &nbsp;</td>
            <td>
                <input type="date">
            </td>
        </tr>
        <tr>
            <td>อายุ &nbsp;</td>
            <td><input></td>
        </tr>
        <tr>
            <td>เพศ &nbsp;</td>
            <td>
                <input type="radio" id="radio-male" name="gender" value="male">
                <label for="radio-male">ชาย</label>
                <input type="radio" id="radio-female" name="gender" value="female">
                <label for="radio-female">หญิง</label>
            </td>
        </tr>
        <tr>
            <td>รูป&nbsp;</td>
            <td><input type="file"></td>
        </tr>
        <tr>
            <td>ที่อยู่ &nbsp;</td>
            <td>
                <textarea row="5"></textarea>
            </td>
        </tr>
        <tr>
            <td>สีที่ชอบ &nbsp;</td>
            <td>
                <select>
                    <option value="red">แดง</option>
                    <option value="green">เขียว</option>
                    <option value="blue">น้ำเงิน</option>
                </select>
            </td>
        </tr>
        <tr>
            <td>แนวเพลงที่ชอบ &nbsp;</td>
            <td>
                <input type="radio" id="checkbox-rock" name="music" value="rock">
                <label for="checkbox-rock">เพื่อชีวิต</label>
                <input type="radio" id="checkbox-pop" name="music" value="pop">
                <label for="checkbox-pop">ลูกทุ่ง</label>
                <input type="radio" id="checkbox-jazz" name="music" value="jazz">
                <label for="checkbox-jazz">อื่นๆ</label>
            </td>
        </tr>
        <tr>
            <td>
                &nbsp;
            </td>
        </tr>

        <tr>
            <td>
                <form>
                    <input type="checkbox" value="บันทึก" name = "ยินยอมให้เก็บข้อมูล">
                    <label for="checkbox-consent">ยินยอมให้เก็บข้อมูล</label>
                </form>
            </td>
        </tr>
        <tr>
            <td>
                &nbsp;
            </td>
        </tr>
        <tr>
            <td><input type="reset" value="reset"></td>
            <td><input type="submit" value="submit"></td>
        </tr>
    </table>

</body>

</html>
