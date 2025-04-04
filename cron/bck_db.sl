#!/bin/bash
USERNAME="prodent";
PASSWORD="Pr0d3nt!@";
HOSTNAME="localhost";
databases=`mysql -h $HOSTNAME -u $USERNAME -p$PASSWORD -sNe 'SHOW DATABASES'`
mkdir /var/lib/mysql_backups -p
cd /var/lib/mysql_backups
for i in $databases; do
mysqldump --skip-lock-tables -h $HOSTNAME -u $USERNAME -p$PASSWORD $i > $i.sql
done;