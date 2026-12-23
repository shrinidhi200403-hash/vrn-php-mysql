
<?php

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

checkcsrf();

function postText($key)
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}

$name = postText('name');
$message = postText('message');
$kind = postText('kind');

if (
    $name === '' ||
    $message === '' ||
    strlen($name) > 200 ||
    strlen($message) > 10000
) {
    http_response_code(400);
    exit('Invalid input');
}

try {

    /* SEND ENQUIRY */

    if ($kind === 'enquiry') {

        $email = postText('email');
        $company = substr(postText('company'), 0, 200);
        $phone = substr(postText('phone'), 0, 20);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            exit('Invalid email address');
        }

        $q = $pdo->prepare(
            "INSERT INTO enquiry
            (
                name,
                company_name,
                email,
                phone,
                message,
                created_at,
                is_read
            )
            VALUES (?, ?, ?, ?, ?, NOW(), 0)"
        );

        $q->execute([
            $name,
            $company,
            $email,
            $phone,
            $message
        ]);

        header(
            'Location: index.php?page=contact&sent=1&kind=enquiry#send-enquiry'
        );

        exit;
    }


    /* CUSTOMER REVIEW */

    elseif ($kind === 'review') {

        $rating = filter_var(
            postText('rating'),
            FILTER_VALIDATE_INT
        );

        if (
            $rating === false ||
            $rating < 1 ||
            $rating > 5 ||
            strlen($name) > 80 ||
            strlen($message) > 1000
        ) {
            http_response_code(400);
            exit('Invalid review');
        }

        $q = $pdo->prepare(
            "INSERT INTO review
            (
                name,
                rating,
                message,
                created_at,
                is_approved
            )
            VALUES (?, ?, ?, NOW(), 1)"
        );

        $q->execute([
            $name,
            $rating,
            $message
        ]);

        header(
            'Location: index.php?page=contact&sent=1&kind=review#customer-feedback'
        );

        exit;
    }

    else {

        http_response_code(400);
        exit('Invalid request');

    }

}

catch (Throwable $error) {

    error_log($error->getMessage());

    header(
        'Location: index.php?page=contact&error=1'
    );

    exit;
}
