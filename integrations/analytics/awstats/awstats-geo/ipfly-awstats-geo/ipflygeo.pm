# IPFly 1.0.0 - AWStats Hosts report
use strict;
use warnings;
use JSON::PP qw(decode_json);
use Socket qw(AF_INET AF_INET6 inet_pton inet_ntop);

my $snapshot = {};
sub Init_ipflygeo {
    my ($path) = @_;
    $snapshot = {};
    if ($path && -f $path && -r $path && -s $path <= 16777216) {
        eval {
            open my $fh, '<:raw', $path or die;
            local $/;
            my $data = decode_json(<$fh>);
            close $fh;
            $snapshot = $data if ref($data) eq 'HASH';
        };
    }
    return 'ShowInfoHost';
}
sub ShowInfoHost_ipflygeo {
    my ($host) = @_;
    if (defined $host && $host eq '__title__') {
        print '<th>IPFly Host Locations</th>';
        return;
    }
    my $ip = '';
    if (defined $host && $host =~ /^[0-9a-fA-F:.]+$/) {
        my $family = $host =~ /:/ ? AF_INET6 : AF_INET;
        my $packed = inet_pton($family,$host);
        $ip = inet_ntop($family,$packed) if defined $packed;
        $ip =~ s/^::ffff:(\d+\.\d+\.\d+\.\d+)$/$1/;
    }
    my $row = $snapshot->{$ip} || {};
    my @parts = grep { defined && length && !ref } @{$row}{qw(country_name state_prov city)};
    push @parts, $row->{zipcode} if $row->{zipcode};
    push @parts, $row->{time_zone}{name} if $row->{time_zone}{name};
    my $text = join(' / ',@parts) || 'Unknown';
    $text =~ s/([^a-zA-Z0-9 .:,_\/-])/'&#'.ord($1).';'/ge;
    print '<td class="aws">'.$text.'</td>';
}
1;
