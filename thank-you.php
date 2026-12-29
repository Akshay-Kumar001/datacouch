<?php
require __DIR__ . '/includes/functions.php';
if (empty($_SESSION['thanks'])) {
    header('Location: index.php');
    exit;
}
$title = 'Thank you | DataCouch';
require __DIR__ . '/includes/head.php';
require __DIR__ . '/menu.php';
?>
<main class="thank-you section ">
    <div class="wrap ">
        <div class="thank-you-content d-flex flex-column align-items-center ">

            <img class="success-icon" src="assets/img/Success-checkmark.svg" alt="" loading="lazy">

            <h1 class="text-center">Thank <span class="text-red">You!</span></h1>

            <h2 class="text-center"><?= e($_SESSION['thanks']) ?></h2>

            <p class="thank-you-desc text-center">
                We appreciate your interest in DataCouch.
                Our team will review your request and get back to you shortly.
            </p>

            <div class="thank-you-info grid">

                <div class="thank-you-item d-flex flex-column align-items-center">
                    <svg width="57" height="57" viewBox="0 0 57 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10.6875 10.6875H46.3125C49.5917 10.6875 52.25 13.3458 52.25 16.625V40.375C52.25 43.6542 49.5917 46.3125 46.3125 46.3125H10.6875C7.40831 46.3125 4.75 43.6542 4.75 40.375V16.625C4.75 13.3458 7.40831 10.6875 10.6875 10.6875Z"
                            stroke-width="4.275" stroke-linecap="round" stroke-linejoin="round" stroke="#B22222" />
                        <path d="M7.125 14.25L28.5 29.6875L49.875 14.25" stroke-width="4.275" stroke-linecap="round"
                            stroke-linejoin="round" stroke="#B22222" />
                    </svg>


                    <h3 class="text-center">Enquiry Received</h3>

                    <p  class="text-center">Your training enquiry has been successfully recorded.</p>
                </div>

                <div class="thank-you-item d-flex flex-column align-items-center  ">
                    <svg width="57" height="57" viewBox="0 0 57 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M52.25 28.5C52.25 41.6168 41.6168 52.25 28.5 52.25C15.3832 52.25 4.75 41.6168 4.75 28.5C4.75 15.3832 15.3832 4.75 28.5 4.75C41.6168 4.75 52.25 15.3832 52.25 28.5Z"
                            stroke-width="4.275" stroke-linecap="round" stroke-linejoin="round" stroke="#B22222" />
                        <path d="M28.5 14.25V28.5L39.1875 34.4375" stroke-width="4.275" stroke-linecap="round"
                            stroke-linejoin="round" stroke="#B22222" />
                    </svg>

                    <h3 class="text-center">Our Response Time</h3>

                    <p class="text-center">Our team will get back to you as soon as possible.</p>
                </div>

                <div class="thank-you-item d-flex flex-column align-items-center ">
                    <svg width="57" height="57" viewBox="0 0 57 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g clip-path="url(#clip0_1_828)">
                            <path
                                d="M9.5 28.5V21.375C9.5 16.3359 11.5018 11.5032 15.065 7.93997C18.6282 4.37678 23.4609 2.375 28.5 2.375C33.5391 2.375 38.3718 4.37678 41.935 7.93997C45.4982 11.5032 47.5 16.3359 47.5 21.375V28.5M47.5 42.75V44.65C47.5 46.5397 46.7493 48.3519 45.4131 49.6881C44.0769 51.0243 42.2647 51.775 40.375 51.775H33.25"
                                stroke-width="4.275" stroke-linecap="round" stroke-linejoin="round" stroke="#B22222" />
                            <path
                                d="M7.8375 26.6H9.975C12.336 26.6 14.25 28.514 14.25 30.875V38.95C14.25 41.311 12.336 43.225 9.975 43.225H7.8375C5.47648 43.225 3.5625 41.311 3.5625 38.95V30.875C3.5625 28.514 5.47648 26.6 7.8375 26.6Z"
                                stroke-width="4.275" stroke-linecap="round" stroke-linejoin="round" stroke="#B22222" />
                            <path
                                d="M47.025 26.6H49.1625C51.5235 26.6 53.4375 28.514 53.4375 30.875V38.95C53.4375 41.311 51.5235 43.225 49.1625 43.225H47.025C44.664 43.225 42.75 41.311 42.75 38.95V30.875C42.75 28.514 44.664 26.6 47.025 26.6Z"
                                stroke-width="4.275" stroke-linecap="round" stroke-linejoin="round" stroke="#B22222" />
                            <path d="M28.7375 52.25H33.4875" stroke-width="4.275" stroke-linecap="round"
                                stroke-linejoin="round" stroke="#B22222" />
                        </g>
                        <defs>
                            <clipPath id="clip0_1_828">
                                <rect width="57" height="57" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>


                    <h3 class="text-center">Need Immediate Help?</h3>

                    <p class="text-center">Feel free to reach out to our team.</p>
                </div>

            </div>

            <a href="index.php" class="primary-btn">
                Back to Home <img src="assets/img/arrow.svg" alt="arrow" loading="lazy">
            </a>

        </div>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>
<script src="assets/js/menu.js" defer></script>
</body>

</html>