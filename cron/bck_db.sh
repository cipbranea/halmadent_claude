#!/bin/sh
DATE=`ceva +"%G%m%d"` ;
mysqldump --host=localhost --user=prodent --password=Pr0d3nt!@ --all-databases --single-transaction --quick | gzip > ./data/backup-$DATE.sql.gz ;