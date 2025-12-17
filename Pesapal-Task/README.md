# Manual HTTP Server in PHP
## Pesapal Task

This repository contains a simple HTTP server built in **pure PHP** using low-level TCP sockets.
The project demonstrates manual parsing of HTTP requests and manual construction of HTTP responses,
without using any external HTTP libraries or frameworks.

The main goal of this task is to show an understanding of how HTTP works internally rather than relying
on abstractions.

---

What This Project Does

- Listens for incoming TCP connections on port `8080`
- Reads raw HTTP request data directly from the socket
- Parses the HTTP request line, headers, and body manually
- Extracts common headers such as Host, Content-Type, and User-Agent
- Builds a valid HTTP response manually
- Returns a JSON response containing the parsed request details

---

Why This Approach Was Used

The task instructions emphasize that the assessment is based on:

- Actual parsing of the HTTP request
- Synthesising the HTTP response manually
- Avoiding external libraries for HTTP handling

For this reason, the implementation uses only built-in PHP functions such as:

- `stream_socket_server`
- `stream_socket_accept`
- `fread`
- `fwrite`

No HTTP frameworks or helper libraries are used.

---

#Project Files

This repository contains only two files:

- `pesapal_server.php` – The HTTP server implementation  
- `README.md` – Project documentation (this file)

---

How the Server Works

#1. TCP Server Initialization

The server starts by opening a TCP socket on:

`127.0.0.1:8080`

It waits for incoming connections and reads data directly from the socket.

---

#2. HTTP Request Parsing

The HTTP request is parsed using a custom `HttpRequest` class.

The parsing process includes:

1. Separating headers and body using `\r\n\r\n`
2. Extracting the request line:
   - HTTP method
   - Request path
   - HTTP version
3. Parsing headers into an associative array
4. Extracting important headers:
   - Host
   - Content-Type
   - User-Agent
   - Content-Length
5. Reading the request body based on the Content-Length header

This mirrors how real HTTP servers interpret incoming requests.

---

#3. HTTP Response Construction

The HTTP response is constructed manually using a `HttpResponse` helper.

The response includes:

- A valid HTTP status line
- Proper headers, including Content-Length
- A JSON response body

The response body contains the parsed request data so that the correctness of the parsing can be verified.

---

How to Run the Server

#Requirements

- PHP 8.0 or higher
- Command-line access

#Start the Server

Run the following command in the project directory:

```bash
php pesapal_server.php

---

#Author

Name:Stacey Baraka Awuor  
Purpose:Pesapal Technical Interview Task  
Language:PHP  
Focus:Manual HTTP request parsing and response construction
