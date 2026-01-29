<?php

namespace App\Models;

class Expense
{
    public int $id;
    public string $summary;
    public int $amount;
    public int $category_id;
    public int $user_id;
    public int $date;

    public function __construct(int $id, string $summary, int $amount, int $category_id, int $user_id, int $date)
    {
        $this->id = $id;
        $this->summary = $summary;
        $this->amount = $amount;
        $this->category_id = $category_id;
        $this->user_id = $user_id;
        $this->date = $date;
    }
}