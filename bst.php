<?php
// bst.php
// Part III — Binary Search Tree for Book Titles

class Node {
    public $data;
    public $left;
    public $right;

    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

class BinarySearchTree {
    public $root;

    public function __construct() {
        $this->root = null;
    }

    public function insert($data) {
        $this->root = $this->insertRec($this->root, $data);
    }

    private function insertRec($node, $data) {
        if ($node === null) {
            return new Node($data);
        }
        if ($data < $node->data) {
            $node->left = $this->insertRec($node->left, $data);
        } elseif ($data > $node->data) {
            $node->right = $this->insertRec($node->right, $data);
        }
        return $node;
    }

    public function search($data) {
        return $this->searchRec($this->root, $data);
    }

    private function searchRec($node, $data) {
        if ($node === null) {
            return false;
        }
        if ($data === $node->data) {
            return true;
        }
        if ($data < $node->data) {
            return $this->searchRec($node->left, $data);
        } else {
            return $this->searchRec($node->right, $data);
        }
    }

    public function inorderTraversal($node) {
        if ($node !== null) {
            $this->inorderTraversal($node->left);
            echo $node->data . "\n";
            $this->inorderTraversal($node->right);
        }
    }
}

// Demonstration
$bst = new BinarySearchTree();
$books = [
    "Harry Potter",
    "The Hobbit",
    "Gone Girl",
    "Becoming",
    "A Brief History of Time",
    "Sherlock Holmes"
];

foreach ($books as $book) {
    $bst->insert($book);
}

echo "Inorder Traversal (Alphabetical):\n";
$bst->inorderTraversal($bst->root);

echo "\nSearching for 'The Hobbit': ";
echo $bst->search("The Hobbit") ? "Found!\n" : "Not Found.\n";

echo "Searching for 'Inferno': ";
echo $bst->search("Inferno") ? "Found!\n" : "Not Found.\n";
?>
