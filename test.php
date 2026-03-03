<?php

/* ---------- CONFIG ---------- */
$wsdl  = "https://bestanden.chainwise.nl/chainwisewebservice.svc?wsdl";
$token = 'haKy95AZYv0mqCkExHrTY6LsnJlVP6'; 

/* ---------- WS-SECURITY HEADER ---------- */
function wsSecurityHeader($token)
{
    $username = $token;   // token as username
    $password = "x";      // any value (PasswordText required)

    $xml = '
        <wsse:Security xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd">
            <wsse:UsernameToken>
                <wsse:Username>' . htmlspecialchars($username) . '</wsse:Username>
                <wsse:Password 
                    Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">'
                        . htmlspecialchars($password) .
                '</wsse:Password>
            </wsse:UsernameToken>
        </wsse:Security>';

    return new SoapHeader(
        "http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd",
        "Security",
        new SoapVar($xml, XSD_ANYXML)
    );
}

/* ---------- SOAP CLIENT ---------- */
try {
    // Validate token
    if (empty($token) || $token === 'YOUR_TOKEN_HERE') {
        throw new Exception("Please provide a valid token in the \$token variable.");
    }

    $client = new SoapClient($wsdl, [
        "trace"        => 1,
        "exceptions"   => true,
        "cache_wsdl"   => WSDL_CACHE_NONE,
        "soap_version" => SOAP_1_1,
        "encoding"     => "UTF-8"
    ]);

    // Attach WS-Security headers
    $client->__setSoapHeaders(wsSecurityHeader($token));

    /* ---------- DEBUG: Show available functions ---------- */
    echo "<h3>Available SOAP Functions:</h3>";
    echo "<pre>";
    print_r($client->__getFunctions());
    echo "</pre>";

    echo "<h3>Available SOAP Types:</h3>";
    echo "<pre>";
    print_r($client->__getTypes());
    echo "</pre>";

    /* ---------- CALL GetCourses ---------- */
    // Try different parameter structures based on WSDL
    // Option 1: Empty array
    $params = [];
    
    // Option 2: Named parameter (uncomment if needed)
    // $params = ['request' => []];
    
    // Option 3: Specific filters (uncomment and modify if needed)
    // $params = [
    //     'filters' => [
    //         'CourseId' => null,
    //         'Active' => true
    //     ]
    // ];

    echo "<h3>Calling GetCourses...</h3>";
    $response = $client->GetCourses($params);

    /* ---------- SHOW RESULTS ---------- */
    echo "<h3>API Response:</h3>";
    echo "<pre>";
    print_r($response);
    echo "</pre>";

} catch (SoapFault $e) {
    echo "<h3>SOAP Fault:</h3>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "<br>";
    echo "<strong>Code:</strong> " . htmlspecialchars($e->getCode()) . "<br><br>";
    
    // Show request/response for debugging
    if (isset($client)) {
        echo "<h4>Last SOAP Request:</h4>";
        echo "<pre>" . htmlspecialchars($client->__getLastRequest()) . "</pre>";
        
        echo "<h4>Last SOAP Response:</h4>";
        echo "<pre>" . htmlspecialchars($client->__getLastResponse()) . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<h3>General Error:</h3>";
    echo "<strong>Error:</strong> " . htmlspecialchars($e->getMessage());
    
    // Show request/response for debugging
    if (isset($client)) {
        echo "<h4>Last SOAP Request:</h4>";
        echo "<pre>" . htmlspecialchars($client->__getLastRequest()) . "</pre>";
        
        if ($client->__getLastResponse()) {
            echo "<h4>Last SOAP Response:</h4>";
            echo "<pre>" . htmlspecialchars($client->__getLastResponse()) . "</pre>";
        }
    }
}

/* ---------- NOTES ----------
 * 
 * 1. Replace 'YOUR_TOKEN_HERE' with your actual API token
 * 
 * 2. The script will first show available functions and types
 *    to help you understand the correct parameter structure
 * 
 * 3. Try different parameter options (uncomment as needed):
 *    - Empty array: $params = [];
 *    - Named request: $params = ['request' => []];
 *    - With filters: $params = ['filters' => [...]];
 * 
 * 4. Check the debug output to see the actual SOAP XML
 *    being sent and received
 * 
 * 5. If you get SSL errors, add this to the SoapClient options:
 *    "stream_context" => stream_context_create([
 *        'ssl' => [
 *            'verify_peer' => false,
 *            'verify_peer_name' => false
 *        ]
 *    ])
 * 
 */