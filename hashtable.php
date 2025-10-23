<<?php
// hashtable.php
// Part II — Hash Table for Book Details

$bookInfo = [
    "Harry Potter" => ["author" => "J.K. Rowling", "year" => 1997, "genre" => "Fantasy"],
    "The Hobbit" => ["author" => "J.R.R. Tolkien", "year" => 1937, "genre" => "Fantasy"],
    "Gone Girl" => ["author" => "Gillian Flynn", "year" => 2012, "genre" => "Mystery"],
    "Becoming" => ["author" => "Michelle Obama", "year" => 2018, "genre" => "Biography"],
    "A Brief History of Time" => ["author" => "Stephen Hawking", "year" => 1988, "genre" => "Science"]
];

// Function to retrieve book info
function getBookInfo($title, $bookInfo) {
    if (isset($bookInfo[$title])) {
        $info = $bookInfo[$title];
        echo "Title: $title\n";
        echo "Author: {$info['author']}\n";
        echo "Year: {$info['year']}\n";
        echo "Genre: {$info['genre']}\n";
    } else {
        echo "Book not found.\n";
    }
}

// Example usage
getBookInfo("Harry Potter", $bookInfo);
echo "\n";
getBookInfo("Inferno", $bookInfo);
?>
