<?php

namespace App\Services;

class UrlSafetyService
{
    public function isSafe(string $url): bool
    {
        $protocoloPermitidos = ['http', 'https'];

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {

            return false;
        }

        $protocoloRecebido = strtolower(parse_url($url, PHP_URL_SCHEME));

        if (! in_array($protocoloRecebido, $protocoloPermitidos, true)) {
            return false;
        }

        $host = parse_url($url, PHP_URL_HOST);

        if (empty($host)) {
            return false;
        }

        $host = strtolower($host);

        if ($host === 'localhost') {
            return false;
        }

        if (filter_var($host, FILTER_VALIDATE_IP) !== false) {
            return filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_GLOBAL_RANGE // se repete duas vezes, criar método privado isPublicIp() para centralizar validação.
            ) !== false;
        }

        $registros = dns_get_record($host, DNS_A | DNS_AAAA);

        if (empty($registros)) {
            return false;
        }

        foreach ($registros as $registro) {
            $ip = $registro['ip'] ?? $registro['ipv6'] ?? null;

            if (filter_var($ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_GLOBAL_RANGE // se repete duas vezes, criar método privado isPublicIp() para centralizar validação.
            ) === false) {
                return false;
            }
        }

        return true;

    }
}
