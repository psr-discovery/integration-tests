<?php

declare(strict_types=1);

namespace PsrDiscovery\IntegrationTests;

use RuntimeException;

use function is_resource;

final class EchoServer
{
    private mixed $process;

    public readonly string $url;

    public function __construct(string $router, string $log)
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0', $code, $message);

        if (false === $socket) {
            throw new RuntimeException("Could not reserve a port for the local HTTP server: {$message}.");
        }

        $address = (string) stream_socket_get_name($socket, false);
        fclose($socket);

        file_put_contents($log, '');
        $this->process = proc_open([PHP_BINARY, '-S', $address, $router], [['file', Process::null(), 'r'], ['file', $log, 'a'], ['file', $log, 'a']], $pipes);
        $this->url = 'http://' . $address;

        $deadline = microtime(true) + 10;

        while (microtime(true) < $deadline) {
            $connection = @stream_socket_client('tcp://' . $address, $code, $message, 0.2);

            if (false !== $connection) {
                fclose($connection);

                return;
            }

            usleep(50000);
        }

        $this->stop();

        throw new RuntimeException('The local HTTP server did not start on ' . $address . '.');
    }

    public function stop(): void
    {
        if (is_resource($this->process)) {
            proc_terminate($this->process);
            proc_close($this->process);
        }
    }
}
