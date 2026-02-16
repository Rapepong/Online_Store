File ที่ต้องโหลด เพื่อ เข้าใช้งาน website IDHANY แบบ localhost ประกอบไปด้วย Folder Source และ Folder sql
** จำเป็นต้องมีโปรแกรม XAMPP ก่อนเข้าใช้ Website IDHANY เพื่อเข้าใช้งานแบบ localhost **


--- Database(sql) section ---

Folder sql ทั้งหมด ประกอบไปด้วย

1 Database , 6 Tables 
 - 1.categories.sql
 - 2.order_items.sql
 - 3.orders.sql
 - 4.products.sql
 - 5.user_carts.sql
 - 6.users.sql

เมื่อ open program XAMPP มาแล้ว ให้ Start Apache และ MySQL
- Apache เพื่อ localhost Web Server
- MySQL เพื่อ localhost Database Server
เมื่อ Start แล้วให้เข้าไปที่ URL: http://localhost/phpmyadmin/
และนำ File.sql ทั้งหมดมา import ใส่ Database (Import อยู่แถบกลางบนใน หน้าต่างphpMyAdmin)
เมื่อ import ครบทั้ง 6 files แล้ว ให้ไปต่อที่ Code section

--- Code(Source) section ---

Folder Source ทั้งหมด ประกอบไปด้วย
 - Folder images, logos, products
 - File.php 12 files
 - File.css 7 files
 - File.html 1 file
C:\xampp\htdocs
นำ file ทั้งหมดนี้ไปเก็บที่ Folder htdocs ของ XAMPP โดยปกติมักจะอยู่ที่ Folder ที่เก็บ File XAMPP
Folder \xampp\htdocs\สร้าง Folder เพื่อเก็บ project ให้เรียบร้อย   <-- เก็บ file source ทั้งหมดใน Folder นี้

เมื่อต้องการทดลองใช้ project website IDHANY แบบ localhost
ให้เข้าไปที่ URL: http://localhost/(ชื่อ Folder ที่เก็บ file source ไว้)/Home.php