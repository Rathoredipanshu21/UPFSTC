<?php
session_start();
include '../config/db.php'; // Ensure this path is correct

// --- DATA FETCHING ---
// Fetch all submissions from the 'contacts' table, with the newest ones first
$enquiries = [];

// THIS IS THE UPDATED LINE:
$result = $conn->query("SELECT * FROM contacts ORDER BY submission_date DESC");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $enquiries[] = $row;
    }
}
$conn->close();

// --- Helper function to format the date ---
function formatDate($dateString) {
    $date = new DateTime($dateString);
    // Example format: October 10, 2025 at 5:20 PM
    return $date->format('F j, Y \a\t g:i A');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - View Enquiries (Contacts)</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #f0fdf4; /* Light green background */
        }
        .heading-font {
            font-family: 'Poppins', sans-serif;
        }
        .text-brand-green { color: #65A30D; }
        .bg-brand-green { background-color: #65A30D; }
        
        .enquiry-accordion-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease-in-out, padding 0.5s ease-in-out;
        }
        .enquiry-accordion-header.active + .enquiry-accordion-content {
            max-height: 500px; /* Adjust as needed */
            padding-top: 1rem;
            padding-bottom: 1.5rem;
        }
        .accordion-arrow {
            transition: transform 0.3s ease;
        }
        .enquiry-accordion-header.active .accordion-arrow {
            transform: rotate(180deg);
        }
    </style>
</head>
<body class="text-gray-800">

    <div class="container mx-auto p-4 md:p-8">
        <header class="flex items-center gap-4 mb-8" data-aos="fade-down">
            <i class="fas fa-envelope-open-text text-4xl text-brand-green"></i>
            <div>
                <h1 class="heading-font text-3xl md:text-4xl font-bold text-lime-900">Contact Form Enquiries</h1>
                <p class="text-gray-600">Review all messages submitted through your website's contact form.</p>
            </div>
        </header>

        <div class="space-y-4">
            <?php if (empty($enquiries)): ?>
                <div class="text-center bg-white p-12 rounded-2xl shadow-lg" data-aos="fade-up">
                    <i class="fas fa-inbox text-5xl text-gray-300"></i>
                    <h2 class="mt-4 text-2xl font-semibold text-gray-700">No Enquiries Yet</h2>
                    <p class="text-gray-500 mt-2">When a visitor submits the contact form, their message will appear here.</p>
                </div>
            <?php else: ?>
                <?php foreach ($enquiries as $index => $enquiry): ?>
                    <div class="bg-white rounded-xl shadow-lg" data-aos="fade-up" data-aos-delay="<?= $index * 50 ?>">
                        <!-- Accordion Header -->
                        <div class="enquiry-accordion-header p-6 cursor-pointer flex justify-between items-center">
                            <div class="flex items-center gap-4">
                                <div class="bg-brand-green text-white w-12 h-12 rounded-full flex items-center justify-center text-xl flex-shrink-0">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-lg text-lime-800"><?= htmlspecialchars($enquiry['name']) ?></h3>
                                    <p class="text-gray-600 text-sm font-medium">Subject: <span class="font-normal"><?= htmlspecialchars($enquiry['subject'] ?: 'No Subject') ?></span></p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <p class="text-gray-500 text-sm hidden md:block"><i class="fas fa-clock mr-1"></i> <?= formatDate($enquiry['submission_date']) ?></p>
                                <i class="fas fa-chevron-down accordion-arrow text-gray-400"></i>
                            </div>
                        </div>
                        <!-- Accordion Content -->
                        <div class="enquiry-accordion-content px-6">
                            <div class="border-t pt-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4 text-sm">
                                    <p class="text-gray-700"><i class="fas fa-envelope w-5 text-center mr-2 text-brand-green"></i> <a href="mailto:<?= htmlspecialchars($enquiries[0]['email']) ?>" class="hover:text-brand-green font-medium"><?= htmlspecialchars($enquiry['email']) ?></a></p>
                                    <?php if (!empty($enquiry['phone'])): ?>
                                        <p class="text-gray-700"><i class="fas fa-phone w-5 text-center mr-2 text-brand-green"></i> <a href="tel:<?= htmlspecialchars($enquiry['phone']) ?>" class="hover:text-brand-green font-medium"><?= htmlspecialchars($enquiry['phone']) ?></a></p>
                                    <?php endif; ?>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <h4 class="font-semibold mb-2">Message:</h4>
                                    <p class="text-gray-600 leading-relaxed"><?= nl2br(htmlspecialchars($enquiry['message'])) ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 600,
            easing: 'ease-in-out-cubic',
        });

        // Accordion Logic
        document.querySelectorAll('.enquiry-accordion-header').forEach(header => {
            header.addEventListener('click', () => {
                // Toggle active class on the clicked header
                header.classList.toggle('active');

                // Optional: Close other accordions when one is opened
                document.querySelectorAll('.enquiry-accordion-header').forEach(otherHeader => {
                    if (otherHeader !== header) {
                        otherHeader.classList.remove('active');
                    }
                });
            });
        });
    </script>
</body>
</html>
