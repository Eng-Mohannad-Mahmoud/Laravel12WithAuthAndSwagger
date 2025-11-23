<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class ServeWithSwaggerCommand extends Command
{
    protected $signature = 'serve:swagger {--port=8000 : The port to serve the application on}';
    protected $description = 'Serve the application and redirect to /swagger';

    public function handle()
    {
        // Get the specified port or default to 8000
        $port = $this->option('port');

        // Start the server process
        $process = new Process(['php', 'artisan', 'serve', '--port=' . $port]);
        $process->start();

        // Wait for the server to start
        $this->info("Starting server on port $port...");
        sleep(2); // Allow some time for the server to start

        // Open the default web browser to the Swagger URL
        $this->openSwagger($port);

        // Keep the command running and output the server process
        while ($process->isRunning()) {
            // You can output the process output here if needed
            sleep(1); // Sleep to avoid busy waiting
        }

        // After the process stops, you can handle any cleanup if necessary
        $this->info("Server stopped.");
    }

    protected function openSwagger($port)
    {
        $url = "http://127.0.0.1:$port/swagger"; // Adjust the URL based on the port
        if (strncasecmp(PHP_OS, 'WIN', 3) === 0) {
            // For Windows
            exec("start $url");
        } elseif (PHP_OS === 'Darwin') {
            // For macOS
            exec("open $url");
        } else {
            // For Linux
            exec("xdg-open $url");
        }
    }
}