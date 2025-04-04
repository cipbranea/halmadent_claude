    #!/usr/bin/perl

    use strict;
    use MIME::Lite;
    use DBI;

    ## open(STDOUT, ">/dev/null");
    ## open(STDERR, ">/dev/null");

    ## Set your e-mail address
    my $email = 'cipbranea@yahoo.com';

    ## Set the message of the backup e-mail
    my $subject = 'Database Backup';

    ## Set your cpanel username
    my $user = 'prodent';

    ## Set your cpanel password
    my $pass = 'Pr0d3nt!@';

    my @databases;

    my $dbh = DBI->connect('DBI:mysql::localhost', $user, $pass);
    my $sth = $dbh->prepare("show databases");
    $sth->execute;
    while (my($db) = $sth->fetchrow_array) {
    push(@databases, $db);
    }
    $sth->finish;
    $dbh->disconnect();

    if (!-d "/home/" . $user . "/sqldumps") {
    system("mkdir","-p","/home/" . $user . "/sqldumps");
    }

    foreach my $database (@databases) {
    system("/usr/bin/mysqldump -u " . $user . " -p'" . $pass . "' " . $database . " >/home/" . $user . "/sqldumps/" . $database . ".sql");
    }

    my $mime_msg = MIME::Lite->new(
    To => $email,
    Subject => $subject,
    Type =>'multipart/mixed'
    );

    foreach my $database (@databases) {
    $mime_msg->attach (
    Path => "/home/" . $user . "/sqldumps/" . $database . ".sql",
    Disposition => 'attachment'
    );
    }
    MIME::Lite->send('sendmail', "/usr/sbin/sendmail -t -oi");
    $mime_msg->send();

    foreach my $database (@databases) {
    unlink("/home/" . $user . "/sqldumps/" . $database . ".sql");
    }

    close(STDERR);
    close(STDOUT);