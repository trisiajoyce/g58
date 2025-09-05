<?php
class SearchHistory
{
    private $head = null;

    public function addSearch($query)
    {
        $newNode = new ListNode($query);
        if ($this->head === null) {
            $this->head = $newNode;
        } else {
            $newNode->next = $this->head;
            $this->head = $newNode;
        }
    }

    public function displayHistory()
    {
        $current = $this->head;
        echo "<ul>";
        while ($current !== null) {
            echo "<li>" . htmlspecialchars($current->data) . "</li>";
            $current = $current->next;
        }
        echo "</ul>";
    }

    public function clearHistory()
    {
        $this->head = null;
    }
}

class ListNode
{
    public $data;
    public $next;

    public function __construct($data)
    {
        $this->data = $data;
        $this->next = null;
    }
}
?>
