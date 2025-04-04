echo off
cd c:\xampp\mysql\bin\
cls
mysqldump -u root -p onservice --password=onservice > c:\xampp\htdocs\onservice\backup\backup_%DATE:~-4%-%DATE:~4,2%-%DATE:~7,2%.sql
echo Baza de date a fost salvata
echo Actualizez baza de date....
c:\xampp\mysql\bin\mysql.exe -u root < c:\xampp\htdocs\onservice\update.sql
echo Actualizare finalizata !
