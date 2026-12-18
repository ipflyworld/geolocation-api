# IPFly 1.0.0 - AWStats Hosts report
use strict;
use warnings;
use JSON::PP qw(decode_json);
use Socket qw(AF_INET AF_INET6 inet_pton inet_ntop);

my $snapshot = {};
sub Init_ipflysignals {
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
sub ShowInfoHost_ipflysignals {
    my ($host) = @_;
    if (defined $host && $host eq '__title__') {
        print '<th>IPFly Host Signals</th>';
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
    my $flags = $row->{security} || {};
    for my $pair (['is_proxy','Proxy'],['is_vpn','VPN'],['is_tor','Tor'],['is_datacenter','Hosting'],['is_threat','Threat']) {
        my ($key,$label) = @$pair;
        push @parts, $label.': '.(!defined $flags->{$key} ? 'unknown' : $flags->{$key} ? 'yes' : 'no');
    }
    my $text = join(' / ',@parts) || 'Unknown';
    $text =~ s/([^a-zA-Z0-9 .:,_\/-])/'&#'.ord($1).';'/ge;
    print '<td class="aws">'.$text.'</td>';
}
1;
