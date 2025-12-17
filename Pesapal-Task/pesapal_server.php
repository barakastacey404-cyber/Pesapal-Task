<?php
/**
 * PESAPAL INTERVIEW TASK
 * Manual HTTP Server in PHP (No HTTP Libraries)
 *
 * Run:
 *   php pesapal_server.php
 *
 * Test:
 *   curl -X POST http://127.0.0.1:8080/test -d "Hello Pesapal"
 */


   //HTTP REQUEST CLASS
   
class HttpRequest {
    public string $method;
    public string $path;
    public string $httpVersion;
    public array $headers = [];
    public ?string $host = null;
    public ?string $contentType = null;
    public ?string $userAgent = null;
    public int $contentLength = 0;
    public string $body = "";

    public static function parse(string $rawData): self {
        $request = new self();

        // Separate headers and body
        $parts = explode("\r\n\r\n", $rawData, 2);
        if (count($parts) < 1) {
            throw new Exception("Invalid HTTP request");
        }

        $headerText = $parts[0];
        $bodyText = $parts[1] ?? "";

        $lines = explode("\r\n", $headerText);

        // Request line
        [$method, $path, $version] = explode(" ", $lines[0]);
        $request->method = $method;
        $request->path = $path;
        $request->httpVersion = $version;

        // Headers
        for ($i = 1; $i < count($lines); $i++) {
            if (strpos($lines[$i], ":") !== false) {
                [$key, $value] = explode(":", $lines[$i], 2);
                $request->headers[strtolower(trim($key))] = trim($value);
            }
        }

        // Extract important headers
        $request->host = $request->headers["host"] ?? null;
        $request->contentType = $request->headers["content-type"] ?? null;
        $request->userAgent = $request->headers["user-agent"] ?? null;
        $request->contentLength = intval($request->headers["content-length"] ?? 0);

        // Read body using Content-Length
        if ($request->contentLength > 0) {
            $request->body = substr($bodyText, 0, $request->contentLength);
        } else {
            // Safe upper bound if no Content-Length (8KB)
            $request->body = substr($bodyText, 0, 8192);
        }

        return $request;
    }
}


   //HTTP RESPONSE BUILDER
  
class HttpResponse {
    public static function build(
        int $statusCode,
        string $statusMessage,
        string $body,
        array $headers = []
    ): string {
        $headers["Content-Length"] = strlen($body);

        $response = "HTTP/1.1 $statusCode $statusMessage\r\n";
        foreach ($headers as $key => $value) {
            $response .= "$key: $value\r\n";
        }
        $response .= "\r\n";
        $response .= $body;

        return $response;
    }
}


   //TCP SERVER 
$server = stream_socket_server(
    "tcp://127.0.0.1:8080",
    $errno,
    $errstr
);

if (!$server) {
    die("Server error: $errstr ($errno)\n");
}

echo "HTTP server running on port 8080\n";

while ($client = @stream_socket_accept($server)) {

    $rawRequest = "";

    // Read incoming data
    while (!feof($client)) {
        $chunk = fread($client, 1024);
        if ($chunk === false || $chunk === "") {
            break;
        }
        $rawRequest .= $chunk;

        // Stop reading once headers are complete
        if (strpos($rawRequest, "\r\n\r\n") !== false) {
            break;
        }
    }

    try {
        $request = HttpRequest::parse($rawRequest);

        // Prepare response body (show parsed request)
        $responseBody = json_encode([
            "method" => $request->method,
            "path" => $request->path,
            "httpVersion" => $request->httpVersion,
            "host" => $request->host,
            "contentType" => $request->contentType,
            "userAgent" => $request->userAgent,
            "contentLength" => $request->contentLength,
            "body" => $request->body
        ], JSON_PRETTY_PRINT);

        $response = HttpResponse::build(
            200,
            "OK",
            $responseBody,
            ["Content-Type" => "application/json"]
        );

    } catch (Exception $e) {
        $response = HttpResponse::build(
            400,
            "Bad Request",
            "Invalid HTTP Request",
            ["Content-Type" => "text/plain"]
        );
    }

    fwrite($client, $response);
    fclose($client);
}
