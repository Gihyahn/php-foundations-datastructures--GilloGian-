<?php
// recursion.php
// Part I — Recursive Directory Display

$library = [
    "Fiction" => [
        "Fantasy" => ["Harry Potter", "The Hobbit"],
        "Mystery" => ["Sherlock Holmes", "Gone Girl"]
    ],
    "Non-Fiction" => [
        "Science" => ["A Brief History of Time", "The Selfish Gene"],
        "Biography" => ["Steve Jobs", "Becoming"]
    ]
];

// Recursive function to display library hierarchy
function displayLibrary($library, $indent = 0) {
    foreach ($library as $key => $value) {
        echo str_repeat(" ", $indent * 4); // indentation for hierarchy
        if (is_array($value)) {
            echo "$key\n";
            displayLibrary($value, $indent + 1); // recursive call
        } else {
            echo str_repeat(" ", $indent * 4) . "$value\n";
        }
    }
}

// Run the recursive display
displayLibrary($library);
?>
